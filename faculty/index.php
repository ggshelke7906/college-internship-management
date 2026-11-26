```php
<?php
ob_start();

/**
 * COLLEGE INTERNSHIP MANAGEMENT SYSTEM
 * Faculty Directory & Management (Admin Only)
 */

$page_title = "Faculty Directory";

require_once __DIR__ . '/../header.php';
require_role('admin');

$stmt = $pdo->query("
    SELECT 
        f.faculty_id,
        f.name,
        f.department,
        f.phone,
        f.email,
        f.status,
        f.created_at,
        COUNT(DISTINCT i.internship_id) AS managed_internships
    FROM faculty f
    LEFT JOIN internships i 
        ON f.faculty_id = i.faculty_id
    GROUP BY 
        f.faculty_id,
        f.name,
        f.department,
        f.phone,
        f.email,
        f.status,
        f.created_at
    ORDER BY f.faculty_id DESC
");

$faculty_list = $stmt->fetchAll();
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Faculty Management</h1>
        <p class="page-subtitle">
            College faculty coordinators and internship mentors
        </p>
    </div>

    <div>
        <a href="add.php" class="btn btn-primary">
            <i class="fas fa-plus-circle"></i> Add Faculty Member
        </a>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Faculty Name</th>
                    <th>Department</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Managed Internships</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if (empty($faculty_list)): ?>

                    <tr>
                        <td colspan="8" style="text-align: center; color: var(--gray-500);">
                            No faculty records found.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($faculty_list as $f): ?>

                        <tr>

                            <td>
                                #<?php echo htmlspecialchars($f['faculty_id']); ?>
                            </td>

                            <td>
                                <strong>
                                    <?php echo htmlspecialchars($f['name']); ?>
                                </strong>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($f['department'] ?? 'General'); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($f['email']); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($f['phone'] ?? 'N/A'); ?>
                            </td>

                            <td>
                                <span class="badge badge-shortlisted">
                                    <?php echo htmlspecialchars($f['managed_internships']); ?>
                                    Internships
                                </span>
                            </td>

                            <td>
                                <span class="badge badge-<?php echo ($f['status'] === 'active') ? 'active' : 'archived'; ?>">
                                    <?php echo ucfirst(htmlspecialchars($f['status'])); ?>
                                </span>
                            </td>

                            <td>

                                <!-- EDIT -->
                                <a
                                    href="edit.php?id=<?php echo $f['faculty_id']; ?>"
                                    class="btn btn-secondary btn-sm"
                                >
                                    <i class="fas fa-edit"></i> Edit
                                </a>


                                <!-- ACTIVATE / DEACTIVATE -->
                                <?php if ($f['status'] === 'active'): ?>

                                    <a
                                        href="delete.php?id=<?php echo $f['faculty_id']; ?>"
                                        class="btn btn-danger btn-sm"
                                        onclick="return confirm('Deactivate this faculty member?');"
                                    >
                                        <i class="fas fa-user-slash"></i> Deactivate
                                    </a>

                                <?php else: ?>

                                    <a
                                        href="delete.php?id=<?php echo $f['faculty_id']; ?>&action=activate"
                                        class="btn btn-success btn-sm"
                                    >
                                        <i class="fas fa-user-check"></i> Activate
                                    </a>

                                <?php endif; ?>


                                <!-- PERMANENT DELETE -->
                                <a
                                    href="delete.php?id=<?php echo $f['faculty_id']; ?>&action=delete"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('WARNING: This will permanently delete this faculty member and their user account. Are you sure?');"
                                >
                                    <i class="fas fa-trash"></i> Delete
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

            </tbody>

        </table>
    </div>
</div>

<?php require_once __DIR__ . '/../footer.php'; ?>

<?php
ob_end_flush();
?>
```
