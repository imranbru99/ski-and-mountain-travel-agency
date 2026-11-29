<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\KnowledgeArticle;
use App\Models\Payment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Project;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['admin', 'manager', 'staff'] as $role) {
            Role::findOrCreate($role);
        }

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '(303) 555-0845',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@powderlane.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(303) 555-0845',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@powderlane.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(303) 555-0845',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Powderlane Mountain Travel',
            'company_phone' => '(303) 555-0845',
            'company_email' => 'hello@powderlane.example',
            'whatsapp' => '13035550845',
            'service_area' => 'Denver Front Range skiers & Rocky Mountain lodge destinations',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Ski Week Package — Twin', 'sku' => 'PW-WEEK', 'category' => 'service', 'unit_cost' => 780, 'unit_price' => 2290, 'stock_qty' => 999],
            ['name' => 'Lodge Getaway — 3 Night', 'sku' => 'PW-LDG', 'category' => 'service', 'unit_cost' => 320, 'unit_price' => 890, 'stock_qty' => 999],
            ['name' => 'Backcountry Intro Day', 'sku' => 'PW-BC', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 420, 'stock_qty' => 999],
            ['name' => 'Family Mountain Package', 'sku' => 'PW-FAM', 'category' => 'service', 'unit_cost' => 650, 'unit_price' => 1890, 'stock_qty' => 999],
            ['name' => 'Ski Rental Coordination', 'sku' => 'PW-RENT', 'category' => 'equipment', 'unit_cost' => 25, 'unit_price' => 65, 'stock_qty' => 80],
            ['name' => 'Helmet Loaner — Day', 'sku' => 'PW-HLM', 'category' => 'equipment', 'unit_cost' => 5, 'unit_price' => 12, 'stock_qty' => 40],
            ['name' => 'Heli Deposit Coordination', 'sku' => 'PW-HELI', 'category' => 'service', 'unit_cost' => 400, 'unit_price' => 1200, 'stock_qty' => 999],
            ['name' => 'Corporate Incentive Seat', 'sku' => 'PW-CORP', 'category' => 'service', 'unit_cost' => 520, 'unit_price' => 1650, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Jake Morales', 'email' => 'jake@example.com', 'phone' => '(303) 555-4501', 'company' => null, 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 17th St'],
            ['name' => 'Lena Frost', 'email' => 'lena@frontpeak.example', 'phone' => '(303) 555-4510', 'company' => 'Frontpeak Labs', 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1000 Pearl St'],
            ['name' => 'Theo Grant', 'email' => 'ops@ridgeski.club', 'phone' => '(303) 555-4599', 'company' => 'Ridge Ski Club', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80218', 'address' => '900 E Colfax Ave'],
            ['name' => 'Amelia Ruiz', 'email' => 'amelia.ruiz@example.com', 'phone' => '(303) 555-4588', 'company' => null, 'city' => 'Littleton', 'state' => 'CO', 'zip' => '80120', 'address' => '2200 W Main St'],
            ['name' => 'Noah Keller', 'email' => 'noah@alpinehr.example', 'phone' => '(303) 555-4577', 'company' => 'Alpine HR Co', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80203', 'address' => '455 Sherman St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Aspen ski week — Morales party of 4', 'service_type' => 'skiweek', 'status' => 'scheduled', 'sq_ft' => 4, 'quoted_amount' => 9160],
            ['customer' => 1, 'title' => 'Corporate Vail — Frontpeak Labs', 'service_type' => 'incentive', 'status' => 'in_progress', 'sq_ft' => 14, 'quoted_amount' => 23100],
            ['customer' => 2, 'title' => 'Family Breckenridge — Ridge Ski Club', 'service_type' => 'family', 'status' => 'quoted', 'sq_ft' => 6, 'quoted_amount' => 11340],
            ['customer' => 3, 'title' => 'Lodge Telluride — Ruiz', 'service_type' => 'lodge', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 1780, 'final_amount' => 1780],
            ['customer' => 4, 'title' => 'Heli staging — Alpine HR', 'service_type' => 'heli', 'status' => 'invoiced', 'sq_ft' => 3, 'quoted_amount' => 3600, 'final_amount' => 3600],
        ];

        $projectModels = [];
        foreach ($projects as $i => $p) {
            $customer = $customers[$p['customer']];
            $projectModels[] = Project::query()->updateOrCreate(
                ['job_number' => 'JOB-26'.str_pad((string) ($i + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $customer->id,
                    'title' => $p['title'],
                    'service_type' => $p['service_type'],
                    'status' => $p['status'],
                    'sq_ft' => $p['sq_ft'],
                    'quoted_amount' => $p['quoted_amount'],
                    'final_amount' => $p['final_amount'] ?? null,
                    'start_date' => now()->subDays(10 - $i)->toDateString(),
                    'site_address' => trim(($customer->address ?? '').', '.$customer->city.', '.$customer->state),
                    'notes' => 'Seeded demo job for Powderlane ERP.',
                ]
            );
        }

        foreach ([0, 1, 3, 4] as $idx) {
            $project = $projectModels[$idx];
            $invoice = Invoice::query()->updateOrCreate(
                ['invoice_number' => 'INV-26'.str_pad((string) ($idx + 1), 3, '0', STR_PAD_LEFT)],
                [
                    'customer_id' => $project->customer_id,
                    'project_id' => $project->id,
                    'issue_date' => now()->subDays(8 - $idx)->toDateString(),
                    'due_date' => now()->addDays(14)->toDateString(),
                    'subtotal' => $project->final_amount ?? $project->quoted_amount,
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.31/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.31/100), 2) : 0,
                    'status' => in_array($project->status, ['completed', 'invoiced'], true) ? 'paid' : 'sent',
                ]
            );

            if ($invoice->status === 'paid') {
                Payment::query()->updateOrCreate(
                    ['reference' => 'PMT-'.$invoice->invoice_number],
                    [
                        'invoice_id' => $invoice->id,
                        'amount' => $invoice->total,
                        'paid_at' => now()->subDays(3)->toDateString(),
                        'method' => 'card',
                        'notes' => 'Demo payment',
                    ]
                );
            }
        }

        Appointment::query()->updateOrCreate(
            ['title' => 'Gear sizing call — Morales Aspen'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(10, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Storm hold review — Frontpeak Vail'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'dispatch',
                'starts_at' => now()->addDays(2)->setTime(7, 0),
                'ends_at' => now()->addDays(2)->setTime(8, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Lodge Holds Before Storm Week',
                'excerpt' => 'Powder days fill rooms first.',
                'cover' => 'https://images.unsplash.com/photo-1551524559-8af4e6624178?auto=format&fit=crop&w=1200&q=80',
                'body' => "Powderlane locks lodging windows on the trip job before lift passes go firm.",
            ],
            [
                'title' => 'Family Lesson Timing That Works',
                'excerpt' => 'Kids need downtime, not twelve hours of blues.',
                'cover' => 'https://images.unsplash.com/photo-1605540436563-5bca919a8293?auto=format&fit=crop&w=1200&q=80',
                'body' => "We schedule lessons and rest blocks together so parents are not improvising.",
            ],
            [
                'title' => 'Heli Weather Holds Without Chaos',
                'excerpt' => 'Backup ski days belong on the file.',
                'cover' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=1200&q=80',
                'body' => "Weather holds and alternates are documented before deposits.",
            ],
        ];
        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                [
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'cover_image' => $post['cover'],
                    'is_published' => true,
                    'published_at' => now()->subDays(random_int(2, 20)),
                ]
            );
        }

        $articles = [
            ['category' => 'issues', 'title' => 'Flight delay into mountain airport', 'body' => "1. Update lodge late arrival.
2. Shift rental pickup.
3. Notify traveler on WhatsApp.
4. Log change on the trip job."],
            ['category' => 'issues', 'title' => 'Rental shop out of boot size', 'body' => "Use documented backup shops, adjust pickup time, and note size on the gear record."],
            ['category' => 'guides', 'title' => 'First ski week packing checklist', 'body' => "1. Layer system.
2. Helmet preference.
3. Altitude meds if advised.
4. Confirm lodge check-in."],
            ['category' => 'guides', 'title' => 'From deposit to first chair', 'body' => "Deposit.
Lodge confirm.
Pass timing.
Rental assign.
Storm brief.
Invoice close."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add guests.
2. Create trip jobs.
3. Schedule consults.
4. Track rentals and helmets.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: trips, inventory, invoices, scheduling.
Staff: storm-desk status updates."],
            ['category' => 'troubleshoot', 'title' => 'Helmet stock shows zero mid-season', 'body' => "Check open trips holding loaners. Return gear on completed trips. Adjust after physical count."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Demo mode is expected without API keys. Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
        ];
        foreach ($articles as $article) {
            KnowledgeArticle::query()->updateOrCreate(
                ['slug' => Str::slug($article['title'])],
                [
                    'title' => $article['title'],
                    'category' => $article['category'],
                    'body' => $article['body'],
                    'is_published' => true,
                ]
            );
        }
    }
}
