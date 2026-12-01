# Teknik Servis Operasyon Yönetim Sistemi

Zincir mağazalara teknik servis veren firmalar için geliştirilmiş web tabanlı operasyon yönetim platformu.

**Stack:** Laravel 12 · MySQL 8 · Redis · Nginx · Docker (OrbStack)

---

## Hızlı Başlangıç

### Gereksinimler

- [OrbStack](https://orbstack.dev/) (veya Docker Desktop)
- macOS / Linux

### İlk Kurulum

```bash
# 1. Repo'yu klonlayın ve klasöre girin
cd technicalServices

# 2. Tek komutla kurun
make init
```

`make init` şunları yapar:
1. Docker image'larını build eder
2. Container'ları başlatır
3. Composer bağımlılıklarını yükler
4. `.env.docker` dosyasını `.env` olarak kopyalar
5. `php artisan key:generate`
6. Migration + Seed (demo veri)

---

## Günlük Kullanım

```bash
make up           # Container'ları başlat
make down         # Container'ları durdur
make shell        # App container bash
make migrate      # Migration çalıştır
make migrate-fresh # DB sıfırla + seed
make logs         # Tüm logları izle
make tinker       # Laravel Tinker
make cache-clear  # Cache temizle
```

---

## Erişim Bilgileri

| Servis    | Adres                    |
|-----------|--------------------------|
| Web Panel | http://localhost:8080    |
| MySQL     | localhost:3306           |
| Redis     | localhost:6379           |

**Admin Hesabı:**
- E-posta: `admin@teknikservis.test` (şifre `Demo1234!`)
- Diğer demo hesaplar: `operasyon@teknikservis.test`, `depo@teknikservis.test`

---

## Modüller

| Modül | Açıklama |
|-------|----------|
| **Taşeron Yönetimi** | Firma kartları, sözleşmeler, teknik personel, ödeme takibi, performans raporu |
| **İş Emri Yönetimi** | Arıza/bakım iş emirleri, 6 aşamalı durum, SLA, kapanış raporu, fotoğraf |
| **Depo & Stok** | Malzeme kartları, stok giriş/çıkış, depolar arası transfer, kritik stok uyarısı |
| **Raporlama** | İş emri raporu, taşeron performansı, stok tüketim, CSV export |
| **Kullanıcı & Rol** | 5 farklı rol, yetkilendirme, audit log, oturum yönetimi |

## Roller

| Rol | Yetki |
|-----|-------|
| `admin` | Tam erişim |
| `ops_manager` | İş emirleri + taşeron yönetimi |
| `warehouse` | Stok ve depo işlemleri |
| `technician` | Kendi iş emirleri |
| `subcontractor` | Taşeron firması erişimi |

---

## Proje Yapısı

```
technicalServices/
├── docker-compose.yml            # Servis tanımları
├── Makefile                      # Kısa komutlar
├── .env.docker                   # Docker ortam değişkenleri
├── docker/
│   ├── php/Dockerfile            # PHP 8.3-FPM image
│   ├── php/local.ini             # PHP ayarları
│   ├── nginx/nginx.conf          # Nginx config
│   └── mysql/my.cnf              # MySQL config
├── app/
│   ├── Http/Controllers/Web/     # 11 controller
│   ├── Models/                   # 16 Eloquent model
│   └── Providers/
│       └── AppServiceProvider.php # Gates & yetkilendirme
├── database/
│   ├── migrations/               # 6 migration dosyası
│   └── seeders/DatabaseSeeder.php
├── resources/views/
│   ├── layouts/app.blade.php     # Ana layout (sidebar + topbar)
│   ├── auth/login.blade.php
│   ├── dashboard.blade.php
│   ├── work-orders/              # 5 view
│   ├── subcontractors/           # 5 view
│   ├── locations/                # 4 view
│   ├── warehouses/               # 4 view
│   ├── materials/                # 4 view
│   ├── stock-movements/          # 2 view
│   ├── stock-transfers/          # 3 view
│   ├── reports/                  # 4 view
│   └── users/                    # 4 view
└── routes/web.php
```

---

## Veritabanı Şeması (Tablolar)

- `roles`, `users` — Kullanıcı ve rol yönetimi
- `subcontractors`, `subcontractor_technicians`, `subcontractor_payments` — Taşeron
- `locations` — mağazalar
- `work_orders`, `work_order_status_logs`, `work_order_attachments` — İş emirleri
- `warehouses`, `materials`, `stock_levels`, `stock_movements` — Stok
- `stock_transfers`, `stock_transfer_items` — Depolar arası transfer
- `audit_logs`, `notifications` — Sistem kayıtları

---

## Kapsam Dışı (Sonraki Aşamalar)

- Muhasebe / ERP entegrasyonu
- e-Fatura entegrasyonu
- SMS/e-posta bildirimi (yapı hazır, gateway bağlantısı yok)
- Mobil native uygulama (WebView üzerinden erişim mevcut)
