<?php 
require_once __DIR__ . '/../includes/config.php';
requireRole('admin');

$db = getDB();
$stmt = $db->query("SELECT * FROM Coupons WHERE company_id IS NULL ORDER BY created_at DESC");
$coupons = $stmt->fetchAll(PDO::FETCH_ASSOC);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $code = strtoupper($_POST['code'] ?? '');
    $discount = $_POST['discount'] ?? '';
    $usage_limit = $_POST['usage_limit'] ?? '';
    $expire_date = $_POST['expire_date'] ?? '';
    
    if ($code && $discount && $usage_limit && $expire_date) {
        $stmt = $db->prepare("INSERT INTO Coupons (code, discount, company_id, usage_limit, expire_date) 
                              VALUES (?, ?, NULL, ?, ?)");
        
        if ($stmt->execute([$code, $discount, $usage_limit, $expire_date])) {
            $success = 'Genel kupon başarıyla oluşturuldu';
            header('Location: /admin/coupons.php?success=1');
            exit;
        } else {
            $error = 'Kupon oluşturulurken hata oluştu (Kod daha önce kullanılmış olabilir)';
        }
    } else {
        $error = 'Tüm alanları doldurun';
    }
}

if (isset($_GET['success'])) {
    $success = 'İşlem başarılı';
}

if (isset($_GET['deleted'])) {
    $success = 'Kupon başarıyla silindi';
}

$pageTitle = 'Genel Kupon Yönetimi';
include __DIR__ . '/../includes/header.php';
?>

<h3>Genel Kupon Yönetimi</h3>
<p class="text-muted">Tüm firmalar için geçerli kuponlar</p>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?></div>
<?php endif; ?>

<div class="row">
    <div class="col-md-7">
        <div class="card">
            <div class="card-body">
                <h5>Mevcut Genel Kuponlar</h5>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kod</th>
                            <th>İndirim</th>
                            <th>Limit</th>
                            <th>Kullanım</th>
                            <th>Son Tarih</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($coupons as $coupon): ?>
                            <?php
                            $usageCount = $db->query("SELECT COUNT(*) FROM User_Coupons WHERE coupon_id = " . $coupon['id'])->fetchColumn();
                            ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($coupon['code']) ?></strong></td>
                                <td><?= $coupon['discount'] ?>%</td>
                                <td><?= $coupon['usage_limit'] ?></td>
                                <td><?= $usageCount ?></td>
                                <td><?= date('d.m.Y', strtotime($coupon['expire_date'])) ?></td>
                                <td>
                                    <a href="/admin/edit_coupon.php?id=<?= $coupon['id'] ?>" class="btn btn-sm btn-warning">Düzenle</a>
                                    <a href="/admin/delete_coupon.php?id=<?= $coupon['id'] ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Bu kuponu silmek istediğinizden emin misiniz?')">Sil</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-5">
        <div class="card">
            <div class="card-body">
                <h5>Yeni Genel Kupon Oluştur</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Kupon Kodu</label>
                        <input type="text" name="code" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">İndirim Oranı (%)</label>
                        <input type="number" name="discount" class="form-control" min="1" max="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kullanım Limiti</label>
                        <input type="number" name="usage_limit" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Son Kullanma Tarihi</label>
                        <input type="date" name="expire_date" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Kupon Oluştur</button>
                </form>
            </div>
        </div>
        <a href="/admin/dashboard.php" class="btn btn-secondary mt-3">Panele Dön</a>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

