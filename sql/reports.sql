-- COLLEGE INTERNSHIP MANAGEMENT SYSTEM
-- Advanced SQL Analytical & Report Queries Script
-- Database: internship_management

USE `internship_management`;

-- --------------------------------------------------------
-- 1. ADMIN REPORT: Placement Summary
-- Computes total active students, total applications, accepted offers, placement rate %, and average stipend.
-- --------------------------------------------------------
SELECT 
    COUNT(DISTINCT s.student_id) AS total_students,
    COUNT(a.application_id) AS total_applications,
    SUM(CASE WHEN a.status = 'accepted' THEN 1 ELSE 0 END) AS total_accepted,
    ROUND((SUM(CASE WHEN a.status = 'accepted' THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(DISTINCT s.student_id), 0)), 2) AS placement_rate_percentage,
    ROUND(AVG(CASE WHEN a.status = 'accepted' THEN i.stipend ELSE NULL END), 2) AS avg_accepted_stipend
FROM students s
LEFT JOIN applications a ON s.student_id = a.student_id
LEFT JOIN internships i ON a.internship_id = i.internship_id
WHERE s.status = 'active';

-- --------------------------------------------------------
-- 2. ADMIN REPORT: Application Analytics Breakdown
-- Counts applications grouped by status (pending, shortlisted, accepted, rejected, withdrawn).
-- --------------------------------------------------------
SELECT 
    a.status AS application_status,
    COUNT(a.application_id) AS total_count,
    ROUND(COUNT(a.application_id) * 100.0 / (SELECT COUNT(*) FROM applications), 2) AS percentage
FROM applications a
GROUP BY a.status
ORDER BY total_count DESC;

-- --------------------------------------------------------
-- 3. ADMIN REPORT: Company Performance Statistics
-- Shows total internships posted, total applications received, and average feedback rating per company.
-- --------------------------------------------------------
SELECT 
    c.company_id,
    c.name AS company_name,
    c.location,
    COUNT(DISTINCT i.internship_id) AS total_internships,
    COUNT(DISTINCT a.application_id) AS total_applications,
    SUM(CASE WHEN a.status = 'accepted' THEN 1 ELSE 0 END) AS total_hires,
    ROUND(AVG(f.rating), 2) AS avg_company_rating
FROM companies c
LEFT JOIN internships i ON c.company_id = i.company_id
LEFT JOIN applications a ON i.internship_id = a.internship_id
LEFT JOIN feedback f ON c.company_id = f.company_id AND f.feedback_type = 'student_to_company'
WHERE c.status = 'active'
GROUP BY c.company_id, c.name, c.location
ORDER BY total_hires DESC, total_applications DESC;

-- --------------------------------------------------------
-- 4. ADMIN & FACULTY REPORT: Internship Demand & Acceptance Statistics
-- Breakdown of applications and accepted candidates per internship opportunity.
-- --------------------------------------------------------
SELECT 
    i.internship_id,
    i.title AS internship_title,
    c.name AS company_name,
    i.domain,
    i.stipend,
    i.status AS internship_status,
    COUNT(a.application_id) AS application_count,
    SUM(CASE WHEN a.status = 'shortlisted' THEN 1 ELSE 0 END) AS shortlisted_count,
    SUM(CASE WHEN a.status = 'accepted' THEN 1 ELSE 0 END) AS accepted_count
FROM internships i
INNER JOIN companies c ON i.company_id = c.company_id
LEFT JOIN applications a ON i.internship_id = a.internship_id
GROUP BY i.internship_id, i.title, c.name, i.domain, i.stipend, i.status
ORDER BY application_count DESC;

-- --------------------------------------------------------
-- 5. ADMIN & FACULTY REPORT: Student Performance & Evaluation Summary
-- Summarizes student applications, accepted offers, and average evaluation scores across technical, soft skills, punctuality, teamwork, and learning.
-- --------------------------------------------------------
SELECT 
    s.student_id,
    s.name AS student_name,
    s.department,
    s.gpa,
    COUNT(DISTINCT a.application_id) AS applications_submitted,
    SUM(CASE WHEN a.status = 'accepted' THEN 1 ELSE 0 END) AS offers_received,
    ROUND(AVG(e.technical_skills), 2) AS avg_tech_skills,
    ROUND(AVG(e.soft_skills), 2) AS avg_soft_skills,
    ROUND(AVG(e.overall_rating), 2) AS avg_overall_eval
FROM students s
LEFT JOIN applications a ON s.student_id = a.student_id
LEFT JOIN evaluations e ON a.application_id = e.application_id
WHERE s.status = 'active'
GROUP BY s.student_id, s.name, s.department, s.gpa
ORDER BY avg_overall_eval DESC, s.gpa DESC;
