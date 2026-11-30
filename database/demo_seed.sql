-- Clearly illustrative demonstration data for testing the Oppora prototype.
-- These are NOT official or current university admission requirements.
USE oppora;

INSERT INTO grade_scale (grade_code, points, sort_order) VALUES
('A',12,1),('A-',11,2),('B+',10,3),('B',9,4),('B-',8,5),('C+',7,6),('C',6,7),('C-',5,8),('D+',4,9),('D',3,10),('D-',2,11),('E',1,12);

INSERT INTO subjects (name) VALUES
('Mathematics'),('English'),('Kiswahili'),('Biology'),('Chemistry'),('Physics'),('Geography'),('History & Government'),
('Christian Religious Education'),('Islamic Religious Education'),('Agriculture'),('Business Studies'),('Computer Studies'),('Home Science'),
('Art & Design'),('French'),('German'),('Music'),('Electricity'),('Woodwork'),('Metalwork'),('Building Construction'),('Power Mechanics'),
('Drawing & Design'),('Arabic'),('Kenyan Sign Language');

INSERT INTO universities (name, location, website) VALUES
('University of Nairobi','Nairobi, Kenya','https://www.uonbi.ac.ke'),
('Jomo Kenyatta University of Agriculture and Technology','Juja, Kenya','https://www.jkuat.ac.ke'),
('Strathmore University','Nairobi, Kenya','https://www.strathmore.edu'),
('Kenyatta University','Nairobi, Kenya','https://www.ku.ac.ke');

INSERT INTO programmes (university_id,title,award,description,career_areas,interests,work_types,source_label,is_active) VALUES
((SELECT university_id FROM universities WHERE name='University of Nairobi'),'Bachelor of Science in Computer Science','Bachelor''s degree','Demonstration programme for software, computing and analytical pathways.','["technology","engineering","research"]','["technology","problem solving","innovation"]','["analytical","creative","independent"]','DEMO DATA — illustrative thresholds; replace with official source',1),
((SELECT university_id FROM universities WHERE name='Jomo Kenyatta University of Agriculture and Technology'),'Bachelor of Science in Information Technology','Bachelor''s degree','Demonstration programme covering information systems and technology services.','["technology","business","engineering"]','["technology","problem solving","business"]','["analytical","people-focused","independent"]','DEMO DATA — illustrative thresholds; replace with official source',1),
((SELECT university_id FROM universities WHERE name='Strathmore University'),'Bachelor of Business Information Technology','Bachelor''s degree','Demonstration programme connecting business processes and information technology.','["business","technology","management"]','["business","technology","innovation"]','["people-focused","analytical","collaborative"]','DEMO DATA — illustrative thresholds; replace with official source',1),
((SELECT university_id FROM universities WHERE name='Kenyatta University'),'Bachelor of Commerce','Bachelor''s degree','Demonstration programme for business, finance and management interests.','["business","finance","management"]','["business","leadership","entrepreneurship"]','["people-focused","analytical","collaborative"]','DEMO DATA — illustrative thresholds; replace with official source',1),
((SELECT university_id FROM universities WHERE name='Kenyatta University'),'Bachelor of Education (Science)','Bachelor''s degree','Demonstration programme for students interested in science and teaching.','["education","science","public service"]','["teaching","science","helping others"]','["people-focused","collaborative","structured"]','DEMO DATA — illustrative thresholds; replace with official source',1),
((SELECT university_id FROM universities WHERE name='Jomo Kenyatta University of Agriculture and Technology'),'Bachelor of Science in Applied Mathematics','Bachelor''s degree','Demonstration programme for mathematical modelling and quantitative analysis.','["science","research","finance"]','["mathematics","problem solving","research"]','["analytical","independent","research"]','DEMO DATA — illustrative thresholds; replace with official source',1);

-- Demonstration rules mirror the sample boundary logic in Chapter 5 (mean C+, Mathematics C+, English C+).
INSERT INTO programme_requirements (programme_id,requirement_type,subject_id,minimum_grade_id,source_label,intake_year)
SELECT p.programme_id,'mean',NULL,g.grade_id,'DEMO DATA — not official admission guidance',2026
FROM programmes p JOIN grade_scale g ON g.grade_code='C+'
WHERE p.title IN ('Bachelor of Science in Computer Science','Bachelor of Science in Information Technology','Bachelor of Business Information Technology','Bachelor of Commerce','Bachelor of Education (Science)','Bachelor of Science in Applied Mathematics');

INSERT INTO programme_requirements (programme_id,requirement_type,subject_id,minimum_grade_id,source_label,intake_year)
SELECT p.programme_id,'subject',s.subject_id,g.grade_id,'DEMO DATA — not official admission guidance',2026
FROM programmes p JOIN subjects s ON s.name='Mathematics' JOIN grade_scale g ON g.grade_code='C+'
WHERE p.title IN ('Bachelor of Science in Computer Science','Bachelor of Science in Information Technology','Bachelor of Science in Applied Mathematics');

INSERT INTO programme_requirements (programme_id,requirement_type,subject_id,minimum_grade_id,source_label,intake_year)
SELECT p.programme_id,'subject',s.subject_id,g.grade_id,'DEMO DATA — not official admission guidance',2026
FROM programmes p JOIN subjects s ON s.name='English' JOIN grade_scale g ON g.grade_code='C+'
WHERE p.title IN ('Bachelor of Science in Computer Science','Bachelor of Science in Information Technology','Bachelor of Business Information Technology','Bachelor of Commerce');

INSERT INTO programme_requirements (programme_id,requirement_type,subject_id,minimum_grade_id,source_label,intake_year)
SELECT p.programme_id,'subject',s.subject_id,g.grade_id,'DEMO DATA — not official admission guidance',2026
FROM programmes p JOIN subjects s ON s.name='Biology' JOIN grade_scale g ON g.grade_code='C'
WHERE p.title='Bachelor of Education (Science)';

INSERT INTO programme_requirements (programme_id,requirement_type,subject_id,minimum_grade_id,source_label,intake_year)
SELECT p.programme_id,'subject',s.subject_id,g.grade_id,'DEMO DATA — not official admission guidance',2026
FROM programmes p JOIN subjects s ON s.name='Mathematics' JOIN grade_scale g ON g.grade_code='B-'
WHERE p.title='Bachelor of Science in Applied Mathematics';
