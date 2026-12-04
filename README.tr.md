# SiteShifter

**WordPress sitelerini güvenle taşı.** Hazırlayan: [Serhan Demirel](https://serhandemirel.com)

[English](README.md) · [İndir](https://github.com/serhanco/SiteShifter/releases/latest) · [Değişiklikler](CHANGELOG.md) · [Katkı](CONTRIBUTING.md) · [Güvenlik](SECURITY.md)

SiteShifter bir WordPress sitesini herhangi bir sunucudan (localhost, GoDaddy, Hostinger, cPanel/hPanel, VPS) yenisine taşır, alan adı değişse de. Taşımayı bozabilecek her şeyi taşıma *başlamadan önce* denetler. GPL lisanslı, ücretsiz bir yazılımdır.

Aynı motoru kullanan üç biçimi vardır:

| Biçim | Ne zaman | Nereden |
|---|---|---|
| **WordPress eklentisi** | İki sitede de WordPress'e girebiliyorsan. | [Sürümler](https://github.com/serhanco/SiteShifter/releases/latest) sayfasından `siteshifter.zip` |
| **`installer.php`** | Yeni sunucuda henüz WordPress yoksa ya da elinde yalnızca SQL dökümü ve zip varsa. | [Sürümler](https://github.com/serhanco/SiteShifter/releases/latest) sayfasından `installer.php` |
| **Komut satırı (CLI / WP-CLI)** | SSH erişimin varsa. | bu depo |

Gereksinimler: PHP 7.4 veya üstü, MySQL 5.7+ ya da MariaDB 10.4+ önerilir, WordPress 5.8 veya üstü. Multisite tanınır ama henüz desteklenmez.

## Neler yapar

- **Taşımadan önce denetler.** PHP sürümü ve eklentileri, bellek, zaman sınırları, yükleme sınırları, disk alanı, veritabanı sürümü ve karşılaştırma (collation) uyumu, dosya izinleri, yolu sabit yazılmış önbellek ve güvenlik duvarı dosyaları, yeni adresin DNS ve SSL durumu, alan adına bağlı lisansları olan eklentiler (Elementor Pro, WP Rocket, ACF Pro, WPML, Gravity Forms vb.). Her madde *engel*, *uyarı* ya da *tamam* olarak gösterilir, böylece taşıma yarıda kalmaz.
- **Güvenli adres değişikliği.** Eski adresi tüm tablolarda değiştirir: düz, `www`, protokolsüz, JSON içinde kaçışlı (Elementor, blok düzenleyici) ve URL kodlu biçimler ile sunucu yolları. Serileştirilmiş PHP verisi bir ayrıştırıcıyla yeniden yazılır, nesne oluşturulmaz, metin uzunlukları yeniden hesaplanır.
- **https, proxy ve www.** Yeni adres `https://` ise tüm `http://` ve `www` biçimleri bu adrese dönüşür. Cloudflare ya da başka bir proxy/CDN arkasındaki sitelere `wp-config.php` içine küçük bir blok eklenir, böylece WordPress https'i doğru görür.
- **Canlı yüzdeyle, kaldığı yerden süren adımlar.** Dışa aktarma, içe aktarma ve transfer kısa adımlarla çalışır, düşük PHP zaman sınırları sorun olmaz.
- **Geri alma.** Değiştir (Replace) modu, sen silene kadar önceki tabloları ve dosyaları saklar.
- **Taşımadan sonra doğrulama.** Eski adresin hâlâ geçtiği her yer tablo ve sütunuyla listelenir, satır sayıları karşılaştırılır.

## WordPress eklentisi

1. [Son sürümden](https://github.com/serhanco/SiteShifter/releases/latest) `siteshifter.zip` dosyasını indir.
2. WordPress'te **Eklentiler > Yeni Ekle > Eklenti Yükle** yolunu izle, zip'i seç ve etkinleştir.
3. Yönetim menüsünde **SiteShifter**'ı aç.

Orada yapabileceklerin:

- **Dışa aktar:** her şey, yalnızca yapı, yalnızca ayarlar, yalnızca içerik ya da kendi seçimin. Önce boyut denetimi yapılır; çok büyük bir uploads klasörünü elle taşımak önerilebilir.
- **İçe aktar:** önce deneme (dry run), sonra *Değiştir* modu (site paketin aynısı olur, geri alınabilir) ya da *Birleştir* modu (var olan kalır, yeni olan eklenir, çakışmalara sen karar verirsin).
- **İndirmeden taşı:** başka bir siteden 30 dakikalık bir bağlantıyla paket çek, paketleri kendi **Google Drive**'ında sakla ya da 24 saatlik, salt okunur bir klon anahtarıyla başka bir SiteShifter sitesini **klonla**.
- **Adres değiştir:** mevcut sitenin adresini yedek ve geri almayla değiştir.
- **Paketler** ve **Kontroller ve geçmiş** ekranları.

Arayüz Türkçe ve İngilizcedir. Başka diller bir `.po` dosyasıyla eklenebilir.

## installer.php

Henüz WordPress olmayan bir sunucuda kullanılır.

1. `installer.php` dosyasını ve bir SiteShifter paketini ya da kendi SQL dökümün ile zip'ini (örneğin cPanel'den aldığın) yeni sitenin klasörüne yükle.
2. Tarayıcıda `https://yeni-alan-adi.com/installer.php` adresini aç.
3. Yeni veritabanı bilgilerini ve adresi gir, üç adımı izle.

Zip'inde WordPress çekirdek dosyaları yoksa wordpress.org'dan indirilir. İş bitince `installer.php` dosyasını sil.

## Komut satırı

```bash
git clone https://github.com/serhanco/SiteShifter.git && cd SiteShifter && composer install --no-dev

# eski sunucuda
bin/siteshifter export --path=/var/www/eski-site --out=site.zip

# yeni sunucuda
bin/siteshifter preflight --dir=/var/www/yeni-site --zip=site.zip --url=https://yeni-alan-adi.com \
    --db-name=yeni_db --db-user=yeni_kullanici --db-pass=sifre
bin/siteshifter install   --dir=/var/www/yeni-site --zip=site.zip --url=https://yeni-alan-adi.com \
    --db-name=yeni_db --db-user=yeni_kullanici --db-pass=sifre

# yalnızca mevcut bir sitenin adresini değiştir
bin/siteshifter replace --path=/var/www/site --from=http://eski.test --to=https://yeni.com

# DNS yeni sunucuyu gösterince canlı siteyi denetle (Cloudflare, SSL, yönlendirme, karışık içerik)
bin/siteshifter check --url=https://yeni.com
```

`bin/siteshifter help` tüm seçenekleri listeler. WP-CLI ile: `wp --require=/yol/SiteShifter/wp-cli.php siteshifter export|replace|preflight`. Eklenti etkinse `wp siteshifter-cloud` ve `wp siteshifter-clone` komutları da vardır.

### Yeni sunucuda neler olur

`backup` (mevcut tablolar yeniden adlandırılır, `wp-config.php` saklanır) → `extract` → `core` → `config` → `import` → `replace` → `finalize` (eski adresli önbellekler temizlenir, sunucuya özgü drop-in'ler kapatılır, `.user.ini` ve `.htaccess` yolları düzeltilir) → `verify`. Her adım kaldığı yerden sürdürülebilir; biri başarısız olursa önceki tablolar ve `wp-config.php` geri yüklenebilir.

## Gizlilik ve harici hizmetler

SiteShifter sen istemedikçe hiçbir yere veri göndermez. Bağlandığı yerler:

- **Google Drive:** yalnızca eklentide kendi Google hesabını bağlarsan. Yalnızca SiteShifter'ın oluşturduğu dosyaları görebilir (`drive.file` izni). [Gizlilik politikası](https://serhandemirel.com/siteshifter/privacy).
- **wordpress.org:** yalnızca zip'inde WordPress çekirdeği yoksa, çekirdeği indirmek için.
- **Diğer siten:** transfer bağlantısı ya da klon anahtarı kullandığında.
- **Yeni adresin:** canlı site denetimini çalıştırdığında.

Bir paket veritabanını (parola özetleri dahil) ve `wp-config.php` dosyasını içerir. Paketi kimseyle paylaşma ve iş bitince sil.

## Geliştirme

Komutlar ve kod düzeni için [CONTRIBUTING.md](CONTRIBUTING.md) dosyasına bak.

## Lisans

WordPress gibi [GPL-2.0-or-later](LICENSE).

SiteShifter'ı [Serhan Demirel](https://serhandemirel.com) yapar.
