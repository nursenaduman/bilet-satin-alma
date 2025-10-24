<?php 
require_once __DIR__ . '/../includes/config.php';
requireRole('company_admin');

$pageTitle = 'Firma Paneli';
include __DIR__ . '/../includes/header.php';

$db = getDB();
$stmt = $db->prepare("SELECT * FROM Trips WHERE company_id = ? ORDER BY departure_time DESC");
$stmt->execute([$_SESSION['company_id']]);
$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $db->prepare("SELECT name FROM Bus_Company WHERE id = ?");
$stmt->execute([$_SESSION['company_id']]);
$companyName = $stmt->fetchColumn();
?>

<h3>Firma Paneli - <?= htmlspecialchars($companyName) ?></h3>

<div class="mb-3">
    <a href="/company_admin/add_trip.php" class="btn btn-primary">Yeni Sefer Ekle</a>
    <a href="/company_admin/coupons.php" class="btn btn-success">Kuponlarım</a>
</div>

<div class="card">
    <div class="card-body">
        <h5>Seferlerim</h5>
        <table class="table">
            <thead>
                <tr>
                    <th>Nereden</th>
                    <th>Nereye</th>
                    <th>Kalkış</th>
                    <th>Varış</th>
                    <th>Fiyat</th>
                    <th>Kapasite</th>
                    <th>İşlem</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($trips as $trip): ?>
                    <tr>
                        <td><?= htmlspecialchars($trip['departure_city']) ?></td>
                        <td><?= htmlspecialchars($trip['destination_city']) ?></td>
                        <td><?= date('d.m.Y H:i', strtotime($trip['departure_time'])) ?></td>
                        <td><?= date('d.m.Y H:i', strtotime($trip['arrival_time'])) ?></td>
                        <td><?= number_format($trip['price'], 2) ?> ₺</td>
                        <td><?= $trip['capacity'] ?></td>
                        <td>
                            <a href="/company_admin/edit_trip.php?id=<?= $trip['id'] ?>" class="btn btn-sm btn-warning">Düzenle</a>
                            <a href="/company_admin/delete_trip.php?id=<?= $trip['id'] ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Seferi silmek istediğinizden emin misiniz?')">Sil</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

