<?php 
require_once __DIR__ . '/../includes/config.php';
requireRole('admin');

$company_id = $_GET['id'] ?? null;
if (!$company_id) {
    header('Location: /admin/dashboard.php');
    exit;
}

$db = getDB();
$stmt = $db->prepare("DELETE FROM Bus_Company WHERE id = ?");
$stmt->execute([$company_id]);

header('Location: /admin/dashboard.php');
exit;
?>

