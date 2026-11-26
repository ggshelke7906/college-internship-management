<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Internships List, Search & Multi-Filter
 */
$page_title = "Internship Opportunities";
require_once __DIR__ . '/../header.php';

$search = sanitize($_GET['search'] ?? '');
$company_filter = filter_var($_GET['company_id'] ?? 0, FILTER_VALIDATE_INT);
$domain_filter = sanitize($_GET['domain'] ?? '');
$location_filter = sanitize($_GET['location'] ?? '');
$min_stipend = filter_var($_GET['min_stipend'] ?? 0, FILTER_VALIDATE_FLOAT);

$sql = "
    SELECT i.*, c.name AS company_name, c.location AS company_location, f.name AS faculty_name,
           (SELECT COUNT(*) FROM applications a WHERE a.internship_id = i.internship_id) AS total_applicants
    FROM internships i
    INNER JOIN companies c ON i.company_id = c.company_id
    LEFT JOIN faculty f ON i.faculty_id = f.faculty_id
    WHERE 1=1
";
$params = [];

// Filter for Students: Show approved & unarchived internships
if ($_SESSION['role'] === 'student') {
    $sql .= " AND i.status IN ('approved', 'closed')";
}

if (!empty($search)) {
    $sql .= " AND (i.title LIKE ? OR i.description LIKE ? OR c.name LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

if ($company_filter > 0) {
    $sql .= " AND i.company_id = ?";
    $params[] = $company_filter;
}

if (!empty($domain_filter)) {
    $sql .= " AND i.domain = ?";
    $params[] = $domain_filter;
}

if (!empty($location_filter)) {
    $sql .= " AND i.location LIKE ?";
    $params[] = "%$location_filter%";
}

if ($min_stipend > 0) {
    $sql .= " AND i.stipend >= ?";
    $params[] = $min_stipend;
}

$sql .= " ORDER BY i.internship_id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$internships = $stmt->fetchAll();

// Dropdown options for filter forms
$companies_list = $pdo->query("SELECT company_id, name FROM companies WHERE status='active' ORDER BY name ASC")->fetchAll();
$domains_list = $pdo->query("SELECT DISTINCT domain FROM internships WHERE domain IS NOT NULL AND domain != '' ORDER BY domain ASC")->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Internship Opportunities</h1>
        <p class="page-subtitle">Search, filter and apply for curated college internship programs</p>
    </div>
    <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'faculty'): ?>
    <div>
        <a href="add.php" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Post New Internship</a>
    </div>
    <?php endif; ?>
</div>

<!-- SEARCH & MULTI-FILTER BAR -->
<div class="card" style="padding: 20px; margin-bottom: 25px;">
    <form method="GET" action="index.php">
        <div class="form-grid">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Search Keyword</label>
                <input type="text" name="search" class="form-control" placeholder="Title, company, skills..." value="<?php echo htmlspecialchars($search); ?>">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Company</label>
                <select name="company_id" class="form-control">
                    <option value="0">All Companies</option>
                    <?php foreach ($companies_list as $c): ?>
                        <option value="<?php echo $c['company_id']; ?>" <?php echo ($company_filter === (int)$c['company_id']) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($c['name']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Domain / Field</label>
                <select name="domain" class="form-control">
                    <option value="">All Domains</option>
                    <?php foreach ($domains_list as $d): ?>
                        <option value="<?php echo htmlspecialchars($d); ?>" <?php echo ($domain_filter === $d) ? 'selected' : ''; ?>>
                            <?php echo htmlspecialchars($d); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Location</label>
                <input type="text" name="location" class="form-control" placeholder="City or Remote..." value="<?php echo htmlspecialchars($location_filter); ?>">
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Min Stipend (₹/mo)</label>
                <input type="number" name="min_stipend" class="form-control" placeholder="e.g. 15000" value="<?php echo ($min_stipend > 0) ? $min_stipend : ''; ?>">
            </div>
        </div>

        <div style="margin-top: 15px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Apply Filters</button>
            <a href="index.php" class="btn btn-secondary"><i class="fas fa-undo"></i> Reset Filters</a>
        </div>
    </form>
</div>

<!-- INTERNSHIP LIST -->
<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Title & Company</th>
                    <th>Domain</th>
                    <th>Duration</th>
                    <th>Stipend</th>
                    <th>Location</th>
                    <th>Deadline</th>
                    <th>Status</th>
                    <th>Applicants</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($internships)): ?>
                    <tr><td colspan="9" style="text-align: center; color: var(--gray-500);">No internship opportunities match your filter criteria.</td></tr>
                <?php else: ?>
                    <?php foreach ($internships as $intern): ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($intern['title']); ?></strong>
                                <div style="font-size: 12px; color: var(--gray-500); margin-top: 2px;">
                                    <i class="fas fa-building"></i> <?php echo htmlspecialchars($intern['company_name']); ?>
                                </div>
                            </td>
                            <td><span class="badge badge-shortlisted"><?php echo htmlspecialchars($intern['domain']); ?></span></td>
                            <td><?php echo $intern['duration_weeks']; ?> Weeks</td>
                            <td><strong>₹<?php echo number_format($intern['stipend'], 2); ?></strong>/mo</td>
                            <td><?php echo htmlspecialchars($intern['location']); ?></td>
                            <td>
                                <?php 
                                $deadline = strtotime($intern['application_deadline']);
                                $is_expired = ($deadline < strtotime(date('Y-m-d')));
                                ?>
                                <span style="color: <?php echo $is_expired ? 'var(--danger)' : 'var(--gray-700)'; ?>;">
                                    <?php echo date('M d, Y', $deadline); ?>
                                    <?php if ($is_expired): ?><small>(Expired)</small><?php endif; ?>
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-<?php echo ($intern['status'] === 'approved') ? 'approved' : (($intern['status'] === 'pending') ? 'pending' : 'closed'); ?>">
                                    <?php echo ucfirst($intern['status']); ?>
                                </span>
                            </td>
                            <td><span class="badge badge-shortlisted"><?php echo $intern['total_applicants']; ?></span></td>
                            <td>
                                <?php if ($_SESSION['role'] === 'student'): ?>
                                    <?php if ($intern['status'] === 'approved' && !$is_expired): ?>
                                        <a href="<?php echo SITE_URL; ?>/applications/add.php?internship_id=<?php echo $intern['internship_id']; ?>" class="btn btn-primary btn-sm">
                                            <i class="fas fa-paper-plane"></i> Apply
                                        </a>
                                    <?php else: ?>
                                        <button class="btn btn-secondary btn-sm" disabled style="opacity: 0.6;">Closed</button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <a href="edit.php?id=<?php echo $intern['internship_id']; ?>" class="btn btn-secondary btn-sm" title="Edit"><i class="fas fa-edit"></i> Edit</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
