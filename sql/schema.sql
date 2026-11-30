SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS susnium_management
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

ALTER DATABASE susnium_management
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE susnium_management;

DROP TABLE IF EXISTS eoi, jobs, users, about, skills;

CREATE TABLE skills (
  skills_ref VARCHAR(20) NOT NULL,
  skill_name VARCHAR(50) NOT NULL,
  PRIMARY KEY (skills_ref)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE jobs (
  job_ref VARCHAR(5) NOT NULL,
  job_name VARCHAR(40) NOT NULL,
  job_description TEXT NOT NULL,
  max_salary INT UNSIGNED NOT NULL,
  min_salary INT UNSIGNED NOT NULL,
  reporting_line VARCHAR(100) NOT NULL,
  responsibilities TEXT NOT NULL,
  requirements TEXT NOT NULL,
  PRIMARY KEY (job_ref)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE eoi (
  EOI_id INT UNSIGNED AUTO_INCREMENT NOT NULL,
  skills_ref VARCHAR(20) NULL,
  job_ref VARCHAR(5) NOT NULL,
  first_name VARCHAR(40) NOT NULL,
  last_name VARCHAR(40) NOT NULL,
  DoB DATE NOT NULL,
  sex ENUM('Male','Female','Other') NOT NULL,
  street_address VARCHAR(40) NOT NULL,
  suburb_town VARCHAR(40) NOT NULL,
  state ENUM('VIC','NSW','QLD','NT','WA','SA','TAS','ACT') NOT NULL,
  postcode CHAR(4) NOT NULL,
  email VARCHAR(100) NOT NULL,
  phone VARCHAR(12) NOT NULL,
  other_skills TEXT NULL,
  status ENUM('New','Current','Final') NOT NULL DEFAULT 'New',
  PRIMARY KEY (EOI_id),
  CONSTRAINT FK_eoi_skills
    FOREIGN KEY (skills_ref) REFERENCES skills (skills_ref),
  CONSTRAINT FK_eoi_job
    FOREIGN KEY (job_ref) REFERENCES jobs (job_ref)
    ON UPDATE CASCADE
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE about (
  mem_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  stu_id VARCHAR(9) NOT NULL,
  name VARCHAR(100) NOT NULL,
  role VARCHAR(20) NOT NULL,
  quote VARCHAR(60) NOT NULL,
  contributions TEXT NOT NULL,
  hometown VARCHAR(60) NOT NULL,
  dreamjob VARCHAR(30) NOT NULL,
  fav_coding_snack VARCHAR(60) NOT NULL,
  fact_hobby TEXT NOT NULL,
  PRIMARY KEY (mem_id),
  UNIQUE KEY unique_sid (stu_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE users (
  uid INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  password_hash VARCHAR(255) NOT NULL,
  allowed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  fail_locked_until DATETIME NULL,
  PRIMARY KEY (uid),
  UNIQUE KEY unique_names (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
