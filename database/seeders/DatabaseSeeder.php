<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\CustomerSegmentFoodRecord;
use App\Models\CustomerSegmentFoodParty;
use App\Models\CustomerSegmentFoodCash;
use App\Models\CustomerSegmentFoodCrew;
use App\Models\CustomerSegmentFoodSupply;
use App\Models\CustomerSegmentFoodDiary;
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
                'name' => 'Fabledesk Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+6000000132',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@customer-segment-food.test'],
            [
                'name' => 'Hana Nguyen Fabledesk',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+60000001321',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@customer-segment-food.test'],
            [
                'name' => 'Kenji Tran Fabledesk',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+60000001322',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Fabledesk',
            'legal_name' => 'Fabledesk Customer Segment Food',
            'tagline' => 'Customer Segment Food in Penang',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Malaysia',
            'city' => 'Penang',
            'currency' => 'MYR',
            'address' => '232 George Town, Penang, Malaysia',
            'timezone' => 'Asia/Kuala_Lumpur',
            'locale' => 'en_MY',
            'company_phone' => '+6000000132',
            'company_email' => 'hello@customer-segment-food.test',
            'whatsapp' => '6000000132',
            'service_area' => 'Penang, Malaysia',
            'tax_name' => 'SST',
            'tax_rate' => '8',
            'invoice_prefix' => 'FABL-0132',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                CustomerSegmentFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Customer Segment Food record 1 · Hana Nguyen Fabledesk · Fabledesk'],
            [
                'ticket_no' => 'Customer Segment Food record 1 · Hana Nguyen Fabledesk · Fabledesk',
                'table_code' => 'Penang Table 1',
                'cover_count' => 44,
                'window_end' => '2026-12-25 08:15:00',
                'balance_due' => 2548.00,
                'source_name' => 'Hana Nguyen Fabledesk'
            ]
        );
        CustomerSegmentFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Customer Segment Food record 2 · Kenji Tran Fabledesk · Fabledesk'],
            [
                'ticket_no' => 'Customer Segment Food record 2 · Kenji Tran Fabledesk · Fabledesk',
                'table_code' => 'Penang Table 2',
                'cover_count' => 49,
                'window_end' => '2026-12-26 09:15:00',
                'balance_due' => 2572.00,
                'source_name' => 'Kenji Tran Fabledesk'
            ]
        );
        CustomerSegmentFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Customer Segment Food record 3 · Mei Nguyen Fabledesk · Fabledesk'],
            [
                'ticket_no' => 'Customer Segment Food record 3 · Mei Nguyen Fabledesk · Fabledesk',
                'table_code' => 'Penang Table 3',
                'cover_count' => 54,
                'window_end' => '2026-12-27 10:15:00',
                'balance_due' => 2596.00,
                'source_name' => 'Mei Nguyen Fabledesk'
            ]
        );
        CustomerSegmentFoodRecord::query()->updateOrCreate(
            ['ticket_no' => 'Customer Segment Food record 4 · Sora Tran Fabledesk · Fabledesk'],
            [
                'ticket_no' => 'Customer Segment Food record 4 · Sora Tran Fabledesk · Fabledesk',
                'table_code' => 'Penang Table 4',
                'cover_count' => 59,
                'window_end' => '2026-12-01 11:15:00',
                'balance_due' => 2620.00,
                'source_name' => 'Sora Tran Fabledesk'
            ]
        );
        CustomerSegmentFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Customer Segment Food party 1 · Minh Nguyen Fabledesk · Fabledesk'],
            [
                'guest_name' => 'Customer Segment Food party 1 · Minh Nguyen Fabledesk · Fabledesk',
                'favourite_dish' => 'Penang Favourite dish 1',
                'cover_count' => 44,
                'account_name' => 'Minh Nguyen Fabledesk',
                'reference_code' => 'Penang Reference 1',
                'source_name' => 'Minh Nguyen Fabledesk'
            ]
        );
        CustomerSegmentFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Customer Segment Food party 2 · Aya Tran Fabledesk · Fabledesk'],
            [
                'guest_name' => 'Customer Segment Food party 2 · Aya Tran Fabledesk · Fabledesk',
                'favourite_dish' => 'Penang Favourite dish 2',
                'cover_count' => 49,
                'account_name' => 'Aya Tran Fabledesk',
                'reference_code' => 'Penang Reference 2',
                'source_name' => 'Aya Tran Fabledesk'
            ]
        );
        CustomerSegmentFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Customer Segment Food party 3 · Wei Nguyen Fabledesk · Fabledesk'],
            [
                'guest_name' => 'Customer Segment Food party 3 · Wei Nguyen Fabledesk · Fabledesk',
                'favourite_dish' => 'Penang Favourite dish 3',
                'cover_count' => 54,
                'account_name' => 'Wei Nguyen Fabledesk',
                'reference_code' => 'Penang Reference 3',
                'source_name' => 'Wei Nguyen Fabledesk'
            ]
        );
        CustomerSegmentFoodParty::query()->updateOrCreate(
            ['guest_name' => 'Customer Segment Food party 4 · Haruto Tran Fabledesk · Fabledesk'],
            [
                'guest_name' => 'Customer Segment Food party 4 · Haruto Tran Fabledesk · Fabledesk',
                'favourite_dish' => 'Penang Favourite dish 4',
                'cover_count' => 59,
                'account_name' => 'Haruto Tran Fabledesk',
                'reference_code' => 'Penang Reference 4',
                'source_name' => 'Haruto Tran Fabledesk'
            ]
        );
        CustomerSegmentFoodCash::query()->updateOrCreate(
            ['money_title' => 'Customer Segment Food cash 1 · Linh Nguyen Fabledesk · Fabledesk'],
            [
                'money_title' => 'Customer Segment Food cash 1 · Linh Nguyen Fabledesk · Fabledesk',
                'net_amount' => 2570.00,
                'money_state' => 'draft',
                'chase_on' => '2026-12-25',
                'receipt_sent' => true,
                'money_note' => 'Customer Segment Food cash 1 · Linh Nguyen Fabledesk · Fabledesk is a restaurant row for Fabledesk in Penang, Malaysia. The amount on this row is 2570.00 MYR. It belongs on the Money · Fabledesk book and is not reused by another application.'
            ]
        );
        CustomerSegmentFoodCash::query()->updateOrCreate(
            ['money_title' => 'Customer Segment Food cash 2 · Jiwoo Tran Fabledesk · Fabledesk'],
            [
                'money_title' => 'Customer Segment Food cash 2 · Jiwoo Tran Fabledesk · Fabledesk',
                'net_amount' => 2594.00,
                'money_state' => 'sent',
                'chase_on' => '2026-12-26',
                'receipt_sent' => false,
                'money_note' => 'Customer Segment Food cash 2 · Jiwoo Tran Fabledesk · Fabledesk is a restaurant row for Fabledesk in Penang, Malaysia. The amount on this row is 2594.00 MYR. It belongs on the Money · Fabledesk book and is not reused by another application.'
            ]
        );
        CustomerSegmentFoodCash::query()->updateOrCreate(
            ['money_title' => 'Customer Segment Food cash 3 · An Nguyen Fabledesk · Fabledesk'],
            [
                'money_title' => 'Customer Segment Food cash 3 · An Nguyen Fabledesk · Fabledesk',
                'net_amount' => 2618.00,
                'money_state' => 'partial',
                'chase_on' => '2026-12-27',
                'receipt_sent' => true,
                'money_note' => 'Customer Segment Food cash 3 · An Nguyen Fabledesk · Fabledesk is a restaurant row for Fabledesk in Penang, Malaysia. The amount on this row is 2618.00 MYR. It belongs on the Money · Fabledesk book and is not reused by another application.'
            ]
        );
        CustomerSegmentFoodCash::query()->updateOrCreate(
            ['money_title' => 'Customer Segment Food cash 4 · Riku Tran Fabledesk · Fabledesk'],
            [
                'money_title' => 'Customer Segment Food cash 4 · Riku Tran Fabledesk · Fabledesk',
                'net_amount' => 2642.00,
                'money_state' => 'paid',
                'chase_on' => '2026-12-01',
                'receipt_sent' => false,
                'money_note' => 'Customer Segment Food cash 4 · Riku Tran Fabledesk · Fabledesk is a restaurant row for Fabledesk in Penang, Malaysia. The amount on this row is 2642.00 MYR. It belongs on the Money · Fabledesk book and is not reused by another application.'
            ]
        );
        CustomerSegmentFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Segment Food crew 1 · Hana Nguyen Fabledesk · Fabledesk'],
            [
                'crew_name' => 'Customer Segment Food crew 1 · Hana Nguyen Fabledesk · Fabledesk',
                'hired_on' => '2026-12-25',
                'hours_week' => 44,
                'overtime_ok' => true,
                'emergency_name' => 'Hana Nguyen Fabledesk',
                'language_name' => 'Hana Nguyen Fabledesk'
            ]
        );
        CustomerSegmentFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Segment Food crew 2 · Kenji Tran Fabledesk · Fabledesk'],
            [
                'crew_name' => 'Customer Segment Food crew 2 · Kenji Tran Fabledesk · Fabledesk',
                'hired_on' => '2026-12-26',
                'hours_week' => 49,
                'overtime_ok' => false,
                'emergency_name' => 'Kenji Tran Fabledesk',
                'language_name' => 'Kenji Tran Fabledesk'
            ]
        );
        CustomerSegmentFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Segment Food crew 3 · Mei Nguyen Fabledesk · Fabledesk'],
            [
                'crew_name' => 'Customer Segment Food crew 3 · Mei Nguyen Fabledesk · Fabledesk',
                'hired_on' => '2026-12-27',
                'hours_week' => 54,
                'overtime_ok' => true,
                'emergency_name' => 'Mei Nguyen Fabledesk',
                'language_name' => 'Mei Nguyen Fabledesk'
            ]
        );
        CustomerSegmentFoodCrew::query()->updateOrCreate(
            ['crew_name' => 'Customer Segment Food crew 4 · Sora Tran Fabledesk · Fabledesk'],
            [
                'crew_name' => 'Customer Segment Food crew 4 · Sora Tran Fabledesk · Fabledesk',
                'hired_on' => '2026-12-01',
                'hours_week' => 59,
                'overtime_ok' => false,
                'emergency_name' => 'Sora Tran Fabledesk',
                'language_name' => 'Sora Tran Fabledesk'
            ]
        );
        CustomerSegmentFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Segment Food supply 1 · Minh Nguyen Fabledesk · Fabledesk'],
            [
                'supplier_name' => 'Customer Segment Food supply 1 · Minh Nguyen Fabledesk · Fabledesk',
                'next_delivery' => '2026-12-25',
                'preferred' => true,
                'contact_name' => 'Minh Nguyen Fabledesk',
                'min_order' => 44,
                'contract_until' => '2026-12-25'
            ]
        );
        CustomerSegmentFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Segment Food supply 2 · Aya Tran Fabledesk · Fabledesk'],
            [
                'supplier_name' => 'Customer Segment Food supply 2 · Aya Tran Fabledesk · Fabledesk',
                'next_delivery' => '2026-12-26',
                'preferred' => false,
                'contact_name' => 'Aya Tran Fabledesk',
                'min_order' => 49,
                'contract_until' => '2026-12-26'
            ]
        );
        CustomerSegmentFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Segment Food supply 3 · Wei Nguyen Fabledesk · Fabledesk'],
            [
                'supplier_name' => 'Customer Segment Food supply 3 · Wei Nguyen Fabledesk · Fabledesk',
                'next_delivery' => '2026-12-27',
                'preferred' => true,
                'contact_name' => 'Wei Nguyen Fabledesk',
                'min_order' => 54,
                'contract_until' => '2026-12-27'
            ]
        );
        CustomerSegmentFoodSupply::query()->updateOrCreate(
            ['supplier_name' => 'Customer Segment Food supply 4 · Haruto Tran Fabledesk · Fabledesk'],
            [
                'supplier_name' => 'Customer Segment Food supply 4 · Haruto Tran Fabledesk · Fabledesk',
                'next_delivery' => '2026-12-01',
                'preferred' => false,
                'contact_name' => 'Haruto Tran Fabledesk',
                'min_order' => 59,
                'contract_until' => '2026-12-01'
            ]
        );
        CustomerSegmentFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Segment Food diary 1 · Linh Nguyen Fabledesk · Fabledesk'],
            [
                'entry_title' => 'Customer Segment Food diary 1 · Linh Nguyen Fabledesk · Fabledesk',
                'entry_body' => 'Customer Segment Food diary 1 · Linh Nguyen Fabledesk · Fabledesk is a restaurant row for Fabledesk in Penang, Malaysia. The amount on this row is 2603.00 MYR. It belongs on the Diary · Fabledesk book and is not reused by another application.',
                'severity' => 'info',
                'witness_name' => 'Linh Nguyen Fabledesk',
                'minutes_spent' => 44,
                'cost_impact' => 2603.00
            ]
        );
        CustomerSegmentFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Segment Food diary 2 · Jiwoo Tran Fabledesk · Fabledesk'],
            [
                'entry_title' => 'Customer Segment Food diary 2 · Jiwoo Tran Fabledesk · Fabledesk',
                'entry_body' => 'Customer Segment Food diary 2 · Jiwoo Tran Fabledesk · Fabledesk is a restaurant row for Fabledesk in Penang, Malaysia. The amount on this row is 2627.00 MYR. It belongs on the Diary · Fabledesk book and is not reused by another application.',
                'severity' => 'watch',
                'witness_name' => 'Jiwoo Tran Fabledesk',
                'minutes_spent' => 49,
                'cost_impact' => 2627.00
            ]
        );
        CustomerSegmentFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Segment Food diary 3 · An Nguyen Fabledesk · Fabledesk'],
            [
                'entry_title' => 'Customer Segment Food diary 3 · An Nguyen Fabledesk · Fabledesk',
                'entry_body' => 'Customer Segment Food diary 3 · An Nguyen Fabledesk · Fabledesk is a restaurant row for Fabledesk in Penang, Malaysia. The amount on this row is 2651.00 MYR. It belongs on the Diary · Fabledesk book and is not reused by another application.',
                'severity' => 'act',
                'witness_name' => 'An Nguyen Fabledesk',
                'minutes_spent' => 54,
                'cost_impact' => 2651.00
            ]
        );
        CustomerSegmentFoodDiary::query()->updateOrCreate(
            ['entry_title' => 'Customer Segment Food diary 4 · Riku Tran Fabledesk · Fabledesk'],
            [
                'entry_title' => 'Customer Segment Food diary 4 · Riku Tran Fabledesk · Fabledesk',
                'entry_body' => 'Customer Segment Food diary 4 · Riku Tran Fabledesk · Fabledesk is a restaurant row for Fabledesk in Penang, Malaysia. The amount on this row is 2675.00 MYR. It belongs on the Diary · Fabledesk book and is not reused by another application.',
                'severity' => 'stop',
                'witness_name' => 'Riku Tran Fabledesk',
                'minutes_spent' => 59,
                'cost_impact' => 2675.00
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'customer-segment-food-open'],
            [
                'title' => 'How Fabledesk opens Customer Segment Food',
                'excerpt' => 'Customer Segment Food at Fabledesk is how a Penang kitchen opens the day: who is booked, what is owed, and what is running low.',
                'body' => 'Fabledesk in Penang runs Customer Segment Food from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'customer-segment-food-monday'],
            [
                'title' => 'Customer Segment Food Monday checklist',
                'category' => 'restaurant',
                'body' => 'Open Customer Segment Food, then Money · Fabledesk, then Diary · Fabledesk. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
