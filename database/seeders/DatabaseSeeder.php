<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SchoolBackupRecord;
use App\Models\SchoolBackupParty;
use App\Models\SchoolBackupCash;
use App\Models\SchoolBackupCrew;
use App\Models\SchoolBackupSupply;
use App\Models\SchoolBackupDiary;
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
                'name' => 'Hearthroom Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+3300000384',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@school-backup.test'],
            [
                'name' => 'Elena Moreau Hearthroom',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+33000003841',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@school-backup.test'],
            [
                'name' => 'Jonas Costa Hearthroom',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+33000003842',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Hearthroom',
            'legal_name' => 'Hearthroom School Backup',
            'tagline' => 'School Backup in Paris',
            'brand_color' => '#3f6212',
            'logo_path' => 'brand/logo.svg',
            'country' => 'France',
            'city' => 'Paris',
            'currency' => 'EUR',
            'address' => '484 Rue de Rivoli, Paris, France',
            'timezone' => 'Europe/Paris',
            'locale' => 'fr_FR',
            'company_phone' => '+3300000384',
            'company_email' => 'hello@school-backup.test',
            'whatsapp' => '3300000384',
            'service_area' => 'Paris, France',
            'tax_name' => 'TVA',
            'tax_rate' => '20',
            'invoice_prefix' => 'HEAR-0384',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                SchoolBackupRecord::query()->updateOrCreate(
            ['student_code' => 'School Backup record 1 · Elena Moreau Hearthroom · Hearthroom'],
            [
                'student_code' => 'School Backup record 1 · Elena Moreau Hearthroom · Hearthroom',
                'course_name' => 'Elena Moreau Hearthroom',
                'session_on' => '2026-12-07',
                'reference_code' => 'Paris Reference 1',
                'owner_name' => 'Elena Moreau Hearthroom',
                'source_name' => 'Elena Moreau Hearthroom'
            ]
        );
        SchoolBackupRecord::query()->updateOrCreate(
            ['student_code' => 'School Backup record 2 · Jonas Costa Hearthroom · Hearthroom'],
            [
                'student_code' => 'School Backup record 2 · Jonas Costa Hearthroom · Hearthroom',
                'course_name' => 'Jonas Costa Hearthroom',
                'session_on' => '2026-12-08',
                'reference_code' => 'Paris Reference 2',
                'owner_name' => 'Jonas Costa Hearthroom',
                'source_name' => 'Jonas Costa Hearthroom'
            ]
        );
        SchoolBackupRecord::query()->updateOrCreate(
            ['student_code' => 'School Backup record 3 · Ines Moreau Hearthroom · Hearthroom'],
            [
                'student_code' => 'School Backup record 3 · Ines Moreau Hearthroom · Hearthroom',
                'course_name' => 'Ines Moreau Hearthroom',
                'session_on' => '2026-12-09',
                'reference_code' => 'Paris Reference 3',
                'owner_name' => 'Ines Moreau Hearthroom',
                'source_name' => 'Ines Moreau Hearthroom'
            ]
        );
        SchoolBackupRecord::query()->updateOrCreate(
            ['student_code' => 'School Backup record 4 · Hugo Costa Hearthroom · Hearthroom'],
            [
                'student_code' => 'School Backup record 4 · Hugo Costa Hearthroom · Hearthroom',
                'course_name' => 'Hugo Costa Hearthroom',
                'session_on' => '2026-12-10',
                'reference_code' => 'Paris Reference 4',
                'owner_name' => 'Hugo Costa Hearthroom',
                'source_name' => 'Hugo Costa Hearthroom'
            ]
        );
        SchoolBackupParty::query()->updateOrCreate(
            ['learner_name' => 'School Backup party 1 · Greta Moreau Hearthroom · Hearthroom'],
            [
                'learner_name' => 'School Backup party 1 · Greta Moreau Hearthroom · Hearthroom',
                'guardian_name' => 'Greta Moreau Hearthroom',
                'attendance_pct' => 26,
                'active_student' => true,
                'priority_band' => 'low',
                'channel_name' => 'Greta Moreau Hearthroom'
            ]
        );
        SchoolBackupParty::query()->updateOrCreate(
            ['learner_name' => 'School Backup party 2 · Luca Costa Hearthroom · Hearthroom'],
            [
                'learner_name' => 'School Backup party 2 · Luca Costa Hearthroom · Hearthroom',
                'guardian_name' => 'Luca Costa Hearthroom',
                'attendance_pct' => 31,
                'active_student' => false,
                'priority_band' => 'normal',
                'channel_name' => 'Luca Costa Hearthroom'
            ]
        );
        SchoolBackupParty::query()->updateOrCreate(
            ['learner_name' => 'School Backup party 3 · Freya Moreau Hearthroom · Hearthroom'],
            [
                'learner_name' => 'School Backup party 3 · Freya Moreau Hearthroom · Hearthroom',
                'guardian_name' => 'Freya Moreau Hearthroom',
                'attendance_pct' => 36,
                'active_student' => true,
                'priority_band' => 'high',
                'channel_name' => 'Freya Moreau Hearthroom'
            ]
        );
        SchoolBackupParty::query()->updateOrCreate(
            ['learner_name' => 'School Backup party 4 · Mateo Costa Hearthroom · Hearthroom'],
            [
                'learner_name' => 'School Backup party 4 · Mateo Costa Hearthroom · Hearthroom',
                'guardian_name' => 'Mateo Costa Hearthroom',
                'attendance_pct' => 41,
                'active_student' => false,
                'priority_band' => 'urgent',
                'channel_name' => 'Mateo Costa Hearthroom'
            ]
        );
        SchoolBackupCash::query()->updateOrCreate(
            ['reference_code' => 'School Backup cash 1 · Clara Moreau Hearthroom · Hearthroom'],
            [
                'reference_code' => 'School Backup cash 1 · Clara Moreau Hearthroom · Hearthroom',
                'currency_code' => 'Paris Currency 1',
                'money_note' => 'School Backup cash 1 · Clara Moreau Hearthroom · Hearthroom is a education row for Hearthroom in Paris, France. The amount on this row is 2558.00 EUR. It belongs on the Money · Hearthroom book and is not reused by another application.',
                'due_on' => '2026-12-07',
                'tax_amount' => 2558.00,
                'money_state' => 'draft'
            ]
        );
        SchoolBackupCash::query()->updateOrCreate(
            ['reference_code' => 'School Backup cash 2 · Soren Costa Hearthroom · Hearthroom'],
            [
                'reference_code' => 'School Backup cash 2 · Soren Costa Hearthroom · Hearthroom',
                'currency_code' => 'Paris Currency 2',
                'money_note' => 'School Backup cash 2 · Soren Costa Hearthroom · Hearthroom is a education row for Hearthroom in Paris, France. The amount on this row is 2582.00 EUR. It belongs on the Money · Hearthroom book and is not reused by another application.',
                'due_on' => '2026-12-08',
                'tax_amount' => 2582.00,
                'money_state' => 'sent'
            ]
        );
        SchoolBackupCash::query()->updateOrCreate(
            ['reference_code' => 'School Backup cash 3 · Petra Moreau Hearthroom · Hearthroom'],
            [
                'reference_code' => 'School Backup cash 3 · Petra Moreau Hearthroom · Hearthroom',
                'currency_code' => 'Paris Currency 3',
                'money_note' => 'School Backup cash 3 · Petra Moreau Hearthroom · Hearthroom is a education row for Hearthroom in Paris, France. The amount on this row is 2606.00 EUR. It belongs on the Money · Hearthroom book and is not reused by another application.',
                'due_on' => '2026-12-09',
                'tax_amount' => 2606.00,
                'money_state' => 'partial'
            ]
        );
        SchoolBackupCash::query()->updateOrCreate(
            ['reference_code' => 'School Backup cash 4 · Nolan Costa Hearthroom · Hearthroom'],
            [
                'reference_code' => 'School Backup cash 4 · Nolan Costa Hearthroom · Hearthroom',
                'currency_code' => 'Paris Currency 4',
                'money_note' => 'School Backup cash 4 · Nolan Costa Hearthroom · Hearthroom is a education row for Hearthroom in Paris, France. The amount on this row is 2630.00 EUR. It belongs on the Money · Hearthroom book and is not reused by another application.',
                'due_on' => '2026-12-10',
                'tax_amount' => 2630.00,
                'money_state' => 'paid'
            ]
        );
        SchoolBackupCrew::query()->updateOrCreate(
            ['station_name' => 'School Backup crew 1 · Elena Moreau Hearthroom · Hearthroom'],
            [
                'station_name' => 'School Backup crew 1 · Elena Moreau Hearthroom · Hearthroom',
                'review_on' => '2026-12-07',
                'overtime_ok' => true,
                'crew_note' => 'School Backup crew 1 · Elena Moreau Hearthroom · Hearthroom is a education row for Hearthroom in Paris, France. The amount on this row is 2569.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'hourly_rate' => 2569.00,
                'hours_week' => 26
            ]
        );
        SchoolBackupCrew::query()->updateOrCreate(
            ['station_name' => 'School Backup crew 2 · Jonas Costa Hearthroom · Hearthroom'],
            [
                'station_name' => 'School Backup crew 2 · Jonas Costa Hearthroom · Hearthroom',
                'review_on' => '2026-12-08',
                'overtime_ok' => false,
                'crew_note' => 'School Backup crew 2 · Jonas Costa Hearthroom · Hearthroom is a education row for Hearthroom in Paris, France. The amount on this row is 2593.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'hourly_rate' => 2593.00,
                'hours_week' => 31
            ]
        );
        SchoolBackupCrew::query()->updateOrCreate(
            ['station_name' => 'School Backup crew 3 · Ines Moreau Hearthroom · Hearthroom'],
            [
                'station_name' => 'School Backup crew 3 · Ines Moreau Hearthroom · Hearthroom',
                'review_on' => '2026-12-09',
                'overtime_ok' => true,
                'crew_note' => 'School Backup crew 3 · Ines Moreau Hearthroom · Hearthroom is a education row for Hearthroom in Paris, France. The amount on this row is 2617.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'hourly_rate' => 2617.00,
                'hours_week' => 36
            ]
        );
        SchoolBackupCrew::query()->updateOrCreate(
            ['station_name' => 'School Backup crew 4 · Hugo Costa Hearthroom · Hearthroom'],
            [
                'station_name' => 'School Backup crew 4 · Hugo Costa Hearthroom · Hearthroom',
                'review_on' => '2026-12-10',
                'overtime_ok' => false,
                'crew_note' => 'School Backup crew 4 · Hugo Costa Hearthroom · Hearthroom is a education row for Hearthroom in Paris, France. The amount on this row is 2641.00 EUR. It belongs on the Crew · Paris book and is not reused by another application.',
                'hourly_rate' => 2641.00,
                'hours_week' => 41
            ]
        );
        SchoolBackupSupply::query()->updateOrCreate(
            ['contact_name' => 'School Backup supply 1 · Greta Moreau Hearthroom · Hearthroom'],
            [
                'contact_name' => 'School Backup supply 1 · Greta Moreau Hearthroom · Hearthroom',
                'min_order' => 26,
                'contract_until' => '2026-12-07',
                'supply_note' => 'School Backup supply 1 · Greta Moreau Hearthroom · Hearthroom is a education row for Hearthroom in Paris, France. The amount on this row is 2580.00 EUR. It belongs on the Suppliers · School Backup book and is not reused by another application.',
                'tax_number' => 'Paris Tax number 1',
                'pack_qty' => 26
            ]
        );
        SchoolBackupSupply::query()->updateOrCreate(
            ['contact_name' => 'School Backup supply 2 · Luca Costa Hearthroom · Hearthroom'],
            [
                'contact_name' => 'School Backup supply 2 · Luca Costa Hearthroom · Hearthroom',
                'min_order' => 31,
                'contract_until' => '2026-12-08',
                'supply_note' => 'School Backup supply 2 · Luca Costa Hearthroom · Hearthroom is a education row for Hearthroom in Paris, France. The amount on this row is 2604.00 EUR. It belongs on the Suppliers · School Backup book and is not reused by another application.',
                'tax_number' => 'Paris Tax number 2',
                'pack_qty' => 31
            ]
        );
        SchoolBackupSupply::query()->updateOrCreate(
            ['contact_name' => 'School Backup supply 3 · Freya Moreau Hearthroom · Hearthroom'],
            [
                'contact_name' => 'School Backup supply 3 · Freya Moreau Hearthroom · Hearthroom',
                'min_order' => 36,
                'contract_until' => '2026-12-09',
                'supply_note' => 'School Backup supply 3 · Freya Moreau Hearthroom · Hearthroom is a education row for Hearthroom in Paris, France. The amount on this row is 2628.00 EUR. It belongs on the Suppliers · School Backup book and is not reused by another application.',
                'tax_number' => 'Paris Tax number 3',
                'pack_qty' => 36
            ]
        );
        SchoolBackupSupply::query()->updateOrCreate(
            ['contact_name' => 'School Backup supply 4 · Mateo Costa Hearthroom · Hearthroom'],
            [
                'contact_name' => 'School Backup supply 4 · Mateo Costa Hearthroom · Hearthroom',
                'min_order' => 41,
                'contract_until' => '2026-12-10',
                'supply_note' => 'School Backup supply 4 · Mateo Costa Hearthroom · Hearthroom is a education row for Hearthroom in Paris, France. The amount on this row is 2652.00 EUR. It belongs on the Suppliers · School Backup book and is not reused by another application.',
                'tax_number' => 'Paris Tax number 4',
                'pack_qty' => 41
            ]
        );
        SchoolBackupDiary::query()->updateOrCreate(
            ['location_name' => 'School Backup diary 1 · Clara Moreau Hearthroom · Hearthroom'],
            [
                'location_name' => 'School Backup diary 1 · Clara Moreau Hearthroom · Hearthroom',
                'follow_up_on' => '2026-12-07',
                'closed_flag' => true,
                'cost_impact' => 2591.00,
                'next_step' => 'Paris Next step 1',
                'diary_note' => 'School Backup diary 1 · Clara Moreau Hearthroom · Hearthroom is a education row for Hearthroom in Paris, France. The amount on this row is 2591.00 EUR. It belongs on the Diary · Hearthroom book and is not reused by another application.'
            ]
        );
        SchoolBackupDiary::query()->updateOrCreate(
            ['location_name' => 'School Backup diary 2 · Soren Costa Hearthroom · Hearthroom'],
            [
                'location_name' => 'School Backup diary 2 · Soren Costa Hearthroom · Hearthroom',
                'follow_up_on' => '2026-12-08',
                'closed_flag' => false,
                'cost_impact' => 2615.00,
                'next_step' => 'Paris Next step 2',
                'diary_note' => 'School Backup diary 2 · Soren Costa Hearthroom · Hearthroom is a education row for Hearthroom in Paris, France. The amount on this row is 2615.00 EUR. It belongs on the Diary · Hearthroom book and is not reused by another application.'
            ]
        );
        SchoolBackupDiary::query()->updateOrCreate(
            ['location_name' => 'School Backup diary 3 · Petra Moreau Hearthroom · Hearthroom'],
            [
                'location_name' => 'School Backup diary 3 · Petra Moreau Hearthroom · Hearthroom',
                'follow_up_on' => '2026-12-09',
                'closed_flag' => true,
                'cost_impact' => 2639.00,
                'next_step' => 'Paris Next step 3',
                'diary_note' => 'School Backup diary 3 · Petra Moreau Hearthroom · Hearthroom is a education row for Hearthroom in Paris, France. The amount on this row is 2639.00 EUR. It belongs on the Diary · Hearthroom book and is not reused by another application.'
            ]
        );
        SchoolBackupDiary::query()->updateOrCreate(
            ['location_name' => 'School Backup diary 4 · Nolan Costa Hearthroom · Hearthroom'],
            [
                'location_name' => 'School Backup diary 4 · Nolan Costa Hearthroom · Hearthroom',
                'follow_up_on' => '2026-12-10',
                'closed_flag' => false,
                'cost_impact' => 2663.00,
                'next_step' => 'Paris Next step 4',
                'diary_note' => 'School Backup diary 4 · Nolan Costa Hearthroom · Hearthroom is a education row for Hearthroom in Paris, France. The amount on this row is 2663.00 EUR. It belongs on the Diary · Hearthroom book and is not reused by another application.'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'school-backup-open'],
            [
                'title' => 'How Hearthroom opens School Backup',
                'excerpt' => 'Hearthroom in Paris: For education in Paris, Hearthroom uses School Backup instead of a notebook, a spreadsheet, and a separate till.',
                'body' => 'Hearthroom in Paris runs School Backup from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'school-backup-monday'],
            [
                'title' => 'School Backup Monday checklist',
                'category' => 'education',
                'body' => 'Open School Backup, then Money · Hearthroom, then Diary · Hearthroom. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
