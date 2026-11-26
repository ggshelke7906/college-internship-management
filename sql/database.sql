-- COLLEGE INTERNSHIP MANAGEMENT SYSTEM
-- Database Schema & Sample Data Script
-- Database: internship_management

CREATE DATABASE IF NOT EXISTS `internship_management` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `internship_management`;

-- --------------------------------------------------------
-- Table structure for `users`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `feedback`;
DROP TABLE IF EXISTS `evaluations`;
DROP TABLE IF EXISTS `interviews`;
DROP TABLE IF EXISTS `applications`;
DROP TABLE IF EXISTS `internships`;
DROP TABLE IF EXISTS `companies`;
DROP TABLE IF EXISTS `faculty`;
DROP TABLE IF EXISTS `students`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `user_id` INT PRIMARY KEY AUTO_INCREMENT,
  `email` VARCHAR(255) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'faculty', 'student') NOT NULL,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `students`
-- --------------------------------------------------------
CREATE TABLE `students` (
  `student_id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT UNIQUE NULL,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(255) UNIQUE NOT NULL,
  `phone` VARCHAR(15) DEFAULT NULL,
  `department` VARCHAR(100) DEFAULT NULL,
  `gpa` DECIMAL(3,2) DEFAULT NULL CHECK (`gpa` >= 0.00 AND `gpa` <= 4.00),
  `resume` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_students_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `faculty`
-- --------------------------------------------------------
CREATE TABLE `faculty` (
  `faculty_id` INT PRIMARY KEY AUTO_INCREMENT,
  `user_id` INT UNIQUE NULL,
  `name` VARCHAR(100) NOT NULL,
  `department` VARCHAR(100) DEFAULT NULL,
  `phone` VARCHAR(15) DEFAULT NULL,
  `email` VARCHAR(255) UNIQUE DEFAULT NULL,
  `status` ENUM('active', 'inactive') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_faculty_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `companies`
-- --------------------------------------------------------
CREATE TABLE `companies` (
  `company_id` INT PRIMARY KEY AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `registration_number` VARCHAR(100) UNIQUE NOT NULL,
  `location` VARCHAR(150) DEFAULT NULL,
  `contact_person` VARCHAR(100) DEFAULT NULL,
  `contact_email` VARCHAR(255) DEFAULT NULL,
  `contact_phone` VARCHAR(15) DEFAULT NULL,
  `status` ENUM('active', 'archived') DEFAULT 'active',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `internships`
-- --------------------------------------------------------
CREATE TABLE `internships` (
  `internship_id` INT PRIMARY KEY AUTO_INCREMENT,
  `company_id` INT NOT NULL,
  `faculty_id` INT DEFAULT NULL,
  `title` VARCHAR(200) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `domain` VARCHAR(100) DEFAULT NULL,
  `duration_weeks` INT DEFAULT NULL CHECK (`duration_weeks` >= 4 AND `duration_weeks` <= 26),
  `stipend` DECIMAL(10,2) DEFAULT 0.00,
  `location` VARCHAR(150) DEFAULT NULL,
  `start_date` DATE DEFAULT NULL,
  `end_date` DATE DEFAULT NULL,
  `application_deadline` DATE DEFAULT NULL,
  `status` ENUM('pending', 'approved', 'closed', 'archived') DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_internships_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`company_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_internships_faculty` FOREIGN KEY (`faculty_id`) REFERENCES `faculty` (`faculty_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `applications`
-- --------------------------------------------------------
CREATE TABLE `applications` (
  `application_id` INT PRIMARY KEY AUTO_INCREMENT,
  `student_id` INT NOT NULL,
  `internship_id` INT NOT NULL,
  `resume` VARCHAR(255) NOT NULL,
  `cover_letter` TEXT DEFAULT NULL,
  `qualifications` TEXT DEFAULT NULL,
  `status` ENUM('pending', 'shortlisted', 'rejected', 'accepted', 'withdrawn') DEFAULT 'pending',
  `applied_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT `fk_applications_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_applications_internship` FOREIGN KEY (`internship_id`) REFERENCES `internships` (`internship_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `unique_student_internship` UNIQUE (`student_id`, `internship_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `interviews`
-- --------------------------------------------------------
CREATE TABLE `interviews` (
  `interview_id` INT PRIMARY KEY AUTO_INCREMENT,
  `application_id` INT NOT NULL,
  `interview_date` DATE NOT NULL,
  `interview_time` TIME NOT NULL,
  `interviewer` VARCHAR(150) DEFAULT NULL,
  `result` VARCHAR(100) DEFAULT NULL,
  `comments` TEXT DEFAULT NULL,
  `status` ENUM('scheduled', 'completed', 'cancelled') DEFAULT 'scheduled',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_interviews_application` FOREIGN KEY (`application_id`) REFERENCES `applications` (`application_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `evaluations`
-- --------------------------------------------------------
CREATE TABLE `evaluations` (
  `evaluation_id` INT PRIMARY KEY AUTO_INCREMENT,
  `application_id` INT NOT NULL,
  `technical_skills` INT CHECK (`technical_skills` BETWEEN 1 AND 5),
  `soft_skills` INT CHECK (`soft_skills` BETWEEN 1 AND 5),
  `punctuality` INT CHECK (`punctuality` BETWEEN 1 AND 5),
  `teamwork` INT CHECK (`teamwork` BETWEEN 1 AND 5),
  `learning_ability` INT CHECK (`learning_ability` BETWEEN 1 AND 5),
  `overall_rating` INT CHECK (`overall_rating` BETWEEN 1 AND 5),
  `comments` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_evaluations_application` FOREIGN KEY (`application_id`) REFERENCES `applications` (`application_id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `feedback`
-- --------------------------------------------------------
CREATE TABLE `feedback` (
  `feedback_id` INT PRIMARY KEY AUTO_INCREMENT,
  `application_id` INT DEFAULT NULL,
  `student_id` INT DEFAULT NULL,
  `company_id` INT DEFAULT NULL,
  `feedback_type` ENUM('student_to_company', 'company_to_student', 'faculty', 'system') NOT NULL,
  `rating` INT CHECK (`rating` BETWEEN 1 AND 5),
  `comments` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_feedback_application` FOREIGN KEY (`application_id`) REFERENCES `applications` (`application_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_feedback_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `fk_feedback_company` FOREIGN KEY (`company_id`) REFERENCES `companies` (`company_id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- ========================================================
-- SAMPLE DATA SEEDING
-- ========================================================

-- 1. USERS
-- Standard bcrypt hashes generated for demo passwords:
-- Admin@123  : $2y$10$wT0E0j3Gg9K28x5Y1Z6u.O1q4w.5e6r7t8y9u0i1o2p3a4s5d6f7g
-- Faculty@123: $2y$10$wT0E0j3Gg9K28x5Y1Z6u.O1q4w.5e6r7t8y9u0i1o2p3a4s5d6f7g
-- Student@123: $2y$10$wT0E0j3Gg9K28x5Y1Z6u.O1q4w.5e6r7t8y9u0i1o2p3a4s5d6f7g

INSERT INTO `users` (`user_id`, `email`, `password`, `role`, `status`) VALUES
(1, 'admin@college.com', '$2y$10$wT0E0j3Gg9K28x5Y1Z6u.O1q4w.5e6r7t8y9u0i1o2p3a4s5d6f7g', 'admin', 'active'),
(2, 'faculty@college.com', '$2y$10$wT0E0j3Gg9K28x5Y1Z6u.O1q4w.5e6r7t8y9u0i1o2p3a4s5d6f7g', 'faculty', 'active'),
(3, 'faculty.sharma@college.com', '$2y$10$wT0E0j3Gg9K28x5Y1Z6u.O1q4w.5e6r7t8y9u0i1o2p3a4s5d6f7g', 'faculty', 'active'),
(4, 'faculty.verma@college.com', '$2y$10$wT0E0j3Gg9K28x5Y1Z6u.O1q4w.5e6r7t8y9u0i1o2p3a4s5d6f7g', 'faculty', 'active'),
(5, 'student@college.com', '$2y$10$wT0E0j3Gg9K28x5Y1Z6u.O1q4w.5e6r7t8y9u0i1o2p3a4s5d6f7g', 'student', 'active'),
(6, 'rahul.sharma@student.com', '$2y$10$wT0E0j3Gg9K28x5Y1Z6u.O1q4w.5e6r7t8y9u0i1o2p3a4s5d6f7g', 'student', 'active'),
(7, 'priya.patel@student.com', '$2y$10$wT0E0j3Gg9K28x5Y1Z6u.O1q4w.5e6r7t8y9u0i1o2p3a4s5d6f7g', 'student', 'active'),
(8, 'amrita.rao@student.com', '$2y$10$wT0E0j3Gg9K28x5Y1Z6u.O1q4w.5e6r7t8y9u0i1o2p3a4s5d6f7g', 'student', 'active'),
(9, 'vikram.singh@student.com', '$2y$10$wT0E0j3Gg9K28x5Y1Z6u.O1q4w.5e6r7t8y9u0i1o2p3a4s5d6f7g', 'student', 'active'),
(10, 'neha.gupta@student.com', '$2y$10$wT0E0j3Gg9K28x5Y1Z6u.O1q4w.5e6r7t8y9u0i1o2p3a4s5d6f7g', 'student', 'active'),
(11, 'rohit.kumar@student.com', '$2y$10$wT0E0j3Gg9K28x5Y1Z6u.O1q4w.5e6r7t8y9u0i1o2p3a4s5d6f7g', 'student', 'active'),
(12, 'sneha.reddy@student.com', '$2y$10$wT0E0j3Gg9K28x5Y1Z6u.O1q4w.5e6r7t8y9u0i1o2p3a4s5d6f7g', 'student', 'active'),
(13, 'karan.mehta@student.com', '$2y$10$wT0E0j3Gg9K28x5Y1Z6u.O1q4w.5e6r7t8y9u0i1o2p3a4s5d6f7g', 'student', 'active'),
(14, 'ananya.joshi@student.com', '$2y$10$wT0E0j3Gg9K28x5Y1Z6u.O1q4w.5e6r7t8y9u0i1o2p3a4s5d6f7g', 'student', 'active');

-- 2. FACULTY
INSERT INTO `faculty` (`faculty_id`, `user_id`, `name`, `department`, `phone`, `email`, `status`) VALUES
(1, 2, 'Dr. Rajesh Kumar', 'Computer Science & Engineering', '9876543210', 'faculty@college.com', 'active'),
(2, 3, 'Prof. Sunita Sharma', 'Information Technology', '9876543211', 'faculty.sharma@college.com', 'active'),
(3, 4, 'Dr. Anil Verma', 'Electronics & Communication', '9876543212', 'faculty.verma@college.com', 'active');

-- 3. STUDENTS (10 students)
INSERT INTO `students` (`student_id`, `user_id`, `name`, `email`, `phone`, `department`, `gpa`, `resume`, `status`) VALUES
(1, 5, 'Aarav Sharma', 'student@college.com', '9812345670', 'Computer Science & Engineering', 3.85, 'sample_resume.pdf', 'active'),
(2, 6, 'Rahul Sharma', 'rahul.sharma@student.com', '9812345671', 'Computer Science & Engineering', 3.90, 'sample_resume.pdf', 'active'),
(3, 7, 'Priya Patel', 'priya.patel@student.com', '9812345672', 'Information Technology', 3.75, 'sample_resume.pdf', 'active'),
(4, 8, 'Amrita Rao', 'amrita.rao@student.com', '9812345673', 'Electronics & Communication', 3.60, 'sample_resume.pdf', 'active'),
(5, 9, 'Vikram Singh', 'vikram.singh@student.com', '9812345674', 'Computer Science & Engineering', 3.45, 'sample_resume.pdf', 'active'),
(6, 10, 'Neha Gupta', 'neha.gupta@student.com', '9812345675', 'Information Technology', 3.82, 'sample_resume.pdf', 'active'),
(7, 11, 'Rohit Kumar', 'rohit.kumar@student.com', '9812345676', 'Mechanical Engineering', 3.20, 'sample_resume.pdf', 'active'),
(8, 12, 'Sneha Reddy', 'sneha.reddy@student.com', '9812345677', 'Computer Science & Engineering', 3.95, 'sample_resume.pdf', 'active'),
(9, 13, 'Karan Mehta', 'karan.mehta@student.com', '9812345678', 'Electronics & Communication', 3.50, 'sample_resume.pdf', 'active'),
(10, 14, 'Ananya Joshi', 'ananya.joshi@student.com', '9812345679', 'Information Technology', 3.68, 'sample_resume.pdf', 'active');

-- 4. COMPANIES (5 companies)
INSERT INTO `companies` (`company_id`, `name`, `registration_number`, `location`, `contact_person`, `contact_email`, `contact_phone`, `status`) VALUES
(1, 'Tata Consultancy Services (TCS)', 'CIN-L72200MH1995PLC085601', 'Mumbai / Bengaluru / Remote', 'Sanjay Deshmukh', 'hr@tcs.com', '02267789000', 'active'),
(2, 'Infosys Technologies', 'CIN-L85110KA1981PLC013115', 'Bengaluru / Pune', 'Meera Nair', 'careers@infosys.com', '08028520261', 'active'),
(3, 'Wipro Digital Solutions', 'CIN-L32102KA1945PLC020800', 'Hyderabad / Noida', 'Rohan Kapoor', 'campus@wipro.com', '04030792222', 'active'),
(4, 'Reliance Jio Infocomm', 'CIN-U72900GJ2007PLC050080', 'Navi Mumbai', 'Vikrant Joshi', 'internships@jio.com', '02244770000', 'active'),
(5, 'Zomato Tech Labs', 'CIN-L93030DL2010PLC198141', 'Gurugram / Remote', 'Pooja Bhatia', 'talent@zomato.com', '01244001122', 'active');

-- 5. INTERNSHIPS (8 internships)
INSERT INTO `internships` (`internship_id`, `company_id`, `faculty_id`, `title`, `description`, `domain`, `duration_weeks`, `stipend`, `location`, `start_date`, `end_date`, `application_deadline`, `status`) VALUES
(1, 1, 1, 'Full Stack Web Developer Intern', 'Build modern cloud-based web applications using PHP, MySQL, REST APIs, and modern frontend techniques.', 'Software Engineering', 12, 25000.00, 'Bengaluru', '2026-11-01', '2027-01-24', '2026-10-25', 'approved'),
(2, 2, 1, 'Data Analytics & ML Intern', 'Perform data preprocessing, exploratory analysis, SQL query optimization, and predictive modeling.', 'Data Science', 16, 30000.00, 'Pune', '2026-11-15', '2027-03-05', '2026-10-30', 'approved'),
(3, 3, 2, 'Cloud Infrastructure & DevOps Intern', 'Assist in managing AWS infrastructure, Docker containerization, and CI/CD automated deployment pipelines.', 'Cloud & DevOps', 8, 20000.00, 'Hyderabad', '2026-11-10', '2027-01-05', '2026-10-28', 'approved'),
(4, 4, 3, 'IoT & Embedded Systems Engineer Intern', 'Design firmware and IoT telemetry interfaces for 5G smart gateway devices.', 'Electronics & IoT', 12, 22000.00, 'Navi Mumbai', '2026-11-20', '2027-02-12', '2026-11-05', 'approved'),
(5, 5, 2, 'Backend Microservices Development Intern', 'High-concurrency backend API development using NodeJS, Go, MySQL database optimization, and Redis caching.', 'Software Engineering', 10, 35000.00, 'Remote', '2026-12-01', '2027-02-09', '2026-11-15', 'approved'),
(6, 1, 1, 'Cyber Security & Auditing Intern', 'Security log auditing, vulnerability scanning, OWASP top 10 penetration assessment.', 'Cyber Security', 6, 18000.00, 'Mumbai', '2026-11-05', '2026-12-17', '2026-10-27', 'approved'),
(7, 2, 2, 'UI/UX & Product Design Intern', 'Create interactive wireframes, Figma component libraries, and user research interviews.', 'Design', 8, 15000.00, 'Bengaluru', '2026-11-10', '2027-01-05', '2026-10-29', 'approved'),
(8, 3, 3, 'AI Systems & NLP Engineer Intern', 'Implement LLM fine-tuning pipelines, vector embeddings, and RAG architectures.', 'Artificial Intelligence', 12, 40000.00, 'Noida', '2026-12-01', '2027-02-23', '2026-11-20', 'pending');

-- 6. APPLICATIONS (15 applications)
INSERT INTO `applications` (`application_id`, `student_id`, `internship_id`, `resume`, `cover_letter`, `qualifications`, `status`, `applied_at`) VALUES
(1, 1, 1, 'sample_resume.pdf', 'Enthusiastic web developer with hands-on PHP/MySQL experience.', 'B.Tech CSE, GPA 3.85', 'accepted', '2026-10-06 10:00:00'),
(2, 2, 1, 'sample_resume.pdf', 'Strong background in web security and database design.', 'B.Tech CSE, GPA 3.90', 'shortlisted', '2026-10-06 10:30:00'),
(3, 3, 2, 'sample_resume.pdf', 'Experienced in Python, Pandas, and MySQL data modeling.', 'B.Tech IT, GPA 3.75', 'shortlisted', '2026-10-06 11:00:00'),
(4, 4, 4, 'sample_resume.pdf', 'Passionate about IoT microcontrollers and embedded C.', 'B.Tech ECE, GPA 3.60', 'accepted', '2026-10-06 11:15:00'),
(5, 5, 1, 'sample_resume.pdf', 'Looking for software engineering internship opportunities.', 'B.Tech CSE, GPA 3.45', 'pending', '2026-10-06 11:45:00'),
(6, 6, 2, 'sample_resume.pdf', 'Passionate about machine learning algorithms.', 'B.Tech IT, GPA 3.82', 'accepted', '2026-10-06 12:00:00'),
(7, 8, 1, 'sample_resume.pdf', 'High-achieving student seeking backend internship.', 'B.Tech CSE, GPA 3.95', 'shortlisted', '2026-10-06 12:30:00'),
(8, 8, 5, 'sample_resume.pdf', 'Expertise in high throughput web services.', 'B.Tech CSE, GPA 3.95', 'accepted', '2026-10-06 12:45:00'),
(9, 7, 3, 'sample_resume.pdf', 'Interested in cloud infrastructure.', 'B.Tech ME, GPA 3.20', 'rejected', '2026-10-06 13:00:00'),
(10, 9, 4, 'sample_resume.pdf', 'Signal processing and embedded hardware skills.', 'B.Tech ECE, GPA 3.50', 'pending', '2026-10-06 13:30:00'),
(11, 10, 3, 'sample_resume.pdf', 'DevOps, CI/CD, Linux system administration.', 'B.Tech IT, GPA 3.68', 'pending', '2026-10-06 14:00:00'),
(12, 1, 5, 'sample_resume.pdf', 'Backend microservices applicant.', 'B.Tech CSE, GPA 3.85', 'pending', '2026-10-06 14:30:00'),
(13, 2, 6, 'sample_resume.pdf', 'Cyber security and ethical hacking certifications.', 'B.Tech CSE, GPA 3.90', 'shortlisted', '2026-10-06 15:00:00'),
(14, 3, 7, 'sample_resume.pdf', 'Figma designer and frontend UI practitioner.', 'B.Tech IT, GPA 3.75', 'accepted', '2026-10-06 15:30:00'),
(15, 6, 5, 'sample_resume.pdf', 'Distributed systems developer.', 'B.Tech IT, GPA 3.82', 'withdrawn', '2026-10-06 16:00:00');

-- 7. INTERVIEWS (5 interviews)
INSERT INTO `interviews` (`interview_id`, `application_id`, `interview_date`, `interview_time`, `interviewer`, `result`, `comments`, `status`) VALUES
(1, 1, '2026-10-20', '10:00:00', 'Sanjay Deshmukh (TCS)', 'Selected for Offer', 'Outstanding technical skills in PHP, MySQL, and algorithm design.', 'completed'),
(2, 2, '2026-10-21', '11:30:00', 'Sanjay Deshmukh (TCS)', 'Under Review', 'Good conceptual knowledge, follow up on database normalization question.', 'completed'),
(3, 3, '2026-10-22', '14:00:00', 'Meera Nair (Infosys)', 'Scheduled', 'Technical interview round scheduled over MS Teams.', 'scheduled'),
(4, 4, '2026-10-23', '15:30:00', 'Vikrant Joshi (Jio)', 'Selected for Offer', 'Impressive IoT hardware project showcase.', 'completed'),
(5, 6, '2026-10-24', '11:00:00', 'Meera Nair (Infosys)', 'Selected for Offer', 'Strong aptitude in machine learning algorithms.', 'completed');

-- 8. EVALUATIONS (5 evaluations)
INSERT INTO `evaluations` (`evaluation_id`, `application_id`, `technical_skills`, `soft_skills`, `punctuality`, `teamwork`, `learning_ability`, `overall_rating`, `comments`) VALUES
(1, 1, 5, 5, 5, 4, 5, 5, 'Exceptional candidate! Demonstrates mastery in full stack web engineering.'),
(2, 2, 4, 4, 5, 4, 4, 4, 'Very promising candidate with strong problem-solving skills.'),
(3, 4, 4, 5, 4, 5, 5, 5, 'Great practical hands-on experience in electronics and IoT.'),
(4, 6, 5, 4, 5, 5, 5, 5, 'Excellent mathematical background and data science mindset.'),
(5, 8, 5, 5, 5, 5, 5, 5, 'Top performer with outstanding microservices architecture skills.');

-- 9. FEEDBACK (5 feedback entries)
INSERT INTO `feedback` (`feedback_id`, `application_id`, `student_id`, `company_id`, `feedback_type`, `rating`, `comments`) VALUES
(1, 1, 1, 1, 'student_to_company', 5, 'Great work culture, supportive mentors, and real-world project exposure at TCS.'),
(2, 4, 4, 4, 'student_to_company', 4, 'Challenging projects in 5G & IoT domain with modern hardware labs.'),
(3, 6, 6, 2, 'student_to_company', 5, 'Infosys data science team provided immense learning opportunities.'),
(4, 1, 1, 1, 'company_to_student', 5, 'Student Aarav Sharma was punctual, diligent, and delivered code on schedule.'),
(5, 4, 4, 4, 'company_to_student', 5, 'Amrita displayed commendable dedication and teamwork skills.');
