USE acadprog_tracker;
ALTER TABLE requirements
ADD COLUMN attachment_file VARCHAR(255) DEFAULT NULL
AFTER deadline;
ALTER TABLE assignments
ADD COLUMN submission_file VARCHAR(255) DEFAULT NULL
AFTER teacher_note,
    ADD COLUMN submitted_at DATETIME DEFAULT NULL
AFTER submission_file;