<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\BusinessMultiUserRecord;
use App\Models\BusinessMultiUserParty;
use App\Models\BusinessMultiUserCash;
use App\Models\BusinessMultiUserCrew;
use App\Models\BusinessMultiUserSupply;
use App\Models\BusinessMultiUserDiary;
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
                'name' => 'Quarrypoint Owner',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+4800000943',
            ]
        );
        $owner->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@business-multi-user.test'],
            [
                'name' => 'Elena Keller Quarrypoint',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '+48000009431',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'staff@business-multi-user.test'],
            [
                'name' => 'Jonas Lind Quarrypoint',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '+48000009432',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Quarrypoint',
            'legal_name' => 'Quarrypoint Business Multi User',
            'tagline' => 'Business Multi User in Warsaw',
            'brand_color' => '#b45309',
            'logo_path' => 'brand/logo.svg',
            'country' => 'Poland',
            'city' => 'Warsaw',
            'currency' => 'PLN',
            'address' => '1043 Nowy Swiat, Warsaw, Poland',
            'timezone' => 'Europe/Warsaw',
            'locale' => 'pl_PL',
            'company_phone' => '+4800000943',
            'company_email' => 'hello@business-multi-user.test',
            'whatsapp' => '4800000943',
            'service_area' => 'Warsaw, Poland',
            'tax_name' => 'VAT',
            'tax_rate' => '23',
            'invoice_prefix' => 'QUAR-0943',
        ];
        foreach ($settings as $key => $value) {
            \App\Models\Setting::setValue($key, $value);
        }

                BusinessMultiUserRecord::query()->updateOrCreate(
            ['job_title' => 'Business Multi User record 1 · Elena Keller Quarrypoint · Quarrypoint'],
            [
                'job_title' => 'Business Multi User record 1 · Elena Keller Quarrypoint · Quarrypoint',
                'booked_for' => '2026-12-26 08:15:00',
                'due_on' => '2026-12-26',
                'finished' => true,
                'owner_name' => 'Elena Keller Quarrypoint',
                'sequence_no' => 45
            ]
        );
        BusinessMultiUserRecord::query()->updateOrCreate(
            ['job_title' => 'Business Multi User record 2 · Jonas Lind Quarrypoint · Quarrypoint'],
            [
                'job_title' => 'Business Multi User record 2 · Jonas Lind Quarrypoint · Quarrypoint',
                'booked_for' => '2026-12-27 09:15:00',
                'due_on' => '2026-12-27',
                'finished' => false,
                'owner_name' => 'Jonas Lind Quarrypoint',
                'sequence_no' => 50
            ]
        );
        BusinessMultiUserRecord::query()->updateOrCreate(
            ['job_title' => 'Business Multi User record 3 · Ines Keller Quarrypoint · Quarrypoint'],
            [
                'job_title' => 'Business Multi User record 3 · Ines Keller Quarrypoint · Quarrypoint',
                'booked_for' => '2026-12-01 10:15:00',
                'due_on' => '2026-12-01',
                'finished' => true,
                'owner_name' => 'Ines Keller Quarrypoint',
                'sequence_no' => 55
            ]
        );
        BusinessMultiUserRecord::query()->updateOrCreate(
            ['job_title' => 'Business Multi User record 4 · Hugo Lind Quarrypoint · Quarrypoint'],
            [
                'job_title' => 'Business Multi User record 4 · Hugo Lind Quarrypoint · Quarrypoint',
                'booked_for' => '2026-12-02 11:15:00',
                'due_on' => '2026-12-02',
                'finished' => false,
                'owner_name' => 'Hugo Lind Quarrypoint',
                'sequence_no' => 60
            ]
        );
        BusinessMultiUserParty::query()->updateOrCreate(
            ['account_name' => 'Business Multi User party 1 · Greta Keller Quarrypoint · Quarrypoint'],
            [
                'account_name' => 'Business Multi User party 1 · Greta Keller Quarrypoint · Quarrypoint',
                'phone_no' => 'Warsaw Phone 1',
                'city_name' => 'Greta Keller Quarrypoint',
                'owner_name' => 'Greta Keller Quarrypoint',
                'approved_flag' => true,
                'renewal_on' => '2026-12-26'
            ]
        );
        BusinessMultiUserParty::query()->updateOrCreate(
            ['account_name' => 'Business Multi User party 2 · Luca Lind Quarrypoint · Quarrypoint'],
            [
                'account_name' => 'Business Multi User party 2 · Luca Lind Quarrypoint · Quarrypoint',
                'phone_no' => 'Warsaw Phone 2',
                'city_name' => 'Luca Lind Quarrypoint',
                'owner_name' => 'Luca Lind Quarrypoint',
                'approved_flag' => false,
                'renewal_on' => '2026-12-27'
            ]
        );
        BusinessMultiUserParty::query()->updateOrCreate(
            ['account_name' => 'Business Multi User party 3 · Freya Keller Quarrypoint · Quarrypoint'],
            [
                'account_name' => 'Business Multi User party 3 · Freya Keller Quarrypoint · Quarrypoint',
                'phone_no' => 'Warsaw Phone 3',
                'city_name' => 'Freya Keller Quarrypoint',
                'owner_name' => 'Freya Keller Quarrypoint',
                'approved_flag' => true,
                'renewal_on' => '2026-12-01'
            ]
        );
        BusinessMultiUserParty::query()->updateOrCreate(
            ['account_name' => 'Business Multi User party 4 · Mateo Lind Quarrypoint · Quarrypoint'],
            [
                'account_name' => 'Business Multi User party 4 · Mateo Lind Quarrypoint · Quarrypoint',
                'phone_no' => 'Warsaw Phone 4',
                'city_name' => 'Mateo Lind Quarrypoint',
                'owner_name' => 'Mateo Lind Quarrypoint',
                'approved_flag' => false,
                'renewal_on' => '2026-12-02'
            ]
        );
        BusinessMultiUserCash::query()->updateOrCreate(
            ['money_title' => 'Business Multi User cash 1 · Clara Keller Quarrypoint · Quarrypoint'],
            [
                'money_title' => 'Business Multi User cash 1 · Clara Keller Quarrypoint · Quarrypoint',
                'payer_name' => 'Clara Keller Quarrypoint',
                'issued_on' => '2026-12-26',
                'reference_code' => 'Warsaw Reference 1',
                'currency_code' => 'Warsaw Currency 1',
                'late_fee' => 3579.00
            ]
        );
        BusinessMultiUserCash::query()->updateOrCreate(
            ['money_title' => 'Business Multi User cash 2 · Soren Lind Quarrypoint · Quarrypoint'],
            [
                'money_title' => 'Business Multi User cash 2 · Soren Lind Quarrypoint · Quarrypoint',
                'payer_name' => 'Soren Lind Quarrypoint',
                'issued_on' => '2026-12-27',
                'reference_code' => 'Warsaw Reference 2',
                'currency_code' => 'Warsaw Currency 2',
                'late_fee' => 3603.00
            ]
        );
        BusinessMultiUserCash::query()->updateOrCreate(
            ['money_title' => 'Business Multi User cash 3 · Petra Keller Quarrypoint · Quarrypoint'],
            [
                'money_title' => 'Business Multi User cash 3 · Petra Keller Quarrypoint · Quarrypoint',
                'payer_name' => 'Petra Keller Quarrypoint',
                'issued_on' => '2026-12-01',
                'reference_code' => 'Warsaw Reference 3',
                'currency_code' => 'Warsaw Currency 3',
                'late_fee' => 3627.00
            ]
        );
        BusinessMultiUserCash::query()->updateOrCreate(
            ['money_title' => 'Business Multi User cash 4 · Nolan Lind Quarrypoint · Quarrypoint'],
            [
                'money_title' => 'Business Multi User cash 4 · Nolan Lind Quarrypoint · Quarrypoint',
                'payer_name' => 'Nolan Lind Quarrypoint',
                'issued_on' => '2026-12-02',
                'reference_code' => 'Warsaw Reference 4',
                'currency_code' => 'Warsaw Currency 4',
                'late_fee' => 3651.00
            ]
        );
        BusinessMultiUserCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Multi User crew 1 · Elena Keller Quarrypoint · Quarrypoint'],
            [
                'crew_name' => 'Business Multi User crew 1 · Elena Keller Quarrypoint · Quarrypoint',
                'role_title' => 'Warsaw Role title 1',
                'hourly_rate' => 3590.00,
                'hours_week' => 45,
                'active_crew' => true,
                'crew_note' => 'Business Multi User crew 1 · Elena Keller Quarrypoint · Quarrypoint is a local business row for Quarrypoint in Warsaw, Poland. The amount on this row is 3590.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.'
            ]
        );
        BusinessMultiUserCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Multi User crew 2 · Jonas Lind Quarrypoint · Quarrypoint'],
            [
                'crew_name' => 'Business Multi User crew 2 · Jonas Lind Quarrypoint · Quarrypoint',
                'role_title' => 'Warsaw Role title 2',
                'hourly_rate' => 3614.00,
                'hours_week' => 50,
                'active_crew' => false,
                'crew_note' => 'Business Multi User crew 2 · Jonas Lind Quarrypoint · Quarrypoint is a local business row for Quarrypoint in Warsaw, Poland. The amount on this row is 3614.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.'
            ]
        );
        BusinessMultiUserCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Multi User crew 3 · Ines Keller Quarrypoint · Quarrypoint'],
            [
                'crew_name' => 'Business Multi User crew 3 · Ines Keller Quarrypoint · Quarrypoint',
                'role_title' => 'Warsaw Role title 3',
                'hourly_rate' => 3638.00,
                'hours_week' => 55,
                'active_crew' => true,
                'crew_note' => 'Business Multi User crew 3 · Ines Keller Quarrypoint · Quarrypoint is a local business row for Quarrypoint in Warsaw, Poland. The amount on this row is 3638.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.'
            ]
        );
        BusinessMultiUserCrew::query()->updateOrCreate(
            ['crew_name' => 'Business Multi User crew 4 · Hugo Lind Quarrypoint · Quarrypoint'],
            [
                'crew_name' => 'Business Multi User crew 4 · Hugo Lind Quarrypoint · Quarrypoint',
                'role_title' => 'Warsaw Role title 4',
                'hourly_rate' => 3662.00,
                'hours_week' => 60,
                'active_crew' => false,
                'crew_note' => 'Business Multi User crew 4 · Hugo Lind Quarrypoint · Quarrypoint is a local business row for Quarrypoint in Warsaw, Poland. The amount on this row is 3662.00 PLN. It belongs on the Crew · Warsaw book and is not reused by another application.'
            ]
        );
        BusinessMultiUserSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Multi User supply 1 · Greta Keller Quarrypoint · Quarrypoint'],
            [
                'supplier_name' => 'Business Multi User supply 1 · Greta Keller Quarrypoint · Quarrypoint',
                'item_name' => 'Greta Keller Quarrypoint',
                'last_cost' => 3601.00,
                'lead_days' => 45,
                'preferred' => true,
                'currency_code' => 'Warsaw Currency 1'
            ]
        );
        BusinessMultiUserSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Multi User supply 2 · Luca Lind Quarrypoint · Quarrypoint'],
            [
                'supplier_name' => 'Business Multi User supply 2 · Luca Lind Quarrypoint · Quarrypoint',
                'item_name' => 'Luca Lind Quarrypoint',
                'last_cost' => 3625.00,
                'lead_days' => 50,
                'preferred' => false,
                'currency_code' => 'Warsaw Currency 2'
            ]
        );
        BusinessMultiUserSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Multi User supply 3 · Freya Keller Quarrypoint · Quarrypoint'],
            [
                'supplier_name' => 'Business Multi User supply 3 · Freya Keller Quarrypoint · Quarrypoint',
                'item_name' => 'Freya Keller Quarrypoint',
                'last_cost' => 3649.00,
                'lead_days' => 55,
                'preferred' => true,
                'currency_code' => 'Warsaw Currency 3'
            ]
        );
        BusinessMultiUserSupply::query()->updateOrCreate(
            ['supplier_name' => 'Business Multi User supply 4 · Mateo Lind Quarrypoint · Quarrypoint'],
            [
                'supplier_name' => 'Business Multi User supply 4 · Mateo Lind Quarrypoint · Quarrypoint',
                'item_name' => 'Mateo Lind Quarrypoint',
                'last_cost' => 3673.00,
                'lead_days' => 60,
                'preferred' => false,
                'currency_code' => 'Warsaw Currency 4'
            ]
        );
        BusinessMultiUserDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Multi User diary 1 · Clara Keller Quarrypoint · Quarrypoint'],
            [
                'entry_title' => 'Business Multi User diary 1 · Clara Keller Quarrypoint · Quarrypoint',
                'happened_on' => '2026-12-26',
                'location_name' => 'Clara Keller Quarrypoint',
                'attachment_ref' => 'Warsaw File reference 1',
                'minutes_spent' => 45,
                'next_step' => 'Warsaw Next step 1'
            ]
        );
        BusinessMultiUserDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Multi User diary 2 · Soren Lind Quarrypoint · Quarrypoint'],
            [
                'entry_title' => 'Business Multi User diary 2 · Soren Lind Quarrypoint · Quarrypoint',
                'happened_on' => '2026-12-27',
                'location_name' => 'Soren Lind Quarrypoint',
                'attachment_ref' => 'Warsaw File reference 2',
                'minutes_spent' => 50,
                'next_step' => 'Warsaw Next step 2'
            ]
        );
        BusinessMultiUserDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Multi User diary 3 · Petra Keller Quarrypoint · Quarrypoint'],
            [
                'entry_title' => 'Business Multi User diary 3 · Petra Keller Quarrypoint · Quarrypoint',
                'happened_on' => '2026-12-01',
                'location_name' => 'Petra Keller Quarrypoint',
                'attachment_ref' => 'Warsaw File reference 3',
                'minutes_spent' => 55,
                'next_step' => 'Warsaw Next step 3'
            ]
        );
        BusinessMultiUserDiary::query()->updateOrCreate(
            ['entry_title' => 'Business Multi User diary 4 · Nolan Lind Quarrypoint · Quarrypoint'],
            [
                'entry_title' => 'Business Multi User diary 4 · Nolan Lind Quarrypoint · Quarrypoint',
                'happened_on' => '2026-12-02',
                'location_name' => 'Nolan Lind Quarrypoint',
                'attachment_ref' => 'Warsaw File reference 4',
                'minutes_spent' => 60,
                'next_step' => 'Warsaw Next step 4'
            ]
        );
        
        \App\Models\Post::query()->updateOrCreate(
            ['slug' => 'business-multi-user-open'],
            [
                'title' => 'How Quarrypoint opens Business Multi User',
                'excerpt' => 'Quarrypoint\'s Business Multi User is the local business record: a customer, a job, a price, and the person who did the work.',
                'body' => 'Quarrypoint in Warsaw runs Business Multi User from the six books in the admin. Each book has its own columns and its own sample rows.',
                'is_published' => true,
                'published_at' => now(),
            ]
        );
        \App\Models\KnowledgeArticle::query()->updateOrCreate(
            ['slug' => 'business-multi-user-monday'],
            [
                'title' => 'Business Multi User Monday checklist',
                'category' => 'local business',
                'body' => 'Open Business Multi User, then Money · Quarrypoint, then Diary · Quarrypoint. Close the day when the diary row matches the money row.',
                'is_published' => true,
            ]
        );
    }
}
