<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RealEstateBusinessPanelRecord;
use App\Models\RealEstateBusinessPanelParty;
use App\Models\RealEstateBusinessPanelCash;
use App\Models\RealEstateBusinessPanelCrew;
use App\Models\RealEstateBusinessPanelSupply;
use App\Models\RealEstateBusinessPanelDiary;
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
                'name' => 'Yarrowtable Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8200000450',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@real-estate-business-panel.test'],
            [
                'name' => 'Hana Pham Yarrowtable',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+82000004501',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@real-estate-business-panel.test'],
            [
                'name' => 'Kenji Tan Yarrowtable',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+82000004502',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Yarrowtable',
            'legal_name' => 'Yarrowtable Real Estate Business Panel',
            'tagline' => 'Real Estate Business Panel in Busan',
            'brand_color' => '#1d4ed8',
            'logo_path' => 'brand/logo.svg',
            'country' => 'South Korea',
            'city' => 'Busan',
            'currency' => 'KRW',
            'address' => '550 Haeundae Beach Road, Busan, South Korea',
            'timezone' => 'Asia/Seoul',
            'locale' => 'ko_KR',
            'company_phone' => '+8200000450',
            'company_email' => 'hello@real-estate-business-panel.test',
            'whatsapp' => '8200000450',
            'service_area' => 'Busan, South Korea',
            'tax_name' => 'VAT',
            'tax_rate' => '10',
            'invoice_prefix' => 'YARR-0450',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                RealEstateBusinessPanelRecord::query()->updateOrCreate(
            ['property_code' => 'Real Estate Business Panel record 1 · Hana Pham Yarrowtable · Yarrowtable'],
            [
                'property_code' => 'Real Estate Business Panel record 1 · Hana Pham Yarrowtable · Yarrowtable',
                'address_line' => 'Busan Address 1',
                'agent_name' => 'Hana Pham Yarrowtable',
                'condition_note' => 'Real Estate Business Panel record 1 · Hana Pham Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3790.00 KRW. It belongs on the Real Estate Business Panel book and is not reused by another application.',
                'source_name' => 'Hana Pham Yarrowtable',
                'sequence_no' => 2
            ]
        );
        RealEstateBusinessPanelRecord::query()->updateOrCreate(
            ['property_code' => 'Real Estate Business Panel record 2 · Kenji Tan Yarrowtable · Yarrowtable'],
            [
                'property_code' => 'Real Estate Business Panel record 2 · Kenji Tan Yarrowtable · Yarrowtable',
                'address_line' => 'Busan Address 2',
                'agent_name' => 'Kenji Tan Yarrowtable',
                'condition_note' => 'Real Estate Business Panel record 2 · Kenji Tan Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3814.00 KRW. It belongs on the Real Estate Business Panel book and is not reused by another application.',
                'source_name' => 'Kenji Tan Yarrowtable',
                'sequence_no' => 7
            ]
        );
        RealEstateBusinessPanelRecord::query()->updateOrCreate(
            ['property_code' => 'Real Estate Business Panel record 3 · Mei Pham Yarrowtable · Yarrowtable'],
            [
                'property_code' => 'Real Estate Business Panel record 3 · Mei Pham Yarrowtable · Yarrowtable',
                'address_line' => 'Busan Address 3',
                'agent_name' => 'Mei Pham Yarrowtable',
                'condition_note' => 'Real Estate Business Panel record 3 · Mei Pham Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3838.00 KRW. It belongs on the Real Estate Business Panel book and is not reused by another application.',
                'source_name' => 'Mei Pham Yarrowtable',
                'sequence_no' => 12
            ]
        );
        RealEstateBusinessPanelRecord::query()->updateOrCreate(
            ['property_code' => 'Real Estate Business Panel record 4 · Sora Tan Yarrowtable · Yarrowtable'],
            [
                'property_code' => 'Real Estate Business Panel record 4 · Sora Tan Yarrowtable · Yarrowtable',
                'address_line' => 'Busan Address 4',
                'agent_name' => 'Sora Tan Yarrowtable',
                'condition_note' => 'Real Estate Business Panel record 4 · Sora Tan Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3862.00 KRW. It belongs on the Real Estate Business Panel book and is not reused by another application.',
                'source_name' => 'Sora Tan Yarrowtable',
                'sequence_no' => 17
            ]
        );
        RealEstateBusinessPanelParty::query()->updateOrCreate(
            ['account_name' => 'Real Estate Business Panel party 1 · Minh Pham Yarrowtable · Yarrowtable'],
            [
                'account_name' => 'Real Estate Business Panel party 1 · Minh Pham Yarrowtable · Yarrowtable',
                'contact_name' => 'Minh Pham Yarrowtable',
                'credit_ok' => true,
                'account_note' => 'Real Estate Business Panel party 1 · Minh Pham Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3801.00 KRW. It belongs on the Accounts · Real Estate Business Panel book and is not reused by another application.',
                'money_amount' => 3801.00,
                'approved_flag' => true
            ]
        );
        RealEstateBusinessPanelParty::query()->updateOrCreate(
            ['account_name' => 'Real Estate Business Panel party 2 · Aya Tan Yarrowtable · Yarrowtable'],
            [
                'account_name' => 'Real Estate Business Panel party 2 · Aya Tan Yarrowtable · Yarrowtable',
                'contact_name' => 'Aya Tan Yarrowtable',
                'credit_ok' => false,
                'account_note' => 'Real Estate Business Panel party 2 · Aya Tan Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3825.00 KRW. It belongs on the Accounts · Real Estate Business Panel book and is not reused by another application.',
                'money_amount' => 3825.00,
                'approved_flag' => false
            ]
        );
        RealEstateBusinessPanelParty::query()->updateOrCreate(
            ['account_name' => 'Real Estate Business Panel party 3 · Wei Pham Yarrowtable · Yarrowtable'],
            [
                'account_name' => 'Real Estate Business Panel party 3 · Wei Pham Yarrowtable · Yarrowtable',
                'contact_name' => 'Wei Pham Yarrowtable',
                'credit_ok' => true,
                'account_note' => 'Real Estate Business Panel party 3 · Wei Pham Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3849.00 KRW. It belongs on the Accounts · Real Estate Business Panel book and is not reused by another application.',
                'money_amount' => 3849.00,
                'approved_flag' => true
            ]
        );
        RealEstateBusinessPanelParty::query()->updateOrCreate(
            ['account_name' => 'Real Estate Business Panel party 4 · Haruto Tan Yarrowtable · Yarrowtable'],
            [
                'account_name' => 'Real Estate Business Panel party 4 · Haruto Tan Yarrowtable · Yarrowtable',
                'contact_name' => 'Haruto Tan Yarrowtable',
                'credit_ok' => false,
                'account_note' => 'Real Estate Business Panel party 4 · Haruto Tan Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3873.00 KRW. It belongs on the Accounts · Real Estate Business Panel book and is not reused by another application.',
                'money_amount' => 3873.00,
                'approved_flag' => false
            ]
        );
        RealEstateBusinessPanelCash::query()->updateOrCreate(
            ['currency_code' => 'Real Estate Business Panel cash 1 · Linh Pham Yarrowtable · Yarrowtable'],
            [
                'currency_code' => 'Real Estate Business Panel cash 1 · Linh Pham Yarrowtable · Yarrowtable',
                'late_fee' => 3812.00,
                'money_note' => 'Real Estate Business Panel cash 1 · Linh Pham Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3812.00 KRW. It belongs on the Money · Yarrowtable book and is not reused by another application.',
                'paid_amount' => 3812.00,
                'money_state' => 'draft',
                'chase_on' => '2026-12-19'
            ]
        );
        RealEstateBusinessPanelCash::query()->updateOrCreate(
            ['currency_code' => 'Real Estate Business Panel cash 2 · Jiwoo Tan Yarrowtable · Yarrowtable'],
            [
                'currency_code' => 'Real Estate Business Panel cash 2 · Jiwoo Tan Yarrowtable · Yarrowtable',
                'late_fee' => 3836.00,
                'money_note' => 'Real Estate Business Panel cash 2 · Jiwoo Tan Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3836.00 KRW. It belongs on the Money · Yarrowtable book and is not reused by another application.',
                'paid_amount' => 3836.00,
                'money_state' => 'sent',
                'chase_on' => '2026-12-20'
            ]
        );
        RealEstateBusinessPanelCash::query()->updateOrCreate(
            ['currency_code' => 'Real Estate Business Panel cash 3 · An Pham Yarrowtable · Yarrowtable'],
            [
                'currency_code' => 'Real Estate Business Panel cash 3 · An Pham Yarrowtable · Yarrowtable',
                'late_fee' => 3860.00,
                'money_note' => 'Real Estate Business Panel cash 3 · An Pham Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3860.00 KRW. It belongs on the Money · Yarrowtable book and is not reused by another application.',
                'paid_amount' => 3860.00,
                'money_state' => 'partial',
                'chase_on' => '2026-12-21'
            ]
        );
        RealEstateBusinessPanelCash::query()->updateOrCreate(
            ['currency_code' => 'Real Estate Business Panel cash 4 · Riku Tan Yarrowtable · Yarrowtable'],
            [
                'currency_code' => 'Real Estate Business Panel cash 4 · Riku Tan Yarrowtable · Yarrowtable',
                'late_fee' => 3884.00,
                'money_note' => 'Real Estate Business Panel cash 4 · Riku Tan Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3884.00 KRW. It belongs on the Money · Yarrowtable book and is not reused by another application.',
                'paid_amount' => 3884.00,
                'money_state' => 'paid',
                'chase_on' => '2026-12-22'
            ]
        );
        RealEstateBusinessPanelCrew::query()->updateOrCreate(
            ['crew_name' => 'Real Estate Business Panel crew 1 · Hana Pham Yarrowtable · Yarrowtable'],
            [
                'crew_name' => 'Real Estate Business Panel crew 1 · Hana Pham Yarrowtable · Yarrowtable',
                'role_title' => 'Busan Role title 1',
                'shift_name' => 'open',
                'hourly_rate' => 3823.00,
                'hired_on' => '2026-12-19',
                'crew_note' => 'Real Estate Business Panel crew 1 · Hana Pham Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3823.00 KRW. It belongs on the Crew · Busan book and is not reused by another application.'
            ]
        );
        RealEstateBusinessPanelCrew::query()->updateOrCreate(
            ['crew_name' => 'Real Estate Business Panel crew 2 · Kenji Tan Yarrowtable · Yarrowtable'],
            [
                'crew_name' => 'Real Estate Business Panel crew 2 · Kenji Tan Yarrowtable · Yarrowtable',
                'role_title' => 'Busan Role title 2',
                'shift_name' => 'mid',
                'hourly_rate' => 3847.00,
                'hired_on' => '2026-12-20',
                'crew_note' => 'Real Estate Business Panel crew 2 · Kenji Tan Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3847.00 KRW. It belongs on the Crew · Busan book and is not reused by another application.'
            ]
        );
        RealEstateBusinessPanelCrew::query()->updateOrCreate(
            ['crew_name' => 'Real Estate Business Panel crew 3 · Mei Pham Yarrowtable · Yarrowtable'],
            [
                'crew_name' => 'Real Estate Business Panel crew 3 · Mei Pham Yarrowtable · Yarrowtable',
                'role_title' => 'Busan Role title 3',
                'shift_name' => 'close',
                'hourly_rate' => 3871.00,
                'hired_on' => '2026-12-21',
                'crew_note' => 'Real Estate Business Panel crew 3 · Mei Pham Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3871.00 KRW. It belongs on the Crew · Busan book and is not reused by another application.'
            ]
        );
        RealEstateBusinessPanelCrew::query()->updateOrCreate(
            ['crew_name' => 'Real Estate Business Panel crew 4 · Sora Tan Yarrowtable · Yarrowtable'],
            [
                'crew_name' => 'Real Estate Business Panel crew 4 · Sora Tan Yarrowtable · Yarrowtable',
                'role_title' => 'Busan Role title 4',
                'shift_name' => 'night',
                'hourly_rate' => 3895.00,
                'hired_on' => '2026-12-22',
                'crew_note' => 'Real Estate Business Panel crew 4 · Sora Tan Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3895.00 KRW. It belongs on the Crew · Busan book and is not reused by another application.'
            ]
        );
        RealEstateBusinessPanelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Real Estate Business Panel supply 1 · Minh Pham Yarrowtable · Yarrowtable'],
            [
                'supplier_name' => 'Real Estate Business Panel supply 1 · Minh Pham Yarrowtable · Yarrowtable',
                'item_name' => 'Minh Pham Yarrowtable',
                'sku_code' => 'Busan Supplier SKU 1',
                'lead_days' => 2,
                'min_order' => 2,
                'tax_number' => 'Busan Tax number 1'
            ]
        );
        RealEstateBusinessPanelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Real Estate Business Panel supply 2 · Aya Tan Yarrowtable · Yarrowtable'],
            [
                'supplier_name' => 'Real Estate Business Panel supply 2 · Aya Tan Yarrowtable · Yarrowtable',
                'item_name' => 'Aya Tan Yarrowtable',
                'sku_code' => 'Busan Supplier SKU 2',
                'lead_days' => 7,
                'min_order' => 7,
                'tax_number' => 'Busan Tax number 2'
            ]
        );
        RealEstateBusinessPanelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Real Estate Business Panel supply 3 · Wei Pham Yarrowtable · Yarrowtable'],
            [
                'supplier_name' => 'Real Estate Business Panel supply 3 · Wei Pham Yarrowtable · Yarrowtable',
                'item_name' => 'Wei Pham Yarrowtable',
                'sku_code' => 'Busan Supplier SKU 3',
                'lead_days' => 12,
                'min_order' => 12,
                'tax_number' => 'Busan Tax number 3'
            ]
        );
        RealEstateBusinessPanelSupply::query()->updateOrCreate(
            ['supplier_name' => 'Real Estate Business Panel supply 4 · Haruto Tan Yarrowtable · Yarrowtable'],
            [
                'supplier_name' => 'Real Estate Business Panel supply 4 · Haruto Tan Yarrowtable · Yarrowtable',
                'item_name' => 'Haruto Tan Yarrowtable',
                'sku_code' => 'Busan Supplier SKU 4',
                'lead_days' => 17,
                'min_order' => 17,
                'tax_number' => 'Busan Tax number 4'
            ]
        );
        RealEstateBusinessPanelDiary::query()->updateOrCreate(
            ['entry_title' => 'Real Estate Business Panel diary 1 · Linh Pham Yarrowtable · Yarrowtable'],
            [
                'entry_title' => 'Real Estate Business Panel diary 1 · Linh Pham Yarrowtable · Yarrowtable',
                'happened_on' => '2026-12-19',
                'happened_at' => '2026-12-19 08:15:00',
                'minutes_spent' => 2,
                'public_flag' => true,
                'diary_note' => 'Real Estate Business Panel diary 1 · Linh Pham Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3845.00 KRW. It belongs on the Diary · Yarrowtable book and is not reused by another application.'
            ]
        );
        RealEstateBusinessPanelDiary::query()->updateOrCreate(
            ['entry_title' => 'Real Estate Business Panel diary 2 · Jiwoo Tan Yarrowtable · Yarrowtable'],
            [
                'entry_title' => 'Real Estate Business Panel diary 2 · Jiwoo Tan Yarrowtable · Yarrowtable',
                'happened_on' => '2026-12-20',
                'happened_at' => '2026-12-20 09:15:00',
                'minutes_spent' => 7,
                'public_flag' => false,
                'diary_note' => 'Real Estate Business Panel diary 2 · Jiwoo Tan Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3869.00 KRW. It belongs on the Diary · Yarrowtable book and is not reused by another application.'
            ]
        );
        RealEstateBusinessPanelDiary::query()->updateOrCreate(
            ['entry_title' => 'Real Estate Business Panel diary 3 · An Pham Yarrowtable · Yarrowtable'],
            [
                'entry_title' => 'Real Estate Business Panel diary 3 · An Pham Yarrowtable · Yarrowtable',
                'happened_on' => '2026-12-21',
                'happened_at' => '2026-12-21 10:15:00',
                'minutes_spent' => 12,
                'public_flag' => true,
                'diary_note' => 'Real Estate Business Panel diary 3 · An Pham Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3893.00 KRW. It belongs on the Diary · Yarrowtable book and is not reused by another application.'
            ]
        );
        RealEstateBusinessPanelDiary::query()->updateOrCreate(
            ['entry_title' => 'Real Estate Business Panel diary 4 · Riku Tan Yarrowtable · Yarrowtable'],
            [
                'entry_title' => 'Real Estate Business Panel diary 4 · Riku Tan Yarrowtable · Yarrowtable',
                'happened_on' => '2026-12-22',
                'happened_at' => '2026-12-22 11:15:00',
                'minutes_spent' => 17,
                'public_flag' => false,
                'diary_note' => 'Real Estate Business Panel diary 4 · Riku Tan Yarrowtable · Yarrowtable is a real estate row for Yarrowtable in Busan, South Korea. The amount on this row is 3917.00 KRW. It belongs on the Diary · Yarrowtable book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'real-estate-business-panel-open'],
            [
                'title' => 'How Yarrowtable opens Real Estate Business Panel',
                'excerpt' => 'In Busan, Yarrowtable runs Real Estate Business Panel as the daily book of the portfolio, from the first quote to the paid invoice.',
                'body' => 'Yarrowtable in Busan runs Real Estate Business Panel from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'real-estate-business-panel-monday'],
            [
                'title' => 'Real Estate Business Panel Monday checklist',
                'category' => 'real estate',
                'body' => 'Open Real Estate Business Panel, then Money · Yarrowtable, then Diary · Yarrowtable. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
