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
                'phone' => '(414) 555-0613',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@pinlanelanes.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(414) 555-0613',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'desk@pinlanelanes.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(414) 555-0613',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Pinlane Lanes',
            'company_phone' => '(414) 555-0613',
            'company_email' => 'hello@pinlanelanes.example',
            'whatsapp' => '14145550613',
            'service_area' => 'Milwaukee, Wauwatosa, West Allis & south metro',
            'tax_rate' => '5.60',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Open Bowl Lane Hour', 'sku' => 'BL-OPEN', 'category' => 'service', 'unit_cost' => 12, 'unit_price' => 32, 'stock_qty' => 999],
            ['name' => 'League Night Slot', 'sku' => 'BL-LGUE', 'category' => 'service', 'unit_cost' => 8, 'unit_price' => 18, 'stock_qty' => 999],
            ['name' => 'Birthday Party Package', 'sku' => 'BL-PARTY', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 219, 'stock_qty' => 999],
            ['name' => 'Cosmic Bowl Block', 'sku' => 'BL-COSM', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Shoe Rental Pair', 'sku' => 'EQ-SHOE', 'category' => 'equipment', 'unit_cost' => 1, 'unit_price' => 5, 'stock_qty' => 200],
            ['name' => 'House Ball Use', 'sku' => 'EQ-BALL', 'category' => 'equipment', 'unit_cost' => 0, 'unit_price' => 0, 'stock_qty' => 80],
            ['name' => 'Pro Shop Drill Job', 'sku' => 'BL-DRILL', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 55, 'stock_qty' => 999],
            ['name' => 'Grip Tape Pack', 'sku' => 'SUP-GRIP', 'category' => 'supplies', 'unit_cost' => 3, 'unit_price' => 8, 'stock_qty' => 90],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Katie Nolan', 'email' => 'katie@example.com', 'phone' => '(414) 555-7301', 'company' => null, 'city' => 'Milwaukee', 'state' => 'WI', 'zip' => '53215', 'address' => '3100 W National Ave'],
            ['name' => 'Luis Ortega', 'email' => 'luis@mkeleagues.example', 'phone' => '(414) 555-7310', 'company' => 'MKE Thursday League', 'city' => 'West Allis', 'state' => 'WI', 'zip' => '53214', 'address' => '1500 S 70th St'],
            ['name' => 'Amy Cho', 'email' => 'ops@tosaevents.org', 'phone' => '(414) 555-7399', 'company' => 'Tosa Events', 'city' => 'Wauwatosa', 'state' => 'WI', 'zip' => '53213', 'address' => '7700 W North Ave'],
            ['name' => 'Ben Walsh', 'email' => 'ben.walsh@example.com', 'phone' => '(414) 555-7388', 'company' => null, 'city' => 'Milwaukee', 'state' => 'WI', 'zip' => '53204', 'address' => '600 W Historic Mitchell'],
            ['name' => 'Rina Patel', 'email' => 'rina@pinpartyco.example', 'phone' => '(414) 555-7377', 'company' => 'Pin Party Co', 'city' => 'Milwaukee', 'state' => 'WI', 'zip' => '53208', 'address' => '2000 W Vliet St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Open bowl — Nolan family', 'service_type' => 'open', 'status' => 'scheduled', 'sq_ft' => 2, 'quoted_amount' => 64],
            ['customer' => 1, 'title' => 'Thursday league — MKE League', 'service_type' => 'league', 'status' => 'in_progress', 'sq_ft' => 8, 'quoted_amount' => 144],
            ['customer' => 2, 'title' => 'Birthday party — Tosa Events', 'service_type' => 'party', 'status' => 'quoted', 'sq_ft' => 3, 'quoted_amount' => 219],
            ['customer' => 3, 'title' => 'Cosmic night — Walsh group', 'service_type' => 'cosmic', 'status' => 'completed', 'sq_ft' => 4, 'quoted_amount' => 120, 'final_amount' => 115],
            ['customer' => 4, 'title' => 'Drill + shoes — Pin Party Co', 'service_type' => 'drill', 'status' => 'invoiced', 'sq_ft' => 1, 'quoted_amount' => 70, 'final_amount' => 70],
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
                    'notes' => 'Seeded demo job for Pinlane ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (5.60/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+5.60/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+5.60/100), 2) : 0,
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
            ['title' => 'Lane assign — Katie Nolan'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'open',
                'starts_at' => now()->addDays(1)->setTime(18, 0),
                'ends_at' => now()->addDays(1)->setTime(19, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Party setup — Tosa Events'],
            [
                'customer_id' => $customers[2]->id,
                'project_id' => $projectModels[2]->id,
                'type' => 'party',
                'starts_at' => now()->addDays(2)->setTime(12, 0),
                'ends_at' => now()->addDays(2)->setTime(13, 0),
                'status' => 'confirmed',
                'location' => $customers[2]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How We Keep Party Lanes Off League Sheets',
                'excerpt' => 'Double-booking kills Saturday.',
                'cover' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?auto=format&fit=crop&w=1200&q=80',
                'body' => "Pinlane locks party blocks before league nights so Milwaukee weekends stay sane.",
            ],
            [
                'title' => 'Shoe Inventory Is a Lane Problem',
                'excerpt' => 'Wrong sizes stall games.',
                'cover' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?auto=format&fit=crop&w=1200&q=80',
                'body' => "Rental stock updates with every booking so popular sizes stay on the rack.",
            ],
            [
                'title' => 'Cosmic Bowl Needs AV Notes, Not Vibes',
                'excerpt' => 'Lights and music collide with leagues.',
                'cover' => 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?auto=format&fit=crop&w=1200&q=80',
                'body' => "Cosmic jobs flag AV so the house does not flip modes mid-shift.",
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
            ['category' => 'issues', 'title' => 'Pinsetter jam on busy Saturday', 'body' => "1. Close lane in the board.
2. Move guests to open lane.
3. Call tech.
4. Note downtime on the booking."],
            ['category' => 'issues', 'title' => 'Party pizza window late', 'body' => "Confirm kitchen ticket time, notify host, and extend lane block if the next slot is free."],
            ['category' => 'guides', 'title' => 'Prep for a birthday party package', 'body' => "1. Confirm headcount.
2. Collect shoe sizes.
3. Arrive 15 minutes early.
4. Designate a host contact."],
            ['category' => 'guides', 'title' => 'From walk-in to league invoice', 'body' => "Assign lanes.
Collect shoes.
Score.
Add food.
Invoice.
League dues."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create lane bookings.
3. Schedule parties.
4. Track shoes and grip tape.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: bookings, inventory, invoices, scheduling.
Staff: lane notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'League roster exceeds locked lanes', 'body' => "Split flights, open overflow lanes, or move late teams to open bowl pricing."],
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
