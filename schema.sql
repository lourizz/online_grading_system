-- WMSU Online Grading System Database Schema
-- This file sets up the complete database structure

CREATE DATABASE IF NOT EXISTS wmsu_grading_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE wmsu_grading_system;

-- Drop existing views first
DROP VIEW IF EXISTS system_statistics;
DROP VIEW IF EXISTS teacher_subject_load;
DROP VIEW IF EXISTS student_grades_summary;

-- Drop existing tables in reverse order to handle foreign keys
DROP TABLE IF EXISTS semesters;
DROP TABLE IF EXISTS academic_years;
DROP TABLE IF EXISTS file_uploads;
DROP TABLE IF EXISTS password_reset_tokens;
DROP TABLE IF EXISTS user_activity_log;
DROP TABLE IF EXISTS announcements;
DROP TABLE IF EXISTS system_settings;
DROP TABLE IF EXISTS grade_components;
DROP TABLE IF EXISTS grades;
DROP TABLE IF EXISTS enrollments;
DROP TABLE IF EXISTS subjects;
DROP TABLE IF EXISTS student_enrollment_requests;
DROP TABLE IF EXISTS students;
DROP TABLE IF EXISTS teachers;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS courses;
DROP TABLE IF EXISTS colleges;

-- ===========================================
-- ADDITIONAL FEATURES TABLES
-- ===========================================

