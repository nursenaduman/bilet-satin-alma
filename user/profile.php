<?php 
require_once __DIR__ . '/../includes/config.php';
requireRole('user');

$pageTitle = 'Hesabım';
include __DIR__ . '/../includes/header.php';
?>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body">
                <h4>Profil Bilgileri</h4>
                <p><strong>Ad Soyad:</strong> <?= htmlspecialchars($_SESSION['full_name']) ?></p>
                <p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['email']) ?></p>
                <p><strong>Bakiye:</strong> <?= number_format($_SESSION['balance'], 2) ?> ₺</p>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

