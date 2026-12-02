<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MultiCurrencyRetailRecord;
use App\Models\MultiCurrencyRetailParty;
use App\Models\MultiCurrencyRetailCash;
use App\Models\MultiCurrencyRetailCrew;
use App\Models\MultiCurrencyRetailSupply;
use App\Models\MultiCurrencyRetailDiary;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $owner = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Stoneworks Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3300000062',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@multi-currency-retail.test'],
            [
                'name' => 'Elena Novak Stoneworks',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+33000000621',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@multi-currency-retail.test'],
            [
                'name' => 'Jonas Vogel Stoneworks',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+33000000622',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Stoneworks',
            'legal_name' => 'Stoneworks Multi Currency Retail',
            'tagline' => 'Multi Currency Retail in Paris',
            'brand_color' => '#14532d',
            'logo_path' => 'brand/logo.svg',
            'country' => 'France',
            'city' => 'Paris',
            'currency' => 'EUR',
            'address' => '162 Rue de Rivoli, Paris, France',
            'timezone' => 'Europe/Paris',
            'locale' => 'fr_FR',
            'company_phone' => '+3300000062',
            'company_email' => 'hello@multi-currency-retail.test',
            'whatsapp' => '3300000062',
            'service_area' => 'Paris, France',
            'tax_name' => 'TVA',
            'tax_rate' => '20',
            'invoice_prefix' => 'STON-0062',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MultiCurrencyRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Multi Currency Retail record 1 · Elena Novak Stoneworks · Stoneworks'],
            [
                'counter_name' => 'Multi Currency Retail record 1 · Elena Novak Stoneworks · Stoneworks',
                'sku_code' => 'Paris SKU 1',
                'aisle_code' => 'Paris Aisle 1',
                'floor_note' => 'Multi Currency Retail record 1 · Elena Novak Stoneworks · Stoneworks is a retail row for Stoneworks in Paris, France. The amount on this row is 1218.00 EUR. It belongs on the Multi Currency Retail book and is not reused by another application.',
                'due_on' => '2026-12-09',
                'renewal_on' => '2026-12-09'
            ]
        );
        MultiCurrencyRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Multi Currency Retail record 2 · Jonas Vogel Stoneworks · Stoneworks'],
            [
                'counter_name' => 'Multi Currency Retail record 2 · Jonas Vogel Stoneworks · Stoneworks',
                'sku_code' => 'Paris SKU 2',
                'aisle_code' => 'Paris Aisle 2',
                'floor_note' => 'Multi Currency Retail record 2 · Jonas Vogel Stoneworks · Stoneworks is a retail row for Stoneworks in Paris, France. The amount on this row is 1242.00 EUR. It belongs on the Multi Currency Retail book and is not reused by another application.',
                'due_on' => '2026-12-10',
                'renewal_on' => '2026-12-10'
            ]
        );
        MultiCurrencyRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Multi Currency Retail record 3 · Ines Novak Stoneworks · Stoneworks'],
            [
                'counter_name' => 'Multi Currency Retail record 3 · Ines Novak Stoneworks · Stoneworks',
                'sku_code' => 'Paris SKU 3',
                'aisle_code' => 'Paris Aisle 3',
                'floor_note' => 'Multi Currency Retail record 3 · Ines Novak Stoneworks · Stoneworks is a retail row for Stoneworks in Paris, France. The amount on this row is 1266.00 EUR. It belongs on the Multi Currency Retail book and is not reused by another application.',
                'due_on' => '2026-12-11',
                'renewal_on' => '2026-12-11'
            ]
        );
        MultiCurrencyRetailRecord::query()->updateOrCreate(
            ['counter_name' => 'Multi Currency Retail record 4 · Hugo Vogel Stoneworks · Stoneworks'],
            [
                'counter_name' => 'Multi Currency Retail record 4 · Hugo Vogel Stoneworks · Stoneworks',
                'sku_code' => 'Paris SKU 4',
                'aisle_code' => 'Paris Aisle 4',
                'floor_note' => 'Multi Currency Retail record 4 · Hugo Vogel Stoneworks · Stoneworks is a retail row for Stoneworks in Paris, France. The amount on this row is 1290.00 EUR. It belongs on the Multi Currency Retail book and is not reused by another application.',
                'due_on' => '2026-12-12',
                'renewal_on' => '2026-12-12'
            ]
        );
        MultiCurrencyRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Multi Currency Retail party 1 · Greta Novak Stoneworks · Stoneworks'],
            [
                'shopper_name' => 'Multi Currency Retail party 1 · Greta Novak Stoneworks · Stoneworks',
                'loyalty_code' => 'Paris Loyalty code 1',
                'visit_count' => 64,
                'last_visit_on' => '2026-12-09',
                'credit_ok' => true,
                'opened_on' => '2026-12-09'
            ]
        );
        MultiCurrencyRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Multi Currency Retail party 2 · Luca Vogel Stoneworks · Stoneworks'],
            [
                'shopper_name' => 'Multi Currency Retail party 2 · Luca Vogel Stoneworks · Stoneworks',
                'loyalty_code' => 'Paris Loyalty code 2',
                'visit_count' => 69,
                'last_visit_on' => '2026-12-10',
                'credit_ok' => false,
                'opened_on' => '2026-12-10'
            ]
        );
        MultiCurrencyRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Multi Currency Retail party 3 · Freya Novak Stoneworks · Stoneworks'],
            [
                'shopper_name' => 'Multi Currency Retail party 3 · Freya Novak Stoneworks · Stoneworks',
                'loyalty_code' => 'Paris Loyalty code 3',
                'visit_count' => 74,
                'last_visit_on' => '2026-12-11',
                'credit_ok' => true,
                'opened_on' => '2026-12-11'
            ]
        );
        MultiCurrencyRetailParty::query()->updateOrCreate(
            ['shopper_name' => 'Multi Currency Retail party 4 · Mateo Vogel Stoneworks · Stoneworks'],
            [
                'shopper_name' => 'Multi Currency Retail party 4 · Mateo Vogel Stoneworks · Stoneworks',
                'loyalty_code' => 'Paris Loyalty code 4',
                'visit_count' => 79,
                'last_visit_on' => '2026-12-12',
                'credit_ok' => false,
                'opened_on' => '2026-12-12'
            ]
        );
        MultiCurrencyRetailCash::query()->updateOrCreate(
            ['money_title' => 'Multi Currency Retail cash 1 · Clara Novak Stoneworks · Stoneworks'],
            [
                'money_title' => 'Multi Currency Retail cash 1 · Clara Novak Stoneworks · Stoneworks',
                'issued_on' => '2026-12-09',
                'net_amount' => 1240.00,
                'paid_amount' => 1240.00,
                'late_fee' => 1240.00,
                'approved_flag' => true
            ]
        );
        MultiCurrencyRetailCash::query()->updateOrCreate(
            ['money_title' => 'Multi Currency Retail cash 2 · Soren Vogel Stoneworks · Stoneworks'],
            [
                'money_title' => 'Multi Currency Retail cash 2 · Soren Vogel Stoneworks · Stoneworks',
                'issued_on' => '2026-12-10',
                'net_amount' => 1264.00,
                'paid_amount' => 1264.00,
                'late_fee' => 1264.00,
                'approved_flag' => false
            ]
        );
        MultiCurrencyRetailCash::query()->updateOrCreate(
            ['money_title' => 'Multi Currency Retail cash 3 · Petra Novak Stoneworks · Stoneworks'],
            [
                'money_title' => 'Multi Currency Retail cash 3 · Petra Novak Stoneworks · Stoneworks',
                'issued_on' => '2026-12-11',
                'net_amount' => 1288.00,
                'paid_amount' => 1288.00,
                'late_fee' => 1288.00,
                'approved_flag' => true
            ]
        );
        MultiCurrencyRetailCash::query()->updateOrCreate(
            ['money_title' => 'Multi Currency Retail cash 4 · Nolan Vogel Stoneworks · Stoneworks'],
            [
                'money_title' => 'Multi Currency Retail cash 4 · Nolan Vogel Stoneworks · Stoneworks',
                'issued_on' => '2026-12-12',
                'net_amount' => 1312.00,
                'paid_amount' => 1312.00,
                'late_fee' => 1312.00,
                'approved_flag' => false
            ]
        );
        MultiCurrencyRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Currency Retail crew 1 · Elena Novak Stoneworks · Stoneworks'],
            [
                'crew_name' => 'Multi Currency Retail crew 1 · Elena Novak Stoneworks · Stoneworks',
                'shift_name' => 'open',
                'hired_on' => '2026-12-09',
                'active_crew' => true,
                'skill_name' => 'Elena Novak Stoneworks',
                'overtime_ok' => true
            ]
        );
        MultiCurrencyRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Currency Retail crew 2 · Jonas Vogel Stoneworks · Stoneworks'],
            [
                'crew_name' => 'Multi Currency Retail crew 2 · Jonas Vogel Stoneworks · Stoneworks',
                'shift_name' => 'mid',
                'hired_on' => '2026-12-10',
                'active_crew' => false,
                'skill_name' => 'Jonas Vogel Stoneworks',
                'overtime_ok' => false
            ]
        );
        MultiCurrencyRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Currency Retail crew 3 · Ines Novak Stoneworks · Stoneworks'],
            [
                'crew_name' => 'Multi Currency Retail crew 3 · Ines Novak Stoneworks · Stoneworks',
                'shift_name' => 'close',
                'hired_on' => '2026-12-11',
                'active_crew' => true,
                'skill_name' => 'Ines Novak Stoneworks',
                'overtime_ok' => true
            ]
        );
        MultiCurrencyRetailCrew::query()->updateOrCreate(
            ['crew_name' => 'Multi Currency Retail crew 4 · Hugo Vogel Stoneworks · Stoneworks'],
            [
                'crew_name' => 'Multi Currency Retail crew 4 · Hugo Vogel Stoneworks · Stoneworks',
                'shift_name' => 'night',
                'hired_on' => '2026-12-12',
                'active_crew' => false,
                'skill_name' => 'Hugo Vogel Stoneworks',
                'overtime_ok' => false
            ]
        );
        MultiCurrencyRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Currency Retail supply 1 · Greta Novak Stoneworks · Stoneworks'],
            [
                'supplier_name' => 'Multi Currency Retail supply 1 · Greta Novak Stoneworks · Stoneworks',
                'sku_code' => 'Paris Supplier SKU 1',
                'next_delivery' => '2026-12-09',
                'min_order' => 64,
                'quality_ok' => true,
                'supply_note' => 'Multi Currency Retail supply 1 · Greta Novak Stoneworks · Stoneworks is a retail row for Stoneworks in Paris, France. The amount on this row is 1262.00 EUR. It belongs on the Suppliers · Multi Currency Retail book and is not reused by another application.'
            ]
        );
        MultiCurrencyRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Currency Retail supply 2 · Luca Vogel Stoneworks · Stoneworks'],
            [
                'supplier_name' => 'Multi Currency Retail supply 2 · Luca Vogel Stoneworks · Stoneworks',
                'sku_code' => 'Paris Supplier SKU 2',
                'next_delivery' => '2026-12-10',
                'min_order' => 69,
                'quality_ok' => false,
                'supply_note' => 'Multi Currency Retail supply 2 · Luca Vogel Stoneworks · Stoneworks is a retail row for Stoneworks in Paris, France. The amount on this row is 1286.00 EUR. It belongs on the Suppliers · Multi Currency Retail book and is not reused by another application.'
            ]
        );
        MultiCurrencyRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Currency Retail supply 3 · Freya Novak Stoneworks · Stoneworks'],
            [
                'supplier_name' => 'Multi Currency Retail supply 3 · Freya Novak Stoneworks · Stoneworks',
                'sku_code' => 'Paris Supplier SKU 3',
                'next_delivery' => '2026-12-11',
                'min_order' => 74,
                'quality_ok' => true,
                'supply_note' => 'Multi Currency Retail supply 3 · Freya Novak Stoneworks · Stoneworks is a retail row for Stoneworks in Paris, France. The amount on this row is 1310.00 EUR. It belongs on the Suppliers · Multi Currency Retail book and is not reused by another application.'
            ]
        );
        MultiCurrencyRetailSupply::query()->updateOrCreate(
            ['supplier_name' => 'Multi Currency Retail supply 4 · Mateo Vogel Stoneworks · Stoneworks'],
            [
                'supplier_name' => 'Multi Currency Retail supply 4 · Mateo Vogel Stoneworks · Stoneworks',
                'sku_code' => 'Paris Supplier SKU 4',
                'next_delivery' => '2026-12-12',
                'min_order' => 79,
                'quality_ok' => false,
                'supply_note' => 'Multi Currency Retail supply 4 · Mateo Vogel Stoneworks · Stoneworks is a retail row for Stoneworks in Paris, France. The amount on this row is 1334.00 EUR. It belongs on the Suppliers · Multi Currency Retail book and is not reused by another application.'
            ]
        );
        MultiCurrencyRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Currency Retail diary 1 · Clara Novak Stoneworks · Stoneworks'],
            [
                'entry_title' => 'Multi Currency Retail diary 1 · Clara Novak Stoneworks · Stoneworks',
                'happened_at' => '2026-12-09 08:15:00',
                'witness_name' => 'Clara Novak Stoneworks',
                'minutes_spent' => 64,
                'cost_impact' => 1273.00,
                'next_step' => 'Paris Next step 1'
            ]
        );
        MultiCurrencyRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Currency Retail diary 2 · Soren Vogel Stoneworks · Stoneworks'],
            [
                'entry_title' => 'Multi Currency Retail diary 2 · Soren Vogel Stoneworks · Stoneworks',
                'happened_at' => '2026-12-10 09:15:00',
                'witness_name' => 'Soren Vogel Stoneworks',
                'minutes_spent' => 69,
                'cost_impact' => 1297.00,
                'next_step' => 'Paris Next step 2'
            ]
        );
        MultiCurrencyRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Currency Retail diary 3 · Petra Novak Stoneworks · Stoneworks'],
            [
                'entry_title' => 'Multi Currency Retail diary 3 · Petra Novak Stoneworks · Stoneworks',
                'happened_at' => '2026-12-11 10:15:00',
                'witness_name' => 'Petra Novak Stoneworks',
                'minutes_spent' => 74,
                'cost_impact' => 1321.00,
                'next_step' => 'Paris Next step 3'
            ]
        );
        MultiCurrencyRetailDiary::query()->updateOrCreate(
            ['entry_title' => 'Multi Currency Retail diary 4 · Nolan Vogel Stoneworks · Stoneworks'],
            [
                'entry_title' => 'Multi Currency Retail diary 4 · Nolan Vogel Stoneworks · Stoneworks',
                'happened_at' => '2026-12-12 11:15:00',
                'witness_name' => 'Nolan Vogel Stoneworks',
                'minutes_spent' => 79,
                'cost_impact' => 1345.00,
                'next_step' => 'Paris Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'multi-currency-retail-open'],
            [
                'title' => 'How Stoneworks opens Multi Currency Retail',
                'excerpt' => 'Paris is where Stoneworks put Multi Currency Retail. The desk covers the sale, the work, the stock, and the staff rota.',
                'body' => 'Stoneworks in Paris runs Multi Currency Retail from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'multi-currency-retail-monday'],
            [
                'title' => 'Multi Currency Retail Monday checklist',
                'category' => 'retail',
                'body' => 'Open Multi Currency Retail, then Money · Stoneworks, then Diary · Stoneworks. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
