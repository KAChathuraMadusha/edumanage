<?php
require_once 'header.php';
require_once 'db.php';

$nic = isset($_GET['nic']) ? trim($_GET['nic']) : '';
if (empty($nic)) {
    header("Location: manage.php?err=" . urlencode("No student specified for editing."));
    exit();
}

$success = '';
$error   = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name    = trim($_POST['name']);
    $gender  = $_POST['gender'] ?? '';
    $address = trim($_POST['address']);
    $contact = trim($_POST['contact']);
    $email   = trim($_POST['email']);
    $course  = $_POST['course'];

    if (empty($name)||empty($gender)||empty($address)||empty($contact)||empty($email)||empty($course)) {
        $error = "All fields are required.";
    } else {
        try {
            $upd = $pdo->prepare("UPDATE students SET name=?, gender=?, address=?, contact=?, email=?, course=? WHERE nic=?");
            $upd->execute([$name, $gender, $address, $contact, $email, $course, $nic]);
            $success = "Student details updated successfully!";
        } catch(PDOException $e) {
            $error = "Database Error: " . $e->getMessage();
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE nic = ?");
$stmt->execute([$nic]);
$student = $stmt->fetch();

if (!$student) {
    header("Location: manage.php?err=" . urlencode("Student not found."));
    exit();
}

function chkG($s,$v){ return ($s['gender']==$v)?'checked':''; }
function selC($s,$v){ return ($s['course']==$v)?'selected':''; }
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Edit Student</h1>
        <p style="color:var(--text-sub);margin-top:.25rem;font-size:.9rem;">Modify the details below and save.</p>
    </div>
    <a href="manage.php" class="btn btn-secondary">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Back to Directory
    </a>
</div>

<div class="card card-accent">
    <div class="edit-banner">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
        <div>
            <h3>Editing record for NIC: <strong><?= htmlspecialchars($student['nic']) ?></strong></h3>
            <p>Make the necessary changes and click "Update Details" to save.</p>
        </div>
    </div>

    <?php if(!empty($error)): ?>
        <div class="alert alert-danger">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>
    <?php if(!empty($success)): ?>
        <div class="alert alert-success">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <form action="edit.php?nic=<?= urlencode($student['nic']) ?>" method="POST" class="form-grid">
        <div class="form-group form-full">
            <label for="name">Full Name *</label>
            <input type="text" id="name" name="name" class="form-control" required value="<?= htmlspecialchars($student['name']) ?>">
        </div>

        <div class="form-group">
            <label>Gender *</label>
            <div class="radio-group">
                <label class="radio-label"><input type="radio" name="gender" value="Male"   required <?= chkG($student,'Male') ?>>   Male</label>
                <label class="radio-label"><input type="radio" name="gender" value="Female" required <?= chkG($student,'Female') ?>> Female</label>
            </div>
        </div>

        <div class="form-group">
            <label for="course">Course *</label>
            <select id="course" name="course" class="form-control" required>
                <option value="">— Select Course —</option>
                <option value="Software Engineering"  <?= selC($student,'Software Engineering') ?>>Software Engineering (SE)</option>
                <option value="Information Technology" <?= selC($student,'Information Technology') ?>>Information Technology (IT)</option>
                <option value="Business Management"   <?= selC($student,'Business Management') ?>>Business Management (BM)</option>
                <option value="Data Science"          <?= selC($student,'Data Science') ?>>Data Science (DS)</option>
            </select>
        </div>

        <div class="form-group">
            <label for="contact">Contact Number *</label>
            <input type="text" id="contact" name="contact" class="form-control" required value="<?= htmlspecialchars($student['contact']) ?>">
        </div>

        <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" class="form-control" required value="<?= htmlspecialchars($student['email']) ?>">
        </div>

        <div class="form-group form-full">
            <label for="address">Residential Address *</label>
            <textarea id="address" name="address" class="form-control" rows="3" required><?= htmlspecialchars($student['address']) ?></textarea>
        </div>

        <div class="form-group form-full form-footer">
            <button type="submit" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v14a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Update Details
            </button>
            <a href="manage.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php require_once 'footer.php'; ?>