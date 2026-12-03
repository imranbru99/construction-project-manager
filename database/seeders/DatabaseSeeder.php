<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\ConstructionProjectManagerRecord;
use App\Models\ConstructionProjectManagerParty;
use App\Models\ConstructionProjectManagerCash;
use App\Models\ConstructionProjectManagerCrew;
use App\Models\ConstructionProjectManagerSupply;
use App\Models\ConstructionProjectManagerDiary;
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
                'name' => 'Oakforge Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+8600000221',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@construction-project-manager.test'],
            [
                'name' => 'Hana Sato Oakforge',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+86000002211',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@construction-project-manager.test'],
            [
                'name' => 'Kenji Suzuki Oakforge',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+86000002212',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Oakforge',
            'legal_name' => 'Oakforge Construction Project Manager',
            'tagline' => 'Construction Project Manager in Shanghai',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'China',
            'city' => 'Shanghai',
            'currency' => 'CNY',
            'address' => '321 Nanjing Road, Shanghai, China',
            'timezone' => 'Asia/Shanghai',
            'locale' => 'zh_CN',
            'company_phone' => '+8600000221',
            'company_email' => 'hello@construction-project-manager.test',
            'whatsapp' => '8600000221',
            'service_area' => 'Shanghai, China',
            'tax_name' => 'VAT',
            'tax_rate' => '13',
            'invoice_prefix' => 'OAKF-0221',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                ConstructionProjectManagerRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Project Manager record 1 · Hana Sato Oakforge · Oakforge'],
            [
                'job_code' => 'Construction Project Manager record 1 · Hana Sato Oakforge · Oakforge',
                'client_name' => 'Hana Sato Oakforge',
                'started_on' => '2026-12-06',
                'location_name' => 'Hana Sato Oakforge',
                'window_end' => '2026-12-06 08:15:00',
                'approved_flag' => true
            ]
        );
        ConstructionProjectManagerRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Project Manager record 2 · Kenji Suzuki Oakforge · Oakforge'],
            [
                'job_code' => 'Construction Project Manager record 2 · Kenji Suzuki Oakforge · Oakforge',
                'client_name' => 'Kenji Suzuki Oakforge',
                'started_on' => '2026-12-07',
                'location_name' => 'Kenji Suzuki Oakforge',
                'window_end' => '2026-12-07 09:15:00',
                'approved_flag' => false
            ]
        );
        ConstructionProjectManagerRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Project Manager record 3 · Mei Sato Oakforge · Oakforge'],
            [
                'job_code' => 'Construction Project Manager record 3 · Mei Sato Oakforge · Oakforge',
                'client_name' => 'Mei Sato Oakforge',
                'started_on' => '2026-12-08',
                'location_name' => 'Mei Sato Oakforge',
                'window_end' => '2026-12-08 10:15:00',
                'approved_flag' => true
            ]
        );
        ConstructionProjectManagerRecord::query()->updateOrCreate(
            ['job_code' => 'Construction Project Manager record 4 · Sora Suzuki Oakforge · Oakforge'],
            [
                'job_code' => 'Construction Project Manager record 4 · Sora Suzuki Oakforge · Oakforge',
                'client_name' => 'Sora Suzuki Oakforge',
                'started_on' => '2026-12-09',
                'location_name' => 'Sora Suzuki Oakforge',
                'window_end' => '2026-12-09 11:15:00',
                'approved_flag' => false
            ]
        );
        ConstructionProjectManagerParty::query()->updateOrCreate(
            ['account_name' => 'Construction Project Manager party 1 · Minh Sato Oakforge · Oakforge'],
            [
                'account_name' => 'Construction Project Manager party 1 · Minh Sato Oakforge · Oakforge',
                'contact_name' => 'Minh Sato Oakforge',
                'city_name' => 'Minh Sato Oakforge',
                'channel_name' => 'Minh Sato Oakforge',
                'location_name' => 'Minh Sato Oakforge',
                'handler_name' => 'Minh Sato Oakforge'
            ]
        );
        ConstructionProjectManagerParty::query()->updateOrCreate(
            ['account_name' => 'Construction Project Manager party 2 · Aya Suzuki Oakforge · Oakforge'],
            [
                'account_name' => 'Construction Project Manager party 2 · Aya Suzuki Oakforge · Oakforge',
                'contact_name' => 'Aya Suzuki Oakforge',
                'city_name' => 'Aya Suzuki Oakforge',
                'channel_name' => 'Aya Suzuki Oakforge',
                'location_name' => 'Aya Suzuki Oakforge',
                'handler_name' => 'Aya Suzuki Oakforge'
            ]
        );
        ConstructionProjectManagerParty::query()->updateOrCreate(
            ['account_name' => 'Construction Project Manager party 3 · Wei Sato Oakforge · Oakforge'],
            [
                'account_name' => 'Construction Project Manager party 3 · Wei Sato Oakforge · Oakforge',
                'contact_name' => 'Wei Sato Oakforge',
                'city_name' => 'Wei Sato Oakforge',
                'channel_name' => 'Wei Sato Oakforge',
                'location_name' => 'Wei Sato Oakforge',
                'handler_name' => 'Wei Sato Oakforge'
            ]
        );
        ConstructionProjectManagerParty::query()->updateOrCreate(
            ['account_name' => 'Construction Project Manager party 4 · Haruto Suzuki Oakforge · Oakforge'],
            [
                'account_name' => 'Construction Project Manager party 4 · Haruto Suzuki Oakforge · Oakforge',
                'contact_name' => 'Haruto Suzuki Oakforge',
                'city_name' => 'Haruto Suzuki Oakforge',
                'channel_name' => 'Haruto Suzuki Oakforge',
                'location_name' => 'Haruto Suzuki Oakforge',
                'handler_name' => 'Haruto Suzuki Oakforge'
            ]
        );
        ConstructionProjectManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Project Manager cash 1 · Linh Sato Oakforge · Oakforge'],
            [
                'payer_name' => 'Construction Project Manager cash 1 · Linh Sato Oakforge · Oakforge',
                'due_on' => '2026-12-06',
                'tax_amount' => 4261.00,
                'late_fee' => 4261.00,
                'approved_flag' => true,
                'money_note' => 'Construction Project Manager cash 1 · Linh Sato Oakforge · Oakforge is a construction row for Oakforge in Shanghai, China. The amount on this row is 4261.00 CNY. It belongs on the Money · Oakforge book and is not reused by another application.'
            ]
        );
        ConstructionProjectManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Project Manager cash 2 · Jiwoo Suzuki Oakforge · Oakforge'],
            [
                'payer_name' => 'Construction Project Manager cash 2 · Jiwoo Suzuki Oakforge · Oakforge',
                'due_on' => '2026-12-07',
                'tax_amount' => 4285.00,
                'late_fee' => 4285.00,
                'approved_flag' => false,
                'money_note' => 'Construction Project Manager cash 2 · Jiwoo Suzuki Oakforge · Oakforge is a construction row for Oakforge in Shanghai, China. The amount on this row is 4285.00 CNY. It belongs on the Money · Oakforge book and is not reused by another application.'
            ]
        );
        ConstructionProjectManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Project Manager cash 3 · An Sato Oakforge · Oakforge'],
            [
                'payer_name' => 'Construction Project Manager cash 3 · An Sato Oakforge · Oakforge',
                'due_on' => '2026-12-08',
                'tax_amount' => 4309.00,
                'late_fee' => 4309.00,
                'approved_flag' => true,
                'money_note' => 'Construction Project Manager cash 3 · An Sato Oakforge · Oakforge is a construction row for Oakforge in Shanghai, China. The amount on this row is 4309.00 CNY. It belongs on the Money · Oakforge book and is not reused by another application.'
            ]
        );
        ConstructionProjectManagerCash::query()->updateOrCreate(
            ['payer_name' => 'Construction Project Manager cash 4 · Riku Suzuki Oakforge · Oakforge'],
            [
                'payer_name' => 'Construction Project Manager cash 4 · Riku Suzuki Oakforge · Oakforge',
                'due_on' => '2026-12-09',
                'tax_amount' => 4333.00,
                'late_fee' => 4333.00,
                'approved_flag' => false,
                'money_note' => 'Construction Project Manager cash 4 · Riku Suzuki Oakforge · Oakforge is a construction row for Oakforge in Shanghai, China. The amount on this row is 4333.00 CNY. It belongs on the Money · Oakforge book and is not reused by another application.'
            ]
        );
        ConstructionProjectManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Project Manager crew 1 · Hana Sato Oakforge · Oakforge'],
            [
                'role_title' => 'Construction Project Manager crew 1 · Hana Sato Oakforge · Oakforge',
                'hourly_rate' => 4272.00,
                'active_crew' => true,
                'overtime_ok' => true,
                'badge_code' => 'Shanghai Badge 1',
                'crew_note' => 'Construction Project Manager crew 1 · Hana Sato Oakforge · Oakforge is a construction row for Oakforge in Shanghai, China. The amount on this row is 4272.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.'
            ]
        );
        ConstructionProjectManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Project Manager crew 2 · Kenji Suzuki Oakforge · Oakforge'],
            [
                'role_title' => 'Construction Project Manager crew 2 · Kenji Suzuki Oakforge · Oakforge',
                'hourly_rate' => 4296.00,
                'active_crew' => false,
                'overtime_ok' => false,
                'badge_code' => 'Shanghai Badge 2',
                'crew_note' => 'Construction Project Manager crew 2 · Kenji Suzuki Oakforge · Oakforge is a construction row for Oakforge in Shanghai, China. The amount on this row is 4296.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.'
            ]
        );
        ConstructionProjectManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Project Manager crew 3 · Mei Sato Oakforge · Oakforge'],
            [
                'role_title' => 'Construction Project Manager crew 3 · Mei Sato Oakforge · Oakforge',
                'hourly_rate' => 4320.00,
                'active_crew' => true,
                'overtime_ok' => true,
                'badge_code' => 'Shanghai Badge 3',
                'crew_note' => 'Construction Project Manager crew 3 · Mei Sato Oakforge · Oakforge is a construction row for Oakforge in Shanghai, China. The amount on this row is 4320.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.'
            ]
        );
        ConstructionProjectManagerCrew::query()->updateOrCreate(
            ['role_title' => 'Construction Project Manager crew 4 · Sora Suzuki Oakforge · Oakforge'],
            [
                'role_title' => 'Construction Project Manager crew 4 · Sora Suzuki Oakforge · Oakforge',
                'hourly_rate' => 4344.00,
                'active_crew' => false,
                'overtime_ok' => false,
                'badge_code' => 'Shanghai Badge 4',
                'crew_note' => 'Construction Project Manager crew 4 · Sora Suzuki Oakforge · Oakforge is a construction row for Oakforge in Shanghai, China. The amount on this row is 4344.00 CNY. It belongs on the Crew · Shanghai book and is not reused by another application.'
            ]
        );
        ConstructionProjectManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Project Manager supply 1 · Minh Sato Oakforge · Oakforge'],
            [
                'item_name' => 'Construction Project Manager supply 1 · Minh Sato Oakforge · Oakforge',
                'last_cost' => 4283.00,
                'lead_days' => 43,
                'preferred' => true,
                'contract_until' => '2026-12-06',
                'supply_note' => 'Construction Project Manager supply 1 · Minh Sato Oakforge · Oakforge is a construction row for Oakforge in Shanghai, China. The amount on this row is 4283.00 CNY. It belongs on the Suppliers · Construction Project Manager book and is not reused by another application.'
            ]
        );
        ConstructionProjectManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Project Manager supply 2 · Aya Suzuki Oakforge · Oakforge'],
            [
                'item_name' => 'Construction Project Manager supply 2 · Aya Suzuki Oakforge · Oakforge',
                'last_cost' => 4307.00,
                'lead_days' => 48,
                'preferred' => false,
                'contract_until' => '2026-12-07',
                'supply_note' => 'Construction Project Manager supply 2 · Aya Suzuki Oakforge · Oakforge is a construction row for Oakforge in Shanghai, China. The amount on this row is 4307.00 CNY. It belongs on the Suppliers · Construction Project Manager book and is not reused by another application.'
            ]
        );
        ConstructionProjectManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Project Manager supply 3 · Wei Sato Oakforge · Oakforge'],
            [
                'item_name' => 'Construction Project Manager supply 3 · Wei Sato Oakforge · Oakforge',
                'last_cost' => 4331.00,
                'lead_days' => 53,
                'preferred' => true,
                'contract_until' => '2026-12-08',
                'supply_note' => 'Construction Project Manager supply 3 · Wei Sato Oakforge · Oakforge is a construction row for Oakforge in Shanghai, China. The amount on this row is 4331.00 CNY. It belongs on the Suppliers · Construction Project Manager book and is not reused by another application.'
            ]
        );
        ConstructionProjectManagerSupply::query()->updateOrCreate(
            ['item_name' => 'Construction Project Manager supply 4 · Haruto Suzuki Oakforge · Oakforge'],
            [
                'item_name' => 'Construction Project Manager supply 4 · Haruto Suzuki Oakforge · Oakforge',
                'last_cost' => 4355.00,
                'lead_days' => 58,
                'preferred' => false,
                'contract_until' => '2026-12-09',
                'supply_note' => 'Construction Project Manager supply 4 · Haruto Suzuki Oakforge · Oakforge is a construction row for Oakforge in Shanghai, China. The amount on this row is 4355.00 CNY. It belongs on the Suppliers · Construction Project Manager book and is not reused by another application.'
            ]
        );
        ConstructionProjectManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Construction Project Manager diary 1 · Linh Sato Oakforge · Oakforge'],
            [
                'location_name' => 'Construction Project Manager diary 1 · Linh Sato Oakforge · Oakforge',
                'closed_flag' => true,
                'witness_name' => 'Linh Sato Oakforge',
                'public_flag' => true,
                'diary_note' => 'Construction Project Manager diary 1 · Linh Sato Oakforge · Oakforge is a construction row for Oakforge in Shanghai, China. The amount on this row is 4294.00 CNY. It belongs on the Diary · Oakforge book and is not reused by another application.',
                'happened_on' => '2026-12-06'
            ]
        );
        ConstructionProjectManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Construction Project Manager diary 2 · Jiwoo Suzuki Oakforge · Oakforge'],
            [
                'location_name' => 'Construction Project Manager diary 2 · Jiwoo Suzuki Oakforge · Oakforge',
                'closed_flag' => false,
                'witness_name' => 'Jiwoo Suzuki Oakforge',
                'public_flag' => false,
                'diary_note' => 'Construction Project Manager diary 2 · Jiwoo Suzuki Oakforge · Oakforge is a construction row for Oakforge in Shanghai, China. The amount on this row is 4318.00 CNY. It belongs on the Diary · Oakforge book and is not reused by another application.',
                'happened_on' => '2026-12-07'
            ]
        );
        ConstructionProjectManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Construction Project Manager diary 3 · An Sato Oakforge · Oakforge'],
            [
                'location_name' => 'Construction Project Manager diary 3 · An Sato Oakforge · Oakforge',
                'closed_flag' => true,
                'witness_name' => 'An Sato Oakforge',
                'public_flag' => true,
                'diary_note' => 'Construction Project Manager diary 3 · An Sato Oakforge · Oakforge is a construction row for Oakforge in Shanghai, China. The amount on this row is 4342.00 CNY. It belongs on the Diary · Oakforge book and is not reused by another application.',
                'happened_on' => '2026-12-08'
            ]
        );
        ConstructionProjectManagerDiary::query()->updateOrCreate(
            ['location_name' => 'Construction Project Manager diary 4 · Riku Suzuki Oakforge · Oakforge'],
            [
                'location_name' => 'Construction Project Manager diary 4 · Riku Suzuki Oakforge · Oakforge',
                'closed_flag' => false,
                'witness_name' => 'Riku Suzuki Oakforge',
                'public_flag' => false,
                'diary_note' => 'Construction Project Manager diary 4 · Riku Suzuki Oakforge · Oakforge is a construction row for Oakforge in Shanghai, China. The amount on this row is 4366.00 CNY. It belongs on the Diary · Oakforge book and is not reused by another application.',
                'happened_on' => '2026-12-09'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'construction-project-manager-open'],
            [
                'title' => 'How Oakforge opens Construction Project Manager',
                'excerpt' => 'Open Oakforge when the site in Shanghai needs Construction Project Manager handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Oakforge in Shanghai runs Construction Project Manager from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'construction-project-manager-monday'],
            [
                'title' => 'Construction Project Manager Monday checklist',
                'category' => 'construction',
                'body' => 'Open Construction Project Manager, then Money · Oakforge, then Diary · Oakforge. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
