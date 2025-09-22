ALTER TABLE users
  ADD COLUMN display_name VARCHAR(100) NULL AFTER email,
  ADD COLUMN theme ENUM('light','dark','system') NOT NULL DEFAULT 'system' AFTER display_name;


