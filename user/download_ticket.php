<?php 
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../vendor/autoload.php';
requireRole('user');

$ticket_id = $_GET['id'] ?? null;
if (!$ticket_id) {
    header('Location: /user/tickets.php');
    exit;
}

$db = getDB();
$stmt = $db->prepare("SELECT t.*, tr.departure_city, tr.destination_city, 
                      tr.departure_time, tr.arrival_time, b.name as company_name, 
                      bs.seat_number, u.full_name, u.email
                      FROM Tickets t
                      JOIN Trips tr ON t.trip_id = tr.id
                      JOIN Bus_Company b ON tr.company_id = b.id
                      JOIN Booked_Seats bs ON bs.ticket_id = t.id
                      JOIN User u ON t.user_id = u.id
                      WHERE t.id = ? AND t.user_id = ?");
$stmt->execute([$ticket_id, $_SESSION['user_id']]);
$ticket = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$ticket) {
    header('Location: /user/tickets.php');
    exit;
}

$pdf = new TCPDF(PDF_PAGE_ORIENTATION, PDF_UNIT, PDF_PAGE_FORMAT, true, 'UTF-8', false);

$pdf->SetCreator('Otobüs Bileti Platformu');
$pdf->SetAuthor('Otobüs Bileti Platformu');
$pdf->SetTitle('Otobüs Bileti #' . $ticket_id);

$pdf->setPrintHeader(false);
$pdf->setPrintFooter(false);

$pdf->AddPage();

$pdf->SetFont('dejavusans', 'B', 20);
$pdf->Cell(0, 10, 'OTOBÜS BİLETİ', 0, 1, 'C');
$pdf->Ln(5);

$pdf->SetFont('dejavusans', '', 12);

$html = '
<table cellpadding="5" style="border: 1px solid #ccc;">
    <tr style="background-color: #f5f5f5;">
        <td colspan="2" style="text-align: center; font-weight: bold; font-size: 14pt;">
            ' . htmlspecialchars($ticket['departure_city']) . ' → ' . htmlspecialchars($ticket['destination_city']) . '
        </td>
    </tr>
    <tr>
        <td width="40%" style="font-weight: bold;">Firma:</td>
        <td width="60%">' . htmlspecialchars($ticket['company_name']) . '</td>
    </tr>
    <tr>
        <td style="font-weight: bold;">Yolcu:</td>
        <td>' . htmlspecialchars($ticket['full_name']) . '</td>
    </tr>
    <tr>
        <td style="font-weight: bold;">Kalkış:</td>
        <td>' . date('d.m.Y H:i', strtotime($ticket['departure_time'])) . '</td>
    </tr>
    <tr>
        <td style="font-weight: bold;">Varış:</td>
        <td>' . date('d.m.Y H:i', strtotime($ticket['arrival_time'])) . '</td>
    </tr>
    <tr>
        <td style="font-weight: bold;">Koltuk No:</td>
        <td style="font-size: 16pt; font-weight: bold; color: #0066cc;">' . $ticket['seat_number'] . '</td>
    </tr>
    <tr>
        <td style="font-weight: bold;">Ücret:</td>
        <td>' . number_format($ticket['total_price'], 2) . ' ₺</td>
    </tr>
    <tr>
        <td style="font-weight: bold;">Bilet No:</td>
        <td>' . $ticket_id . '</td>
    </tr>
    <tr>
        <td style="font-weight: bold;">Satın Alınma Tarihi:</td>
        <td>' . date('d.m.Y H:i', strtotime($ticket['created_at'])) . '</td>
    </tr>
</table>
';

$pdf->writeHTML($html, true, false, true, false, '');

$pdf->Ln(10);
$pdf->SetFont('dejavusans', 'I', 9);
$pdf->Cell(0, 10, 'Bu bilet elektronik ortamda oluşturulmuştur. İyi yolculuklar dileriz.', 0, 1, 'C');

$pdf->Output('bilet-' . $ticket_id . '.pdf', 'I');


