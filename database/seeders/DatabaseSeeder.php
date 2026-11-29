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
                'phone' => '(512) 555-0244',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@cadencerail.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0244',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'coach@cadencerail.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0244',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Cadencerail Spin Studio',
            'company_phone' => '(512) 555-0244',
            'company_email' => 'hello@cadencerail.example',
            'whatsapp' => '15125550244',
            'service_area' => 'Austin, Round Rock, San Marcos & Central Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Class Pack (10)', 'sku' => 'SP-PACK-10', 'category' => 'package', 'unit_cost' => 90, 'unit_price' => 180, 'stock_qty' => 80],
            ['name' => 'Class Pack (20)', 'sku' => 'SP-PACK-20', 'category' => 'package', 'unit_cost' => 160, 'unit_price' => 320, 'stock_qty' => 50],
            ['name' => 'Drop-In Ride', 'sku' => 'SP-DROP-1', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 28, 'stock_qty' => 999],
            ['name' => 'Shoe Rental Pair', 'sku' => 'SP-SHOE-1', 'category' => 'rental', 'unit_cost' => 2, 'unit_price' => 6, 'stock_qty' => 60],
            ['name' => 'Cadencerail Water Bottle', 'sku' => 'RTL-BOT-1', 'category' => 'retail', 'unit_cost' => 4, 'unit_price' => 18, 'stock_qty' => 100],
            ['name' => 'Heart Rate Armband', 'sku' => 'RTL-HR-1', 'category' => 'retail', 'unit_cost' => 22, 'unit_price' => 55, 'stock_qty' => 40],
            ['name' => 'Intro Clinic Seat', 'sku' => 'SP-INTRO-1', 'category' => 'service', 'unit_cost' => 15, 'unit_price' => 35, 'stock_qty' => 999],
            ['name' => 'Private Coach Ride (hour)', 'sku' => 'SP-PRIV-HR', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Sofia Alvarez', 'email' => 'sofia@austinrides.example', 'phone' => '(512) 555-3501', 'company' => 'Austin Rides Club', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78704', 'address' => '2100 S Lamar'],
            ['name' => 'Marcus Webb', 'email' => 'marcus.webb@example.com', 'phone' => '(512) 555-3510', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '201 Lavaca St'],
            ['name' => 'Hana Kim', 'email' => 'hana@roundrockcorp.example', 'phone' => '(512) 555-3599', 'company' => 'Round Rock Corp Wellness', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '300 Palm Valley'],
            ['name' => 'Theo Grant', 'email' => 'theo.grant@example.com', 'phone' => '(512) 555-3588', 'company' => null, 'city' => 'San Marcos', 'state' => 'TX', 'zip' => '78666', 'address' => '120 E San Antonio'],
            ['name' => 'Riley Chen', 'email' => 'riley@hillcountryhr.example', 'phone' => '(512) 555-3577', 'company' => 'Hill Country HR', 'city' => 'Dripping Springs', 'state' => 'TX', 'zip' => '78620', 'address' => '400 Ranch Rd 12'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => '10-pack — Austin Rides Club', 'service_type' => 'pack', 'status' => 'scheduled', 'sq_ft' => 10, 'quoted_amount' => 180],
            ['customer' => 1, 'title' => 'Signature rides — Webb', 'service_type' => 'signature', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 160],
            ['customer' => 2, 'title' => 'Intro clinic — Round Rock Corp', 'service_type' => 'intro', 'status' => 'quoted', 'sq_ft' => 12, 'quoted_amount' => 420],
            ['customer' => 3, 'title' => 'Climb series — Grant', 'service_type' => 'climb', 'status' => 'completed', 'sq_ft' => 6, 'quoted_amount' => 120, 'final_amount' => 120],
            ['customer' => 4, 'title' => 'Private coach — Hill Country HR', 'service_type' => 'sprint', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 380, 'final_amount' => 380],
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
                    'notes' => 'Seeded demo job for Cadencerail ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.25/100), 2) : 0,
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
            ['title' => 'Signature ride — Sofia Alvarez'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'class',
                'starts_at' => now()->addDays(1)->setTime(6, 0),
                'ends_at' => now()->addDays(1)->setTime(7, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Intro clinic — Round Rock Corp'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'clinic',
                'starts_at' => now()->addDays(2)->setTime(10, 0),
                'ends_at' => now()->addDays(2)->setTime(11, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why We Lock Bike Numbers',
                'excerpt' => 'Overbooking kills trust.',
                'cover' => 'https://images.unsplash.com/photo-1517963879433-6ad2b056d712?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cadencerail reserves bikes at booking so the room matches the roster.",
            ],
            [
                'title' => 'Climb vs Sprint: Pick Your Ride',
                'excerpt' => 'Profiles before playlists.',
                'cover' => 'https://images.unsplash.com/photo-1571902943202-507ec2618e8f?auto=format&fit=crop&w=1200&q=80',
                'body' => "We publish resistance and cadence cues before warm-up.",
            ],
            [
                'title' => 'Shoe Rentals Without Size Chaos',
                'excerpt' => 'Inventory beats guesswork.',
                'cover' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pairs scan in and out between classes.",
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
            ['category' => 'issues', 'title' => 'Bike number conflict at doors', 'body' => "1. Check roster.
2. Reassign spare bike.
3. Log conflict.
4. Fix booking rule."],
            ['category' => 'issues', 'title' => 'Shoe size out of stock', 'body' => "Offer alternate size, pull backup pair, adjust rental inventory after class."],
            ['category' => 'guides', 'title' => 'Prep checklist before class open', 'body' => "1. Confirm coach.
2. Check bike map.
3. Stage shoe rentals.
4. Print waitlist."],
            ['category' => 'guides', 'title' => 'From drop-in to pack renewal', 'body' => "Drop-in.
Pack purchase.
Book rides.
Progress review.
Renewal."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add riders.
2. Create a class pack job.
3. Schedule rides.
4. Track shoes and retail.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: packs, inventory, invoices, scheduling.
Staff: class notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Class pack shows zero rides', 'body' => "Check completed bookings. Adjust pack quantity. Confirm renewal invoice."],
            ['category' => 'troubleshoot', 'title' => 'Chatbot giving demo answers only', 'body' => "Add OPENAI_API_KEY or GEMINI_API_KEY to .env, then clear config cache."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
