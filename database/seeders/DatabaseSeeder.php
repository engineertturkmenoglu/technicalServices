<?php

namespace Database\Seeders;

use App\Models\Location;
use App\Models\Material;
use App\Models\Role;
use App\Models\Subcontractor;
use App\Models\SubcontractorTechnician;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\StockLevel;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Roller
        $roles = [
            ['name' => Role::ADMIN,        'display_name' => 'Yönetici',               'description' => 'Tam yetki'],
            ['name' => Role::OPS_MANAGER,  'display_name' => 'Operasyon Sorumlusu',    'description' => 'İş emirleri ve taşeron yönetimi'],
            ['name' => Role::WAREHOUSE,    'display_name' => 'Depo Sorumlusu',         'description' => 'Stok ve malzeme yönetimi'],
            ['name' => Role::TECHNICIAN,   'display_name' => 'Teknisyen',              'description' => 'Kendi iş emirleri'],
            ['name' => Role::SUBCONTRACTOR,'display_name' => 'Taşeron Kullanıcı',     'description' => 'Taşeron firması iş emirleri'],
        ];

        foreach ($roles as $roleData) {
            Role::firstOrCreate(['name' => $roleData['name']], $roleData);
        }

        // Admin kullanıcı
        $adminRole = Role::where('name', Role::ADMIN)->first();
        User::firstOrCreate(
            ['email' => 'admin@techserv.local'],
            [
                'name'      => 'Sistem Yöneticisi',
                'password'  => Hash::make('Admin123!'),
                'role_id'   => $adminRole->id,
                'phone'     => '05001234567',
                'is_active' => true,
            ]
        );

        // Örnek lokasyonlar (BİM mağazaları)
        $locations = [
            ['name' => 'BİM - Kadıköy M1',   'code' => 'BIM-KDK-001', 'city' => 'İstanbul', 'district' => 'Kadıköy',   'address' => 'Kadıköy Mah. ...'],
            ['name' => 'BİM - Üsküdar M1',   'code' => 'BIM-USK-001', 'city' => 'İstanbul', 'district' => 'Üsküdar',   'address' => 'Üsküdar Mah. ...'],
            ['name' => 'BİM - Beşiktaş M1',  'code' => 'BIM-BSK-001', 'city' => 'İstanbul', 'district' => 'Beşiktaş',  'address' => 'Beşiktaş Mah. ...'],
            ['name' => 'BİM - Ankara Çankaya','code' => 'BIM-ANK-001', 'city' => 'Ankara',   'district' => 'Çankaya',   'address' => 'Çankaya Mah. ...'],
        ];

        foreach ($locations as $loc) {
            Location::firstOrCreate(['code' => $loc['code']], $loc);
        }

        // Depolar
        $warehouses = [
            ['name' => 'Merkez Depo',       'code' => 'WH-001', 'type' => 'central',  'city' => 'İstanbul'],
            ['name' => 'İstanbul Bölge Depo','code' => 'WH-002', 'type' => 'regional', 'city' => 'İstanbul'],
            ['name' => 'Ankara Bölge Depo', 'code' => 'WH-003', 'type' => 'regional', 'city' => 'Ankara'],
        ];

        foreach ($warehouses as $wh) {
            Warehouse::firstOrCreate(['code' => $wh['code']], $wh);
        }

        // Malzemeler
        $materials = [
            ['code' => 'MAT-001', 'name' => 'Sigorta 16A',          'category' => 'Elektrik',   'unit' => 'adet'],
            ['code' => 'MAT-002', 'name' => 'Kablo NYM 3x2.5',      'category' => 'Elektrik',   'unit' => 'metre'],
            ['code' => 'MAT-003', 'name' => 'Filtre - Split Klima',  'category' => 'Klima',      'unit' => 'adet'],
            ['code' => 'MAT-004', 'name' => 'Soğutucu Gaz R410A',   'category' => 'Klima',      'unit' => 'kg'],
            ['code' => 'MAT-005', 'name' => 'Musluk Contası',        'category' => 'Tesisat',    'unit' => 'adet'],
            ['code' => 'MAT-006', 'name' => 'PPR Boru 20mm',         'category' => 'Tesisat',    'unit' => 'metre'],
        ];

        foreach ($materials as $mat) {
            Material::firstOrCreate(['code' => $mat['code']], $mat);
        }

        // Örnek stok seviyeleri
        $centralWarehouse = Warehouse::where('code', 'WH-001')->first();
        if ($centralWarehouse) {
            foreach (Material::all() as $material) {
                StockLevel::firstOrCreate(
                    ['warehouse_id' => $centralWarehouse->id, 'material_id' => $material->id],
                    ['quantity' => rand(10, 100), 'min_quantity' => 5]
                );
            }
        }

        // Örnek taşeron
        $subcontractor = Subcontractor::firstOrCreate(
            ['tax_number' => '1234567890'],
            [
                'company_name'    => 'Örnek Teknik Servis A.Ş.',
                'tax_office'      => 'Kadıköy',
                'contact_name'    => 'Ahmet Yılmaz',
                'phone'           => '05321234567',
                'email'           => 'info@ornek-teknik.com',
                'service_regions' => ['İstanbul'],
                'expertise_areas' => ['Elektrik', 'Klima'],
                'contract_start'  => '2026-01-01',
                'contract_end'    => '2026-12-31',
                'status'          => 'active',
            ]
        );

        SubcontractorTechnician::firstOrCreate(
            ['phone' => '05351234567'],
            [
                'subcontractor_id' => $subcontractor->id,
                'name'             => 'Mehmet Kaya',
                'phone'            => '05351234567',
                'skills'           => ['Elektrik', 'Klima'],
                'is_active'        => true,
            ]
        );
    }
}
