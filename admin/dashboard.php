<?php 
require_once __DIR__ . '/../includes/config.php';
requireRole('admin');

$pageTitle = 'Admin Paneli';
include __DIR__ . '/../includes/header.php';

$db = getDB();
$companies = $db->query("SELECT * FROM Bus_Company ORDER BY name")->fetchAll(PDO::FETCH_ASSOC);
$companyAdmins = $db->query("SELECT u.*, b.name as company_name FROM User u 
                              LEFT JOIN Bus_Company b ON u.company_id = b.id 
                              WHERE u.role = 'company_admin' 
                              ORDER BY u.full_name")->fetchAll(PDO::FETCH_ASSOC);
?>

<h3>Admin Paneli</h3>

<div class="mb-3">
    <a href="/admin/add_company.php" class="btn btn-primary">Firma Ekle</a>
    <a href="/admin/add_company_admin.php" class="btn btn-success">Firma Admin Ekle</a>
    <a href="/admin/coupons.php" class="btn btn-warning">Genel Kuponlar</a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-body">
                <h5>Firmalar</h5>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Firma Adı</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($companies as $company): ?>
                            <tr>
                                <td><?= htmlspecialchars($company['name']) ?></td>
                                <td>
                                    <a href="/admin/edit_company.php?id=<?= $company['id'] ?>" class="btn btn-sm btn-warning">Düzenle</a>
                                    <a href="/admin/delete_company.php?id=<?= $company['id'] ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Firmayı silmek istediğinizden emin misiniz?')">Sil</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card mb-3">
            <div class="card-body">
                <h5>Firma Adminleri</h5>
                <table class="table">
                    <thead>
                        <tr>
                            <th>Ad Soyad</th>
                            <th>Firma</th>
                            <th>İşlem</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($companyAdmins as $admin): ?>
                            <tr>
                                <td><?= htmlspecialchars($admin['full_name']) ?></td>
                                <td><?= htmlspecialchars($admin['company_name']) ?></td>
                                <td>
                                    <a href="/admin/edit_company_admin.php?id=<?= $admin['id'] ?>" class="btn btn-sm btn-warning">Düzenle</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

