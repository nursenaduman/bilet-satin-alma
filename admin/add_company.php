<?php 
require_once __DIR__ . '/../includes/config.php';
requireRole('admin');

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    
    if ($name) {
        $db = getDB();
        $stmt = $db->prepare("INSERT INTO Bus_Company (name) VALUES (?)");
        
        if ($stmt->execute([$name])) {
            $success = 'Firma başarıyla eklendi';
        } else {
            $error = 'Firma eklenirken hata oluştu';
        }
    } else {
        $error = 'Firma adı gerekli';
    }
}

$pageTitle = 'Firma Ekle';
include __DIR__ . '/../includes/header.php';
?>

<h3>Yeni Firma Ekle</h3>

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
                <label class="form-label">Firma Adı</label>
                <input type="text" name="name" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Firma Ekle</button>
            <a href="/admin/dashboard.php" class="btn btn-secondary">İptal</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

