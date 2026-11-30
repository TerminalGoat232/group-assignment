-- Import sql/schema.sql first. This file only adds the About page content.
USE susnium_management;
SET NAMES utf8mb4;

INSERT INTO about (
  stu_id, name, role, quote, contributions,
  hometown, dreamjob, fav_coding_snack, fact_hobby
) VALUES
  ('106245001', 'Nguyen Le Quoc Bao', 'Leader', 'Kiến thức bóng tinh nhuệ',
   'Project 1: Designed index.html, maintained the shared styles and colour scheme, and reviewed team pull requests.\nProject 2: Converted the pages from HTML to PHP, extracted the shared header, navigation and footer includes, and fixed the active navigation state.',
   'Hue, Viet Nam', 'Not sure...', 'Plain water, chips', 'I have 2 guinea pigs'),
  ('106671774', 'Dang Nhat Minh', 'Developer', 'Vouloir c’est pouvoir',
   'Project 1: Built jobs.html and its stylesheet, including job listings with reference codes, salary ranges and requirements. Reviewed accessibility and gave feedback to teammates.\nProject 2: Pending confirmation.',
   'Quy Nhon, Viet Nam', 'None', 'Chocolate', 'I have 4 cats'),
  ('106216227', 'Nguyen Huy Thanh', 'Developer', '世界に言われた通りのことをして、世界を変えた者などいない。',
   'Project 1: Built about.html and its responsive stylesheet, including the group roster, multilingual quotes and fun facts table. Improved colour contrast and collected member profiles.\nProject 2: Added member contributions to the shared database and updated about.php to load them.',
   'Da Nang, Viet Nam', 'Senior Software Engineer', 'Tap Water', 'Playing games when there is nothing to do'),
  ('106249320', 'Nguyen Phuong Anh', 'Developer', 'Học, học nữa, học mãi',
   'Project 1: Built the apply.html job application form, including accessible labels, grouped controls, validation patterns and form submission.\nProject 2: Pending confirmation.',
   'Quang Binh, Viet Nam', 'Coder', 'Milktea and snacks', 'Shopping'),
  ('106367141', 'Truong Hoang Dat', 'Developer', 'Không bao giờ bỏ cuộc (Never give up)',
   'Project 1: Coded and styled apply.html, applied the shared colour scheme, and refined the form layout and visual assets.\nProject 2: Pending confirmation.',
   'Da Nang, Viet Nam', 'Coder AI Development', 'Milktea and Python', 'Coding')
ON DUPLICATE KEY UPDATE stu_id = stu_id;
