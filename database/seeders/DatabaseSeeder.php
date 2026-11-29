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
                'phone' => '(206) 555-0664',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@clayridgestudio.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0664',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'studio@clayridgestudio.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0664',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Clayridge Studio',
            'company_phone' => '(206) 555-0664',
            'company_email' => 'hello@clayridgestudio.example',
            'whatsapp' => '12065550664',
            'service_area' => 'Seattle, Bellevue, Ballard & Eastside',
            'tax_rate' => '10.35',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Ceramics Series (6 weeks)', 'sku' => 'ART-CER6', 'category' => 'service', 'unit_cost' => 220, 'unit_price' => 440, 'stock_qty' => 40],
            ['name' => 'Drawing Foundations (4)', 'sku' => 'ART-DRAW4', 'category' => 'service', 'unit_cost' => 140, 'unit_price' => 280, 'stock_qty' => 50],
            ['name' => 'Painting Intensive (4)', 'sku' => 'ART-PAINT', 'category' => 'service', 'unit_cost' => 180, 'unit_price' => 360, 'stock_qty' => 35],
            ['name' => 'Open Studio Membership (mo)', 'sku' => 'ART-MEM', 'category' => 'service', 'unit_cost' => 90, 'unit_price' => 180, 'stock_qty' => 80],
            ['name' => 'Private Workshop (2-hr)', 'sku' => 'ART-PRIV', 'category' => 'service', 'unit_cost' => 250, 'unit_price' => 500, 'stock_qty' => 25],
            ['name' => 'Commission Consult', 'sku' => 'ART-COMM', 'category' => 'service', 'unit_cost' => 60, 'unit_price' => 120, 'stock_qty' => 60],
            ['name' => 'Stoneware Clay Bag 25lb', 'sku' => 'ART-CLAY', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 32, 'stock_qty' => 70],
            ['name' => 'Glaze Dip Kit', 'sku' => 'ART-GLZ', 'category' => 'supplies', 'unit_cost' => 14, 'unit_price' => 28, 'stock_qty' => 55],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Hannah Park', 'email' => 'hannah@capitolhill.art.example', 'phone' => '(206) 555-8801', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98122', 'address' => '1400 12th Ave'],
            ['name' => 'Luis Ortega', 'email' => 'luis@bellevuemakers.example', 'phone' => '(206) 555-8810', 'company' => 'Bellevue Makers Circle', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '500 108th Ave NE'],
            ['name' => 'Cora Nguyen', 'email' => 'cora@ballardclay.example', 'phone' => '(206) 555-8899', 'company' => 'Ballard Clay Collective', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98107', 'address' => '5400 Ballard Ave NW'],
            ['name' => 'Eli Moss', 'email' => 'eli.moss@example.com', 'phone' => '(206) 555-8888', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98103', 'address' => '4100 Fremont Ave N'],
            ['name' => 'Jade Kim', 'email' => 'jade@eastsidepaint.example', 'phone' => '(206) 555-8877', 'company' => 'Eastside Paint Lab', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98005', 'address' => '1200 Bellevue Way'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Ceramics series — Park', 'service_type' => 'ceramics', 'status' => 'scheduled', 'sq_ft' => 6, 'quoted_amount' => 440],
            ['customer' => 1, 'title' => 'Membership — Bellevue Makers', 'service_type' => 'membership', 'status' => 'in_progress', 'sq_ft' => 1, 'quoted_amount' => 180],
            ['customer' => 2, 'title' => 'Drawing foundations — Ballard', 'service_type' => 'drawing', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 280],
            ['customer' => 3, 'title' => 'Private workshop — Moss', 'service_type' => 'workshop', 'status' => 'completed', 'sq_ft' => 1, 'quoted_amount' => 500, 'final_amount' => 490],
            ['customer' => 4, 'title' => 'Painting intensive — Eastside', 'service_type' => 'painting', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 360, 'final_amount' => 360],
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
                    'notes' => 'Seeded demo job for Clayridge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.35/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.35/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.35/100), 2) : 0,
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
            ['title' => 'Level check — Park'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Kiln load review — Bellevue Makers'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'review',
                'starts_at' => now()->addDays(2)->setTime(17, 0),
                'ends_at' => now()->addDays(2)->setTime(18, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Kiln Queues That Respect Shelf Space',
                'excerpt' => 'Capacity is the craft.',
                'cover' => 'https://images.unsplash.com/photo-1513364776144-60967b0f800f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clayridge schedules bisque and glaze against real shelves — not hope.",
            ],
            [
                'title' => 'Membership Hours Without Mystery',
                'excerpt' => 'Open studio needs a card.',
                'cover' => 'https://images.unsplash.com/photo-1460661419401-ecce6199ca7e?auto=format&fit=crop&w=1200&q=80',
                'body' => "Hours and clay allotments log on the member engagement.",
            ],
            [
                'title' => 'Workshops Ready Before Guests Arrive',
                'excerpt' => 'Inventory first.',
                'cover' => 'https://images.unsplash.com/photo-1579783902614-a3fb3927b6a5?auto=format&fit=crop&w=1200&q=80',
                'body' => "Private sessions pull clay and tools the night before.",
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
            ['category' => 'issues', 'title' => 'Class seat oversold', 'body' => "1. Pause online signup.
2. Confirm capacity.
3. Offer next series.
4. Update the engagement."],
            ['category' => 'issues', 'title' => 'Kiln shelf full mid-week', 'body' => "Hold new firings, consolidate loads, document overflow on the member card."],
            ['category' => 'guides', 'title' => 'Preparing for a Clayridge trial', 'body' => "1. Share experience level.
2. Note allergies to materials.
3. Bring closed-toe shoes.
4. Confirm schedule."],
            ['category' => 'guides', 'title' => 'From trial to membership', 'body' => "Trial.
Level check.
Series or membership.
Kiln credits.
Invoice."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add students/members.
2. Create a class job.
3. Schedule sessions.
4. Track clay and glaze.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: classes, inventory, invoices, scheduling.
Staff: session notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Clay bag inventory shows zero', 'body' => "Receive new bags. Adjust after count. Check open workshops holding stock."],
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

        $this->call(BusinessOpsSeeder::class);
    }
}
