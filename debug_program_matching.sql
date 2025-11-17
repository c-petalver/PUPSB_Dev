-- Debug Program Matching System
-- Run these queries in MySQL Workbench to understand the current state

-- 1. Check if program_matching_patterns table exists and its structure
DESCRIBE program_matching_patterns;

-- 2. Check current pattern count
SELECT COUNT(*) as pattern_count FROM program_matching_patterns;

-- 3. View all existing patterns (if any)
SELECT * FROM program_matching_patterns ORDER BY confidence_score DESC, success_count DESC;

-- 4. Check programs table structure and sample data
SELECT COUNT(*) as total_programs FROM programs;

-- 5. Show some sample programs to understand the naming patterns
SELECT Id, Name FROM programs 
WHERE Name LIKE '%Bachelor%' OR Name LIKE '%Master%' 
ORDER BY Name 
LIMIT 10;

-- 6. Look for education-related programs specifically
SELECT Id, Name FROM programs 
WHERE Name LIKE '%Education%' OR Name LIKE '%Secondary%' OR Name LIKE '%Mathematics%'
ORDER BY Name;

-- 7. Check for any programs with "major" in the name
SELECT Id, Name FROM programs 
WHERE Name LIKE '%major%'
ORDER BY Name;

-- 8. Look for Business Administration programs
SELECT Id, Name FROM programs 
WHERE Name LIKE '%Business%' OR Name LIKE '%Administration%'
ORDER by Name;

-- 9. Check recent upload activity to see what program names are being processed
SELECT uf.Filename, uf.CreatedOn 
FROM upload_file_new uf 
ORDER BY uf.CreatedOn DESC 
LIMIT 5;

-- 10. Check enrollment data for recent program patterns
SELECT DISTINCT p.Name as program_name, COUNT(*) as enrollment_count
FROM enrollment e
JOIN programs p ON e.ProgramId = p.Id
WHERE e.ImportedFileId IN (
    SELECT Id FROM imported_file 
    WHERE UploadFileId IN (
        SELECT Id FROM upload_file_new 
        ORDER BY CreatedOn DESC 
        LIMIT 3
    )
)
GROUP BY p.Id, p.Name
ORDER BY enrollment_count DESC;

-- 11. Insert some initial seed patterns to help with matching
-- These are common program name variations that should match existing programs

-- First, let's see what exact program names we have for Bachelor of Secondary Education
SELECT Id, Name FROM programs 
WHERE Name LIKE '%Secondary Education%' OR Name LIKE '%Education%'
ORDER BY Name;

-- Sample seed data (uncomment and modify IDs based on your actual program data)
/*
-- Insert initial patterns for common program variations
INSERT INTO program_matching_patterns (input_pattern, matched_program_id, matched_program_name, matching_strategy, success_count, confidence_score, created_at, updated_at) VALUES
('Bachelor of Secondary Education - major in Mathematics', 'YOUR_PROGRAM_ID_HERE', 'Bachelor of Secondary Education', 'initial_seed', 1, 0.95, NOW(), NOW()),
('Bachelor of Secondary Education - major in English', 'YOUR_PROGRAM_ID_HERE', 'Bachelor of Secondary Education', 'initial_seed', 1, 0.95, NOW(), NOW()),
('Bachelor of Science in Business Administration - major in Marketing Management', 'YOUR_PROGRAM_ID_HERE', 'Bachelor of Science in Business Administration', 'initial_seed', 1, 0.95, NOW(), NOW()),
('Bachelor of Science in Information Technology', 'YOUR_PROGRAM_ID_HERE', 'Bachelor of Science in Information Technology', 'initial_seed', 1, 0.95, NOW(), NOW());
*/

-- 12. Debug query to find potential matches for problematic program names
-- This will help you see what the matching algorithm should find

-- For "Bachelor of Secondary Education - major in Mathematics"
SELECT 
    Id, 
    Name,
    CASE 
        WHEN Name LIKE '%Secondary Education%' THEN 'Direct Match'
        WHEN Name LIKE '%Education%' AND Name LIKE '%Bachelor%' THEN 'Partial Match'
        ELSE 'No Match'
    END as match_type,
    -- Calculate simple similarity
    (
        (CASE WHEN Name LIKE '%Bachelor%' THEN 1 ELSE 0 END) +
        (CASE WHEN Name LIKE '%Secondary%' THEN 1 ELSE 0 END) +
        (CASE WHEN Name LIKE '%Education%' THEN 1 ELSE 0 END)
    ) as keyword_score
FROM programs 
WHERE Name LIKE '%Education%' OR Name LIKE '%Bachelor%'
ORDER BY keyword_score DESC, Name;

-- 13. Check if there are any similar program names that might be causing confusion
SELECT DISTINCT Name FROM programs 
WHERE Name LIKE '%Bachelor%' 
   OR Name LIKE '%Science%' 
   OR Name LIKE '%Education%'
ORDER BY Name;

-- 14. Final diagnostic - check the most recent imports and their processing status
SELECT 
    uf.Filename,
    uf.CreatedOn,
    if_data.Id as imported_file_id,
    COUNT(e.Id) as enrollment_records,
    COUNT(DISTINCT e.ProgramId) as unique_programs
FROM upload_file_new uf
LEFT JOIN imported_file if_data ON uf.Id = if_data.UploadFileId
LEFT JOIN enrollment e ON if_data.Id = e.ImportedFileId
WHERE uf.CreatedOn >= DATE_SUB(NOW(), INTERVAL 7 DAY)
GROUP BY uf.Id, uf.Filename, uf.CreatedOn, if_data.Id
ORDER BY uf.CreatedOn DESC;
