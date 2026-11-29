SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS about (
    student_id CHAR(9) PRIMARY KEY,
    display_order TINYINT UNSIGNED NOT NULL,
    member_name VARCHAR(100) NOT NULL,
    member_role VARCHAR(60) NOT NULL,
    project_one TEXT NOT NULL,
    project_two TEXT NULL,
    quote_language_code VARCHAR(10) NOT NULL,
    quote_language VARCHAR(40) NOT NULL,
    quote_native TEXT NOT NULL,
    quote_translation TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Reimporting adds missing members and preserves existing contributions.
INSERT INTO about (
    student_id, display_order, member_name, member_role, project_one, project_two,
    quote_language_code, quote_language, quote_native, quote_translation
) VALUES
    ('106245001', 1, 'Nguyen Le Quoc Bao', 'Leader',
     'Designed index.html, maintained the shared styles and colour scheme, and reviewed team pull requests.',
     'Converted the pages from HTML to PHP, extracted the shared header, navigation and footer includes, and fixed the active navigation state.',
     'vi', 'Vietnamese', 'Kiến thức bóng tinh nhuệ', 'Elite ball knowledge'),
    ('106671774', 2, 'Dang Nhat Minh', 'Developer',
     'Built jobs.html and its stylesheet, including job listings with reference codes, salary ranges and requirements. Reviewed accessibility and gave feedback to teammates.',
     NULL,
     'fr', 'French', 'Vouloir c’est pouvoir', 'Where there’s a will, there’s a way'),
    ('106216227', 3, 'Nguyen Huy Thanh', 'Developer',
     'Built about.html and its responsive stylesheet, including the group roster, multilingual quotes and fun facts table. Improved colour contrast and collected member profiles.',
     'Created the SQL table and seed data for member contributions, then updated about.php to load and display contributions for both projects.',
     'ja', 'Japanese', '世界に言われた通りのことをして、世界を変えた者などいない。',
     'No one has ever changed the world by doing what the world told them to do.'),
    ('106249320', 4, 'Nguyen Phuong Anh', 'Developer (apply.html)',
     'Built the apply.html job application form, including accessible labels, grouped controls, validation patterns and form submission.',
     NULL,
     'vi', 'Vietnamese', 'Học, học nữa, học mãi', 'Learn, learn more, learn forever'),
    ('106367141', 5, 'Truong Hoang Dat', 'Coder Page (apply.html)',
     'Coded and styled apply.html, applied the shared colour scheme, and refined the form layout and visual assets.',
     NULL,
     'vi', 'Vietnamese', 'Không bao giờ bỏ cuộc (Never give up)', 'Failure is the mother of success.')
ON DUPLICATE KEY UPDATE student_id = student_id;
