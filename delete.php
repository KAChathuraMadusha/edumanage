<?php
// delete.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
require_once 'db.php';

$nic = isset($_GET['nic']) ? trim($_GET['nic']) : '';
if (!empty($nic)) {
    try {
        $stmt = $pdo->prepare("DELETE FROM students WHERE nic = ?");
        $stmt->execute([$nic]);
        header("Location: manage.php?msg=" . urlencode("Student record (" . $nic . ") deleted successfully."));
        exit();
    } catch(PDOException $e) {
        header("Location: manage.php?err=" . urlencode("Database Error: " . $e->getMessage()));
        exit();
    }
} else {
    header("Location: manage.php?err=" . urlencode("No student specified for deletion."));
    exit();
}