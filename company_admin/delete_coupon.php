<?php 
require_once __DIR__ . '/../includes/config.php';
requireRole('company_admin');

$coupon_id = $_GET['id'] ?? null;
if (!$coupon_id) {
    header('Location: /company_admin/coupons.php');
    exit;
}

$db = getDB();
$stmt = $db->prepare("DELETE FROM Coupons WHERE id = ? AND company_id = ?");
$stmt->execute([$coupon_id, $_SESSION['company_id']]);

header('Location: /company_admin/coupons.php?deleted=1');
exit;

