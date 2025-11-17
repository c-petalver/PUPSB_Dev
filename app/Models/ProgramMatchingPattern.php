<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramMatchingPattern extends Model
{
    protected $fillable = [
        'input_pattern',
        'matched_program_id',
        'matched_program_name',
        'matching_strategy',
        'success_count',
        'failure_count',
        'confidence_score',
        'metadata'
    ];

    protected $casts = [
        'confidence_score' => 'float',
        'metadata' => 'array'
    ];

    /**
     * Update confidence score based on usage patterns
     */
    public function updateConfidenceScore()
    {
        // Increase confidence with usage, but cap at reasonable levels
        $baseConfidence = min(99.0, 80.0 + ($this->success_count * 2));
        $this->confidence_score = $baseConfidence;
        $this->save();
    }

    /**
     * Get high-confidence patterns for a given input
     */
    public static function getConfidentMatches($inputName, $minConfidence = 80.0)
    {
        return static::where('input_pattern', $inputName)
            ->where('confidence_score', '>=', $minConfidence)
            ->orderBy('confidence_score', 'desc')
            ->orderBy('success_count', 'desc')
            ->get();
    }

    /**
     * Get similar patterns that might match
     */
    public static function getSimilarPatterns($inputName, $similarity = 0.8)
    {
        // Get all patterns and calculate similarity
        $allPatterns = static::where('confidence_score', '>', 50.0)->get();
        $matches = [];

        foreach ($allPatterns as $pattern) {
            similar_text(strtolower($inputName), strtolower($pattern->input_pattern), $percent);
            if ($percent >= ($similarity * 100)) {
                $pattern->similarity_percent = $percent;
                $matches[] = $pattern;
            }
        }

        // Sort by similarity and confidence
        usort($matches, function($a, $b) {
            $simDiff = $b->similarity_percent - $a->similarity_percent;
            if (abs($simDiff) < 5) { // If similarity is close, prefer higher confidence
                return $b->confidence_score <=> $a->confidence_score;
            }
            return $simDiff <=> 0;
        });

        return collect($matches);
    }
}
