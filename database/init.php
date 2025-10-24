<?php
date_default_timezone_set('Europe/Istanbul');
require_once __DIR__ . '/../includes/config.php';

$db = getDB();

$db->exec("CREATE TABLE IF NOT EXISTS Bus_Company (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT (datetime('now', 'localtime'))
)");

$db->exec("CREATE TABLE IF NOT EXISTS User (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name TEXT NOT NULL,
    email TEXT UNIQUE NOT NULL,
    password TEXT NOT NULL,
    role TEXT DEFAULT 'user',
    company_id INTEGER,
    balance REAL DEFAULT 0,
    created_at TIMESTAMP DEFAULT (datetime('now', 'localtime')),
    FOREIGN KEY (company_id) REFERENCES Bus_Company(id)
)");

$db->exec("CREATE TABLE IF NOT EXISTS Trips (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    company_id INTEGER NOT NULL,
    destination_city TEXT NOT NULL,
    departure_city TEXT NOT NULL,
    arrival_time DATETIME NOT NULL,
    departure_time DATETIME NOT NULL,
    price INTEGER NOT NULL,
    capacity INTEGER NOT NULL,
    created_at TIMESTAMP DEFAULT (datetime('now', 'localtime')),
    FOREIGN KEY (company_id) REFERENCES Bus_Company(id)
)");

$db->exec("CREATE TABLE IF NOT EXISTS Tickets (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    trip_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    total_price INTEGER NOT NULL,
    created_at TIMESTAMP DEFAULT (datetime('now', 'localtime')),
    FOREIGN KEY (trip_id) REFERENCES Trips(id),
    FOREIGN KEY (user_id) REFERENCES User(id)
)");

$db->exec("CREATE TABLE IF NOT EXISTS Booked_Seats (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    ticket_id INTEGER NOT NULL,
    seat_number INTEGER NOT NULL,
    created_at TIMESTAMP DEFAULT (datetime('now', 'localtime')),
    FOREIGN KEY (ticket_id) REFERENCES Tickets(id)
)");

$db->exec("CREATE TABLE IF NOT EXISTS Coupons (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    code TEXT UNIQUE NOT NULL,
    discount REAL NOT NULL,
    company_id INTEGER,
    usage_limit INTEGER NOT NULL,
    expire_date DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT (datetime('now', 'localtime')),
    FOREIGN KEY (company_id) REFERENCES Bus_Company(id)
)");

$db->exec("CREATE TABLE IF NOT EXISTS User_Coupons (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    coupon_id INTEGER NOT NULL,
    created_at TIMESTAMP DEFAULT (datetime('now', 'localtime')),
    FOREIGN KEY (user_id) REFERENCES User(id),
    FOREIGN KEY (coupon_id) REFERENCES Coupons(id)
)");

$adminPass = password_hash('admin123', PASSWORD_DEFAULT);
$db->exec("INSERT OR IGNORE INTO User (id, full_name, email, password, role, balance) 
           VALUES (1, 'Admin', 'admin@example.com', '$adminPass', 'admin', 0)");

$db->exec("INSERT OR IGNORE INTO Bus_Company (id, name) VALUES (1, 'Kamil Koç')");
$db->exec("INSERT OR IGNORE INTO Bus_Company (id, name) VALUES (2, 'Pamukkale')");

$companyAdminPass = password_hash('company123', PASSWORD_DEFAULT);
$db->exec("INSERT OR IGNORE INTO User (id, full_name, email, password, role, company_id, balance) 
           VALUES (2, 'Kamil Koç Yönetici', 'kamilkoc@example.com', '$companyAdminPass', 'company_admin', 1, 0)");

$userPass = password_hash('user123', PASSWORD_DEFAULT);
$db->exec("INSERT OR IGNORE INTO User (id, full_name, email, password, role, balance) 
           VALUES (3, 'Nursena Duman', 'user@example.com', '$userPass', 'user', 1000)");

$tomorrow = date('Y-m-d', strtotime('+1 day'));
$db->exec("INSERT OR IGNORE INTO Trips (id, company_id, departure_city, destination_city, departure_time, arrival_time, price, capacity) 
           VALUES (1, 1, 'İstanbul', 'Ankara', '$tomorrow 09:00', '$tomorrow 14:00', 250, 40)");
$db->exec("INSERT OR IGNORE INTO Trips (id, company_id, departure_city, destination_city, departure_time, arrival_time, price, capacity) 
           VALUES (2, 1, 'İstanbul', 'İzmir', '$tomorrow 10:00', '$tomorrow 18:00', 300, 40)");
$db->exec("INSERT OR IGNORE INTO Trips (id, company_id, departure_city, destination_city, departure_time, arrival_time, price, capacity) 
           VALUES (3, 2, 'Ankara', 'Antalya', '$tomorrow 08:00', '$tomorrow 16:00', 350, 40)");

$expireDate = date('Y-m-d', strtotime('+30 days'));
$db->exec("INSERT OR IGNORE INTO Coupons (id, code, discount, company_id, usage_limit, expire_date) 
           VALUES (1, 'KAMILKOC20', 20, 1, 100, '$expireDate')");
$db->exec("INSERT OR IGNORE INTO Coupons (id, code, discount, company_id, usage_limit, expire_date) 
           VALUES (2, 'YILBASI25', 25, NULL, 50, '$expireDate')");

echo "Veritabanı başarıyla oluşturuldu ve örnek veriler eklendi!\n";
echo "\nGiriş bilgileri:\n";
echo "Admin: admin@example.com / admin123\n";
echo "Firma Admin: kamilkoc@example.com / company123\n";
echo "Kullanıcı: user@example.com / user123\n";
?>

