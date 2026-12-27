USE acadprog_tracker;
-- Add a nullable score field to each student's requirement submission.
-- Run this once on an existing AcadProg Tracker database.
ALTER TABLE assignments
ADD COLUMN score DECIMAL(6, 2) DEFAULT NULL
AFTER teacher_note;