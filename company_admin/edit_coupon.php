<?php 
require_once __DIR__ . '/../includes/config.php';
requireRole('company_admin');

$coupon_id = $_GET['id'] ?? null;
if (!$coupon_id) {
    header('Location: /company_admin/coupons.php');
    exit;
}

$db = getDB();
$stmt = $db->prepare("SELECT * FROM Coupons WHERE id = ? AND company_id = ?");
$stmt->execute([$coupon_id, $_SESSION['company_id']]);
$coupon = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$coupon) {
    header('Location: /company_admin/coupons.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = strtoupper($_POST['code'] ?? '');
    $discount = $_POST['discount'] ?? '';
    $usage_limit = $_POST['usage_limit'] ?? '';
    $expire_date = $_POST['expire_date'] ?? '';
    
    if ($code && $discount && $usage_limit && $expire_date) {
        $stmt = $db->prepare("UPDATE Coupons SET code = ?, discount = ?, usage_limit = ?, expire_date = ? 
                              WHERE id = ? AND company_id = ?");
        
        if ($stmt->execute([$code, $discount, $usage_limit, $expire_date, $coupon_id, $_SESSION['company_id']])) {
            $success = 'Kupon başarıyla güncellendi';
            header('Location: /company_admin/coupons.php?success=1');
            exit;
        } else {
            $error = 'Kupon güncellenirken hata oluştu';
        }
    } else {
        $error = 'Tüm alanları doldurun';
    }
}

$pageTitle = 'Kupon Düzenle';
include __DIR__ . '/../includes/header.php';
?>

<h3>Kupon Düzenle</h3>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Kupon Kodu</label>
                        <input type="text" name="code" class="form-control" value="<?= htmlspecialchars($coupon['code']) ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">İndirim Oranı (%)</label>
                        <input type="number" name="discount" class="form-control" min="1" max="100" value="<?= $coupon['discount'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kullanım Limiti</label>
                        <input type="number" name="usage_limit" class="form-control" value="<?= $coupon['usage_limit'] ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Son Kullanma Tarihi</label>
                        <input type="date" name="expire_date" class="form-control" 
                               value="<?= date('Y-m-d', strtotime($coupon['expire_date'])) ?>" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Güncelle</button>
                    <a href="/company_admin/coupons.php" class="btn btn-secondary">İptal</a>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

