<?php
require_once 'header.php';
require_once 'db.php';

$success = '';
$error   = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nic     = trim($_POST['nic']);
    $name    = trim($_POST['name']);
    $gender  = $_POST['gender'] ?? '';
    $address = trim($_POST['address']);
    $contact = trim($_POST['contact']);
    $email   = trim($_POST['email']);
    $course  = $_POST['course'];

    if (empty($nic)||empty($name)||empty($gender)||empty($address)||empty($contact)||empty($email)||empty($course)) {
        $error = "All fields are required.";
    } else {
        $stmt = $pdo->prepare("SELECT nic FROM students WHERE nic = ?");
        $stmt->execute([$nic]);
        if ($stmt->rowCount() > 0) {
            $error = "A student with this NIC already exists in the system.";
        } else {
            try {
                $ins = $pdo->prepare("INSERT INTO students (nic, name, gender, address, contact, email, course) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $ins->execute([$nic, $name, $gender, $address, $contact, $email, $course]);
                $success = "Student successfully registered!";
                $_POST = [];
            } catch(PDOException $e) {
                $error = "Database Error: " . $e->getMessage();
            }
        }
    }
}

function sel($field, $val){ return (isset($_POST[$field]) && $_POST[$field]==$val) ? 'selected' : ''; }
function chk($val){ return (isset($_POST['gender']) && $_POST['gender']==$val) ? 'checked' : ''; }
function val($f){ return isset($_POST[$f]) ? htmlspecialchars($_POST[$f]) : ''; }
?>

<div class="page-header">
    <div>
        <h1 class="page-title">Register Student</h1>
        <p style="color:var(--text-sub);margin-top:.25rem;font-size:.9rem;">Fill out the form below to add a new student.</p>
    </div>
    <a href="manage.php" class="btn btn-secondary">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
        Student Directory
    </a>
</div>

<div class="card card-accent">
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

    <form action="register.php" method="POST" class="form-grid">
        <div class="form-group form-full">
            <label for="nic">National Identity Card (NIC) *</label>
            <input type="text" id="nic" name="nic" class="form-control" required placeholder="e.g. 991234567V" value="<?= val('nic') ?>">
            <span class="form-hint">Used as the unique identifier — cannot be changed after registration.</span>
        </div>

        <div class="form-group form-full">
            <label for="name">Full Name *</label>
            <input type="text" id="name" name="name" class="form-control" required placeholder="e.g. Kamal Perera" value="<?= val('name') ?>">
        </div>

        <div class="form-group">
            <label>Gender *</label>
            <div class="radio-group">
                <label class="radio-label"><input type="radio" name="gender" value="Male" required <?= chk('Male') ?>> Male</label>
                <label class="radio-label"><input type="radio" name="gender" value="Female" required <?= chk('Female') ?>> Female</label>
            </div>
        </div>

        <div class="form-group">
            <label for="course">Course *</label>
            <select id="course" name="course" class="form-control" required>
                <option value="">— Select Course —</option>
                <option value="Software Engineering"  <?= sel('course','Software Engineering') ?>>Software Engineering (SE)</option>
                <option value="Information Technology" <?= sel('course','Information Technology') ?>>Information Technology (IT)</option>
                <option value="Business Management"   <?= sel('course','Business Management') ?>>Business Management (BM)</option>
                <option value="Data Science"          <?= sel('course','Data Science') ?>>Data Science (DS)</option>
            </select>
        </div>

        <div class="form-group">
            <label for="contact">Contact Number *</label>
            <input type="text" id="contact" name="contact" class="form-control" required placeholder="e.g. 0712345678" value="<?= val('contact') ?>">
        </div>

        <div class="form-group">
            <label for="email">Email Address *</label>
            <input type="email" id="email" name="email" class="form-control" required placeholder="e.g. student@example.com" value="<?= val('email') ?>">
        </div>

        <div class="form-group form-full">
            <label for="address">Residential Address *</label>
            <textarea id="address" name="address" class="form-control" rows="3" required placeholder="e.g. 123 Main Street, Colombo 03"><?= val('address') ?></textarea>
        </div>

        <div class="form-group form-full form-footer">
            <button type="submit" class="btn btn-primary">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v14a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/></svg>
                Submit Registration
            </button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php require_once 'footer.php'; ?>