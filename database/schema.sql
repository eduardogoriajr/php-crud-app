-- Database schema (SQLite).
-- You normally never need to run this by hand: includes/db.php creates
-- database/app.sqlite from this file automatically on first run.

CREATE TABLE IF NOT EXISTS cs_account (
  cs_id              INTEGER PRIMARY KEY AUTOINCREMENT,
  cs_username        TEXT NOT NULL UNIQUE COLLATE NOCASE,
  cs_password        TEXT NOT NULL,                       -- password_hash() output
  cs_status          TEXT NOT NULL DEFAULT 'active'   CHECK (cs_status IN ('active','inactive')),
  account_type       TEXT NOT NULL DEFAULT 'customer' CHECK (account_type IN ('customer','student','employee')),
  cs_account_created TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS stud_profile (
  id             INTEGER PRIMARY KEY AUTOINCREMENT,
  stud_firstname TEXT NOT NULL,
  stud_lastname  TEXT NOT NULL,
  stud_city      TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS stud_transaction (
  trans_id     INTEGER PRIMARY KEY AUTOINCREMENT,
  trans_date   TEXT NOT NULL,
  stud_id      INTEGER NOT NULL REFERENCES stud_profile(id) ON DELETE CASCADE,
  trans_item   TEXT NOT NULL,
  trans_amount REAL NOT NULL
);

CREATE TABLE IF NOT EXISTS emp_profile (
  emp_id         INTEGER PRIMARY KEY AUTOINCREMENT,
  emp_firstname  TEXT NOT NULL,
  emp_lastname   TEXT NOT NULL,
  emp_rate       REAL NOT NULL,
  emp_status     TEXT NOT NULL,
  emp_department TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS uploaded_image (
  id          INTEGER PRIMARY KEY AUTOINCREMENT,
  image_url   TEXT NOT NULL,
  uploaded_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

-- Sample images so the gallery isn't empty on first run
-- (files live in public/uploads/; delete these rows and files if you don't want them).
INSERT INTO uploaded_image (image_url) VALUES ('cutie.png'), ('hosh.png');
