<?php 
require_once __DIR__ . '/../includes/config.php';
requireRole('user');

$pageTitle = 'Biletlerim';
include __DIR__ . '/../includes/header.php';

$db = getDB();
$stmt = $db->prepare("SELECT t.id as ticket_id, t.total_price, t.created_at, 
                      tr.departure_city, tr.destination_city, tr.departure_time, tr.arrival_time,
                      b.name as company_name, bs.seat_number
                      FROM Tickets t
                      JOIN Trips tr ON t.trip_id = tr.id
                      JOIN Bus_Company b ON tr.company_id = b.id
                      JOIN Booked_Seats bs ON bs.ticket_id = t.id
                      WHERE t.user_id = ?
                      ORDER BY t.created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);

$message = '';
if (isset($_GET['success'])) {
    $message = 'Bilet başarıyla alındı!';
}
if (isset($_GET['cancelled'])) {
    $message = 'Bilet başarıyla iptal edildi ve ücret iade edildi.';
}
?>

<h3>Biletlerim</h3>

<?php if ($message): ?>
    <div class="alert alert-success"><?= $message ?></div>
<?php endif; ?>

<?php if (empty($tickets)): ?>
    <div class="alert alert-info">Henüz biletiniz yok. <a href="/index.php">Sefer ara</a></div>
<?php else: ?>
    <div class="row">
        <?php foreach ($tickets as $ticket): ?>
            <?php
            $canCancel = (strtotime($ticket['departure_time']) - time()) > 3600;
            ?>
            <div class="col-md-6 mb-3">
                <div class="card">
                    <div class="card-body">
                        <h5><?= htmlspecialchars($ticket['departure_city']) ?> → <?= htmlspecialchars($ticket['destination_city']) ?></h5>
                        <p class="mb-1"><strong><?= htmlspecialchars($ticket['company_name']) ?></strong></p>
                        <p class="mb-1">Kalkış: <?= date('d.m.Y H:i', strtotime($ticket['departure_time'])) ?></p>
                        <p class="mb-1">Koltuk: <strong><?= $ticket['seat_number'] ?></strong></p>
                        <p class="mb-1">Ücret: <strong><?= number_format($ticket['total_price'], 2) ?> ₺</strong></p>
                        <p class="mb-3 text-muted">Alım: <?= date('d.m.Y H:i', strtotime($ticket['created_at'])) ?></p>
                        
                        <a href="/user/download_ticket.php?id=<?= $ticket['ticket_id'] ?>" class="btn btn-primary btn-sm">PDF İndir</a>
                        
                        <?php if ($canCancel): ?>
                            <a href="/user/cancel_ticket.php?id=<?= $ticket['ticket_id'] ?>" 
                               class="btn btn-danger btn-sm"
                               onclick="return confirm('Bileti iptal etmek istediğinizden emin misiniz?')">
                                İptal Et
                            </a>
                        <?php else: ?>
                            <span class="d-inline-block" 
                                  data-bs-toggle="tooltip" 
                                  data-bs-placement="top" 
                                  title="Sefer saatine 1 saatten az kalan biletler iptal edilemez">
                                <button class="btn btn-secondary btn-sm" disabled style="pointer-events: none;">
                                    İptal Edilemez
                                </button>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<script>
// Bootstrap tooltip'lerini aktif et
var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
  return new bootstrap.Tooltip(tooltipTriggerEl)
})
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>

