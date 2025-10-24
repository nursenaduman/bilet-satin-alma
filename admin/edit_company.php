<?php 
require_once __DIR__ . '/../includes/config.php';
requireRole('admin');

$company_id = $_GET['id'] ?? null;
if (!$company_id) {
    header('Location: /admin/dashboard.php');
    exit;
}

$db = getDB();
$stmt = $db->prepare("SELECT * FROM Bus_Company WHERE id = ?");
$stmt->execute([$company_id]);
$company = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$company) {
    header('Location: /admin/dashboard.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    
    if ($name) {
        $stmt = $db->prepare("UPDATE bus_company SET name = ? WHERE id = ?");
        
        if ($stmt->execute([$name, $company_id])) {
            $success = 'Firma başarıyla güncellendi';
            $company['name'] = $name;
        } else {
            $error = 'Firma güncellenirken hata oluştu';
        }
    } else {
        $error = 'Firma adı gerekli';
    }
}

$pageTitle = 'Firma Düzenle';
include __DIR__ . '/../includes/header.php';
?>

<h3>Firma Düzenle</h3>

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
                <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($company['name']) ?>" required>
            </div>
            <button type="submit" class="btn btn-primary">Güncelle</button>
            <a href="/admin/dashboard.php" class="btn btn-secondary">İptal</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

