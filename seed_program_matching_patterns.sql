-- Seed Program Matching Patterns
-- Run this AFTER running the debug queries to get the correct program IDs

-- Step 1: First run the debug queries to find your actual program IDs
-- Step 2: Replace the placeholder IDs below with your actual program IDs
-- Step 3: Run these INSERT statements

-- Common Bachelor of Secondary Education variations
-- Replace 'BSE_PROGRAM_ID' with the actual ID from your programs table
INSERT INTO program_matching_patterns (input_pattern, matched_program_id, matched_program_name, matching_strategy, success_count, confidence_score, created_at, updated_at) VALUES
('Bachelor of Secondary Education - major in Mathematics', 'BSE_PROGRAM_ID', 'Bachelor of Secondary Education', 'initial_seed', 1, 0.95, NOW(), NOW()),
('Bachelor of Secondary Education - major in English', 'BSE_PROGRAM_ID', 'Bachelor of Secondary Education', 'initial_seed', 1, 0.95, NOW(), NOW()),
('Bachelor of Secondary Education - major in Science', 'BSE_PROGRAM_ID', 'Bachelor of Secondary Education', 'initial_seed', 1, 0.95, NOW(), NOW()),
('Bachelor of Secondary Education - major in Social Studies', 'BSE_PROGRAM_ID', 'Bachelor of Secondary Education', 'initial_seed', 1, 0.95, NOW(), NOW()),
('Bachelor of Secondary Education - major in Filipino', 'BSE_PROGRAM_ID', 'Bachelor of Secondary Education', 'initial_seed', 1, 0.95, NOW(), NOW()),

-- Common Business Administration variations
-- Replace 'BSBA_PROGRAM_ID' with the actual ID from your programs table
('Bachelor of Science in Business Administration - major in Marketing Management', 'BSBA_PROGRAM_ID', 'Bachelor of Science in Business Administration', 'initial_seed', 1, 0.95, NOW(), NOW()),
('Bachelor of Science in Business Administration - major in Financial Management', 'BSBA_PROGRAM_ID', 'Bachelor of Science in Business Administration', 'initial_seed', 1, 0.95, NOW(), NOW()),
('Bachelor of Science in Business Administration - major in Human Resource Management', 'BSBA_PROGRAM_ID', 'Bachelor of Science in Business Administration', 'initial_seed', 1, 0.95, NOW(), NOW()),

-- Information Technology variations
-- Replace 'BSIT_PROGRAM_ID' with the actual ID from your programs table
('Bachelor of Science in Information Technology', 'BSIT_PROGRAM_ID', 'Bachelor of Science in Information Technology', 'initial_seed', 1, 0.95, NOW(), NOW()),
('BSIT', 'BSIT_PROGRAM_ID', 'Bachelor of Science in Information Technology', 'initial_seed', 1, 0.90, NOW(), NOW()),

-- Computer Science variations
-- Replace 'BSCS_PROGRAM_ID' with the actual ID from your programs table
('Bachelor of Science in Computer Science', 'BSCS_PROGRAM_ID', 'Bachelor of Science in Computer Science', 'initial_seed', 1, 0.95, NOW(), NOW()),
('BSCS', 'BSCS_PROGRAM_ID', 'Bachelor of Science in Computer Science', 'initial_seed', 1, 0.90, NOW(), NOW()),

-- Nursing variations
-- Replace 'BSN_PROGRAM_ID' with the actual ID from your programs table
('Bachelor of Science in Nursing', 'BSN_PROGRAM_ID', 'Bachelor of Science in Nursing', 'initial_seed', 1, 0.95, NOW(), NOW()),
('BSN', 'BSN_PROGRAM_ID', 'Bachelor of Science in Nursing', 'initial_seed', 1, 0.90, NOW(), NOW()),

-- Accountancy variations
-- Replace 'BSA_PROGRAM_ID' with the actual ID from your programs table
('Bachelor of Science in Accountancy', 'BSA_PROGRAM_ID', 'Bachelor of Science in Accountancy', 'initial_seed', 1, 0.95, NOW(), NOW()),
('BSA', 'BSA_PROGRAM_ID', 'Bachelor of Science in Accountancy', 'initial_seed', 1, 0.90, NOW(), NOW()),

-- Engineering variations (common ones)
-- Replace with appropriate program IDs
('Bachelor of Science in Civil Engineering', 'BSCE_PROGRAM_ID', 'Bachelor of Science in Civil Engineering', 'initial_seed', 1, 0.95, NOW(), NOW()),
('Bachelor of Science in Electrical Engineering', 'BSEE_PROGRAM_ID', 'Bachelor of Science in Electrical Engineering', 'initial_seed', 1, 0.95, NOW(), NOW()),
('Bachelor of Science in Mechanical Engineering', 'BSME_PROGRAM_ID', 'Bachelor of Science in Mechanical Engineering', 'initial_seed', 1, 0.95, NOW(), NOW()),

-- Graduate programs
('Master of Arts in Education', 'MAE_PROGRAM_ID', 'Master of Arts in Education', 'initial_seed', 1, 0.95, NOW(), NOW()),
('Master of Business Administration', 'MBA_PROGRAM_ID', 'Master of Business Administration', 'initial_seed', 1, 0.95, NOW(), NOW());

-- Alternative approach: If you want to create patterns that work with partial matching
-- These patterns will help catch variations without exact program ID matches

-- After you identify the actual program structure, you might want to run these:

/*
-- Clear existing seed data if you need to restart
DELETE FROM program_matching_patterns WHERE matching_strategy = 'initial_seed';

-- Generic patterns for common degree types (when you know the exact program IDs)
-- This is a template - modify based on your actual program table structure

INSERT INTO program_matching_patterns (input_pattern, matched_program_id, matched_program_name, matching_strategy, success_count, confidence_score, created_at, updated_at) 
SELECT 
    CONCAT(p.Name, ' - major in Mathematics'),
    p.Id,
    p.Name,
    'auto_generated_seed',
    1,
    0.90,
    NOW(),
    NOW()
FROM programs p 
WHERE p.Name LIKE '%Secondary Education%'
AND NOT EXISTS (
    SELECT 1 FROM program_matching_patterns pmp 
    WHERE pmp.input_pattern = CONCAT(p.Name, ' - major in Mathematics')
);
*/

-- Verification query - run this after inserting to check the data
SELECT 
    input_pattern, 
    matched_program_name, 
    success_count, 
    confidence_score 
FROM program_matching_patterns 
WHERE matching_strategy = 'initial_seed'
ORDER BY confidence_score DESC;
