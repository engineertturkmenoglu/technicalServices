<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Material;
use App\Models\Role;
use App\Models\StockLevel;
use App\Models\StockMovement;
use App\Models\StockTransfer;
use App\Models\StockTransferItem;
use App\Models\Subcontractor;
use App\Models\SubcontractorPayment;
use App\Models\SubcontractorTechnician;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WorkOrder;
use App\Models\WorkOrderStatusLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Demo verisi: kurgusal "Kent Market" zincirine hizmet veren bir teknik servis firması.
 * Son 90 güne yayılmış iş emirleri (tüm durumlar, SLA aşımları, durum geçmişi), taşeronlar,
 * teknisyenler, hakedişler, depolar, stok hareketleri ve transferler.
 *
 * Demo hesaplar (şifre: Demo1234!):
 *   admin@teknikservis.test      Yönetici
 *   operasyon@teknikservis.test  Operasyon Sorumlusu
 *   depo@teknikservis.test       Depo Sorumlusu
 */
class DatabaseSeeder extends Seeder
{
    private const PASSWORD = 'Demo1234!';

    public function run(): void
    {
        mt_srand(20260101);
        Model::unguarded(fn () => DB::transaction(fn () => $this->seed()));
    }

    private function seed(): void
    {
        $now = Carbon::now();

        // ---------------------------------------------------------------- roller ve kullanıcılar
        $roles = [];
        foreach ([
            [Role::ADMIN, 'Yönetici', 'Tam yetki'],
            [Role::OPS_MANAGER, 'Operasyon Sorumlusu', 'İş emirleri ve taşeron yönetimi'],
            [Role::WAREHOUSE, 'Depo Sorumlusu', 'Stok ve malzeme yönetimi'],
            [Role::TECHNICIAN, 'Teknisyen', 'Kendi iş emirleri'],
            [Role::SUBCONTRACTOR, 'Taşeron Kullanıcı', 'Taşeron firması iş emirleri'],
        ] as [$name, $display, $desc]) {
            $roles[$name] = Role::firstOrCreate(['name' => $name], ['display_name' => $display, 'description' => $desc]);
        }

        $user = fn (string $email, string $name, string $role, string $phone) => User::updateOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => Hash::make(self::PASSWORD), 'role_id' => $roles[$role]->id,
             'phone' => $phone, 'is_active' => true, 'email_verified_at' => $now]
        );

        $admin = $user('admin@teknikservis.test', 'Selin Aydın', Role::ADMIN, '05001112233');
        $ops = $user('operasyon@teknikservis.test', 'Burak Demir', Role::OPS_MANAGER, '05002223344');
        $ops2 = $user('operasyon2@teknikservis.test', 'Elif Koç', Role::OPS_MANAGER, '05002224455');
        $depo = $user('depo@teknikservis.test', 'Murat Şahin', Role::WAREHOUSE, '05003334455');
        $creators = [$ops, $ops, $ops2, $admin];

        // ---------------------------------------------------------------- mağazalar (kurgusal zincir)
        $stores = [
            ['Kent Market - Kadıköy Moda', 'KM-IST-001', 'İstanbul', 'Kadıköy', 40.9870, 29.0260],
            ['Kent Market - Üsküdar Merkez', 'KM-IST-002', 'İstanbul', 'Üsküdar', 41.0260, 29.0150],
            ['Kent Market - Beşiktaş Çarşı', 'KM-IST-003', 'İstanbul', 'Beşiktaş', 41.0430, 29.0070],
            ['Kent Market - Ataşehir', 'KM-IST-004', 'İstanbul', 'Ataşehir', 40.9920, 29.1240],
            ['Kent Market - Bakırköy', 'KM-IST-005', 'İstanbul', 'Bakırköy', 40.9800, 28.8720],
            ['Kent Market - Şişli Mecidiyeköy', 'KM-IST-006', 'İstanbul', 'Şişli', 41.0670, 28.9950],
            ['Kent Market - Çankaya Kızılay', 'KM-ANK-001', 'Ankara', 'Çankaya', 39.9200, 32.8540],
            ['Kent Market - Keçiören', 'KM-ANK-002', 'Ankara', 'Keçiören', 39.9810, 32.8640],
            ['Kent Market - Yenimahalle', 'KM-ANK-003', 'Ankara', 'Yenimahalle', 39.9700, 32.8100],
            ['Kent Market - Etimesgut', 'KM-ANK-004', 'Ankara', 'Etimesgut', 39.9560, 32.6750],
            ['Kent Market - Konak', 'KM-IZM-001', 'İzmir', 'Konak', 38.4190, 27.1290],
            ['Kent Market - Bornova', 'KM-IZM-002', 'İzmir', 'Bornova', 38.4630, 27.2160],
        ];
        $locations = [];
        foreach ($stores as $i => [$name, $code, $city, $district, $lat, $lng]) {
            $locations[] = Location::updateOrCreate(['code' => $code], [
                'name' => $name, 'city' => $city, 'district' => $district,
                'address' => $district.' Mah. Örnek Cad. No:'.(10 + $i * 7).', '.$city,
                'latitude' => $lat, 'longitude' => $lng,
                'contact_name' => ['Ayşe Yıldız', 'Mehmet Arslan', 'Zeynep Kaya', 'Can Öztürk'][$i % 4].' (Mağaza Müdürü)',
                'contact_phone' => '0530'.str_pad((string) (1000000 + $i * 13579), 7, '0', STR_PAD_LEFT),
                'is_active' => true,
            ]);
        }

        // ---------------------------------------------------------------- depolar ve malzemeler
        $warehouses = [
            'central' => Warehouse::updateOrCreate(['code' => 'WH-001'], ['name' => 'Merkez Depo', 'type' => 'central', 'city' => 'İstanbul', 'address' => 'Tuzla OSB, İstanbul', 'manager_id' => $depo->id, 'is_active' => true]),
            'ist' => Warehouse::updateOrCreate(['code' => 'WH-002'], ['name' => 'İstanbul Bölge Depo', 'type' => 'regional', 'city' => 'İstanbul', 'address' => 'Ümraniye, İstanbul', 'manager_id' => $depo->id, 'is_active' => true]),
            'ank' => Warehouse::updateOrCreate(['code' => 'WH-003'], ['name' => 'Ankara Bölge Depo', 'type' => 'regional', 'city' => 'Ankara', 'address' => 'Ostim, Ankara', 'manager_id' => $depo->id, 'is_active' => true]),
            'izm' => Warehouse::updateOrCreate(['code' => 'WH-004'], ['name' => 'İzmir Saha Deposu', 'type' => 'field', 'city' => 'İzmir', 'address' => 'Bornova, İzmir', 'manager_id' => $depo->id, 'is_active' => true]),
        ];
        $cityWarehouse = ['İstanbul' => $warehouses['ist'], 'Ankara' => $warehouses['ank'], 'İzmir' => $warehouses['izm']];

        $materialDefs = [
            ['MAT-001', 'Sigorta 16A', 'Elektrik', 'adet'],
            ['MAT-002', 'Kablo NYM 3x2.5', 'Elektrik', 'metre'],
            ['MAT-003', 'LED Panel 60x60', 'Elektrik', 'adet'],
            ['MAT-004', 'Kaçak Akım Rölesi 40A', 'Elektrik', 'adet'],
            ['MAT-005', 'Split Klima Filtresi', 'Klima', 'adet'],
            ['MAT-006', 'Soğutucu Gaz R410A', 'Klima', 'kg'],
            ['MAT-007', 'Klima Kapasitörü 35µF', 'Klima', 'adet'],
            ['MAT-008', 'Reyon Dolabı Fan Motoru', 'Soğutma', 'adet'],
            ['MAT-009', 'Soğutucu Termostat', 'Soğutma', 'adet'],
            ['MAT-010', 'Musluk Contası', 'Tesisat', 'adet'],
            ['MAT-011', 'PPR Boru 20mm', 'Tesisat', 'metre'],
            ['MAT-012', 'Otomatik Kapı Sensörü', 'Kapı & Kepenk', 'adet'],
            ['MAT-013', 'Kepenk Motoru', 'Kapı & Kepenk', 'adet'],
            ['MAT-014', 'Yangın Tüpü 6kg', 'Güvenlik', 'adet'],
        ];
        $materials = [];
        foreach ($materialDefs as [$code, $name, $cat, $unit]) {
            $materials[$code] = Material::updateOrCreate(['code' => $code], ['name' => $name, 'category' => $cat, 'unit' => $unit, 'is_active' => true]);
        }
        $byCategory = collect($materials)->groupBy('category');

        // ---------------------------------------------------------------- taşeronlar, teknisyenler, hakedişler
        $subDefs = [
            ['Anadolu Teknik Hizmetler Ltd.', '3810456721', 'Kadıköy', 'Hakan Yılmaz', ['İstanbul'], ['Elektrik', 'Klima', 'Soğutma'], 'active'],
            ['Başkent Elektrik ve Klima', '4920571832', 'Çankaya', 'Oğuz Kara', ['Ankara'], ['Elektrik', 'Klima'], 'active'],
            ['Ege Soğutma Sistemleri', '5130682943', 'Bornova', 'Deniz Aksoy', ['İzmir'], ['Soğutma', 'Klima', 'Tesisat'], 'active'],
            ['Marmara Kapı & Kepenk', '6240793054', 'Ümraniye', 'Serkan Polat', ['İstanbul', 'Ankara'], ['Kapı & Kepenk', 'Tesisat', 'Güvenlik'], 'active'],
            ['Hızlı Tesisat Çözümleri', '7350804165', 'Bakırköy', 'Ali Çetin', ['İstanbul'], ['Tesisat'], 'passive'],
        ];
        $techNames = ['Emre Acar', 'Kerem Uslu', 'Yusuf Taş', 'Onur Kılıç', 'Tolga Er', 'Barış Güneş', 'Cem Yalçın', 'Furkan Doğan', 'Halil Özkan', 'İsmail Tekin', 'Volkan Bulut', 'Sinan Kurt'];
        $subs = [];
        $techs = [];
        $t = 0;
        foreach ($subDefs as $i => [$company, $tax, $office, $contact, $regions, $areas, $status]) {
            $sub = Subcontractor::updateOrCreate(['tax_number' => $tax], [
                'company_name' => $company, 'tax_office' => $office, 'contact_name' => $contact,
                'phone' => '0532'.substr($tax, 0, 7), 'email' => 'info@'.str($company)->slug()->limit(18, '').'.example',
                'address' => $office.', '.$regions[0], 'service_regions' => $regions, 'expertise_areas' => $areas,
                'contract_start' => $now->copy()->subMonths(10 + $i)->startOfMonth()->toDateString(),
                'contract_end' => $now->copy()->addMonths(2 + $i * 2)->endOfMonth()->toDateString(),
                'status' => $status, 'notes' => $status === 'passive' ? 'Sözleşme yenileme görüşmesi bekleniyor.' : null,
            ]);
            $subs[] = $sub;
            $count = $status === 'passive' ? 1 : 2 + ($i % 2);
            for ($k = 0; $k < $count; $k++, $t++) {
                $techs[$sub->id][] = SubcontractorTechnician::updateOrCreate(['phone' => '0535'.str_pad((string) (2000000 + $t * 4111), 7, '0', STR_PAD_LEFT)], [
                    'subcontractor_id' => $sub->id, 'name' => $techNames[$t % count($techNames)],
                    'email' => null, 'skills' => array_slice($areas, 0, 2), 'is_active' => true,
                ]);
            }
            for ($m = 3; $m >= 1; $m--) {
                $period = $now->copy()->subMonths($m);
                SubcontractorPayment::updateOrCreate(['subcontractor_id' => $sub->id, 'period' => $period->format('Y-m')], [
                    'amount' => 18000 + ($i * 6500) + mt_rand(0, 9000),
                    'status' => $m === 1 ? 'pending' : ($m === 2 ? 'approved' : 'paid'),
                    'due_date' => $period->copy()->addMonth()->day(15)->toDateString(),
                    'paid_at' => $m === 3 ? $period->copy()->addMonth()->day(14)->toDateString() : null,
                    'approved_by' => $m <= 2 ? $admin->id : $admin->id,
                ]);
            }
        }
        $activeSubs = array_values(array_filter($subs, fn ($s) => $s->status === 'active'));

        // ---------------------------------------------------------------- stok: alışlar
        $levels = [];   // [warehouse_id][material_id] => quantity
        $movement = function (Warehouse $wh, Material $mat, string $type, float $qty, Carbon $at, User $by, array $extra = []) use (&$levels) {
            $before = $levels[$wh->id][$mat->id] ?? 0;
            $after = str_starts_with($type, 'in_') ? $before + $qty : max(0, $before - $qty);
            $levels[$wh->id][$mat->id] = $after;
            StockMovement::create(array_merge([
                'warehouse_id' => $wh->id, 'material_id' => $mat->id, 'user_id' => $by->id, 'type' => $type,
                'quantity' => $qty, 'quantity_before' => $before, 'quantity_after' => $after,
                'created_at' => $at, 'updated_at' => $at,
            ], $extra));
        };

        $start = $now->copy()->subDays(95)->setTime(9, 0);
        $irs = 1001;
        foreach ($warehouses as $wh) {
            foreach ($materials as $mat) {
                $base = $wh->type === 'central' ? mt_rand(60, 160) : mt_rand(15, 45);
                $movement($wh, $mat, 'in_purchase', $base, $start->copy()->addHours(mt_rand(0, 48)), $depo, ['reference_no' => 'IRS-'.$irs++, 'notes' => 'Dönem başı alım']);
            }
        }

        // ---------------------------------------------------------------- iş emirleri
        $jobs = [
            'Elektrik' => ['Kasa bölümünde elektrik kesintisi', 'Aydınlatma panelleri yanmıyor', 'Kaçak akım rölesi sürekli atıyor', 'Depo bölümü priz hattı arızalı'],
            'Klima' => ['Klima soğutmuyor', 'Klima su damlatıyor', 'Klima periyodik bakımı', 'Klima dış ünite gürültü yapıyor'],
            'Soğutma' => ['Süt reyonu dolabı ısınıyor', 'Dondurucu buzlanma yapıyor', 'Soğutucu fan motoru arızası', 'Şarküteri dolabı alarm veriyor'],
            'Tesisat' => ['Personel WC su kaçağı', 'Lavabo gideri tıkalı', 'Depo bölümünde boru patlağı'],
            'Kapı & Kepenk' => ['Otomatik kapı açılmıyor', 'Kepenk motoru çalışmıyor', 'Kapı sensörü arızalı'],
            'Güvenlik' => ['Yangın tüpü periyodik kontrolü', 'Acil çıkış aydınlatması arızalı'],
        ];
        $sla = ['urgent' => 4, 'normal' => 24, 'planned' => 72];
        $logAt = function (WorkOrder $wo, ?string $from, string $to, Carbon $at, User $by, ?string $note = null) {
            WorkOrderStatusLog::create(['work_order_id' => $wo->id, 'user_id' => $by->id, 'from_status' => $from, 'to_status' => $to, 'note' => $note, 'created_at' => $at, 'updated_at' => $at]);
        };

        $seq = 1;
        $total = 64;
        for ($n = 0; $n < $total; $n++) {
            // Eskiden yeniye: son 90 gün. En yeni 12 iş emri hâlâ açık durumlarda.
            $created = $now->copy()->subDays(90)->addMinutes((int) (($n / $total) * 90 * 24 * 60))->addMinutes(mt_rand(0, 600));
            if ($created->greaterThan($now)) {
                $created = $now->copy()->subHours(mt_rand(1, 10));
            }
            $loc = $locations[mt_rand(0, count($locations) - 1)];
            $cat = array_keys($jobs)[mt_rand(0, count($jobs) - 1)];
            $title = $jobs[$cat][mt_rand(0, count($jobs[$cat]) - 1)];
            $priority = ['urgent', 'normal', 'normal', 'normal', 'planned'][mt_rand(0, 4)];
            if (str_contains($title, 'periyodik')) {
                $priority = 'planned';
            }
            $creator = $creators[mt_rand(0, count($creators) - 1)];

            $remaining = $total - $n;
            if ($remaining <= 12) {
                $status = ['pending', 'pending', 'assigned', 'assigned', 'en_route', 'started'][mt_rand(0, 5)];
            } else {
                $status = mt_rand(1, 100) <= 6 ? 'cancelled' : 'completed';
            }

            // Mağazanın şehrinde hizmet veren aktif taşeron
            $candidates = array_values(array_filter($activeSubs, fn ($s) => in_array($loc->city, $s->service_regions ?? [], true)));
            $sub = $candidates ? $candidates[mt_rand(0, count($candidates) - 1)] : $activeSubs[0];
            $tech = $techs[$sub->id][mt_rand(0, count($techs[$sub->id]) - 1)];

            $hours = $sla[$priority];
            $due = $created->copy()->addHours($hours);
            $wo = WorkOrder::create([
                'order_no' => 'IS-'.$created->format('Y').'-'.str_pad((string) $seq++, 5, '0', STR_PAD_LEFT),
                'location_id' => $loc->id, 'created_by' => $creator->id,
                'title' => $title, 'category' => $cat, 'priority' => $priority, 'status' => 'pending',
                'description' => $title.'. Mağaza müdürü tarafından bildirildi; '.($priority === 'urgent' ? 'satışı etkilediği için acil müdahale gerekiyor.' : 'uygun ilk zamanda kontrol edilmesi isteniyor.'),
                'sla_hours' => $hours, 'sla_due_at' => $due, 'sla_breached' => false,
                'created_at' => $created, 'updated_at' => $created,
            ]);
            $logAt($wo, null, 'pending', $created, $creator, 'İş emri oluşturuldu.');

            if ($status === 'pending') {
                $wo->update(['sla_breached' => $now->greaterThan($due)]);
                continue;
            }

            if ($status === 'cancelled') {
                $at = $created->copy()->addHours(mt_rand(1, 6));
                $logAt($wo, 'pending', 'cancelled', $at, $creator, 'Mağaza talebi geri çekti.');
                $wo->update(['status' => 'cancelled', 'cancel_reason' => 'Mağaza talebi geri çekti; arıza personel tarafından giderildi.', 'updated_at' => $at]);
                continue;
            }

            // Atama → yola çıkış → başlama → tamamlama
            $breach = mt_rand(1, 100) <= 18;          // ~%18 SLA aşımı
            $span = $breach ? $hours * (1.2 + mt_rand(0, 80) / 100) : $hours * (0.25 + mt_rand(0, 60) / 100);
            $assignedAt = $created->copy()->addMinutes((int) max(10, $span * 60 * 0.15));
            $enRouteAt = $assignedAt->copy()->addMinutes((int) max(10, $span * 60 * 0.2));
            $startedAt = $enRouteAt->copy()->addMinutes((int) max(15, $span * 60 * 0.25));
            $completedAt = $created->copy()->addMinutes((int) ($span * 60));

            $steps = [['pending', 'assigned', $assignedAt, $creator, $sub->company_name.' firmasına atandı.']];
            $order = ['assigned', 'en_route', 'started', 'completed'];
            $target = array_search($status, $order, true);
            if ($target >= 1) {
                $steps[] = ['assigned', 'en_route', $enRouteAt, $creator, $tech->name.' yola çıktı.'];
            }
            if ($target >= 2) {
                $steps[] = ['en_route', 'started', $startedAt, $creator, 'Teknisyen mağazaya ulaştı, çalışmaya başladı.'];
            }
            if ($target >= 3) {
                $steps[] = ['started', 'completed', $completedAt, $creator, 'Kapanış raporu girildi, mağaza onayı alındı.'];
            }

            $update = ['assigned_subcontractor_id' => $sub->id, 'assigned_technician_id' => $tech->id, 'assigned_at' => $assignedAt, 'status' => $status];
            $lastAt = $created;
            foreach ($steps as [$from, $to, $at, $by, $note]) {
                if ($at->greaterThan($now)) {
                    break;
                }
                $logAt($wo, $from, $to, $at, $by, $note);
                $lastAt = $at;
                $update['status'] = $to;
            }
            if ($update['status'] !== 'assigned' || $target >= 1) {
                $update['started_at'] = in_array($update['status'], ['started', 'completed'], true) ? $startedAt : null;
            }

            if ($update['status'] === 'completed') {
                $update['completed_at'] = $completedAt;
                $update['sla_breached'] = $completedAt->greaterThan($due);
                $update['closure_notes'] = [
                    'Elektrik' => 'Arızalı sigorta ve bağlantı klemensi değiştirildi, hat test edildi.',
                    'Klima' => 'Filtre temizlendi, gaz basıncı ölçüldü ve tamamlandı, cihaz test edildi.',
                    'Soğutma' => 'Fan motoru / termostat değiştirildi, dolap sıcaklığı 4°C\'ye indi.',
                    'Tesisat' => 'Conta ve bağlantı parçaları yenilendi, kaçak giderildi.',
                    'Kapı & Kepenk' => 'Sensör / motor değiştirildi, ayarları yapıldı.',
                    'Güvenlik' => 'Kontroller yapıldı, eksik ekipman tamamlandı.',
                ][$cat];
                $update['customer_approved_by'] = $loc->contact_name;
                $update['customer_approved_at'] = $completedAt->copy()->addMinutes(15);

                // Kullanılan malzeme: şehir deposundan çıkış
                $wh = $cityWarehouse[$loc->city];
                $pool = $byCategory->get($cat, collect())->values();
                if ($pool->isNotEmpty()) {
                    $mat = $pool[mt_rand(0, $pool->count() - 1)];
                    $qty = in_array($mat->unit, ['metre', 'kg'], true) ? mt_rand(2, 12) : mt_rand(1, 3);
                    $movement($wh, $mat, 'out_work_order', $qty, $completedAt->copy()->subMinutes(30), $depo, ['work_order_id' => $wo->id, 'notes' => $wo->order_no.' için kullanıldı']);
                }
            } else {
                $update['sla_breached'] = $now->greaterThan($due);
            }
            $update['updated_at'] = $lastAt;
            $wo->update($update);
        }

        // ---------------------------------------------------------------- ek stok hareketleri: iade, hurda, ara alımlar
        foreach ([30, 55, 75] as $d) {
            $at = $start->copy()->addDays($d)->setTime(10, 30);
            foreach (['MAT-005', 'MAT-006', 'MAT-008', 'MAT-002'] as $code) {
                $movement($warehouses['central'], $materials[$code], 'in_purchase', mt_rand(20, 60), $at, $depo, ['reference_no' => 'IRS-'.$irs++, 'notes' => 'Ara alım']);
            }
        }
        $movement($warehouses['ist'], $materials['MAT-007'], 'out_scrap', 2, $now->copy()->subDays(20), $depo, ['notes' => 'Arızalı parti, tedarikçiye bildirildi']);
        $movement($warehouses['ank'], $materials['MAT-003'], 'in_return', 3, $now->copy()->subDays(12), $depo, ['notes' => 'Kullanılmayan malzeme iadesi']);

        // ---------------------------------------------------------------- transferler
        $transfers = [
            ['central', 'ist', 'completed', 40, ['MAT-005' => 20, 'MAT-006' => 8, 'MAT-001' => 15]],
            ['central', 'ank', 'completed', 25, ['MAT-008' => 4, 'MAT-009' => 6, 'MAT-002' => 50]],
            ['central', 'izm', 'in_transit', 3, ['MAT-005' => 10, 'MAT-011' => 30]],
            ['central', 'ist', 'approved', 2, ['MAT-012' => 4, 'MAT-013' => 2]],
            ['ist', 'ank', 'pending', 1, ['MAT-014' => 5]],
        ];
        foreach ($transfers as [$from, $to, $status, $daysAgo, $items]) {
            $at = $now->copy()->subDays($daysAgo)->setTime(11, 0);
            $tr = StockTransfer::create([
                'from_warehouse_id' => $warehouses[$from]->id, 'to_warehouse_id' => $warehouses[$to]->id,
                'requested_by' => $depo->id, 'approved_by' => $status === 'pending' ? null : $admin->id,
                'status' => $status, 'transfer_date' => $at->toDateString(),
                'notes' => $warehouses[$to]->name.' ihtiyacı', 'created_at' => $at, 'updated_at' => $at,
            ]);
            foreach ($items as $code => $qty) {
                StockTransferItem::create(['transfer_id' => $tr->id, 'material_id' => $materials[$code]->id, 'quantity' => $qty]);
                if ($status === 'completed') {
                    $movement($warehouses[$from], $materials[$code], 'out_transfer', $qty, $at, $depo, ['transfer_id' => $tr->id]);
                    $movement($warehouses[$to], $materials[$code], 'in_transfer', $qty, $at->copy()->addDay(), $depo, ['transfer_id' => $tr->id]);
                }
            }
        }

        // ---------------------------------------------------------------- stok seviyeleri hareketlerden türetilir
        foreach ($warehouses as $wh) {
            foreach ($materials as $code => $mat) {
                $qty = $levels[$wh->id][$mat->id] ?? 0;
                $min = $wh->type === 'central' ? 20 : 8;
                // Birkaç kalem kritik seviyede görünsün
                if (in_array($code, ['MAT-007', 'MAT-013'], true) && $wh->type !== 'central') {
                    $min = max($min, $qty + 2);
                }
                StockLevel::updateOrCreate(['warehouse_id' => $wh->id, 'material_id' => $mat->id], ['quantity' => $qty, 'min_quantity' => $min]);
            }
        }
    }
}
