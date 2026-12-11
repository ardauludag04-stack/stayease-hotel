# StayEase – Otel Rezervasyon Sistemi

PHP ve MySQL ile geliştirilmiş, müşteri tarafı ve yönetim paneli olan bir otel rezervasyon sistemi. Misafirler tarih seçip oda ayırtabilir, otel yönetimi tüm rezervasyonları panelden takip edip iptal edebilir.

> Bu bir portföy çalışmasıdır. Otel adı, odalar ve fiyatlar örnektir. Arayüz İngilizcedir.

**Canlı demo:** _(https://stayease-hotel.infinityfreeapp.com/)_

![StayEase ekran görüntüsü](screenshot.png)

## Özellikler

**Misafir tarafı**
- Tarih ve kişi sayısıyla oda arama
- Oda kartları: tip, kapasite, gecelik fiyat
- Rezervasyon formu ve sunucu tarafında doğrulama (e-posta, geçerli ve ileri tarihler, oda kapasitesi)
- **Çift rezervasyon engeli:** Aynı oda için çakışan tarihlerde ikinci rezervasyon alınmaz
- Gece sayısına göre otomatik toplam fiyat ve rezervasyon numaralı onay sayfası

**Yönetim paneli**
- Yönetici girişi (şifre `password_hash` ile saklanır)
- Toplam ve onaylı rezervasyon sayıları
- Rezervasyon listesi ve tek tıkla iptal
- İptal ve çıkış işlemlerinde CSRF koruması

## Kullanılan teknolojiler

- PHP 8 (PDO, prepared statements)
- MySQL / MariaDB
- HTML, CSS, JavaScript

## Güvenlik

- Tüm sorgular prepared statement ile çalışır (SQL injection koruması)
- Ekrana basılan tüm veriler `htmlspecialchars` ile kaçırılır (XSS koruması)
- Girişte oturum kimliği yenilenir, yönetici işlemleri CSRF token ister
- Veritabanı bilgileri `db.php` dosyasında tutulur ve Git'e eklenmez

## Demo yönetici hesabı

- Kullanıcı adı: `admin`
- Şifre: `admin123`

Bu hesap herkesin paneli deneyebilmesi için açıktır. Gerçek bir otelde benzersiz bir şifre kullanılmalıdır.

## Kurulum (XAMPP)

1. XAMPP'te **Apache** ve **MySQL**'i başlatın.
2. Proje klasörünü `C:\xampp\htdocs\` içine kopyalayın.
3. `http://localhost/phpmyadmin` adresinde `stayease` adında boş bir veritabanı oluşturun.
4. Bu veritabanını seçip **Import** ile `database.sql` dosyasını içe aktarın.
5. `db.example.php` dosyasını kopyalayıp adını `db.php` yapın, veritabanı bilgilerinizi girin.
6. `http://localhost/<klasör-adı>/` adresini açın.
