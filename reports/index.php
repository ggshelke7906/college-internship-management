<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Real-Time SQL Analytics & Placement Reports
 */
$page_title = "Analytics & Reports";
require_once __DIR__ . '/../header.php';

$role = $_SESSION['role'];

// 1. Placement Summary Overview (SQL Aggregates)
$placement_summary = $pdo->query("
    SELECT 
        COUNT(DISTINCT s.student_id) AS total_students,
        COUNT(a.application_id) AS total_applications,
        SUM(CASE WHEN a.status = 'accepted' THEN 1 ELSE 0 END) AS total_accepted,
        ROUND((SUM(CASE WHEN a.status = 'accepted' THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(DISTINCT s.student_id), 0)), 2) AS placement_rate,
        ROUND(AVG(CASE WHEN a.status = 'accepted' THEN i.stipend ELSE NULL END), 2) AS avg_stipend
    FROM students s
    LEFT JOIN applications a ON s.student_id = a.student_id
    LEFT JOIN internships i ON a.internship_id = i.internship_id
    WHERE s.status = 'active'
")->fetch();

// 2. Application Status Analytics
$status_analytics = $pdo->query("
    SELECT 
        status, 
        COUNT(*) AS total_count,
        ROUND(COUNT(*) * 100.0 / (SELECT COUNT(*) FROM applications), 2) AS percentage
    FROM applications
    GROUP BY status
    ORDER BY total_count DESC
")->fetchAll();

// 3. Company Statistics
$company_stats = $pdo->query("
    SELECT 
        c.company_id,
        c.name AS company_name,
        c.location,
        COUNT(DISTINCT i.internship_id) AS total_internships,
        COUNT(DISTINCT a.application_id) AS total_applications,
        SUM(CASE WHEN a.status = 'accepted' THEN 1 ELSE 0 END) AS total_hires,
        ROUND(AVG(f.rating), 2) AS avg_rating
    FROM companies c
    LEFT JOIN internships i ON c.company_id = i.company_id
    LEFT JOIN applications a ON i.internship_id = a.internship_id
    LEFT JOIN feedback f ON c.company_id = f.company_id AND f.feedback_type = 'student_to_company'
    WHERE c.status = 'active'
    GROUP BY c.company_id, c.name, c.location
    ORDER BY total_hires DESC, total_applications DESC
")->fetchAll();

// 4. Internship Performance & Demand
$internship_stats = $pdo->query("
    SELECT 
        i.internship_id,
        i.title AS internship_title,
        c.name AS company_name,
        i.domain,
        i.stipend,
        COUNT(a.application_id) AS total_applications,
        SUM(CASE WHEN a.status = 'shortlisted' THEN 1 ELSE 0 END) AS shortlisted_count,
        SUM(CASE WHEN a.status = 'accepted' THEN 1 ELSE 0 END) AS accepted_count
    FROM internships i
    INNER JOIN companies c ON i.company_id = c.company_id
    LEFT JOIN applications a ON i.internship_id = a.internship_id
    GROUP BY i.internship_id, i.title, c.name, i.domain, i.stipend
    ORDER BY total_applications DESC
")->fetchAll();

// 5. Student Performance Summary (Admin/Faculty)
$student_stats = $pdo->query("
    SELECT 
        s.student_id,
        s.name AS student_name,
        s.department,
        s.gpa,
        COUNT(DISTINCT a.application_id) AS apps_submitted,
        SUM(CASE WHEN a.status = 'accepted' THEN 1 ELSE 0 END) AS offers_received,
        ROUND(AVG(e.technical_skills), 2) AS avg_tech,
        ROUND(AVG(e.soft_skills), 2) AS avg_soft,
        ROUND(AVG(e.overall_rating), 2) AS avg_eval
    FROM students s
    LEFT JOIN applications a ON s.student_id = a.student_id
    LEFT JOIN evaluations e ON a.application_id = e.application_id
    WHERE s.status = 'active'
    GROUP BY s.student_id, s.name, s.department, s.gpa
    ORDER BY avg_eval DESC, s.gpa DESC
")->fetchAll();
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Placement Analytics & SQL Reports</h1>
        <p class="page-subtitle">Real-time analytical insights computed via MySQL aggregate functions</p>
    </div>
    <button onclick="window.print();" class="btn btn-secondary"><i class="fas fa-print"></i> Print / Save PDF</button>
</div>

<!-- PLACEMENT SUMMARY OVERVIEW CARD -->
<div class="card" style="background: linear-gradient(135deg, #1e293b, #0f172a); color: var(--white);">
    <h3 style="color: var(--white); font-size: 18px; margin-bottom: 20px;"><i class="fas fa-chart-line"></i> Institutional Placement Summary</h3>
    
    <div class="stats-grid">
        <div class="stat-card" style="background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.15);">
            <div class="stat-content">
                <span class="stat-value" style="color: var(--white);"><?php echo $placement_summary['total_students']; ?></span>
                <span class="stat-label" style="color: var(--gray-300);">Active Students</span>
            </div>
            <div class="stat-icon icon-blue"><i class="fas fa-user-graduate"></i></div>
        </div>

        <div class="stat-card" style="background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.15);">
            <div class="stat-content">
                <span class="stat-value" style="color: var(--white);"><?php echo $placement_summary['total_applications']; ?></span>
                <span class="stat-label" style="color: var(--gray-300);">Applications Received</span>
            </div>
            <div class="stat-icon icon-purple"><i class="fas fa-paper-plane"></i></div>
        </div>

        <div class="stat-card" style="background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.15);">
            <div class="stat-content">
                <span class="stat-value" style="color: #4ade80;"><?php echo $placement_summary['total_accepted']; ?></span>
                <span class="stat-label" style="color: var(--gray-300);">Placed Candidates</span>
            </div>
            <div class="stat-icon icon-green"><i class="fas fa-check-circle"></i></div>
        </div>

        <div class="stat-card" style="background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.15);">
            <div class="stat-content">
                <span class="stat-value" style="color: #60a5fa;"><?php echo number_format($placement_summary['placement_rate'], 1); ?>%</span>
                <span class="stat-label" style="color: var(--gray-300);">Placement Success Rate</span>
            </div>
            <div class="stat-icon icon-cyan"><i class="fas fa-percentage"></i></div>
        </div>

        <div class="stat-card" style="background: rgba(255,255,255,0.08); border-color: rgba(255,255,255,0.15);">
            <div class="stat-content">
                <span class="stat-value" style="color: #facc15;">₹<?php echo number_format($placement_summary['avg_stipend'] ?? 0, 0); ?></span>
                <span class="stat-label" style="color: var(--gray-300);">Average Monthly Stipend</span>
            </div>
            <div class="stat-icon icon-amber"><i class="fas fa-rupee-sign"></i></div>
        </div>
    </div>
</div>

<!-- 1. APPLICATION STATUS ANALYTICS TABLE -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-chart-pie"></i> Report 1: Application Funnel & Status Analytics</h3>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Application Status</th>
                    <th>Count</th>
                    <th>Percentage Share</th>
                    <th>Visual Progress</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($status_analytics as $sa): ?>
                    <tr>
                        <td><span class="badge badge-<?php echo $sa['status']; ?>"><?php echo ucfirst($sa['status']); ?></span></td>
                        <td><strong><?php echo $sa['total_count']; ?></strong></td>
                        <td><?php echo number_format($sa['percentage'], 2); ?>%</td>
                        <td style="width: 40%;">
                            <div style="background: var(--gray-200); height: 10px; border-radius: 5px; overflow: hidden;">
                                <div style="background: var(--primary); height: 100%; width: <?php echo $sa['percentage']; ?>%;"></div>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- 2. COMPANY RECRUITMENT STATISTICS -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-building"></i> Report 2: Corporate Recruiter Statistics</h3>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Company Name</th>
                    <th>Location</th>
                    <th>Postings</th>
                    <th>Applications Received</th>
                    <th>Students Hired</th>
                    <th>Avg Feedback Rating</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($company_stats as $cs): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($cs['company_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($cs['location']); ?></td>
                        <td><?php echo $cs['total_internships']; ?></td>
                        <td><?php echo $cs['total_applications']; ?></td>
                        <td><strong style="color: var(--success);"><?php echo $cs['total_hires']; ?> Hires</strong></td>
                        <td>
                            <?php if ($cs['avg_rating']): ?>
                                <strong style="color: #d97706;"><?php echo number_format($cs['avg_rating'], 1); ?> <i class="fas fa-star"></i></strong>
                            <?php else: ?>
                                <span style="color: var(--gray-400);">No reviews</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- 3. INTERNSHIP OPPORTUNITY DEMAND -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-briefcase"></i> Report 3: Internship Demand & Candidate Selections</h3>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Internship Title</th>
                    <th>Company</th>
                    <th>Domain</th>
                    <th>Stipend</th>
                    <th>Applications</th>
                    <th>Shortlisted</th>
                    <th>Accepted Offers</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($internship_stats as $is): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($is['internship_title']); ?></strong></td>
                        <td><?php echo htmlspecialchars($is['company_name']); ?></td>
                        <td><span class="badge badge-shortlisted"><?php echo htmlspecialchars($is['domain']); ?></span></td>
                        <td>₹<?php echo number_format($is['stipend'], 2); ?></td>
                        <td><?php echo $is['total_applications']; ?></td>
                        <td><?php echo $is['shortlisted_count']; ?></td>
                        <td><strong style="color: var(--success);"><?php echo $is['accepted_count']; ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- 4. STUDENT ACADEMIC & EVALUATION PERFORMANCE -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-user-graduate"></i> Report 4: Student Academic & Technical Evaluation Rankings</h3>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Department</th>
                    <th>GPA</th>
                    <th>Apps Submitted</th>
                    <th>Offers Hired</th>
                    <th>Avg Tech Score</th>
                    <th>Avg Soft Skills</th>
                    <th>Overall Score</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($student_stats as $ss): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($ss['student_name']); ?></strong></td>
                        <td><?php echo htmlspecialchars($ss['department']); ?></td>
                        <td><strong><?php echo number_format($ss['gpa'], 2); ?></strong></td>
                        <td><?php echo $ss['apps_submitted']; ?></td>
                        <td><span class="badge badge-accepted"><?php echo $ss['offers_received']; ?> Offers</span></td>
                        <td><?php echo $ss['avg_tech'] ? number_format($ss['avg_tech'], 1) . ' / 5' : '-'; ?></td>
                        <td><?php echo $ss['avg_soft'] ? number_format($ss['avg_soft'], 1) . ' / 5' : '-'; ?></td>
                        <td>
                            <?php if ($ss['avg_eval']): ?>
                                <strong style="color: #d97706;"><?php echo number_format($ss['avg_eval'], 1); ?> <i class="fas fa-star"></i></strong>
                            <?php else: ?>
                                <span style="color: var(--gray-400);">-</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
