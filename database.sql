-- ============================================================
--  Modern Resume Maker — Database Setup
--  Run this in phpMyAdmin or MySQL CLI:
--  mysql -u root -p < database.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS resume_maker
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE resume_maker;

-- ── Users ────────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)  NOT NULL,
    email       VARCHAR(150)  NOT NULL UNIQUE,
    password    VARCHAR(255)  NOT NULL,
    created_at  TIMESTAMP     DEFAULT CURRENT_TIMESTAMP
);

-- ── Resumes ──────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS resumes (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    user_id       INT           NOT NULL,
    full_name     VARCHAR(100)  DEFAULT '',
    job_title     VARCHAR(100)  DEFAULT '',
    phone         VARCHAR(30)   DEFAULT '',
    email         VARCHAR(150)  DEFAULT '',
    address       VARCHAR(200)  DEFAULT '',
    linkedin      VARCHAR(200)  DEFAULT '',
    github        VARCHAR(200)  DEFAULT '',
    website       VARCHAR(200)  DEFAULT '',
    objective     TEXT,
    profile_image TEXT,
    updated_at    TIMESTAMP     DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ── Education ────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS education (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    resume_id    INT           NOT NULL,
    degree       VARCHAR(150)  NOT NULL,
    institution  VARCHAR(150)  NOT NULL,
    board        VARCHAR(150)  DEFAULT '',
    passing_year VARCHAR(10)   DEFAULT '',
    result       VARCHAR(30)   DEFAULT '',
    sort_order   INT           DEFAULT 0,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
);

-- ── Skills ───────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS skills (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    resume_id   INT          NOT NULL,
    skill_name  VARCHAR(100) NOT NULL,
    category    VARCHAR(50)  DEFAULT 'Technical',
    skill_level INT          DEFAULT 70,
    sort_order  INT          DEFAULT 0,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
);

-- ── Experience ───────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS experience (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    resume_id    INT           NOT NULL,
    job_title    VARCHAR(150)  NOT NULL,
    company_name VARCHAR(150)  NOT NULL,
    duration     VARCHAR(100)  DEFAULT '',
    description  TEXT,
    sort_order   INT           DEFAULT 0,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
);

-- ── Projects ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS projects (
    id            INT AUTO_INCREMENT PRIMARY KEY,
    resume_id     INT           NOT NULL,
    project_title VARCHAR(150)  NOT NULL,
    technology    VARCHAR(200)  DEFAULT '',
    description   TEXT,
    sort_order    INT           DEFAULT 0,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
);

-- ── Achievements ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS achievements (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    resume_id   INT           NOT NULL,
    title       VARCHAR(200)  NOT NULL,
    description TEXT,
    sort_order  INT           DEFAULT 0,
    FOREIGN KEY (resume_id) REFERENCES resumes(id) ON DELETE CASCADE
);