-- Colleges
CREATE TABLE colleges (
    college_id INT AUTO_INCREMENT PRIMARY KEY,
    college_name VARCHAR(100) NOT NULL UNIQUE,
    shortcut_name VARCHAR(10) UNIQUE,
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_college_name (college_name),
    INDEX idx_shortcut_name (shortcut_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Courses/Degree programs
CREATE TABLE courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(100) NOT NULL,
    course_code VARCHAR(20) UNIQUE NOT NULL,
    college_id INT NOT NULL,
    degree_type ENUM('Bachelor', 'Master', 'Doctorate', 'Certificate') NOT NULL,
    duration_years INT DEFAULT 4,
    total_credits_required INT DEFAULT 120,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (college_id) REFERENCES colleges(college_id) ON DELETE CASCADE,
    INDEX idx_course_code (course_code),
    INDEX idx_college_id (college_id),
    INDEX idx_degree_type (degree_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================================
-- CORE USER MANAGEMENT TABLES
-- ===========================================

-- Users table with role-based authentication
CREATE TABLE users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL COMMENT 'Student ID for students, custom username for teachers/admins',
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin', 'teacher', 'student') NOT NULL,
    name VARCHAR(100) COMMENT 'Full display name',
    email VARCHAR(100),
    profile_picture VARCHAR(255) DEFAULT 'default-avatar.png',
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_username (username),
    INDEX idx_role (role),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Teachers table with enhanced profile information
CREATE TABLE teachers (
    teacher_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50),
    department VARCHAR(100),
    specialization VARCHAR(100),
    employee_id VARCHAR(20) UNIQUE,
    phone VARCHAR(20),
    office_hours TEXT,
    hire_date DATE DEFAULT (CURDATE()),
    college_id INT,
    course_id INT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (college_id) REFERENCES colleges(college_id) ON DELETE SET NULL,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_department (department),
    INDEX idx_employee_id (employee_id),
    INDEX idx_college_id (college_id),
    INDEX idx_course_id (course_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Students table with enhanced profile information
CREATE TABLE students (
    student_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50),
    student_number VARCHAR(20) UNIQUE NOT NULL COMMENT 'Must match username in users table',
    college_id INT,
    course_id INT,
    teacher_id INT,
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other'),
    address TEXT,
    phone VARCHAR(20),
    emergency_contact_name VARCHAR(100),
    emergency_contact_phone VARCHAR(20),
    enrollment_date DATE DEFAULT (CURDATE()),
    graduation_date DATE NULL,
    gpa DECIMAL(3,2) DEFAULT 0.00,
    academic_status ENUM('Active', 'Inactive', 'Graduated', 'Suspended') DEFAULT 'Active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    FOREIGN KEY (college_id) REFERENCES colleges(college_id) ON DELETE SET NULL,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE SET NULL,
    FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_student_number (student_number),
    INDEX idx_college_id (college_id),
    INDEX idx_course_id (course_id),
    INDEX idx_teacher_id (teacher_id),
    INDEX idx_academic_status (academic_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Student enrollment requests (for teacher-initiated enrollment requests)
CREATE TABLE student_enrollment_requests (
    request_id INT AUTO_INCREMENT PRIMARY KEY,
    teacher_id INT NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    middle_name VARCHAR(50),
    date_of_birth DATE,
    gender ENUM('Male', 'Female', 'Other'),
    address TEXT,
    phone VARCHAR(20),
    emergency_contact_name VARCHAR(100),
    emergency_contact_phone VARCHAR(20),
    college_id INT,
    course_id INT,
    department VARCHAR(100),
    status ENUM('pending', 'approved', 'declined') DEFAULT 'pending',
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    reviewed_at TIMESTAMP NULL,
    reviewed_by INT NULL,
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE CASCADE,
    FOREIGN KEY (college_id) REFERENCES colleges(college_id) ON DELETE SET NULL,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE SET NULL,
    FOREIGN KEY (reviewed_by) REFERENCES users(user_id) ON DELETE SET NULL,
    INDEX idx_teacher_id (teacher_id),
    INDEX idx_college_id (college_id),
    INDEX idx_course_id (course_id),
    INDEX idx_status (status),
    INDEX idx_submitted_at (submitted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================================
-- ACADEMIC MANAGEMENT TABLES
-- ===========================================

-- Subjects/Courses table
CREATE TABLE subjects (
    subject_id INT AUTO_INCREMENT PRIMARY KEY,
    subject_name VARCHAR(100) NOT NULL,
    subject_code VARCHAR(20) UNIQUE NOT NULL,
    description TEXT,
    units INT DEFAULT 3,
    credit_hours INT DEFAULT 3,
    prerequisites TEXT,
    teacher_id INT NOT NULL,
    college_id INT,
    course_id INT,
    semester VARCHAR(20) DEFAULT '1st Semester',
    academic_year YEAR DEFAULT (YEAR(CURDATE())),
    schedule TEXT,
    room VARCHAR(50),
    max_students INT DEFAULT 50,
    current_enrollment INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (teacher_id) REFERENCES teachers(teacher_id) ON DELETE CASCADE,
    FOREIGN KEY (college_id) REFERENCES colleges(college_id) ON DELETE SET NULL,
    FOREIGN KEY (course_id) REFERENCES courses(course_id) ON DELETE SET NULL,
    INDEX idx_subject_code (subject_code),
    INDEX idx_teacher_id (teacher_id),
    INDEX idx_college_id (college_id),
    INDEX idx_course_id (course_id),
    INDEX idx_semester_year (semester, academic_year),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Student enrollments (junction table for student-subject relationships)
CREATE TABLE enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    subject_id INT NOT NULL,
    enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('enrolled', 'dropped', 'completed', 'failed') DEFAULT 'enrolled',
    grade_points DECIMAL(3,2) DEFAULT 0.00,
    final_grade DECIMAL(5,2) NULL,
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
    FOREIGN KEY (subject_id) REFERENCES subjects(subject_id) ON DELETE CASCADE,
    UNIQUE KEY unique_student_subject (student_id, subject_id),
    INDEX idx_student_id (student_id),
    INDEX idx_subject_id (subject_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Grades table with comprehensive grading system
CREATE TABLE grades (
    grade_id INT AUTO_INCREMENT PRIMARY KEY,
    enrollment_id INT NOT NULL,
    grade_type ENUM('quiz', 'assignment', 'midterm', 'final', 'project', 'participation') NOT NULL,
    grade_value DECIMAL(5,2) CHECK (grade_value >= 0 AND grade_value <= 100),
    max_points DECIMAL(5,2) DEFAULT 100,
    weight DECIMAL(3,2) DEFAULT 1.00 COMMENT 'Weight in final grade calculation',
    description VARCHAR(255),
    due_date DATE,
    submission_date TIMESTAMP NULL,
    remarks TEXT,
    created_by INT NOT NULL COMMENT 'Teacher who entered the grade',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (enrollment_id) REFERENCES enrollments(enrollment_id) ON DELETE CASCADE,
    FOREIGN KEY (created_by) REFERENCES users(user_id),
    INDEX idx_enrollment_id (enrollment_id),
    INDEX idx_grade_type (grade_type),
    INDEX idx_created_by (created_by)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Grade components (for weighted grading)
CREATE TABLE grade_components (
    component_id INT AUTO_INCREMENT PRIMARY KEY,
    subject_id INT NOT NULL,
    component_name VARCHAR(100) NOT NULL,
    component_type ENUM('quiz', 'assignment', 'exam', 'project', 'participation') NOT NULL,
    weight DECIMAL(3,2) NOT NULL CHECK (weight > 0 AND weight <= 1),
    max_points DECIMAL(5,2) DEFAULT 100,
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (subject_id) REFERENCES subjects(subject_id) ON DELETE CASCADE,
    INDEX idx_subject_id (subject_id),
    INDEX idx_component_type (component_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================================
-- SYSTEM MANAGEMENT TABLES
-- ===========================================

-- System settings
CREATE TABLE system_settings (
    setting_id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT,
    setting_type ENUM('string', 'integer', 'boolean', 'json') DEFAULT 'string',
    description VARCHAR(255),
    category VARCHAR(50) DEFAULT 'general',
    is_system BOOLEAN DEFAULT FALSE COMMENT 'System settings cannot be deleted',
    updated_by INT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (updated_by) REFERENCES users(user_id),
    INDEX idx_setting_key (setting_key),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Announcements system
CREATE TABLE announcements (
    announcement_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium',
    target_audience ENUM('all', 'students', 'teachers', 'admins') DEFAULT 'all',
    target_departments TEXT COMMENT 'JSON array of department IDs',
    target_programs TEXT COMMENT 'JSON array of program IDs',
    is_active BOOLEAN DEFAULT TRUE,
    is_pinned BOOLEAN DEFAULT FALSE,
    created_by INT NOT NULL,
    published_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NULL,
    view_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_created_by (created_by),
    INDEX idx_target_audience (target_audience),
    INDEX idx_is_active (is_active),
    INDEX idx_published_at (published_at),
    INDEX idx_expires_at (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- User activity log for security and audit
CREATE TABLE user_activity_log (
    log_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    session_id VARCHAR(255),
    action VARCHAR(100) NOT NULL COMMENT 'login, logout, password_change, profile_update, grade_entered, etc.',
    details JSON COMMENT 'Structured data about the action',
    ip_address VARCHAR(45),
    user_agent TEXT,
    location VARCHAR(255),
    device_info JSON,
    success BOOLEAN DEFAULT TRUE,
    error_message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_action (action),
    INDEX idx_created_at (created_at),
    INDEX idx_session_id (session_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Password reset tokens
CREATE TABLE password_reset_tokens (
    token_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    token VARCHAR(255) UNIQUE NOT NULL,
    token_hash VARCHAR(255) NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    used BOOLEAN DEFAULT FALSE,
    used_at TIMESTAMP NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_token (token),
    INDEX idx_user_id (user_id),
    INDEX idx_expires_at (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- File uploads tracking
CREATE TABLE file_uploads (
    file_id INT AUTO_INCREMENT PRIMARY KEY,
    original_name VARCHAR(255) NOT NULL,
    stored_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_type VARCHAR(100),
    file_size INT,
    mime_type VARCHAR(100),
    uploaded_by INT NOT NULL,
    related_type ENUM('profile', 'assignment', 'announcement', 'grade', 'other') DEFAULT 'other',
    related_id INT COMMENT 'ID of related record',
    is_public BOOLEAN DEFAULT FALSE,
    download_count INT DEFAULT 0,
    expires_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (uploaded_by) REFERENCES users(user_id) ON DELETE CASCADE,
    INDEX idx_uploaded_by (uploaded_by),
    INDEX idx_related_type (related_type, related_id),
    INDEX idx_expires_at (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================================
-- ACADEMIC YEAR AND SEMESTER MANAGEMENT
-- ===========================================

-- Academic calendar
CREATE TABLE academic_years (
    academic_year_id INT AUTO_INCREMENT PRIMARY KEY,
    year_name VARCHAR(20) NOT NULL COMMENT 'e.g., 2023-2024',
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    is_current BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY unique_year_name (year_name),
    INDEX idx_is_current (is_current),
    INDEX idx_start_date (start_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Semesters within academic years
CREATE TABLE semesters (
    semester_id INT AUTO_INCREMENT PRIMARY KEY,
    academic_year_id INT NOT NULL,
    semester_name VARCHAR(50) NOT NULL COMMENT 'e.g., 1st Semester, 2nd Semester, Summer',
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    registration_deadline DATE,
    withdrawal_deadline DATE,
    is_current BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (academic_year_id) REFERENCES academic_years(academic_year_id) ON DELETE CASCADE,
    INDEX idx_academic_year_id (academic_year_id),
    INDEX idx_is_current (is_current),
    INDEX idx_start_date (start_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===========================================
-- INITIAL DATA INSERTION
-- ===========================================

-- Insert default system settings
INSERT INTO system_settings (setting_key, setting_value, setting_type, description, category, is_system) VALUES
('system_name', 'WMSU Online Grading System', 'string', 'Name of the grading system', 'general', TRUE),
('system_version', '2.0.0', 'string', 'Current system version', 'general', TRUE),
('institution_name', 'Western Mindanao State University', 'string', 'Full institution name', 'general', TRUE),
('institution_short_name', 'WMSU', 'string', 'Short institution name', 'general', TRUE),
('academic_year', '2023-2024', 'string', 'Current academic year', 'academic', FALSE),
('current_semester', '1st Semester', 'string', 'Current semester', 'academic', FALSE),
('password_min_length', '8', 'integer', 'Minimum password length', 'security', FALSE),
('password_require_uppercase', 'true', 'boolean', 'Require uppercase letters in password', 'security', FALSE),
('password_require_numbers', 'true', 'boolean', 'Require numbers in password', 'security', FALSE),
('password_require_special', 'false', 'boolean', 'Require special characters in password', 'security', FALSE),
('session_timeout', '3600', 'integer', 'Session timeout in seconds', 'security', FALSE),
('max_login_attempts', '5', 'integer', 'Maximum login attempts before lockout', 'security', FALSE),
('login_lockout_duration', '900', 'integer', 'Lockout duration in seconds', 'security', FALSE),
('email_notifications', 'true', 'boolean', 'Enable email notifications', 'notifications', FALSE),
('grade_notifications', 'true', 'boolean', 'Send grade update notifications', 'notifications', FALSE),
('announcement_notifications', 'true', 'boolean', 'Send announcement notifications', 'notifications', FALSE),
('backup_frequency', 'daily', 'string', 'Database backup frequency', 'maintenance', FALSE),
('max_file_size', '10485760', 'integer', 'Maximum file upload size in bytes (10MB)', 'uploads', FALSE),
('allowed_file_types', '["pdf","doc","docx","jpg","jpeg","png","txt"]', 'json', 'Allowed file types for upload', 'uploads', FALSE);

-- Insert current academic year
INSERT INTO academic_years (year_name, start_date, end_date, is_current) VALUES
('2023-2024', '2023-08-01', '2024-05-31', TRUE);

-- Insert semesters
INSERT INTO semesters (academic_year_id, semester_name, start_date, end_date, is_current) VALUES
(1, '1st Semester', '2023-08-01', '2023-12-15', TRUE),
(1, '2nd Semester', '2024-01-15', '2024-05-31', FALSE);

-- Insert default admin user (password: Admin@123)
INSERT INTO users (username, password_hash, role, name, email) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'System Administrator', 'admin@wmsu.edu.ph');

-- Insert sample colleges
INSERT INTO colleges (college_name, shortcut_name, description) VALUES
('College of Computing Studies', 'CCS', 'Focuses on computer science, information technology, and related fields'),
('College of Engineering', 'COE', 'Engineering programs and technical education'),
('College of Arts and Sciences', 'CAS', 'Liberal arts, sciences, and humanities programs');

-- Insert sample courses
INSERT INTO courses (course_name, course_code, college_id, degree_type, duration_years, total_credits_required) VALUES
('Bachelor of Science in Computer Science', 'BSCS', 1, 'Bachelor', 4, 128),
('Bachelor of Science in Information Technology', 'BSIT', 1, 'Bachelor', 4, 128),
('Bachelor of Science in Mathematics', 'BSMATH', 3, 'Bachelor', 4, 120),
('Bachelor of Science in Civil Engineering', 'BSCE', 2, 'Bachelor', 5, 150);

-- Insert sample teacher
INSERT INTO users (username, password_hash, role, name, email) VALUES
('teacher001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'teacher', 'Dr. Maria Santos', 'maria.santos@wmsu.edu.ph');

INSERT INTO teachers (user_id, first_name, last_name, department, specialization, employee_id) VALUES
(2, 'Maria', 'Santos', 'Computer Science', 'Software Engineering', 'T001');

-- Insert sample student (Student ID as username)
INSERT INTO users (username, password_hash, role, name, email) VALUES
('2021001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student', 'Juan Dela Cruz', 'juan.delacruz@student.wmsu.edu.ph');

INSERT INTO students (user_id, first_name, last_name, student_number, gender, enrollment_date, teacher_id) VALUES
(3, 'Juan', 'Dela Cruz', '2021001', 'Male', '2021-08-01', 1);

-- Insert sample subjects
INSERT INTO subjects (subject_name, subject_code, description, units, teacher_id, semester, academic_year) VALUES
('Introduction to Computing', 'CS101', 'Fundamental concepts of computing, computer systems, and basic programming principles', 3, 1, '1st Semester', 2023),
('Computer Programming 1', 'CS102', 'Introduction to programming logic, algorithms, and basic programming constructs using a high-level language', 3, 1, '1st Semester', 2023),
('Computer Programming 2', 'CS103', 'Advanced programming concepts including data structures, file handling, and modular programming', 3, 1, '2nd Semester', 2023),
('Data Structures and Algorithms', 'CS201', 'Advanced data structures, algorithm analysis, and efficient problem-solving techniques', 3, 1, '1st Semester', 2024),
('Database Management Systems', 'CS202', 'Relational database design, SQL programming, and database administration concepts', 3, 1, '2nd Semester', 2023),
('Web Systems and Technologies', 'CS203', 'Web development fundamentals, HTML, CSS, JavaScript, and server-side programming', 3, 1, '2nd Semester', 2023),
('Networking Fundamentals', 'CS301', 'Computer networks, TCP/IP protocols, network security, and network administration', 3, 1, '1st Semester', 2024),
('Object-Oriented Programming', 'CS302', 'Object-oriented design principles, inheritance, polymorphism, and design patterns', 3, 1, '1st Semester', 2024),
('Information Security and Assurance', 'CS303', 'Cybersecurity principles, encryption, access control, and security best practices', 3, 1, '2nd Semester', 2024),
('System Analysis and Design', 'CS401', 'Software engineering principles, system analysis, design methodologies, and project management', 3, 1, '1st Semester', 2024),
('Human-Computer Interaction', 'CS402', 'User interface design, usability principles, and user experience design', 3, 1, '2nd Semester', 2024),
('Capstone Project 1', 'CS501', 'Integration of computer science knowledge through a comprehensive software project', 3, 1, '1st Semester', 2024),
('Capstone Project 2', 'CS502', 'Advanced software development project with industry-standard practices and methodologies', 3, 1, '2nd Semester', 2024);

-- Insert grade components for subjects
INSERT INTO grade_components (subject_id, component_name, component_type, weight, max_points) VALUES
(1, 'Quizzes', 'quiz', 0.30, 100),
(1, 'Assignments', 'assignment', 0.30, 100),
(1, 'Midterm Exam', 'exam', 0.20, 100),
(1, 'Final Exam', 'exam', 0.20, 100);

-- Insert sample enrollment
INSERT INTO enrollments (student_id, subject_id) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5);

-- Insert sample grades
INSERT INTO grades (enrollment_id, grade_type, grade_value, weight, description, created_by) VALUES
(1, 'quiz', 85.5, 0.30, 'Quiz 1 - Basic Programming Concepts', 2),
(1, 'assignment', 92.0, 0.30, 'Assignment 1 - Hello World Program', 2),
(1, 'exam', 88.5, 0.20, 'Midterm Exam - Programming Fundamentals', 2);

-- Insert welcome announcement
INSERT INTO announcements (title, content, priority, target_audience, created_by) VALUES
('Welcome to WMSU Online Grading System', 'Welcome to the new Online Grading System! Students should use their Student ID as username to login. Teachers can access grade management features, and administrators have full system control.', 'high', 'all', 1);

-- ===========================================
-- USEFUL VIEWS FOR REPORTING
-- ===========================================

-- Student grades summary view
CREATE VIEW student_grades_summary AS
SELECT
    s.student_id,
    s.first_name,
    s.last_name,
    s.student_number,
    sub.subject_name,
    sub.subject_code,
    e.status as enrollment_status,
    ROUND(AVG(g.grade_value * g.weight), 2) as weighted_average,
    ROUND(SUM(g.grade_value * g.weight), 2) as total_points,
    COUNT(g.grade_id) as assessments_count,
    MAX(g.updated_at) as last_grade_update
FROM students s
JOIN enrollments e ON s.student_id = e.student_id
JOIN subjects sub ON e.subject_id = sub.subject_id
LEFT JOIN grades g ON e.enrollment_id = g.enrollment_id
GROUP BY s.student_id, s.first_name, s.last_name, s.student_number, sub.subject_id, sub.subject_name, sub.subject_code, e.status;

-- Teacher subject load view
CREATE VIEW teacher_subject_load AS
SELECT
    t.teacher_id,
    t.first_name,
    t.last_name,
    t.department,
    COUNT(DISTINCT s.subject_id) as subjects_teaching,
    COUNT(DISTINCT e.student_id) as total_students,
    GROUP_CONCAT(DISTINCT CONCAT(s.subject_code, ': ', s.subject_name) SEPARATOR '; ') as subject_list
FROM teachers t
JOIN subjects s ON t.teacher_id = s.teacher_id
LEFT JOIN enrollments e ON s.subject_id = e.subject_id AND e.status = 'enrolled'
WHERE s.is_active = TRUE
GROUP BY t.teacher_id, t.first_name, t.last_name, t.department;

-- System statistics view
CREATE VIEW system_statistics AS
SELECT
    (SELECT COUNT(*) FROM users WHERE role = 'student' AND is_active = TRUE) as active_students,
    (SELECT COUNT(*) FROM users WHERE role = 'teacher' AND is_active = TRUE) as active_teachers,
    (SELECT COUNT(*) FROM users WHERE role = 'admin') as administrators,
    (SELECT COUNT(*) FROM subjects WHERE is_active = TRUE) as active_subjects,
    (SELECT COUNT(*) FROM enrollments WHERE status = 'enrolled') as current_enrollments,
    (SELECT COUNT(*) FROM announcements WHERE is_active = TRUE) as active_announcements,
    (SELECT AVG(grade_value) FROM grades WHERE grade_value IS NOT NULL) as average_grade;

COMMIT;
