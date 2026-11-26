<?php
/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Companies List & Directory
 */
$page_title = "Partner Companies";
require_once __DIR__ . '/../header.php';

$search = sanitize($_GET['search'] ?? '');

$sql = "
    SELECT c.company_id, c.name, c.registration_number, c.location, c.contact_person, c.contact_email, c.contact_phone, c.status, c.created_at,
           COUNT(DISTINCT i.internship_id) AS total_internships
    FROM companies c
    LEFT JOIN internships i ON c.company_id = i.company_id
    WHERE 1=1
";
$params = [];

if (!empty($search)) {
    $sql .= " AND (c.name LIKE ? OR c.registration_number LIKE ? OR c.location LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}

$sql .= " GROUP BY c.company_id, c.name, c.registration_number, c.location, c.contact_person, c.contact_email, c.contact_phone, c.status, c.created_at";
$sql .= " ORDER BY c.company_id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$companies = $stmt->fetchAll();
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Partner Companies & Recruiters</h1>
        <p class="page-subtitle">Corporate placement partners and internship host organizations</p>
    </div>
    <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'faculty'): ?>
    <div>
        <a href="add.php" class="btn btn-primary"><i class="fas fa-building-circle-check"></i> Add New Company</a>
    </div>
    <?php endif; ?>
</div>

<div class="card" style="padding: 18px; margin-bottom: 20px;">
    <form method="GET" action="index.php" style="display: flex; gap: 15px;">
        <div style="flex: 1;">
            <input type="text" name="search" class="form-control" placeholder="Search by company name, registration number or location..." value="<?php echo htmlspecialchars($search); ?>">
        </div>
        <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Search</button>
        <a href="index.php" class="btn btn-secondary"><i class="fas fa-undo"></i> Reset</a>
    </form>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Company Name</th>
                    <th>Registration No.</th>
                    <th>Location</th>
                    <th>Contact Person</th>
                    <th>Contact Email</th>
                    <th>Internships</th>
                    <th>Status</th>
                    <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'faculty'): ?><th>Actions</th><?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($companies)): ?>
                    <tr><td colspan="8" style="text-align: center; color: var(--gray-500);">No company records found.</td></tr>
                <?php else: ?>
                    <?php foreach ($companies as $comp): ?>
                        <tr>
                            <td><strong><?php echo htmlspecialchars($comp['name']); ?></strong></td>
                            <td><code><?php echo htmlspecialchars($comp['registration_number']); ?></code></td>
                            <td><?php echo htmlspecialchars($comp['location'] ?? 'N/A'); ?></td>
                            <td><?php echo htmlspecialchars($comp['contact_person'] ?? 'HR Desk'); ?></td>
                            <td><a href="mailto:<?php echo htmlspecialchars($comp['contact_email']); ?>"><?php echo htmlspecialchars($comp['contact_email'] ?? 'N/A'); ?></a></td>
                            <td><span class="badge badge-shortlisted"><?php echo $comp['total_internships']; ?> Postings</span></td>
                            <td>
                                <span class="badge badge-<?php echo ($comp['status'] === 'active') ? 'active' : 'archived'; ?>">
                                    <?php echo ucfirst($comp['status']); ?>
                                </span>
                            </td>
                            <?php if ($_SESSION['role'] === 'admin' || $_SESSION['role'] === 'faculty'): ?>
                            <td>
                                <a href="edit.php?id=<?php echo $comp['company_id']; ?>" class="btn btn-secondary btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                <?php if ($_SESSION['role'] === 'admin'): ?>
                                    <?php if ($comp['status'] === 'active'): ?>
                                        <a href="delete.php?id=<?php echo $comp['company_id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Archive this company record?');" title="Archive"><i class="fas fa-box-archive"></i></a>
                                    <?php else: ?>
                                        <a href="delete.php?id=<?php echo $comp['company_id']; ?>&action=activate" class="btn btn-success btn-sm" title="Activate"><i class="fas fa-box-open"></i></a>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>
