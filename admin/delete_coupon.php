<?php 
require_once __DIR__ . '/../includes/config.php';
requireRole('admin');

$coupon_id = $_GET['id'] ?? null;
if (!$coupon_id) {
    header('Location: /admin/coupons.php');
    exit;
}

$db = getDB();
$stmt = $db->prepare("DELETE FROM Coupons WHERE id = ? AND company_id IS NULL");
$stmt->execute([$coupon_id]);

header('Location: /admin/coupons.php?deleted=1');
exit;

