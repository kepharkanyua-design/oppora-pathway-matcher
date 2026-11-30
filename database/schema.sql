-- OPPORA database schema (16 tables)
-- Compatible with MySQL 8+ and recent MariaDB releases.
CREATE DATABASE IF NOT EXISTS oppora CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE oppora;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS recommended_alternatives;
DROP TABLE IF EXISTS unmet_requirements;
DROP TABLE IF EXISTS eligibility_results;
DROP TABLE IF EXISTS subject_grades;
DROP TABLE IF EXISTS result_slips;
DROP TABLE IF EXISTS programme_requirements;
DROP TABLE IF EXISTS profile_work_types;
DROP TABLE IF EXISTS profile_career_areas;
DROP TABLE IF EXISTS profile_interests;
DROP TABLE IF EXISTS profile_subjects;
DROP TABLE IF EXISTS student_guardian_consents;
DROP TABLE IF EXISTS password_reset_tokens;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS programmes;
DROP TABLE IF EXISTS universities;
DROP TABLE IF EXISTS grade_scale;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS accounts;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE accounts (
  account_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('student','admin') NOT NULL DEFAULT 'student',
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  last_login_at DATETIME NULL,
  INDEX idx_accounts_role (role, is_active)
) ENGINE=InnoDB;

CREATE TABLE subjects (
  subject_id SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL UNIQUE,
  is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE grade_scale (
  grade_id TINYINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  grade_code VARCHAR(3) NOT NULL UNIQUE,
  points TINYINT UNSIGNED NOT NULL UNIQUE,
  sort_order TINYINT UNSIGNED NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE universities (
  university_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(180) NOT NULL UNIQUE,
  location VARCHAR(180) NULL,
  website VARCHAR(255) NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE programmes (
  programme_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  university_id INT UNSIGNED NOT NULL,
  title VARCHAR(180) NOT NULL,
  award VARCHAR(100) NULL,
  description TEXT NULL,
  career_areas TEXT NULL COMMENT 'JSON array of administrator-maintained tags',
  interests TEXT NULL COMMENT 'JSON array of administrator-maintained tags',
  work_types TEXT NULL COMMENT 'JSON array of administrator-maintained tags',
  source_label VARCHAR(255) NULL,
  source_url VARCHAR(500) NULL,
  verified_on DATE NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_programme_university FOREIGN KEY (university_id) REFERENCES universities(university_id),
  UNIQUE KEY uq_programme_institution_title (university_id, title),
  INDEX idx_programmes_active_title (is_active, title)
) ENGINE=InnoDB;

CREATE TABLE students (
  student_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  account_id BIGINT UNSIGNED NOT NULL UNIQUE,
  full_name VARCHAR(140) NOT NULL,
  preferred_programme_id INT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_student_account FOREIGN KEY (account_id) REFERENCES accounts(account_id) ON DELETE CASCADE,
  CONSTRAINT fk_student_preferred_programme FOREIGN KEY (preferred_programme_id) REFERENCES programmes(programme_id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE profile_subjects (
  student_id BIGINT UNSIGNED NOT NULL,
  subject_id SMALLINT UNSIGNED NOT NULL,
  priority TINYINT UNSIGNED NOT NULL DEFAULT 1,
  PRIMARY KEY (student_id, subject_id),
  CONSTRAINT fk_profile_subject_student FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
  CONSTRAINT fk_profile_subject_subject FOREIGN KEY (subject_id) REFERENCES subjects(subject_id)
) ENGINE=InnoDB;

CREATE TABLE profile_interests (
  student_id BIGINT UNSIGNED NOT NULL,
  interest VARCHAR(80) NOT NULL,
  PRIMARY KEY (student_id, interest),
  CONSTRAINT fk_profile_interest_student FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE profile_career_areas (
  student_id BIGINT UNSIGNED NOT NULL,
  career_area VARCHAR(80) NOT NULL,
  PRIMARY KEY (student_id, career_area),
  CONSTRAINT fk_profile_career_student FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE profile_work_types (
  student_id BIGINT UNSIGNED NOT NULL,
  work_type VARCHAR(80) NOT NULL,
  PRIMARY KEY (student_id, work_type),
  CONSTRAINT fk_profile_work_student FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE programme_requirements (
  requirement_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  programme_id INT UNSIGNED NOT NULL,
  requirement_type ENUM('mean','subject') NOT NULL,
  subject_id SMALLINT UNSIGNED NULL,
  minimum_grade_id TINYINT UNSIGNED NOT NULL,
  source_label VARCHAR(255) NULL,
  source_url VARCHAR(500) NULL,
  intake_year SMALLINT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_req_programme FOREIGN KEY (programme_id) REFERENCES programmes(programme_id) ON DELETE CASCADE,
  CONSTRAINT fk_req_subject FOREIGN KEY (subject_id) REFERENCES subjects(subject_id),
  CONSTRAINT fk_req_grade FOREIGN KEY (minimum_grade_id) REFERENCES grade_scale(grade_id),
  UNIQUE KEY uq_programme_req_subject (programme_id, requirement_type, subject_id),
  INDEX idx_req_programme (programme_id)
) ENGINE=InnoDB;

CREATE TABLE result_slips (
  slip_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id BIGINT UNSIGNED NOT NULL,
  original_name VARCHAR(180) NOT NULL,
  stored_name VARCHAR(100) NOT NULL UNIQUE,
  mime_type VARCHAR(80) NOT NULL,
  file_size INT UNSIGNED NOT NULL,
  mean_grade_id TINYINT UNSIGNED NOT NULL,
  uploaded_on TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_slip_student FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
  CONSTRAINT fk_slip_mean_grade FOREIGN KEY (mean_grade_id) REFERENCES grade_scale(grade_id),
  INDEX idx_slip_student_date (student_id, uploaded_on)
) ENGINE=InnoDB;

CREATE TABLE subject_grades (
  subject_grade_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slip_id BIGINT UNSIGNED NOT NULL,
  subject_id SMALLINT UNSIGNED NOT NULL,
  grade_id TINYINT UNSIGNED NOT NULL,
  CONSTRAINT fk_subject_grade_slip FOREIGN KEY (slip_id) REFERENCES result_slips(slip_id) ON DELETE CASCADE,
  CONSTRAINT fk_subject_grade_subject FOREIGN KEY (subject_id) REFERENCES subjects(subject_id),
  CONSTRAINT fk_subject_grade_value FOREIGN KEY (grade_id) REFERENCES grade_scale(grade_id),
  UNIQUE KEY uq_slip_subject (slip_id, subject_id)
) ENGINE=InnoDB;

CREATE TABLE eligibility_results (
  result_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id BIGINT UNSIGNED NOT NULL,
  slip_id BIGINT UNSIGNED NOT NULL,
  programme_id INT UNSIGNED NOT NULL,
  status ENUM('eligible','not_eligible') NOT NULL,
  explanation TEXT NOT NULL,
  requirements_snapshot JSON NOT NULL,
  checked_on TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_result_student FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
  CONSTRAINT fk_result_slip FOREIGN KEY (slip_id) REFERENCES result_slips(slip_id),
  CONSTRAINT fk_result_programme FOREIGN KEY (programme_id) REFERENCES programmes(programme_id),
  INDEX idx_result_student_date (student_id, checked_on),
  INDEX idx_result_programme_date (programme_id, checked_on),
  INDEX idx_result_status (status)
) ENGINE=InnoDB;

CREATE TABLE unmet_requirements (
  unmet_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  result_id BIGINT UNSIGNED NOT NULL,
  requirement_type ENUM('mean','subject') NOT NULL,
  subject_name VARCHAR(120) NOT NULL,
  required_grade_code VARCHAR(3) NOT NULL,
  obtained_grade_code VARCHAR(3) NULL,
  reason VARCHAR(500) NOT NULL,
  CONSTRAINT fk_unmet_result FOREIGN KEY (result_id) REFERENCES eligibility_results(result_id) ON DELETE CASCADE,
  UNIQUE KEY uq_result_unmet (result_id, requirement_type, subject_name)
) ENGINE=InnoDB;

CREATE TABLE recommended_alternatives (
  recommendation_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  result_id BIGINT UNSIGNED NOT NULL,
  programme_id INT UNSIGNED NOT NULL,
  match_score DECIMAL(5,1) NOT NULL,
  match_summary VARCHAR(500) NOT NULL,
  rank_order SMALLINT UNSIGNED NOT NULL,
  CONSTRAINT fk_recommendation_result FOREIGN KEY (result_id) REFERENCES eligibility_results(result_id) ON DELETE CASCADE,
  CONSTRAINT fk_recommendation_programme FOREIGN KEY (programme_id) REFERENCES programmes(programme_id),
  UNIQUE KEY uq_result_alternative (result_id, programme_id),
  INDEX idx_recommendations_rank (result_id, rank_order)
) ENGINE=InnoDB;
