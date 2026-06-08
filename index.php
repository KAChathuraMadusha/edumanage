<?php
require_once 'header.php';
require_once 'db.php';

$student_count  = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$male_count     = $pdo->query("SELECT COUNT(*) FROM students WHERE gender='Male'")->fetchColumn();
$female_count   = $pdo->query("SELECT COUNT(*) FROM students WHERE gender='Female'")->fetchColumn();
$course_count   = $pdo->query("SELECT COUNT(DISTINCT course) FROM students")->fetchColumn();
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p style="color:var(--text-sub);margin-top:.25rem;font-size:.9rem;">Welcome back, <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong></p>
    </div>
    <a href="register.php" class="btn btn-primary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add Student
    </a>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <div>
            <div class="stat-label">Total Students</div>
            <div class="stat-value"><?= $student_count ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M6 20v-2a4 4 0 0 1 8 0v2"/></svg>
        </div>
        <div>
            <div class="stat-label">Male</div>
            <div class="stat-value"><?= $male_count ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fdf2f8;color:#9d174d;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M6 20v-2a4 4 0 0 1 8 0v2"/></svg>
        </div>
        <div>
            <div class="stat-label">Female</div>
            <div class="stat-value"><?= $female_count ?></div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>
        </div>
        <div>
            <div class="stat-label">Courses</div>
            <div class="stat-value"><?= $course_count ?></div>
        </div>
    </div>
</div>

<!-- Recent registrations -->
<div class="card card-accent">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;">
        <h2 style="font-family:'Playfair Display',serif;font-size:1.2rem;">Recent Registrations</h2>
        <a href="manage.php" class="btn btn-ghost" style="font-size:.8rem;padding:.35rem .85rem;">
            View all &rarr;
        </a>
    </div>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>NIC</th>
                    <th>Name</th>
                    <th>Course</th>
                    <th>Gender</th>
                    <th>Contact</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $stmt = $pdo->query("SELECT nic, name, course, gender, contact FROM students ORDER BY nic DESC LIMIT 5");
                $rows = $stmt->fetchAll();
                if(count($rows) > 0):
                    foreach($rows as $s):
                        $badge = $s['course']=='Software Engineering' ? 'badge-red' :
                                ($s['course']=='Information Technology' ? 'badge-blue' :
                                ($s['course']=='Data Science' ? 'badge-green' : 'badge-gray'));
                ?>
                <tr>
                    <td><strong><?= htmlspecialchars($s['nic']) ?></strong></td>
                    <td><?= htmlspecialchars($s['name']) ?></td>
                    <td><span class="badge <?= $badge ?>"><?= htmlspecialchars($s['course']) ?></span></td>
                    <td><?= htmlspecialchars($s['gender']) ?></td>
                    <td style="color:var(--text-sub);"><?= htmlspecialchars($s['contact']) ?></td>
                </tr>
                <?php endforeach; else: ?>
                <tr><td colspan="5">
                    <div class="empty-state">
                        <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                        <h3>No students yet</h3>
                        <p>Click "Add Student" to register the first student.</p>
                    </div>
                </td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'footer.php'; ?>