# LİYUZA Güzellik Merkezi

LİYUZA Güzellik Merkezi, güzellik salonları için hazırlanmış web tabanlı bir randevu ve yönetim sistemidir.

## Özellikler

- Modern ve mobil uyumlu arayüz
- Online randevu oluşturma
- İşlem kategorisi seçme
- Aynı işlem için aynı saat kontrolü
- Farklı işlemler için aynı saate randevu alabilme
- Admin paneli
- Randevu onaylama ve iptal etme
- Tekli randevu silme
- Tüm randevuları silme
- Galeri alanı
- Otomatik kayan müşteri yorumları
- Google Maps konum alanı
- Başarılı randevu sonrası popup bildirim

## Kullanılan Teknolojiler

- PHP
- MySQL
- HTML5
- CSS3
- JavaScript
- XAMPP

## Kurulum

1. XAMPP kurulumu yapılır.
2. Apache ve MySQL servisleri başlatılır.
3. Proje klasörü aşağıdaki dizine yerleştirilir:

C:\xampp\htdocs\liyuza

4. phpMyAdmin üzerinden SQL dosyası içe aktarılır:

database/liyuza_db.sql

5. Tarayıcıdan site açılır:

http://localhost/liyuza

## Admin Paneli

Admin giriş adresi:

http://localhost/liyuza/admin-login.php

Varsayılan giriş bilgileri:

Kullanıcı adı: admin  
Şifre: admin

## Sistem Mantığı

- Geçmiş tarihe randevu alınamaz.
- Pazar günü randevu alınamaz.
- Aynı işlem türü için aynı tarih ve saat tekrar alınamaz.
- Farklı işlem türleri aynı saat için randevu alabilir.
- Admin panelinden randevular onaylanabilir, iptal edilebilir veya silinebilir.

## Klasör Yapısı

liyuza/
- assets/css/style.css
- assets/js/app.js
- assets/img/
- database/liyuza_db.sql
- index.php
- config.php
- admin-login.php
- admin.php
- logout.php
- README.md
- .gitignore

## Not

assets/img klasörüne 1.jpg, 2.jpg, 3.jpg gibi görseller eklenerek galeri fotoğrafları değiştirilebilir.
