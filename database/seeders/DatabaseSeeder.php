<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\MultiCurrencySalonRecord;
use App\Models\MultiCurrencySalonParty;
use App\Models\MultiCurrencySalonCash;
use App\Models\MultiCurrencySalonCrew;
use App\Models\MultiCurrencySalonSupply;
use App\Models\MultiCurrencySalonDiary;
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
                'name' => 'Oakloft Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+23400000721',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@multi-currency-salon.test'],
            [
                'name' => 'Amara Okeke Oakloft',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+234000007211',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@multi-currency-salon.test'],
            [
                'name' => 'Chika Mwangi Oakloft',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+234000007212',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Oakloft',
            'legal_name' => 'Oakloft Multi Currency Salon',
            'tagline' => 'Multi Currency Salon in Lagos',
            'brand_color' => '#1e3a8a',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Nigeria',
            'city' => 'Lagos',
            'currency' => 'NGN',
            'address' => '821 Adeola Odeku, Lagos, Nigeria',
            'timezone' => 'Africa/Lagos',
            'locale' => 'en_NG',
            'company_phone' => '+23400000721',
            'company_email' => 'hello@multi-currency-salon.test',
            'whatsapp' => '23400000721',
            'service_area' => 'Lagos, Nigeria',
            'tax_name' => 'VAT',
            'tax_rate' => '7.5',
            'invoice_prefix' => 'OAKL-0721',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                MultiCurrencySalonRecord::query()->updateOrCreate(
            ['service_name' => 'Multi Currency Salon record 1 · Amara Okeke Oakloft · Oakloft'],
            [
                'service_name' => 'Multi Currency Salon record 1 · Amara Okeke Oakloft · Oakloft',
                'stylist_name' => 'Amara Okeke Oakloft',
                'retail_added' => true,
                'priority_band' => 'low',
                'external_ref' => 'Lagos External reference 1',
                'condition_note' => 'Multi Currency Salon record 1 · Amara Okeke Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4139.00 NGN. It belongs on the Multi Currency Salon book and is not reused by another application.'
            ]
        );
        MultiCurrencySalonRecord::query()->updateOrCreate(
            ['service_name' => 'Multi Currency Salon record 2 · Chika Mwangi Oakloft · Oakloft'],
            [
                'service_name' => 'Multi Currency Salon record 2 · Chika Mwangi Oakloft · Oakloft',
                'stylist_name' => 'Chika Mwangi Oakloft',
                'retail_added' => false,
                'priority_band' => 'normal',
                'external_ref' => 'Lagos External reference 2',
                'condition_note' => 'Multi Currency Salon record 2 · Chika Mwangi Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4163.00 NGN. It belongs on the Multi Currency Salon book and is not reused by another application.'
            ]
        );
        MultiCurrencySalonRecord::query()->updateOrCreate(
            ['service_name' => 'Multi Currency Salon record 3 · Kwame Okeke Oakloft · Oakloft'],
            [
                'service_name' => 'Multi Currency Salon record 3 · Kwame Okeke Oakloft · Oakloft',
                'stylist_name' => 'Kwame Okeke Oakloft',
                'retail_added' => true,
                'priority_band' => 'high',
                'external_ref' => 'Lagos External reference 3',
                'condition_note' => 'Multi Currency Salon record 3 · Kwame Okeke Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4187.00 NGN. It belongs on the Multi Currency Salon book and is not reused by another application.'
            ]
        );
        MultiCurrencySalonRecord::query()->updateOrCreate(
            ['service_name' => 'Multi Currency Salon record 4 · Amina Mwangi Oakloft · Oakloft'],
            [
                'service_name' => 'Multi Currency Salon record 4 · Amina Mwangi Oakloft · Oakloft',
                'stylist_name' => 'Amina Mwangi Oakloft',
                'retail_added' => false,
                'priority_band' => 'urgent',
                'external_ref' => 'Lagos External reference 4',
                'condition_note' => 'Multi Currency Salon record 4 · Amina Mwangi Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4211.00 NGN. It belongs on the Multi Currency Salon book and is not reused by another application.'
            ]
        );
        MultiCurrencySalonParty::query()->updateOrCreate(
            ['account_name' => 'Multi Currency Salon party 1 · Jelani Okeke Oakloft · Oakloft'],
            [
                'account_name' => 'Multi Currency Salon party 1 · Jelani Okeke Oakloft · Oakloft',
                'contact_name' => 'Jelani Okeke Oakloft',
                'opened_on' => '2026-12-20',
                'money_amount' => 4150.00,
                'window_end' => '2026-12-20 08:15:00',
                'approved_flag' => true
            ]
        );
        MultiCurrencySalonParty::query()->updateOrCreate(
            ['account_name' => 'Multi Currency Salon party 2 · Zuri Mwangi Oakloft · Oakloft'],
            [
                'account_name' => 'Multi Currency Salon party 2 · Zuri Mwangi Oakloft · Oakloft',
                'contact_name' => 'Zuri Mwangi Oakloft',
                'opened_on' => '2026-12-21',
                'money_amount' => 4174.00,
                'window_end' => '2026-12-21 09:15:00',
                'approved_flag' => false
            ]
        );
        MultiCurrencySalonParty::query()->updateOrCreate(
            ['account_name' => 'Multi Currency Salon party 3 · Kofi Okeke Oakloft · Oakloft'],
            [
                'account_name' => 'Multi Currency Salon party 3 · Kofi Okeke Oakloft · Oakloft',
                'contact_name' => 'Kofi Okeke Oakloft',
                'opened_on' => '2026-12-22',
                'money_amount' => 4198.00,
                'window_end' => '2026-12-22 10:15:00',
                'approved_flag' => true
            ]
        );
        MultiCurrencySalonParty::query()->updateOrCreate(
            ['account_name' => 'Multi Currency Salon party 4 · Ayo Mwangi Oakloft · Oakloft'],
            [
                'account_name' => 'Multi Currency Salon party 4 · Ayo Mwangi Oakloft · Oakloft',
                'contact_name' => 'Ayo Mwangi Oakloft',
                'opened_on' => '2026-12-23',
                'money_amount' => 4222.00,
                'window_end' => '2026-12-23 11:15:00',
                'approved_flag' => false
            ]
        );
        MultiCurrencySalonCash::query()->updateOrCreate(
            ['payer_name' => 'Multi Currency Salon cash 1 · Imani Okeke Oakloft · Oakloft'],
            [
                'payer_name' => 'Multi Currency Salon cash 1 · Imani Okeke Oakloft · Oakloft',
                'net_amount' => 4161.00,
                'money_state' => 'draft',
                'chase_on' => '2026-12-20',
                'currency_code' => 'Lagos Currency 1',
                'money_note' => 'Multi Currency Salon cash 1 · Imani Okeke Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4161.00 NGN. It belongs on the Money · Oakloft book and is not reused by another application.'
            ]
        );
        MultiCurrencySalonCash::query()->updateOrCreate(
            ['payer_name' => 'Multi Currency Salon cash 2 · Thabo Mwangi Oakloft · Oakloft'],
            [
                'payer_name' => 'Multi Currency Salon cash 2 · Thabo Mwangi Oakloft · Oakloft',
                'net_amount' => 4185.00,
                'money_state' => 'sent',
                'chase_on' => '2026-12-21',
                'currency_code' => 'Lagos Currency 2',
                'money_note' => 'Multi Currency Salon cash 2 · Thabo Mwangi Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4185.00 NGN. It belongs on the Money · Oakloft book and is not reused by another application.'
            ]
        );
        MultiCurrencySalonCash::query()->updateOrCreate(
            ['payer_name' => 'Multi Currency Salon cash 3 · Nia Okeke Oakloft · Oakloft'],
            [
                'payer_name' => 'Multi Currency Salon cash 3 · Nia Okeke Oakloft · Oakloft',
                'net_amount' => 4209.00,
                'money_state' => 'partial',
                'chase_on' => '2026-12-22',
                'currency_code' => 'Lagos Currency 3',
                'money_note' => 'Multi Currency Salon cash 3 · Nia Okeke Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4209.00 NGN. It belongs on the Money · Oakloft book and is not reused by another application.'
            ]
        );
        MultiCurrencySalonCash::query()->updateOrCreate(
            ['payer_name' => 'Multi Currency Salon cash 4 · Sefu Mwangi Oakloft · Oakloft'],
            [
                'payer_name' => 'Multi Currency Salon cash 4 · Sefu Mwangi Oakloft · Oakloft',
                'net_amount' => 4233.00,
                'money_state' => 'paid',
                'chase_on' => '2026-12-23',
                'currency_code' => 'Lagos Currency 4',
                'money_note' => 'Multi Currency Salon cash 4 · Sefu Mwangi Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4233.00 NGN. It belongs on the Money · Oakloft book and is not reused by another application.'
            ]
        );
        MultiCurrencySalonCrew::query()->updateOrCreate(
            ['role_title' => 'Multi Currency Salon crew 1 · Amara Okeke Oakloft · Oakloft'],
            [
                'role_title' => 'Multi Currency Salon crew 1 · Amara Okeke Oakloft · Oakloft',
                'hired_on' => '2026-12-20',
                'hours_week' => 3,
                'badge_code' => 'Lagos Badge 1',
                'emergency_name' => 'Amara Okeke Oakloft',
                'language_name' => 'Amara Okeke Oakloft'
            ]
        );
        MultiCurrencySalonCrew::query()->updateOrCreate(
            ['role_title' => 'Multi Currency Salon crew 2 · Chika Mwangi Oakloft · Oakloft'],
            [
                'role_title' => 'Multi Currency Salon crew 2 · Chika Mwangi Oakloft · Oakloft',
                'hired_on' => '2026-12-21',
                'hours_week' => 8,
                'badge_code' => 'Lagos Badge 2',
                'emergency_name' => 'Chika Mwangi Oakloft',
                'language_name' => 'Chika Mwangi Oakloft'
            ]
        );
        MultiCurrencySalonCrew::query()->updateOrCreate(
            ['role_title' => 'Multi Currency Salon crew 3 · Kwame Okeke Oakloft · Oakloft'],
            [
                'role_title' => 'Multi Currency Salon crew 3 · Kwame Okeke Oakloft · Oakloft',
                'hired_on' => '2026-12-22',
                'hours_week' => 13,
                'badge_code' => 'Lagos Badge 3',
                'emergency_name' => 'Kwame Okeke Oakloft',
                'language_name' => 'Kwame Okeke Oakloft'
            ]
        );
        MultiCurrencySalonCrew::query()->updateOrCreate(
            ['role_title' => 'Multi Currency Salon crew 4 · Amina Mwangi Oakloft · Oakloft'],
            [
                'role_title' => 'Multi Currency Salon crew 4 · Amina Mwangi Oakloft · Oakloft',
                'hired_on' => '2026-12-23',
                'hours_week' => 18,
                'badge_code' => 'Lagos Badge 4',
                'emergency_name' => 'Amina Mwangi Oakloft',
                'language_name' => 'Amina Mwangi Oakloft'
            ]
        );
        MultiCurrencySalonSupply::query()->updateOrCreate(
            ['item_name' => 'Multi Currency Salon supply 1 · Jelani Okeke Oakloft · Oakloft'],
            [
                'item_name' => 'Multi Currency Salon supply 1 · Jelani Okeke Oakloft · Oakloft',
                'next_delivery' => '2026-12-20',
                'preferred' => true,
                'contact_name' => 'Jelani Okeke Oakloft',
                'min_order' => 3,
                'supply_note' => 'Multi Currency Salon supply 1 · Jelani Okeke Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4183.00 NGN. It belongs on the Suppliers · Multi Currency Salon book and is not reused by another application.'
            ]
        );
        MultiCurrencySalonSupply::query()->updateOrCreate(
            ['item_name' => 'Multi Currency Salon supply 2 · Zuri Mwangi Oakloft · Oakloft'],
            [
                'item_name' => 'Multi Currency Salon supply 2 · Zuri Mwangi Oakloft · Oakloft',
                'next_delivery' => '2026-12-21',
                'preferred' => false,
                'contact_name' => 'Zuri Mwangi Oakloft',
                'min_order' => 8,
                'supply_note' => 'Multi Currency Salon supply 2 · Zuri Mwangi Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4207.00 NGN. It belongs on the Suppliers · Multi Currency Salon book and is not reused by another application.'
            ]
        );
        MultiCurrencySalonSupply::query()->updateOrCreate(
            ['item_name' => 'Multi Currency Salon supply 3 · Kofi Okeke Oakloft · Oakloft'],
            [
                'item_name' => 'Multi Currency Salon supply 3 · Kofi Okeke Oakloft · Oakloft',
                'next_delivery' => '2026-12-22',
                'preferred' => true,
                'contact_name' => 'Kofi Okeke Oakloft',
                'min_order' => 13,
                'supply_note' => 'Multi Currency Salon supply 3 · Kofi Okeke Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4231.00 NGN. It belongs on the Suppliers · Multi Currency Salon book and is not reused by another application.'
            ]
        );
        MultiCurrencySalonSupply::query()->updateOrCreate(
            ['item_name' => 'Multi Currency Salon supply 4 · Ayo Mwangi Oakloft · Oakloft'],
            [
                'item_name' => 'Multi Currency Salon supply 4 · Ayo Mwangi Oakloft · Oakloft',
                'next_delivery' => '2026-12-23',
                'preferred' => false,
                'contact_name' => 'Ayo Mwangi Oakloft',
                'min_order' => 18,
                'supply_note' => 'Multi Currency Salon supply 4 · Ayo Mwangi Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4255.00 NGN. It belongs on the Suppliers · Multi Currency Salon book and is not reused by another application.'
            ]
        );
        MultiCurrencySalonDiary::query()->updateOrCreate(
            ['witness_name' => 'Multi Currency Salon diary 1 · Imani Okeke Oakloft · Oakloft'],
            [
                'witness_name' => 'Multi Currency Salon diary 1 · Imani Okeke Oakloft · Oakloft',
                'minutes_spent' => 3,
                'diary_note' => 'Multi Currency Salon diary 1 · Imani Okeke Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4194.00 NGN. It belongs on the Diary · Oakloft book and is not reused by another application.',
                'happened_on' => '2026-12-20',
                'entry_body' => 'Multi Currency Salon diary 1 · Imani Okeke Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4194.00 NGN. It belongs on the Diary · Oakloft book and is not reused by another application.',
                'severity' => 'info'
            ]
        );
        MultiCurrencySalonDiary::query()->updateOrCreate(
            ['witness_name' => 'Multi Currency Salon diary 2 · Thabo Mwangi Oakloft · Oakloft'],
            [
                'witness_name' => 'Multi Currency Salon diary 2 · Thabo Mwangi Oakloft · Oakloft',
                'minutes_spent' => 8,
                'diary_note' => 'Multi Currency Salon diary 2 · Thabo Mwangi Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4218.00 NGN. It belongs on the Diary · Oakloft book and is not reused by another application.',
                'happened_on' => '2026-12-21',
                'entry_body' => 'Multi Currency Salon diary 2 · Thabo Mwangi Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4218.00 NGN. It belongs on the Diary · Oakloft book and is not reused by another application.',
                'severity' => 'watch'
            ]
        );
        MultiCurrencySalonDiary::query()->updateOrCreate(
            ['witness_name' => 'Multi Currency Salon diary 3 · Nia Okeke Oakloft · Oakloft'],
            [
                'witness_name' => 'Multi Currency Salon diary 3 · Nia Okeke Oakloft · Oakloft',
                'minutes_spent' => 13,
                'diary_note' => 'Multi Currency Salon diary 3 · Nia Okeke Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4242.00 NGN. It belongs on the Diary · Oakloft book and is not reused by another application.',
                'happened_on' => '2026-12-22',
                'entry_body' => 'Multi Currency Salon diary 3 · Nia Okeke Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4242.00 NGN. It belongs on the Diary · Oakloft book and is not reused by another application.',
                'severity' => 'act'
            ]
        );
        MultiCurrencySalonDiary::query()->updateOrCreate(
            ['witness_name' => 'Multi Currency Salon diary 4 · Sefu Mwangi Oakloft · Oakloft'],
            [
                'witness_name' => 'Multi Currency Salon diary 4 · Sefu Mwangi Oakloft · Oakloft',
                'minutes_spent' => 18,
                'diary_note' => 'Multi Currency Salon diary 4 · Sefu Mwangi Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4266.00 NGN. It belongs on the Diary · Oakloft book and is not reused by another application.',
                'happened_on' => '2026-12-23',
                'entry_body' => 'Multi Currency Salon diary 4 · Sefu Mwangi Oakloft · Oakloft is a salon and wellness row for Oakloft in Lagos, Nigeria. The amount on this row is 4266.00 NGN. It belongs on the Diary · Oakloft book and is not reused by another application.',
                'severity' => 'stop'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'multi-currency-salon-open'],
            [
                'title' => 'How Oakloft opens Multi Currency Salon',
                'excerpt' => 'Multi Currency Salon is the operating desk Oakloft uses in Lagos for salon and wellness work: customers, stock, money, and the people on the salon.',
                'body' => 'Oakloft in Lagos runs Multi Currency Salon from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'multi-currency-salon-monday'],
            [
                'title' => 'Multi Currency Salon Monday checklist',
                'category' => 'salon and wellness',
                'body' => 'Open Multi Currency Salon, then Money · Oakloft, then Diary · Oakloft. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
