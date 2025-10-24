<?php 
require_once __DIR__ . '/../includes/config.php';
requireRole('user');

$ticket_id = $_GET['id'] ?? null;
if (!$ticket_id) {
    header('Location: /user/tickets.php');
    exit;
}

$db = getDB();
$stmt = $db->prepare("SELECT t.*, tr.departure_city, tr.destination_city, 
                      tr.departure_time, tr.arrival_time, b.name as company_name, bs.seat_number
                      FROM Tickets t
                      JOIN Trips tr ON t.trip_id = tr.id
                      JOIN Bus_Company b ON tr.company_id = b.id
                      JOIN Booked_Seats bs ON bs.ticket_id = t.id
                      WHERE t.id = ? AND t.user_id = ?");
$stmt->execute([$ticket_id, $_SESSION['user_id']]);
$ticket = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ticket) {
    header('Location: /user/tickets.php');
    exit;
}

$canCancel = (strtotime($ticket['departure_time']) - time()) > 3600;

if (!$canCancel) {
    header('Location: /user/tickets.php');
    exit;
}

$db->beginTransaction();
try {
    $stmt = $db->prepare("DELETE FROM Booked_Seats WHERE ticket_id = ?");
    $stmt->execute([$ticket_id]);
    
    $stmt = $db->prepare("DELETE FROM Tickets WHERE id = ?");
    $stmt->execute([$ticket_id]);
    
    $newBalance = $_SESSION['balance'] + $ticket['total_price'];
    $stmt = $db->prepare("UPDATE User SET balance = ? WHERE id = ?");
    $stmt->execute([$newBalance, $_SESSION['user_id']]);
    $_SESSION['balance'] = $newBalance;
    
    $db->commit();
    header('Location: /user/tickets.php?cancelled=1');
    exit;
} catch (Exception $e) {
    $db->rollBack();
    header('Location: /user/tickets.php');
    exit;
}
?>

