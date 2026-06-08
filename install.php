<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Install — EduManage</title>
<style>
  body{font-family:sans-serif;max-width:560px;margin:4rem auto;padding:1.5rem;background:#fafafa;color:#1a1a1a;}
  h1{color:#C8102E;margin-bottom:1rem;}
  .box{background:#fff;border:1px solid #e5e5e5;border-radius:.6rem;padding:1.5rem;box-shadow:0 2px 8px rgba(0,0,0,.06);}
  .success{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;padding:.75rem 1rem;border-radius:.4rem;margin-bottom:1rem;}
  .error{background:#fef2f2;color:#991b1b;border:1px solid #fecaca;padding:.75rem 1rem;border-radius:.4rem;margin-bottom:1rem;}
  ul{margin:.5rem 0 1rem 1.5rem;}
  a.btn{display:inline-block;margin-top:1rem;padding:.6rem 1.3rem;background:#C8102E;color:#fff;text-decoration:none;border-radius:.4rem;font-weight:600;}
</style>
</head>
<body>
<div class="box">
<h1>EduManage — Database Setup</h1>
<?php
$host     = 'localhost';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `student_management` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `student_management`");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `admin` (
        `id`       INT(11) NOT NULL AUTO_INCREMENT,
        `username` VARCHAR(50) NOT NULL UNIQUE,
        `password` VARCHAR(255) NOT NULL,
        PRIMARY KEY (`id`)
    ) ENGINE=InnoDB");

    $hash = password_hash('admin', PASSWORD_DEFAULT);
    $stmt = $pdo->query("SELECT id FROM admin WHERE username='admin'");
    $admin_created = false;
    if ($stmt->rowCount() == 0) {
        $pdo->exec("INSERT INTO `admin` (`username`, `password`) VALUES ('admin', '$hash')");
        $admin_created = true;
    }

    $pdo->exec("CREATE TABLE IF NOT EXISTS `students` (
        `nic`     VARCHAR(20)  NOT NULL,
        `name`    VARCHAR(100) NOT NULL,
        `gender`  VARCHAR(10)  NOT NULL,
        `address` TEXT         NOT NULL,
        `contact` VARCHAR(15)  NOT NULL,
        `email`   VARCHAR(100) NOT NULL,
        `course`  VARCHAR(50)  NOT NULL,
        PRIMARY KEY (`nic`)
    ) ENGINE=InnoDB");

    echo '<div class="success">✓ Database setup completed successfully!</div>';
    if ($admin_created) {
        echo '<p>Default admin account created:</p><ul><li><strong>Username:</strong> admin</li><li><strong>Password:</strong> admin</li></ul>';
    } else {
        echo '<p>Admin account already exists — no changes made.</p>';
    }
    echo '<a class="btn" href="login.php">Go to Login &rarr;</a>';

} catch (PDOException $e) {
    echo '<div class="error">Setup failed: ' . htmlspecialchars($e->getMessage()) . '</div>';
}
?>
</div>
</body>
</html>