# Otobüs Bileti Satış Platformu

Modern web teknolojileri kullanılarak geliştirilmiş dinamik ve güvenli bir otobüs bileti satış platformu.

## Özellikler

- 🔐 Kullanıcı yetkilendirme sistemi (Admin, Firma Admin, Kullanıcı, Ziyaretçi)
- 🚌 Sefer yönetimi ve listeleme
- 💳 Sanal kredi ile bilet satın alma
- 🎫 PDF bilet indirme
- 🎟️ Kupon sistemi ile indirim
- ⏰ 1 saat öncesine kadar bilet iptali
- 💺 Koltuk seçimi ve rezervasyon

## Teknolojiler

- **Backend:** PHP 8.2
- **Veritabanı:** SQLite
- **Frontend:** HTML5, CSS3, Bootstrap 5
- **Container:** Docker

## Kurulum

### Docker ile Çalıştırma (Önerilen)

```bash
docker-compose up --build -d
```

Uygulama `http://localhost:8080` adresinde çalışacaktır.

### Manuel Kurulum

1. PHP 8.2 ve SQLite yüklü olmalı
2. Proje dizinine gidin
3. Veritabanını oluşturun:
```bash
php database/init.php
```
4. Web sunucusunu başlatın:
```bash
php -S localhost:8080
```

## Varsayılan Giriş Bilgileri

### Admin
- Email: admin@example.com
- Şifre: admin123

### Firma Admin (Kamil Koç)
- Email: kamilkoc@example.com
- Şifre: company123

### Kullanıcı
- Email: user@example.com
- Şifre: user123
- Bakiye: 1000₺

## Kullanıcı Rolleri ve Yetkileri

### Ziyaretçi
- Ana sayfada seferleri görüntüleme
- Sefer detaylarını inceleme
- Kayıt olma ve giriş yapma

### Kullanıcı (Yolcu)
- Bilet satın alma (sanal kredi ile)
- Koltuk seçimi
- Kupon kodu kullanma
- Biletleri PDF olarak indirme
- Kalkıştan 1 saat öncesine kadar bilet iptali
- Hesap bakiyesi görüntüleme

### Firma Admin
- Kendi firmasının seferlerini yönetme (Ekle/Düzenle/Sil)
- Firmaya özel kupon oluşturma
- Sefer raporları

### Admin
- Tüm firmaları yönetme
- Firma Admin kullanıcıları oluşturma ve atama
- Genel kuponlar oluşturma
- Sistem geneli yönetim

## Veritabanı Şeması

- **user:** Kullanıcı bilgileri
- **bus_company:** Otobüs firmaları
- **trips:** Seferler
- **tickets:** Satın alınan biletler
- **booked_seats:** Rezerve edilen koltuklar
- **coupons:** İndirim kuponları
- **user_coupons:** Kullanılan kuponlar

## Güvenlik Özellikleri

- Şifre hash'leme (password_hash)
- Session tabanlı kimlik doğrulama
- SQL injection koruması (PDO prepared statements)
- XSS koruması (htmlspecialchars)
- Rol bazlı erişim kontrolü

## Proje Yapısı

```
bus-ticket-app/
├── admin/              # Admin panel sayfaları
├── company_admin/      # Firma admin sayfaları
├── user/               # Kullanıcı sayfaları
├── includes/           # Ortak dosyalar (config, header, footer)
├── css/                # Stil dosyaları
├── database/           # Veritabanı ve init script
├── index.php           # Ana sayfa
├── login.php           # Giriş sayfası
├── register.php        # Kayıt sayfası
├── Dockerfile          # Docker yapılandırması
└── docker-compose.yml  # Docker compose yapılandırması
```

## Lisans

Bu proje eğitim amaçlı geliştirilmiştir.
