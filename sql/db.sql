-- Susnium Clean Energy - COS10026 Group Assignment
-- Complete database setup: schema, jobs, skills, about page and users.
-- Import this single file in phpMyAdmin.

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS susnium_management
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

ALTER DATABASE susnium_management
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE susnium_management;

DROP TABLE IF EXISTS eoi_skills_junc, eoi, jobs, skills, users, about;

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
  job_ref VARCHAR(5) NOT NULL,
  first_name VARCHAR(40) NOT NULL,
  last_name VARCHAR(40) NOT NULL,
  DoB DATE NOT NULL,
  sex ENUM('Male','Female','Other') NOT NULL,
  street_address VARCHAR(40) NOT NULL,
  suburb_town VARCHAR(40) NOT NULL,
  state ENUM('VIC','NSW','QLD','NT','WA','SA','TAS','ACT') NOT NULL,
  postcode CHAR(4) NOT NULL,
  email VARCHAR(100) UNIQUE NOT NULL,
  phone VARCHAR(12) NOT NULL,
  other_skills TEXT NULL,
  status ENUM('New','Current','Final') NOT NULL DEFAULT 'New',
  PRIMARY KEY (EOI_id),
  CONSTRAINT FK_eoi_job
    FOREIGN KEY (job_ref) REFERENCES jobs (job_ref)
    ON UPDATE CASCADE
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE skills (
  skill_id TINYINT UNSIGNED AUTO_INCREMENT NOT NULL,
  skill VARCHAR(40) NOT NULL,
  PRIMARY KEY (skill_id),
  UNIQUE KEY unique_skill (skill)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE eoi_skills_junc(
  EOI_id INT UNSIGNED NOT NULL,
  skill_id TINYINT UNSIGNED NOT NULL,
  PRIMARY KEY(EOI_id, skill_id),
  CONSTRAINT FK_eoi_skills_junc_eoi
    FOREIGN KEY(EOI_id) REFERENCES eoi (EOI_id)
    ON UPDATE CASCADE
    ON DELETE CASCADE,
  CONSTRAINT FK_eoi_skills_junc_skill
    FOREIGN KEY(skill_id) REFERENCES skills (skill_id)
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
  PRIMARY KEY (uid),
  UNIQUE KEY unique_names (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO jobs
  (job_ref, job_name, job_description, min_salary, max_salary,
   reporting_line, responsibilities, requirements)
VALUES
('ENRSC',
 'ENERGY RESEARCHER (ENRSC)',
 'Research the effectiveness of solar and wind energy sources and their impacts on current economic landscape.',
 100000, 100000,
 'Director of Research & Development',
 'Conduct research on renewable energy technologies, strategies, and policies.\nCollaborate with other researchers, engineers, and technicians on research projects.\nAnalyze data and present research findings in a clear and concise manner.\nStay up-to-date with the latest advancements in renewable energy.\nWrite research papers, reports, and other publications.',
 'Master''s degree in Energy, Physics, Engineering or a similar field\nGood experience in energy technologies and policies\nAble to catch-up with trending technologies\nBuild models and simulations of energy yield, system performance and lifecycle cost\nCan use data software, tools and understand the usage of AI in workflow.\nProficient in English, both written and spoken'),

('LGCSL',
 'LEGAL COUNSEL (LGCSL)',
 'Provides legal advice and support across the company''s renewable energy projects and operations.',
 80000, 80000,
 'Chief Operating Officer (COO)',
 'Advise on land acquisition, leases, easements and grid connection agreements.\nMonitor changes in energy law, subsidies, tax incentives and renewable energy policy, and advise on their impact.\nManage disputes, claims and insurance matters, and coordinate outside lawyers.\nEnsure compliance with corporate governance, anti-corruption, data protection and health and safety rules.\nTrain internal teams on legal risks and contract management.',
 'Law degree and admission to the bar or a recognized professional qualification in the relevant jurisdiction.\n3-5 years of experience in commercial, energy, infrastructure or project finance law.\nExperience drafting and negotiating complex commercial contracts.\nStrong analytical, negotiation and communication skills, including explaining legal issues to non-lawyers.\nProficient in at least English and French, both written and spoken.'),

('ENTRD',
 'ENERGY TRADER (ENTRD)',
 'Buys and sells electricity and related energy products to maximize the value of the company''s renewable generation while managing market risk.',
 90000, 90000,
 'Chief Operating Officer (COO)',
 'Trade power on day-ahead, intraday and forward markets to sell the company''s renewable output at the best available price.\nForecast generation, demand and prices, and adjust trading positions as weather and market conditions change.\nMonitor and manage market, credit and volume risk within approved trading limits.\nTrade renewable energy certificates, guarantees of origin and carbon credits where applicable.\nWork with asset managers, operations and project teams on plant availability and balancing needs.\nReport on trading performance, positions and market trends to management.',
 'Bachelor''s degree in finance, economics, engineering, mathematics or a related field.\n2-4 years of experience in energy trading, power markets or commodity trading.\nSolid understanding of electricity markets, balancing mechanisms and price drivers.\nStrong analytical and quantitative skills, with proficiency in Excel and Python or similar tools.\nAbility to make fast decisions under pressure and communicate clearly with technical and commercial teams.\nProficient in English, both written and spoken.');

INSERT INTO skills ( skill ) VALUES
  ("Software"),
  ("Hardware"),
  ("AI"),
  ("Multilingual"),
  ("Managing");

INSERT INTO about (
  stu_id, name, role, quote, contributions,
  hometown, dreamjob, fav_coding_snack, fact_hobby
) VALUES
  ('106245001', 'Nguyen Le Quoc Bao', 'Leader', 'Kiến thức bóng tinh nhuệ',
   'Project 1: Designed index.html, maintained the shared styles and colour scheme, and reviewed team pull requests.\nProject 2: Converted the pages from HTML to PHP, wrote the authenticate and management system, vulnerabilities handling, designed the database, reviewed teammates commits for proper adjustments, decided how pages should be designed.',
   'Hue, Viet Nam', 'Not sure...', 'Plain water, chips', 'I have 2 guinea pigs'),
  ('106671774', 'Dang Nhat Minh', 'Developer', 'Vouloir c’est pouvoir',
   'Project 1: Built jobs.html and its stylesheet, including job listings with reference codes, salary ranges and requirements. Reviewed accessibility and gave feedback to teammates.\nProject 2: Built the eoi handling system, enhanced apply page, and designed the login page, contributed in several error handling cases',
   'Quy Nhon, Viet Nam', 'None', 'Chocolate', 'I have 4 cats'),
  ('106216227', 'Nguyen Huy Thanh', 'Developer', '世界に言われた通りのことをして、世界を変えた者などいない。',
   'Project 1: Built about.html and its responsive stylesheet, including the group roster, multilingual quotes and fun facts table. Improved colour contrast and collected member profiles.\nProject 2: Added member contributions to the shared database and updated about.php to load them, designed the management page styling',
   'Da Nang, Viet Nam', 'Senior Software Engineer', 'Tap Water', 'Playing games when there is nothing to do'),
  ('106249320', 'Nguyen Phuong Anh', 'Developer', 'Học, học nữa, học mãi',
   'Project 1: Built the apply.html job application form, including accessible labels, grouped controls, validation patterns and form submission.\nProject 2: Pending confirmation.',
   'Quang Binh, Viet Nam', 'Coder', 'Milktea and snacks', 'Shopping'),
  ('106367141', 'Truong Hoang Dat', 'Developer', 'Không bao giờ bỏ cuộc (Never give up)',
   'Project 1: Coded and styled apply.html, applied the shared colour scheme, and refined the form layout and visual assets.\nProject 2: Redesigned the jobs page with functional searching bar and jobs cards generated from the database jobs table',
   'Da Nang, Viet Nam', 'Coder AI Development', 'Milktea and Python', 'Coding')
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  role = VALUES(role),
  quote = VALUES(quote),
  contributions = VALUES(contributions),
  hometown = VALUES(hometown),
  dreamjob = VALUES(dreamjob),
  fav_coding_snack = VALUES(fav_coding_snack),
  fact_hobby = VALUES(fact_hobby);

INSERT INTO users (
 username, password_hash
) VALUES (
  "admin", "$2y$12$hr6hHEAYLdrKFviioHyEDOsMKTI6IG1V1Kf4DO8Gwzz3MNeyfktLW"
);
