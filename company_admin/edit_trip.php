<?php 
require_once __DIR__ . '/../includes/config.php';
requireRole('company_admin');

$trip_id = $_GET['id'] ?? null;
if (!$trip_id) {
    header('Location: /company_admin/dashboard.php');
    exit;
}

$db = getDB();
$stmt = $db->prepare("SELECT * FROM Trips WHERE id = ? AND company_id = ?");
$stmt->execute([$trip_id, $_SESSION['company_id']]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trip) {
    header('Location: /company_admin/dashboard.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $departure_city = $_POST['departure_city'] ?? '';
    $destination_city = $_POST['destination_city'] ?? '';
    $departure_time = $_POST['departure_time'] ?? '';
    $arrival_time = $_POST['arrival_time'] ?? '';
    $price = $_POST['price'] ?? '';
    $capacity = $_POST['capacity'] ?? '';
    
    if ($departure_city && $destination_city && $departure_time && $arrival_time && $price && $capacity) {
        $stmt = $db->prepare("UPDATE Trips SET departure_city = ?, destination_city = ?, 
                              departure_time = ?, arrival_time = ?, price = ?, capacity = ? 
                              WHERE id = ? AND company_id = ?");
        
        if ($stmt->execute([$departure_city, $destination_city, $departure_time, $arrival_time, $price, $capacity, $trip_id, $_SESSION['company_id']])) {
            $success = 'Sefer başarıyla güncellendi';
            $trip = array_merge($trip, $_POST);
        } else {
            $error = 'Sefer güncellenirken hata oluştu';
        }
    } else {
        $error = 'Tüm alanları doldurun';
    }
}

$pageTitle = 'Sefer Düzenle';
include __DIR__ . '/../includes/header.php';
?>

<h3>Sefer Düzenle</h3>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= $error ?></div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success"><?= $success ?> <a href="/company_admin/dashboard.php">Panele dön</a></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kalkış Şehri</label>
                    <input type="text" name="departure_city" class="form-control" value="<?= htmlspecialchars($trip['departure_city']) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Varış Şehri</label>
                    <input type="text" name="destination_city" class="form-control" value="<?= htmlspecialchars($trip['destination_city']) ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Kalkış Zamanı</label>
                    <input type="datetime-local" name="departure_time" class="form-control" 
                           value="<?= date('Y-m-d\TH:i', strtotime($trip['departure_time'])) ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Varış Zamanı</label>
                    <input type="datetime-local" name="arrival_time" class="form-control" 
                           value="<?= date('Y-m-d\TH:i', strtotime($trip['arrival_time'])) ?>" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Fiyat (₺)</label>
                    <input type="number" step="0.01" name="price" class="form-control" value="<?= $trip['price'] ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Koltuk Sayısı</label>
                    <input type="number" name="capacity" class="form-control" value="<?= $trip['capacity'] ?>" required>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Güncelle</button>
            <a href="/company_admin/dashboard.php" class="btn btn-secondary">İptal</a>
        </form>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

