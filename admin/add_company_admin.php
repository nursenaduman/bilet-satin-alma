<?php 
require_once __DIR__ . '/../includes/config.php';
requireRole('admin');

$db = getDB();
$companies = $db->query("SELECT * FROM Bus_Company ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = $_POST['full_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $company_id = $_POST['company_id'] ?? '';
    
    if ($full_name && $email && $password && $company_id) {
        $stmt = $db->prepare("SELECT id FROM User WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            $error = 'Bu email adresi zaten kullanılıyor';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $db->prepare("INSERT INTO User (full_name, email, password, role, company_id, balance) 
                                  VALUES (?, ?, ?, 'company_admin', ?, 0)");
            
            if ($stmt->execute([$full_name, $email, $hashedPassword, $company_id])) {
                $success = 'Firma admin başarıyla oluşturuldu';
            } else {
                $error = 'Firma admin oluşturulurken hata oluştu';
            }
        }
    } else {
        $error = 'Tüm alanları doldurun';
    }
}

$pageTitle = 'Firma Admin Ekle';
include __DIR__ . '/../includes/header.php';
?>

<h3>Yeni Firma Admin Ekle</h3>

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
                <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Şifre</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Firma</label>
                <select name="company_id" class="form-control" required>
                    <option value="">Firma Seçin</option>
                    <?php foreach ($companies as $company): ?>
                        <option value="<?= $company['id'] ?>"><?= htmlspecialchars($company['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Firma Admin Ekle</button>
            <a href="/admin/dashboard.php" class="btn btn-secondary">İptal</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

