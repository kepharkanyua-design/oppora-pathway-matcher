USE oppora;

CREATE TABLE IF NOT EXISTS programme_audit_log (
 audit_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 admin_account_id BIGINT UNSIGNED NOT NULL,
 entity_type ENUM('institution','programme','requirement','opportunity') NOT NULL,
 entity_id BIGINT UNSIGNED NOT NULL,
 action_type ENUM('created','updated','archived','deleted') NOT NULL,
 before_data JSON NULL,
 after_data JSON NULL,
 changed_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_audit_admin FOREIGN KEY (admin_account_id) REFERENCES accounts(account_id),
 INDEX idx_audit_date (changed_at), INDEX idx_audit_entity (entity_type,entity_id)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS student_programme_shortlist (
 student_id BIGINT UNSIGNED NOT NULL,
 programme_id INT UNSIGNED NOT NULL,
 saved_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 PRIMARY KEY(student_id,programme_id),
 FOREIGN KEY(student_id) REFERENCES students(student_id) ON DELETE CASCADE,
 FOREIGN KEY(programme_id) REFERENCES programmes(programme_id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS opportunities (
 opportunity_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 title VARCHAR(180) NOT NULL,
 opportunity_type ENUM('scholarship','internship','apprenticeship','other') NOT NULL,
 provider VARCHAR(180) NOT NULL,
 description TEXT NOT NULL,
 eligibility_notes TEXT NULL,
 location VARCHAR(180) NULL,
 programme_tags TEXT NULL,
 skills_tags TEXT NULL,
 application_url VARCHAR(500) NULL,
 deadline DATE NULL,
 source_label VARCHAR(255) NULL,
 verified_on DATE NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
 INDEX idx_opportunity_active_deadline(is_active,deadline), INDEX idx_opportunity_type(opportunity_type)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS guidance_shares (
 share_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 result_id BIGINT UNSIGNED NOT NULL,
 student_id BIGINT UNSIGNED NOT NULL,
 token_hash CHAR(64) NOT NULL UNIQUE,
 expires_at DATETIME NOT NULL,
 revoked_at DATETIME NULL,
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(result_id) REFERENCES eligibility_results(result_id) ON DELETE CASCADE,
 FOREIGN KEY(student_id) REFERENCES students(student_id) ON DELETE CASCADE,
 INDEX idx_share_expiry(expires_at,revoked_at)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS slip_ocr_drafts (
 ocr_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 student_id BIGINT UNSIGNED NOT NULL,
 original_name VARCHAR(180) NOT NULL,
 extracted_text MEDIUMTEXT NOT NULL,
 extraction_engine VARCHAR(80) NOT NULL,
 status ENUM('awaiting_confirmation','confirmed','discarded') NOT NULL DEFAULT 'awaiting_confirmation',
 created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
 FOREIGN KEY(student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;
