<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TransportBackupRecord;
use App\Models\TransportBackupParty;
use App\Models\TransportBackupCash;
use App\Models\TransportBackupCrew;
use App\Models\TransportBackupSupply;
use App\Models\TransportBackupDiary;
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
                'name' => 'Ivoryline Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+97100000485',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@transport-backup.test'],
            [
                'name' => 'Omar Mansour Ivoryline',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+971000004851',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@transport-backup.test'],
            [
                'name' => 'Layla Saleh Ivoryline',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+971000004852',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Ivoryline',
            'legal_name' => 'Ivoryline Transport Backup',
            'tagline' => 'Transport Backup in Dubai',
            'brand_color' => '#7c2d12',
            'logo_path' => 'brand/logo.svg',
            'country' => 'United Arab Emirates',
            'city' => 'Dubai',
            'currency' => 'AED',
            'address' => '585 Sheikh Zayed Road, Dubai, United Arab Emirates',
            'timezone' => 'Asia/Dubai',
            'locale' => 'en_AE',
            'company_phone' => '+97100000485',
            'company_email' => 'hello@transport-backup.test',
            'whatsapp' => '97100000485',
            'service_area' => 'Dubai, United Arab Emirates',
            'tax_name' => 'VAT',
            'tax_rate' => '5',
            'invoice_prefix' => 'IVOR-0485',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                TransportBackupRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport Backup record 1 · Omar Mansour Ivoryline · Ivoryline'],
            [
                'unit_code' => 'Transport Backup record 1 · Omar Mansour Ivoryline · Ivoryline',
                'plate_no' => 'Dubai Plate 1',
                'delivered' => true,
                'opened_on' => '2026-12-27',
                'money_amount' => 4455.00,
                'source_name' => 'Omar Mansour Ivoryline'
            ]
        );
        TransportBackupRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport Backup record 2 · Layla Saleh Ivoryline · Ivoryline'],
            [
                'unit_code' => 'Transport Backup record 2 · Layla Saleh Ivoryline · Ivoryline',
                'plate_no' => 'Dubai Plate 2',
                'delivered' => false,
                'opened_on' => '2026-12-01',
                'money_amount' => 4479.00,
                'source_name' => 'Layla Saleh Ivoryline'
            ]
        );
        TransportBackupRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport Backup record 3 · Hassan Mansour Ivoryline · Ivoryline'],
            [
                'unit_code' => 'Transport Backup record 3 · Hassan Mansour Ivoryline · Ivoryline',
                'plate_no' => 'Dubai Plate 3',
                'delivered' => true,
                'opened_on' => '2026-12-02',
                'money_amount' => 4503.00,
                'source_name' => 'Hassan Mansour Ivoryline'
            ]
        );
        TransportBackupRecord::query()->updateOrCreate(
            ['unit_code' => 'Transport Backup record 4 · Yara Saleh Ivoryline · Ivoryline'],
            [
                'unit_code' => 'Transport Backup record 4 · Yara Saleh Ivoryline · Ivoryline',
                'plate_no' => 'Dubai Plate 4',
                'delivered' => false,
                'opened_on' => '2026-12-03',
                'money_amount' => 4527.00,
                'source_name' => 'Yara Saleh Ivoryline'
            ]
        );
        TransportBackupParty::query()->updateOrCreate(
            ['account_name' => 'Transport Backup party 1 · Karim Mansour Ivoryline · Ivoryline'],
            [
                'account_name' => 'Transport Backup party 1 · Karim Mansour Ivoryline · Ivoryline',
                'contact_name' => 'Karim Mansour Ivoryline',
                'credit_ok' => true,
                'due_on' => '2026-12-27',
                'handler_name' => 'Karim Mansour Ivoryline',
                'sequence_no' => 37
            ]
        );
        TransportBackupParty::query()->updateOrCreate(
            ['account_name' => 'Transport Backup party 2 · Hiba Saleh Ivoryline · Ivoryline'],
            [
                'account_name' => 'Transport Backup party 2 · Hiba Saleh Ivoryline · Ivoryline',
                'contact_name' => 'Hiba Saleh Ivoryline',
                'credit_ok' => false,
                'due_on' => '2026-12-01',
                'handler_name' => 'Hiba Saleh Ivoryline',
                'sequence_no' => 42
            ]
        );
        TransportBackupParty::query()->updateOrCreate(
            ['account_name' => 'Transport Backup party 3 · Samir Mansour Ivoryline · Ivoryline'],
            [
                'account_name' => 'Transport Backup party 3 · Samir Mansour Ivoryline · Ivoryline',
                'contact_name' => 'Samir Mansour Ivoryline',
                'credit_ok' => true,
                'due_on' => '2026-12-02',
                'handler_name' => 'Samir Mansour Ivoryline',
                'sequence_no' => 47
            ]
        );
        TransportBackupParty::query()->updateOrCreate(
            ['account_name' => 'Transport Backup party 4 · Dina Saleh Ivoryline · Ivoryline'],
            [
                'account_name' => 'Transport Backup party 4 · Dina Saleh Ivoryline · Ivoryline',
                'contact_name' => 'Dina Saleh Ivoryline',
                'credit_ok' => false,
                'due_on' => '2026-12-03',
                'handler_name' => 'Dina Saleh Ivoryline',
                'sequence_no' => 52
            ]
        );
        TransportBackupCash::query()->updateOrCreate(
            ['money_title' => 'Transport Backup cash 1 · Rashid Mansour Ivoryline · Ivoryline'],
            [
                'money_title' => 'Transport Backup cash 1 · Rashid Mansour Ivoryline · Ivoryline',
                'payer_name' => 'Rashid Mansour Ivoryline',
                'due_on' => '2026-12-27',
                'reference_code' => 'Dubai Reference 1',
                'currency_code' => 'Dubai Currency 1',
                'money_note' => 'Transport Backup cash 1 · Rashid Mansour Ivoryline · Ivoryline is a transport row for Ivoryline in Dubai, United Arab Emirates. The amount on this row is 4477.00 AED. It belongs on the Money · Ivoryline book and is not reused by another application.'
            ]
        );
        TransportBackupCash::query()->updateOrCreate(
            ['money_title' => 'Transport Backup cash 2 · Salma Saleh Ivoryline · Ivoryline'],
            [
                'money_title' => 'Transport Backup cash 2 · Salma Saleh Ivoryline · Ivoryline',
                'payer_name' => 'Salma Saleh Ivoryline',
                'due_on' => '2026-12-01',
                'reference_code' => 'Dubai Reference 2',
                'currency_code' => 'Dubai Currency 2',
                'money_note' => 'Transport Backup cash 2 · Salma Saleh Ivoryline · Ivoryline is a transport row for Ivoryline in Dubai, United Arab Emirates. The amount on this row is 4501.00 AED. It belongs on the Money · Ivoryline book and is not reused by another application.'
            ]
        );
        TransportBackupCash::query()->updateOrCreate(
            ['money_title' => 'Transport Backup cash 3 · Farid Mansour Ivoryline · Ivoryline'],
            [
                'money_title' => 'Transport Backup cash 3 · Farid Mansour Ivoryline · Ivoryline',
                'payer_name' => 'Farid Mansour Ivoryline',
                'due_on' => '2026-12-02',
                'reference_code' => 'Dubai Reference 3',
                'currency_code' => 'Dubai Currency 3',
                'money_note' => 'Transport Backup cash 3 · Farid Mansour Ivoryline · Ivoryline is a transport row for Ivoryline in Dubai, United Arab Emirates. The amount on this row is 4525.00 AED. It belongs on the Money · Ivoryline book and is not reused by another application.'
            ]
        );
        TransportBackupCash::query()->updateOrCreate(
            ['money_title' => 'Transport Backup cash 4 · Amira Saleh Ivoryline · Ivoryline'],
            [
                'money_title' => 'Transport Backup cash 4 · Amira Saleh Ivoryline · Ivoryline',
                'payer_name' => 'Amira Saleh Ivoryline',
                'due_on' => '2026-12-03',
                'reference_code' => 'Dubai Reference 4',
                'currency_code' => 'Dubai Currency 4',
                'money_note' => 'Transport Backup cash 4 · Amira Saleh Ivoryline · Ivoryline is a transport row for Ivoryline in Dubai, United Arab Emirates. The amount on this row is 4549.00 AED. It belongs on the Money · Ivoryline book and is not reused by another application.'
            ]
        );
        TransportBackupCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Backup crew 1 · Omar Mansour Ivoryline · Ivoryline'],
            [
                'crew_name' => 'Transport Backup crew 1 · Omar Mansour Ivoryline · Ivoryline',
                'role_title' => 'Dubai Role title 1',
                'phone_no' => 'Dubai Phone 1',
                'active_crew' => true,
                'crew_note' => 'Transport Backup crew 1 · Omar Mansour Ivoryline · Ivoryline is a transport row for Ivoryline in Dubai, United Arab Emirates. The amount on this row is 4488.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.',
                'language_name' => 'Omar Mansour Ivoryline'
            ]
        );
        TransportBackupCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Backup crew 2 · Layla Saleh Ivoryline · Ivoryline'],
            [
                'crew_name' => 'Transport Backup crew 2 · Layla Saleh Ivoryline · Ivoryline',
                'role_title' => 'Dubai Role title 2',
                'phone_no' => 'Dubai Phone 2',
                'active_crew' => false,
                'crew_note' => 'Transport Backup crew 2 · Layla Saleh Ivoryline · Ivoryline is a transport row for Ivoryline in Dubai, United Arab Emirates. The amount on this row is 4512.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.',
                'language_name' => 'Layla Saleh Ivoryline'
            ]
        );
        TransportBackupCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Backup crew 3 · Hassan Mansour Ivoryline · Ivoryline'],
            [
                'crew_name' => 'Transport Backup crew 3 · Hassan Mansour Ivoryline · Ivoryline',
                'role_title' => 'Dubai Role title 3',
                'phone_no' => 'Dubai Phone 3',
                'active_crew' => true,
                'crew_note' => 'Transport Backup crew 3 · Hassan Mansour Ivoryline · Ivoryline is a transport row for Ivoryline in Dubai, United Arab Emirates. The amount on this row is 4536.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.',
                'language_name' => 'Hassan Mansour Ivoryline'
            ]
        );
        TransportBackupCrew::query()->updateOrCreate(
            ['crew_name' => 'Transport Backup crew 4 · Yara Saleh Ivoryline · Ivoryline'],
            [
                'crew_name' => 'Transport Backup crew 4 · Yara Saleh Ivoryline · Ivoryline',
                'role_title' => 'Dubai Role title 4',
                'phone_no' => 'Dubai Phone 4',
                'active_crew' => false,
                'crew_note' => 'Transport Backup crew 4 · Yara Saleh Ivoryline · Ivoryline is a transport row for Ivoryline in Dubai, United Arab Emirates. The amount on this row is 4560.00 AED. It belongs on the Crew · Dubai book and is not reused by another application.',
                'language_name' => 'Yara Saleh Ivoryline'
            ]
        );
        TransportBackupSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Backup supply 1 · Karim Mansour Ivoryline · Ivoryline'],
            [
                'supplier_name' => 'Transport Backup supply 1 · Karim Mansour Ivoryline · Ivoryline',
                'item_name' => 'Karim Mansour Ivoryline',
                'lead_days' => 37,
                'contact_name' => 'Karim Mansour Ivoryline',
                'contract_until' => '2026-12-27',
                'tax_number' => 'Dubai Tax number 1'
            ]
        );
        TransportBackupSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Backup supply 2 · Hiba Saleh Ivoryline · Ivoryline'],
            [
                'supplier_name' => 'Transport Backup supply 2 · Hiba Saleh Ivoryline · Ivoryline',
                'item_name' => 'Hiba Saleh Ivoryline',
                'lead_days' => 42,
                'contact_name' => 'Hiba Saleh Ivoryline',
                'contract_until' => '2026-12-01',
                'tax_number' => 'Dubai Tax number 2'
            ]
        );
        TransportBackupSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Backup supply 3 · Samir Mansour Ivoryline · Ivoryline'],
            [
                'supplier_name' => 'Transport Backup supply 3 · Samir Mansour Ivoryline · Ivoryline',
                'item_name' => 'Samir Mansour Ivoryline',
                'lead_days' => 47,
                'contact_name' => 'Samir Mansour Ivoryline',
                'contract_until' => '2026-12-02',
                'tax_number' => 'Dubai Tax number 3'
            ]
        );
        TransportBackupSupply::query()->updateOrCreate(
            ['supplier_name' => 'Transport Backup supply 4 · Dina Saleh Ivoryline · Ivoryline'],
            [
                'supplier_name' => 'Transport Backup supply 4 · Dina Saleh Ivoryline · Ivoryline',
                'item_name' => 'Dina Saleh Ivoryline',
                'lead_days' => 52,
                'contact_name' => 'Dina Saleh Ivoryline',
                'contract_until' => '2026-12-03',
                'tax_number' => 'Dubai Tax number 4'
            ]
        );
        TransportBackupDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Backup diary 1 · Rashid Mansour Ivoryline · Ivoryline'],
            [
                'entry_title' => 'Transport Backup diary 1 · Rashid Mansour Ivoryline · Ivoryline',
                'happened_on' => '2026-12-27',
                'entry_body' => 'Transport Backup diary 1 · Rashid Mansour Ivoryline · Ivoryline is a transport row for Ivoryline in Dubai, United Arab Emirates. The amount on this row is 4510.00 AED. It belongs on the Diary · Ivoryline book and is not reused by another application.',
                'severity' => 'info',
                'witness_name' => 'Rashid Mansour Ivoryline',
                'attachment_ref' => 'Dubai File reference 1'
            ]
        );
        TransportBackupDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Backup diary 2 · Salma Saleh Ivoryline · Ivoryline'],
            [
                'entry_title' => 'Transport Backup diary 2 · Salma Saleh Ivoryline · Ivoryline',
                'happened_on' => '2026-12-01',
                'entry_body' => 'Transport Backup diary 2 · Salma Saleh Ivoryline · Ivoryline is a transport row for Ivoryline in Dubai, United Arab Emirates. The amount on this row is 4534.00 AED. It belongs on the Diary · Ivoryline book and is not reused by another application.',
                'severity' => 'watch',
                'witness_name' => 'Salma Saleh Ivoryline',
                'attachment_ref' => 'Dubai File reference 2'
            ]
        );
        TransportBackupDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Backup diary 3 · Farid Mansour Ivoryline · Ivoryline'],
            [
                'entry_title' => 'Transport Backup diary 3 · Farid Mansour Ivoryline · Ivoryline',
                'happened_on' => '2026-12-02',
                'entry_body' => 'Transport Backup diary 3 · Farid Mansour Ivoryline · Ivoryline is a transport row for Ivoryline in Dubai, United Arab Emirates. The amount on this row is 4558.00 AED. It belongs on the Diary · Ivoryline book and is not reused by another application.',
                'severity' => 'act',
                'witness_name' => 'Farid Mansour Ivoryline',
                'attachment_ref' => 'Dubai File reference 3'
            ]
        );
        TransportBackupDiary::query()->updateOrCreate(
            ['entry_title' => 'Transport Backup diary 4 · Amira Saleh Ivoryline · Ivoryline'],
            [
                'entry_title' => 'Transport Backup diary 4 · Amira Saleh Ivoryline · Ivoryline',
                'happened_on' => '2026-12-03',
                'entry_body' => 'Transport Backup diary 4 · Amira Saleh Ivoryline · Ivoryline is a transport row for Ivoryline in Dubai, United Arab Emirates. The amount on this row is 4582.00 AED. It belongs on the Diary · Ivoryline book and is not reused by another application.',
                'severity' => 'stop',
                'witness_name' => 'Amira Saleh Ivoryline',
                'attachment_ref' => 'Dubai File reference 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'transport-backup-open'],
            [
                'title' => 'How Ivoryline opens Transport Backup',
                'excerpt' => 'Open Ivoryline when the fleet in Dubai needs Transport Backup handled beside payroll, vendors, and the week\'s cash.',
                'body' => 'Ivoryline in Dubai runs Transport Backup from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'transport-backup-monday'],
            [
                'title' => 'Transport Backup Monday checklist',
                'category' => 'transport',
                'body' => 'Open Transport Backup, then Money · Ivoryline, then Diary · Ivoryline. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
