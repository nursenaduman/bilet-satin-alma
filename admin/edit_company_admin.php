<?php 
require_once __DIR__ . '/../includes/config.php';
requireRole('admin');

$admin_id = $_GET['id'] ?? null;
if (!$admin_id) {
    header('Location: /admin/dashboard.php');
    exit;
}

$db = getDB();
$stmt = $db->prepare("SELECT * FROM User WHERE id = ? AND role = 'company_admin'");
$stmt->execute([$admin_id]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$admin) {
    header('Location: /admin/dashboard.php');
    exit;
}

$companies = $db->query("SELECT * FROM Bus_Company ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $company_id = $_POST['company_id'] ?? '';
    
    if ($full_name && $company_id) {
        $stmt = $db->prepare("UPDATE User SET full_name = ?, company_id = ? WHERE id = ?");
        
        if ($stmt->execute([$full_name, $company_id, $admin_id])) {
            $success = 'Firma admin başarıyla güncellendi';
            $admin['full_name'] = $full_name;
            $admin['company_id'] = $company_id;
        } else {
            $error = 'Firma admin güncellenirken hata oluştu';
        }
    } else {
        $error = 'Tüm alanları doldurun';
    }
}

$pageTitle = 'Firma Admin Düzenle';
include __DIR__ . '/../includes/header.php';
?>

<h3>Firma Admin Düzenle</h3>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?> <a href="/admin/dashboard.php">Panele dön</a></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Ad Soyad</label>
                <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($admin['full_name']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email (Değiştirilemez)</label>
                <input type="email" class="form-control" value="<?= htmlspecialchars($admin['email']) ?>" disabled>
            </div>
            <div class="mb-3">
                <label class="form-label">Firma</label>
                <select name="company_id" class="form-control" required>
                    <option value="">Firma Seçin</option>
                    <?php foreach ($companies as $company): ?>
                        <option value="<?= $company['id'] ?>" <?= $admin['company_id'] == $company['id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($company['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Güncelle</button>
            <a href="/admin/dashboard.php" class="btn btn-secondary">İptal</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

