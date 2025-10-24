<?php 
require_once __DIR__ . '/../includes/config.php';
requireRole('company_admin');

$trip_id = $_GET['id'] ?? null;
if (!$trip_id) {
    header('Location: /company_admin/dashboard.php');
    exit;
}

$db = getDB();
$stmt = $db->prepare("DELETE FROM Trips WHERE id = ? AND company_id = ?");
$stmt->execute([$trip_id, $_SESSION['company_id']]);

header('Location: /company_admin/dashboard.php');
exit;
?>

