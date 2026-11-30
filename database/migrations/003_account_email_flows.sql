USE oppora;

ALTER TABLE accounts
  ADD COLUMN age_group ENUM('adult','minor') NULL DEFAULT NULL AFTER role,
  ADD COLUMN age_confirmed_at DATETIME NULL AFTER age_group,
  ADD COLUMN privacy_acknowledged_at DATETIME NULL AFTER age_confirmed_at;

CREATE TABLE password_reset_tokens (
  token_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  account_id BIGINT UNSIGNED NOT NULL,
  token_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL UNIQUE,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  expires_at DATETIME NOT NULL,
  used_at DATETIME NULL,
  CONSTRAINT fk_reset_token_account FOREIGN KEY (account_id) REFERENCES accounts(account_id) ON DELETE CASCADE,
  INDEX idx_reset_account_created (account_id, created_at)
) ENGINE=InnoDB;

CREATE TABLE student_guardian_consents (
  consent_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  student_id BIGINT UNSIGNED NOT NULL UNIQUE,
  guardian_email VARCHAR(190) NOT NULL,
  token_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL UNIQUE,
  requested_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  expires_at DATETIME NOT NULL,
  confirmed_at DATETIME NULL,
  CONSTRAINT fk_guardian_consent_student FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE
) ENGINE=InnoDB;
