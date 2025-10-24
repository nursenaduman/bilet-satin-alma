<?php 
require_once __DIR__ . '/../includes/config.php';
requireRole('user');

$trip_id = $_GET['trip_id'] ?? null;
if (!$trip_id) {
    header('Location: /index.php');
    exit;
}

$db = getDB();
$stmt = $db->prepare("SELECT t.*, b.name as company_name FROM Trips t 
                      JOIN Bus_Company b ON t.company_id = b.id 
                      WHERE t.id = ?");
$stmt->execute([$trip_id]);
$trip = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$trip) {
    header('Location: /index.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seat_number = $_POST['seat_number'] ?? null;
    $coupon_code = $_POST['coupon_code'] ?? '';
    
    if (!$seat_number) {
        $error = 'Lütfen koltuk seçin';
    } else {
        $finalPrice = $trip['price'];
        $discount = 0;
        
        if ($coupon_code) {
            $stmt = $db->prepare("SELECT * FROM Coupons WHERE code = ? AND expire_date > datetime('now') 
                                  AND (company_id IS NULL OR company_id = ?)");
            $stmt->execute([$coupon_code, $trip['company_id']]);
            $coupon = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($coupon) {
                $usageCount = $db->query("SELECT COUNT(*) FROM User_Coupons WHERE coupon_id = " . $coupon['id'])->fetchColumn();
                
                if ($usageCount < $coupon['usage_limit']) {
                    $discount = $coupon['discount'];
                    $finalPrice = $trip['price'] * (1 - $discount / 100);
                } else {
                    $error = 'Kupon kullanım limitine ulaşmış';
                }
            } else {
                $error = 'Geçersiz kupon kodu';
            }
        }
        
        if (!$error) {
            if ($_SESSION['balance'] < $finalPrice) {
                $error = 'Yetersiz bakiye';
            } else {
                $db->beginTransaction();
                try {
                    $stmt = $db->prepare("INSERT INTO Tickets (trip_id, user_id, total_price) VALUES (?, ?, ?)");
                    $stmt->execute([$trip_id, $_SESSION['user_id'], $finalPrice]);
                    $ticketId = $db->lastInsertId();
                    
                    $stmt = $db->prepare("INSERT INTO Booked_Seats (ticket_id, seat_number) VALUES (?, ?)");
                    $stmt->execute([$ticketId, $seat_number]);
                    
                    $newBalance = $_SESSION['balance'] - $finalPrice;
                    $stmt = $db->prepare("UPDATE User SET balance = ? WHERE id = ?");
                    $stmt->execute([$newBalance, $_SESSION['user_id']]);
                    $_SESSION['balance'] = $newBalance;
                    
                    if ($coupon_code && isset($coupon)) {
                        $stmt = $db->prepare("INSERT INTO User_Coupons (user_id, coupon_id) VALUES (?, ?)");
                        $stmt->execute([$_SESSION['user_id'], $coupon['id']]);
                    }
                    
                    $db->commit();
                    header('Location: /user/tickets.php?success=1');
                    exit;
                } catch (Exception $e) {
                    $db->rollBack();
                    $error = 'Bilet alınırken hata oluştu';
                }
            }
        }
    }
}

$pageTitle = 'Bilet Al';
include __DIR__ . '/../includes/header.php';

$bookedSeatsResult = $db->query("SELECT bs.seat_number FROM Booked_Seats bs 
                                  JOIN Tickets t ON bs.ticket_id = t.id 
                                  WHERE t.trip_id = $trip_id")->fetchAll(PDO::FETCH_COLUMN);
?>

<div class="row">
    <div class="col-md-8">
        <h3>Bilet Al</h3>
        
        <div class="card mb-3">
            <div class="card-body">
                <h5><?= htmlspecialchars($trip['departure_city']) ?> → <?= htmlspecialchars($trip['destination_city']) ?></h5>
                <p class="mb-1"><strong><?= htmlspecialchars($trip['company_name']) ?></strong></p>
                <p class="mb-1">Kalkış: <?= date('d.m.Y H:i', strtotime($trip['departure_time'])) ?></p>
                <p class="mb-1">Varış: <?= date('d.m.Y H:i', strtotime($trip['arrival_time'])) ?></p>
                <p class="mb-0">Fiyat: <strong><?= number_format($trip['price'], 2) ?> ₺</strong></p>
            </div>
        </div>
        
        <?php if ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>
        
        <form method="POST">
            <div class="card mb-3">
                <div class="card-body">
                    <h6>Koltuk Seçimi</h6>
                    <div class="seat-grid">
                        <?php for ($i = 1; $i <= $trip['capacity']; $i++): ?>
                            <?php $isBooked = in_array($i, $bookedSeatsResult); ?>
                            <button type="button" 
                                    class="seat-btn <?= $isBooked ? 'booked' : 'available' ?>" 
                                    onclick="selectSeat(<?= $i ?>, <?= $isBooked ? 'true' : 'false' ?>)"
                                    id="seat-<?= $i ?>"
                                    <?= $isBooked ? 'disabled' : '' ?>>
                                <?= $i ?>
                            </button>
                        <?php endfor; ?>
                    </div>
                    <input type="hidden" name="seat_number" id="selected-seat">
                    <p class="mt-3 mb-0" id="seat-info">Lütfen koltuk seçin</p>
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-body">
                    <h6>Kupon Kodu (Opsiyonel)</h6>
                    <input type="text" name="coupon_code" class="form-control" placeholder="Kupon kodunuz varsa girin">
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Ödeme Yap</button>
            <a href="/index.php" class="btn btn-secondary">İptal</a>
        </form>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h6>Bakiyeniz</h6>
                <h3><?= number_format($_SESSION['balance'], 2) ?> ₺</h3>
            </div>
        </div>
    </div>
</div>

<script>
let selectedSeatNum = null;

function selectSeat(seatNum, isBooked) {
    if (isBooked) return;
    
    if (selectedSeatNum) {
        document.getElementById('seat-' + selectedSeatNum).classList.remove('btn-success');
        document.getElementById('seat-' + selectedSeatNum).classList.add('available');
    }
    
    selectedSeatNum = seatNum;
    document.getElementById('seat-' + seatNum).classList.remove('available');
    document.getElementById('seat-' + seatNum).classList.add('btn-success');
    document.getElementById('selected-seat').value = seatNum;
    document.getElementById('seat-info').innerHTML = '<strong>Seçilen koltuk: ' + seatNum + '</strong>';
}
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>

