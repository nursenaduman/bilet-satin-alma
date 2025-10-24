<?php 
require_once 'includes/config.php';
$pageTitle = 'Ana Sayfa';
include 'includes/header.php';

$db = getDB();

$departure_city = $_GET['departure_city'] ?? '';
$destination_city = $_GET['destination_city'] ?? '';

$cities = $db->query("SELECT DISTINCT departure_city FROM Trips 
                      UNION 
                      SELECT DISTINCT destination_city FROM Trips 
                      ORDER BY departure_city")->fetchAll(PDO::FETCH_COLUMN);

$query = "SELECT t.*, b.name as company_name FROM Trips t 
          JOIN Bus_Company b ON t.company_id = b.id 
          WHERE t.departure_time > datetime('now')";

$params = [];
if ($departure_city) {
    $query .= " AND t.departure_city = ?";
    $params[] = $departure_city;
}
if ($destination_city) {
    $query .= " AND t.destination_city = ?";
    $params[] = $destination_city;
}

$query .= " ORDER BY t.departure_time ASC";

$stmt = $db->prepare($query);
$stmt->execute($params);
$trips = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>Otobüs Bileti Ara</h2>
        
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="/index.php">
                    <div class="row">
                        <div class="col-md-5">
                            <label class="form-label">Nereden</label>
                            <select name="departure_city" class="form-control">
                                <option value="">Tüm Şehirler</option>
                                <?php foreach ($cities as $city): ?>
                                    <option value="<?= htmlspecialchars($city) ?>" <?= $departure_city === $city ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($city) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label">Nereye</label>
                            <select name="destination_city" class="form-control">
                                <option value="">Tüm Şehirler</option>
                                <?php foreach ($cities as $city): ?>
                                    <option value="<?= htmlspecialchars($city) ?>" <?= $destination_city === $city ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($city) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">Sefer Ara</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <h4>Uygun Seferler</h4>
        <?php if ($departure_city || $destination_city): ?>
            <p class="text-muted">
                <?php if ($departure_city): ?>
                    <strong><?= htmlspecialchars($departure_city) ?></strong>
                <?php endif; ?>
                <?php if ($departure_city && $destination_city): ?>
                    →
                <?php endif; ?>
                <?php if ($destination_city): ?>
                    <strong><?= htmlspecialchars($destination_city) ?></strong>
                <?php endif; ?>
                güzergahında <?= count($trips) ?> sefer bulundu.
                <a href="/index.php" class="btn btn-sm btn-outline-secondary">Filtreyi Temizle</a>
            </p>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <?php if (empty($trips)): ?>
        <div class="col-md-12">
            <div class="alert alert-info">
                Seçtiğiniz kriterlere uygun sefer bulunamadı.
            </div>
        </div>
    <?php endif; ?>
    
    <?php foreach ($trips as $trip): ?>
        <div class="col-md-6 mb-3">
            <div class="card trip-card">
                <div class="card-body">
                    <h5 class="card-title"><?= htmlspecialchars($trip['departure_city']) ?> → <?= htmlspecialchars($trip['destination_city']) ?></h5>
                    <p class="mb-1"><strong><?= htmlspecialchars($trip['company_name']) ?></strong></p>
                    <p class="mb-1">Kalkış: <?= date('d.m.Y H:i', strtotime($trip['departure_time'])) ?></p>
                    <p class="mb-1">Varış: <?= date('d.m.Y H:i', strtotime($trip['arrival_time'])) ?></p>
                    <p class="mb-1">Fiyat: <strong><?= number_format($trip['price'], 2) ?> ₺</strong></p>
                    
                    <?php
                    $bookedSeats = $db->query("SELECT COUNT(*) FROM Booked_Seats bs 
                                               JOIN Tickets t ON bs.ticket_id = t.id 
                                               WHERE t.trip_id = " . $trip['id'])->fetchColumn();
                    $availableSeats = $trip['capacity'] - $bookedSeats;
                    ?>
                    <p class="mb-2">Müsait Koltuk: <?= $availableSeats ?> / <?= $trip['capacity'] ?></p>
                    
                    <?php if (isLoggedIn() && getUserRole() === 'user'): ?>
                        <a href="/user/buy_ticket.php?trip_id=<?= $trip['id'] ?>" class="btn btn-primary">Bilet Al</a>
                    <?php elseif (!isLoggedIn()): ?>
                        <a href="/login.php" class="btn btn-primary">Giriş Yap</a>
                    <?php else: ?>
                        <button class="btn btn-secondary" disabled>Sadece Kullanıcılar Bilet Alabilir</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include 'includes/footer.php'; ?>

