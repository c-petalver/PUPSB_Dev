<?php

namespace App\Services;

use App\Models\ProgramMatchingPattern;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DynamicProgramMatchingService
{
    /**
     * Find program using dynamic learning approach
     */
    public function findProgram($programName, $rowIndex = null)
    {
        $originalProgramName = $programName;
        $programName = $this->normalizeInput($programName);

        // Stage 1: Check learned patterns first (highest priority)
        $learnedMatch = $this->findFromLearnedPatterns($programName);
        if ($learnedMatch) {
            $this->recordSuccess($programName, $learnedMatch, 'learned_pattern');
            return $learnedMatch;
        }

        // Stage 2: Try traditional strategies with learning
        $traditionalMatch = $this->findUsingTraditionalStrategies($programName, $rowIndex);
        if ($traditionalMatch) {
            // Learn this successful match for future use
            $this->learnPattern($programName, $traditionalMatch['program'], $traditionalMatch['strategy']);
            return $traditionalMatch['program'];
        }

        // Stage 3: Try semantic/dynamic matching
        $semanticMatch = $this->findUsingSemanticMatching($programName);
        if ($semanticMatch) {
            $this->learnPattern($programName, $semanticMatch['program'], $semanticMatch['strategy']);
            return $semanticMatch['program'];
        }

        // Stage 4: Record failure for learning
        $this->recordFailure($programName);
        
        Log::warning('Dynamic program matching failed', [
            'original_input' => $originalProgramName,
            'normalized_input' => $programName,
            'row_index' => $rowIndex,
            'suggested_similar' => $this->getSuggestedSimilar($programName)
        ]);

        return null;
    }

    /**
     * Normalize input for consistent matching
     */
    private function normalizeInput($programName)
    {
        // Basic normalization
        $normalized = trim($programName);
        $normalized = preg_replace('/\s+/', ' ', $normalized); // Normalize multiple spaces to single space
        $normalized = preg_replace('/\s*-\s*/', ' - ', $normalized); // Normalize dashes (ensure single space on both sides)
        
        // Handle common capitalization variations for "major/Major"
        $normalized = preg_replace('/\s-\s+major\s+in\s+/i', ' - major in ', $normalized);
        $normalized = preg_replace('/\s-\s+Major\s+in\s+/i', ' - major in ', $normalized);
        
        return $normalized;
    }

    /**
     * Find program from learned patterns
     */
    private function findFromLearnedPatterns($programName)
    {
        // Try exact learned patterns first
        $exactMatches = ProgramMatchingPattern::getConfidentMatches($programName, 0.8);
        if ($exactMatches->isNotEmpty()) {
            $bestMatch = $exactMatches->first();
            return DB::table('programs')->where('Id', $bestMatch->matched_program_id)->first();
        }

        // Try similar learned patterns
        $similarMatches = ProgramMatchingPattern::getSimilarPatterns($programName, 0.85);
        if ($similarMatches->isNotEmpty()) {
            $bestMatch = $similarMatches->first();
            return DB::table('programs')->where('Id', $bestMatch->matched_program_id)->first();
        }

        return null;
    }

    /**
     * Traditional strategies with learning capability
     */
    private function findUsingTraditionalStrategies($programName, $rowIndex)
    {
        // Simple fallback strategies - let semantic matching do the heavy lifting
        $strategies = [
            'exact_match' => function($name) {
                return DB::table('programs')->where('Name', $name)->first();
            },
            'case_insensitive' => function($name) {
                return DB::table('programs')->whereRaw('LOWER(Name) = LOWER(?)', [$name])->first();
            }
        ];

        foreach ($strategies as $strategyName => $strategy) {
            $result = $strategy($programName);
            if ($result) {
                return ['program' => $result, 'strategy' => $strategyName];
            }
        }

        return null;
    }

    /**
     * Find program using truly dynamic similarity algorithms
     */
    private function findUsingSemanticMatching($programName)
    {
        // Get all programs for dynamic comparison
        $allPrograms = DB::table('programs')->get();
        
        if ($allPrograms->isEmpty()) {
            return null;
        }

        // Calculate dynamic similarity for each program
        $scored = $allPrograms->map(function($candidate) use ($programName) {
            $score = $this->calculateDynamicSimilarity($programName, $candidate->Name);
            $candidate->match_score = $score;
            return $candidate;
        })->sortByDesc('match_score');

        $bestMatch = $scored->first();
        
        // Dynamic threshold based on the top scores
        $topScores = $scored->take(3)->pluck('match_score')->toArray();
        $avgTopScore = array_sum($topScores) / count($topScores);
        $threshold = max(0.7, $avgTopScore * 0.9); // Adaptive threshold
        
        if ($bestMatch->match_score >= $threshold) {
            return ['program' => $bestMatch, 'strategy' => 'dynamic_similarity'];
        }

        return null;
    }

    /**
     * Calculate dynamic similarity using multiple algorithms
     */
    private function calculateDynamicSimilarity($input, $candidate)
    {
        $inputNorm = $this->deepNormalize($input);
        $candidateNorm = $this->deepNormalize($candidate);
        
        // Multiple similarity algorithms
        $similarities = [];
        
        // 1. Levenshtein distance (normalized)
        $levenshtein = levenshtein($inputNorm, $candidateNorm);
        $maxLen = max(strlen($inputNorm), strlen($candidateNorm));
        $similarities['levenshtein'] = $maxLen > 0 ? 1 - ($levenshtein / $maxLen) : 1;
        
        // 2. Similar text percentage
        similar_text($inputNorm, $candidateNorm, $percent);
        $similarities['similar_text'] = $percent / 100;
        
        // 3. Jaccard similarity (word-based)
        $inputWords = array_filter(explode(' ', $inputNorm));
        $candidateWords = array_filter(explode(' ', $candidateNorm));
        $intersection = count(array_intersect($inputWords, $candidateWords));
        $union = count(array_unique(array_merge($inputWords, $candidateWords)));
        $similarities['jaccard'] = $union > 0 ? $intersection / $union : 0;
        
        // 4. Keyword extraction similarity
        $inputKeywords = $this->extractKeyWords($inputNorm);
        $candidateKeywords = $this->extractKeyWords($candidateNorm);
        $keywordIntersection = count(array_intersect($inputKeywords, $candidateKeywords));
        $keywordUnion = count(array_unique(array_merge($inputKeywords, $candidateKeywords)));
        $similarities['keyword'] = $keywordUnion > 0 ? $keywordIntersection / $keywordUnion : 0;
        
        // 5. Subsequence matching
        $similarities['subsequence'] = $this->calculateSubsequenceSimilarity($inputNorm, $candidateNorm);
        
        // Dynamic weighting based on string characteristics
        $weights = $this->calculateDynamicWeights($input, $candidate, $similarities);
        
        // Weighted average
        $totalWeight = array_sum($weights);
        $weightedSum = 0;
        
        foreach ($similarities as $type => $score) {
            $weightedSum += $score * $weights[$type];
        }
        
        return $totalWeight > 0 ? $weightedSum / $totalWeight : 0;
    }

    /**
     * Calculate dynamic weights based on input characteristics
     */
    private function calculateDynamicWeights($input, $candidate, $similarities)
    {
        $inputLen = strlen($input);
        $candidateLen = strlen($candidate);
        $avgLen = ($inputLen + $candidateLen) / 2;
        
        // Base weights
        $weights = [
            'levenshtein' => 0.25,
            'similar_text' => 0.25,
            'jaccard' => 0.2,
            'keyword' => 0.2,
            'subsequence' => 0.1
        ];
        
        // Adjust weights based on string length
        if ($avgLen > 50) {
            // Long strings: favor word-based methods
            $weights['jaccard'] += 0.1;
            $weights['keyword'] += 0.1;
            $weights['levenshtein'] -= 0.1;
            $weights['similar_text'] -= 0.1;
        } else {
            // Short strings: favor character-based methods
            $weights['levenshtein'] += 0.1;
            $weights['similar_text'] += 0.1;
            $weights['jaccard'] -= 0.1;
            $weights['keyword'] -= 0.1;
        }
        
        // Boost weights for high-performing algorithms
        foreach ($similarities as $type => $score) {
            if ($score > 0.8) {
                $weights[$type] *= 1.2;
            }
        }
        
        return $weights;
    }

    /**
     * Calculate subsequence similarity
     */
    private function calculateSubsequenceSimilarity($str1, $str2)
    {
        $len1 = strlen($str1);
        $len2 = strlen($str2);
        
        if ($len1 == 0 || $len2 == 0) return 0;
        
        // Simple longest common subsequence approach
        $lcs = 0;
        $i = 0;
        
        for ($j = 0; $j < $len2 && $i < $len1; $j++) {
            if ($str1[$i] == $str2[$j]) {
                $lcs++;
                $i++;
            }
        }
        
        return $lcs / max($len1, $len2);
    }

    /**
     * Extract meaningful keywords from text
     */
    private function extractKeyWords($text)
    {
        // Remove common stop words
        $stopWords = ['of', 'in', 'the', 'and', 'or', 'with', 'for', 'to', 'a', 'an'];
        $words = array_filter(explode(' ', strtolower($text)));
        
        return array_values(array_diff($words, $stopWords));
    }

    /**
     * Deep normalization for truly dynamic comparison
     */
    private function deepNormalize($text)
    {
        // Convert to lowercase
        $normalized = strtolower($text);
        
        // Remove common prefixes and suffixes
        $normalized = preg_replace('/^(the|a|an)\s+/i', '', $normalized);
        
        // Normalize degree types
        $normalized = preg_replace('/\bbachelor\s+of\s+science\b/i', 'bs', $normalized);
        $normalized = preg_replace('/\bbachelor\s+of\s+arts\b/i', 'ba', $normalized);
        $normalized = preg_replace('/\bmaster\s+of\s+science\b/i', 'ms', $normalized);
        $normalized = preg_replace('/\bmaster\s+of\s+arts\b/i', 'ma', $normalized);
        
        // Remove extra whitespace and punctuation
        $normalized = preg_replace('/[^\w\s]/', ' ', $normalized);
        $normalized = preg_replace('/\s+/', ' ', $normalized);
        $normalized = trim($normalized);
        
        return $normalized;
    }

    /**
     * Extract semantic components from program name
     */
    private function extractSemanticComponents($programName)
    {
        $components = [
            'degree_level' => [],
            'field' => [],
            'specialization' => [],
            'required' => [],
            'optional' => []
        ];

        // Degree level detection
        if (preg_match('/bachelor/i', $programName)) {
            $components['degree_level'][] = 'Bachelor';
            $components['required'][] = 'Bachelor';
        }
        if (preg_match('/master/i', $programName)) {
            $components['degree_level'][] = 'Master';
            $components['required'][] = 'Master';
        }

        // Field detection
        $fields = [
            'Education', 'Engineering', 'Science', 'Arts', 'Technology',
            'Business', 'Computer', 'Information', 'Secondary Education'
        ];
        
        foreach ($fields as $field) {
            if (stripos($programName, $field) !== false) {
                $components['field'][] = $field;
                $components['required'][] = $field;
            }
        }

        // Specialization detection (after "major in", "in", etc.)
        if (preg_match('/(?:major\s+in|in)\s+([^,\-\n]+)/i', $programName, $matches)) {
            $specialization = trim($matches[1]);
            $components['specialization'][] = $specialization;
            $components['required'][] = $specialization;
        }

        return $components;
    }

    /**
     * Calculate semantic similarity score
     */
    private function calculateSemanticScore($candidateName, $components, $originalName)
    {
        $score = 0;
        $maxScore = 0;

        // Score based on component matching
        foreach ($components['required'] as $required) {
            $maxScore += 2;
            if (stripos($candidateName, $required) !== false) {
                $score += 2;
            }
        }

        foreach ($components['optional'] as $optional) {
            $maxScore += 1;
            if (stripos($candidateName, $optional) !== false) {
                $score += 1;
            }
        }

        // Add overall similarity bonus
        similar_text(strtolower($originalName), strtolower($candidateName), $similarity);
        $score += ($similarity / 100) * 3;
        $maxScore += 3;

        return $maxScore > 0 ? $score / $maxScore : 0;
    }

    /**
     * Try Bachelor degree variations
     */
    private function tryBachelorVariations($programName)
    {
        if (!stripos($programName, 'bachelor')) {
            return null;
        }

        $variations = [
            // Add/remove "of Science"
            preg_replace('/^Bachelor\s+/', 'Bachelor of Science ', $programName),
            preg_replace('/^Bachelor\s+of\s+Science\s+/', 'Bachelor ', $programName),
            // Change "of" to "in" and vice versa
            preg_replace('/^Bachelor\s+of\s+/', 'Bachelor in ', $programName),
            preg_replace('/^Bachelor\s+in\s+/', 'Bachelor of ', $programName),
        ];

        foreach ($variations as $variation) {
            $program = DB::table('programs')->where('Name', $variation)->first();
            if ($program) return $program;
            
            $program = DB::table('programs')->whereRaw('LOWER(Name) = LOWER(?)', [$variation])->first();
            if ($program) return $program;
        }

        return null;
    }

    /**
     * Try semantic component matching
     */
    private function trySemanticComponentMatching($programName)
    {
        // Extract key terms and try matching by importance
        $terms = explode(' ', $programName);
        $importantTerms = array_filter($terms, function($term) {
            return strlen($term) > 3 && !in_array(strtolower($term), ['the', 'and', 'of', 'in', 'for']);
        });

        if (count($importantTerms) < 2) {
            return null;
        }

        // Try matching with most important terms
        $query = DB::table('programs');
        foreach (array_slice($importantTerms, 0, 3) as $term) { // Use top 3 terms
            $query->where('Name', 'LIKE', '%' . $term . '%');
        }

        return $query->first();
    }

    /**
     * Learn successful pattern for future use
     */
    private function learnPattern($inputName, $matchedProgram, $strategy)
    {
        try {
            // Check if pattern already exists
            $existing = ProgramMatchingPattern::where('input_pattern', $inputName)
                ->where('matched_program_id', $matchedProgram->Id)
                ->first();

            if ($existing) {
                $existing->success_count++;
                $existing->updateConfidenceScore();
            } else {
                $pattern = ProgramMatchingPattern::create([
                    'input_pattern' => $inputName,
                    'matched_program_id' => $matchedProgram->Id,
                    'matched_program_name' => $matchedProgram->Name,
                    'matching_strategy' => $strategy,
                    'success_count' => 1,
                    'confidence_score' => 85.0
                ]);
                $pattern->updateConfidenceScore();
            }

            Log::info('Learned new program matching pattern', [
                'input' => $inputName,
                'matched' => $matchedProgram->Name,
                'strategy' => $strategy
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to learn pattern: ' . $e->getMessage());
        }
    }

    /**
     * Record successful match for existing pattern
     */
    private function recordSuccess($inputName, $matchedProgram, $strategy)
    {
        $pattern = ProgramMatchingPattern::where('input_pattern', $inputName)
            ->where('matched_program_id', $matchedProgram->Id)
            ->first();

        if ($pattern) {
            $pattern->success_count++;
            $pattern->updateConfidenceScore();
        }
    }

    /**
     * Record matching failure for learning
     */
    private function recordFailure($inputName)
    {
        // For now, we don't store failure patterns since our table structure
        // focuses on successful matches only. This method exists for future enhancement.
        Log::info('Recording failure for potential future learning', [
            'failed_input' => $inputName
        ]);
    }

    /**
     * Get suggested similar programs for failed matches using simple similarity
     */
    private function getSuggestedSimilar($programName)
    {
        $allPrograms = DB::table('programs')->pluck('Name', 'Id');
        $suggestions = [];
        
        foreach ($allPrograms as $id => $name) {
            similar_text(strtolower($programName), strtolower($name), $percent);
            if ($percent >= 30) { // 30% similarity threshold
                $suggestions[] = [
                    'name' => $name,
                    'similarity' => $percent
                ];
            }
        }
        
        // Sort by similarity and return top 3
        usort($suggestions, function($a, $b) {
            return $b['similarity'] <=> $a['similarity'];
        });
        
        return array_slice(array_column($suggestions, 'name'), 0, 3);
    }
}
