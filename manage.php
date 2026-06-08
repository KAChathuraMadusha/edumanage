<?php
require_once 'header.php';
require_once 'db.php';

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$query  = "SELECT * FROM students";
$params = [];

if (!empty($search)) {
    $query   .= " WHERE nic LIKE ? OR name LIKE ? OR course LIKE ? OR email LIKE ?";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
$query .= " ORDER BY nic DESC";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$students = $stmt->fetchAll();

$success = isset($_GET['msg']) ? trim($_GET['msg']) : '';
$error   = isset($_GET['err']) ? trim($_GET['err']) : '';

$course_badges = [
    'Software Engineering'  => 'badge-red',
    'Information Technology'=> 'badge-blue',
    'Data Science'          => 'badge-green',
    'Business Management'   => 'badge-gray',
];
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Student Directory</h1>
        <p style="color:var(--text-sub);margin-top:.25rem;font-size:.9rem;"><?= count($students) ?> student<?= count($students)!=1?'s':'' ?> found</p>
    </div>
    <a href="register.php" class="btn btn-primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add Student
    </a>
</div>

<div class="card">
    <?php if(!empty($success)): ?>
        <div class="alert alert-success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>
    <?php if(!empty($error)): ?>
        <div class="alert alert-danger">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Search -->
    <form action="manage.php" method="GET" class="search-wrap">
        <div class="search-field">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="text" name="search" class="form-control" placeholder="Search by NIC, name, course or email…" value="<?= htmlspecialchars($search) ?>">
        </div>
        <button type="submit" class="btn btn-secondary">Search</button>
        <?php if(!empty($search)): ?>
            <a href="manage.php" class="btn btn-ghost">Clear</a>
        <?php endif; ?>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>NIC</th>
                    <th>Name &amp; Email</th>
                    <th>Gender</th>
                    <th>Course</th>
                    <th>Contact</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($students) > 0): foreach($students as $s):
                    $badgeClass = $course_badges[$s['course']] ?? 'badge-gray';
                ?>
                <tr>
                    <td><code style="font-size:.85rem;background:var(--surface-2);padding:.15rem .4rem;border-radius:.3rem;border:1px solid var(--border);"><?= htmlspecialchars($s['nic']) ?></code></td>
                    <td>
                        <div style="font-weight:600;"><?= htmlspecialchars($s['name']) ?></div>
                        <div style="font-size:.78rem;color:var(--text-sub);"><?= htmlspecialchars($s['email']) ?></div>
                    </td>
                    <td><?= htmlspecialchars($s['gender']) ?></td>
                    <td><span class="badge <?= $badgeClass ?>"><?= htmlspecialchars($s['course']) ?></span></td>
                    <td style="color:var(--text-sub);"><?= htmlspecialchars($s['contact']) ?></td>
                    <td>
                        <div class="action-btns">
                            <a href="edit.php?nic=<?= urlencode($s['nic']) ?>" class="btn-icon btn-icon-edit" title="Edit">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                            </a>
                            <a href="delete.php?nic=<?= urlencode($s['nic']) ?>" class="btn-icon btn-icon-delete" title="Delete"
                               onclick="return confirm('Delete student <?= htmlspecialchars(addslashes($s['name'])) ?> (<?= htmlspecialchars(addslashes($s['nic'])) ?>)?\n\nThis cannot be undone.')">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="6">
                    <div class="empty-state">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                        <?php if(!empty($search)): ?>
                            <h3>No results found</h3>
                            <p>No students match "<strong><?= htmlspecialchars($search) ?></strong>". Try a different search term.</p>
                        <?php else: ?>
                            <h3>No students registered</h3>
                            <p>Click "Add Student" to register the first student.</p>
                        <?php endif; ?>
                    </div>
                </td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'footer.php'; ?>