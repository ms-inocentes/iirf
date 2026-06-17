-- Run this in phpMyAdmin's SQL tab (with the iirf database selected)
-- if you already created the tables from the original schema.sql.
-- This widens HSGenAve so it can store percentage-scale averages (e.g. 88.50)
-- instead of being capped at 9.99.

USE iirf;

ALTER TABLE student
    MODIFY COLUMN HSGenAve DECIMAL(5,2) NULL;
