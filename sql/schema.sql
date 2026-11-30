CREATE DATABASE IF NOT EXISTS susnium_management
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE susnium_management;

DROP TABLE IF EXISTS eoi, jobs, users, about, skills;

CREATE TABLE skills (
  skills_ref VARCHAR(20) NOT NULL,
  PRIMARY KEY(skills_ref),
  skill_name VARCHAR(50) NOT NULL
);

CREATE TABLE jobs (
  job_ref VARCHAR(5) NOT NULL,
  PRIMARY KEY(job_ref),
  job_name VARCHAR(40) NOT NULL,
  job_description VARCHAR(100) NOT NULL,
  max_salary INT UNSIGNED NOT NULL,
  min_salary INT UNSIGNED NOT NULL,
  reporting_line VARCHAR(100) NOT NULL,
  responsibilities TEXT NOT NULL,
  requirements TEXT NOT NULL
);

CREATE TABLE eoi (
  EOI_id INT UNSIGNED AUTO_INCREMENT NOT NULL, 
  PRIMARY KEY(EOI_id),
  skills_ref VARCHAR(20),
  CONSTRAINT FK_eoi_skills
    FOREIGN KEY (skills_ref)
    REFERENCES skills(skills_ref),
  job_ref VARCHAR(5) NOT NULL,
  CONSTRAINT FK_eoi_job
    FOREIGN KEY(job_ref) REFERENCES jobs(job_ref)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  first_name VARCHAR(40) NOT NULL,
  last_name VARCHAR(40) NOT NULL,
  DoB DATE NOT NULL,
  sex ENUM('Male', 'Female', 'Other') NOT NULL,
  street_address VARCHAR(40) NOT NULL,
  suburb_town VARCHAR(40) NOT NULL,
  state ENUM('VIC','NSW','QLD','NT','WA','SA','TAS','ACT') NOT NULL,
  postcode CHAR(4) NOT NULL,
  email VARCHAR(100) NOT NULL,	
  phone VARCHAR(12) NOT NULL,
  other_skills TEXT NULL,
  status ENUM('New', 'Current', 'Final') NOT NULL DEFAULT 'New'
);

CREATE TABLE about (
  mem_id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  PRIMARY KEY(mem_id),
  stu_id VARCHAR(9) NOT NULL,
  UNIQUE KEY unique_sid (stu_id),
  name VARCHAR(100) NOT NULL,
  role VARCHAR(20) NOT NULL,
  quote VARCHAR(60) NOT NULL,
  contributions TEXT NOT NULL,
  hometown VARCHAR(60) NOT NULL,
  dreamjob VARCHAR(30) NOT NULL,
  fav_coding_snack VARCHAR(60) NOT NULL,
  fact_hobby TEXT NOT NULL
);

CREATE TABLE users (
  uid INT UNSIGNED NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (uid),
  username VARCHAR(50) NOT NULL,
  UNIQUE KEY unique_names (username),
  password_hash VARCHAR(255) NOT NULL,
  allowed_attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
  fail_locked_until DATETIME NULL
);
