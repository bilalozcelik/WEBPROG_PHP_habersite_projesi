# Haber Sitesi

Bu proje, PHP ve MySQL kullanarak geliştirilmiş basit bir haber yönetim sistemi ve web sitesi uygulamasıdır. Kullanıcılar haberleri görüntüleyebilir, yönetici paneli üzerinden haber, kategori ve yazar yönetimi yapılabilir.

## Özellikler

- **Haber Yönetimi**: Haber ekleme, düzenleme, silme ve görüntüleme
- **Kategori Yönetimi**: Haber kategorilerini ekleme, düzenleme ve silme
- **Yazar Yönetimi**: Yazar bilgilerini ekleme, düzenleme ve silme
- **Admin Paneli**: Yönetim işlemleri için güvenli giriş sistemi
- **Responsive Tasarım**: Mobil uyumlu kullanıcı arayüzü
- **Veritabanı Entegrasyonu**: MySQL tabanlı veri saklama

## Gereksinimler

- PHP 7.0 veya üzeri
- MySQL 5.7 veya üzeri
- XAMPP veya benzeri yerel sunucu ortamı
- Web tarayıcı (Chrome, Firefox vb.)

## Kurulum

1. **Projeyi İndirin/Klonlayın**:
   ```bash
   git clone https://github.com/kullanici-adi/habersite.git
   cd habersite
   ```

2. **XAMPP Kurulumu**:
   - XAMPP'i indirin ve kurun (https://www.apachefriends.org/)
   - Apache ve MySQL servislerini başlatın

3. **Veritabanı Kurulumu**:
   - phpMyAdmin'e gidin (http://localhost/phpmyadmin)
   - Yeni bir veritabanı oluşturun (örneğin: `habersite`)
   - `veritabani.sql` dosyasını içe aktarın

4. **Konfigürasyon**:
   - `admin/baglanti.php` dosyasındaki veritabanı bağlantı bilgilerini düzenleyin:
     ```php
     $servername = "localhost";
     $username = "root"; // XAMPP varsayılan
     $password = ""; // XAMPP varsayılan
     $dbname = "habersite";
     ```

5. **Projeyi Çalıştırın**:
   - Dosyaları `C:\xampp\htdocs\habersite` klasörüne kopyalayın
   - Tarayıcıda `http://localhost/habersite` adresine gidin

## Kullanım

### Genel Kullanıcı
- Ana sayfada haberleri görüntüleyin
- Haber başlıklarına tıklayarak detay sayfasına gidin
- Kategorilere göre haberleri filtreleyin

### Yönetici
- `http://localhost/habersite/admin` adresine gidin
- Giriş yapın (varsayılan kullanıcı bilgileri için kod dosyalarını kontrol edin)
- Haber, kategori ve yazar yönetimini gerçekleştirin

## Dosya Yapısı

```
habersite/
├── index.php              # Ana sayfa
├── haber_detay.php        # Haber detay sayfası
├── check_db.php           # Veritabanı bağlantı kontrolü
├── veritabani.sql         # Veritabanı yapısı
├── admin/                 # Yönetim paneli
│   ├── index.php
│   ├── login.php
│   ├── haberler.php
│   └── ...
├── includes/              # Ortak dosyalar
│   ├── header.php
│   ├── footer.php
│   ├── navbar.php
│   └── db.php
└── uploads/               # Yüklenen dosyalar
```

## Güvenlik Notları

- Admin paneli şifre korumalıdır
- Veritabanı bağlantı bilgileri güvenli bir yerde saklanmalıdır
- Üretim ortamında .env dosyası kullanın
- Dosya yüklemelerini sınırlandırın

## Katkıda Bulunma

1. Bu repository'yi fork edin
2. Feature branch oluşturun (`git checkout -b feature/yeni-ozellik`)
3. Değişikliklerinizi commit edin (`git commit -am 'Yeni özellik eklendi'`)
4. Branch'inizi push edin (`git push origin feature/yeni-ozellik`)
5. Pull Request oluşturun

## Lisans

Bu proje MIT lisansı altında lisanslanmıştır. Detaylar için [LICENSE](LICENSE) dosyasına bakın.

## İletişim

Sorularınız için issue açabilir veya geliştiriciyle iletişime geçebilirsiniz.