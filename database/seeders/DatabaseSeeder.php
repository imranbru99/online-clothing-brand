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
                'phone' => '(720) 555-0349',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@northloomapparel.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(720) 555-0349',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'ops@northloomapparel.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(720) 555-0349',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northloom Apparel',
            'company_phone' => '(720) 555-0349',
            'company_email' => 'hello@northloomapparel.example',
            'whatsapp' => '17205550349',
            'service_area' => 'Ships US-wide · Denver metro fittings & local pickup',
            'tax_rate' => '8.31',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Essential Tee — Black', 'sku' => 'NL-TEE-BLK', 'category' => 'retail', 'unit_cost' => 9, 'unit_price' => 48, 'stock_qty' => 120],
            ['name' => 'Work Jacket — Olive', 'sku' => 'NL-JKT-OLV', 'category' => 'retail', 'unit_cost' => 42, 'unit_price' => 168, 'stock_qty' => 40],
            ['name' => 'Drop Preorder Credit', 'sku' => 'NL-DROP-PRE', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 20, 'stock_qty' => 999],
            ['name' => 'Wholesale Pack (12 tees)', 'sku' => 'NL-WH-12', 'category' => 'wholesale', 'unit_cost' => 96, 'unit_price' => 384, 'stock_qty' => 15],
            ['name' => 'Studio Fitting Slot', 'sku' => 'NL-FIT', 'category' => 'service', 'unit_cost' => 0, 'unit_price' => 25, 'stock_qty' => 999],
            ['name' => 'Custom Embroidery Unit', 'sku' => 'NL-EMB', 'category' => 'service', 'unit_cost' => 4, 'unit_price' => 18, 'stock_qty' => 999],
            ['name' => 'Return Shipping Label', 'sku' => 'NL-RMA', 'category' => 'service', 'unit_cost' => 5, 'unit_price' => 0, 'stock_qty' => 999],
            ['name' => 'Heavyweight Hoodie', 'sku' => 'NL-HDY-1', 'category' => 'retail', 'unit_cost' => 28, 'unit_price' => 98, 'stock_qty' => 60],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Taylor Kim', 'email' => 'taylor@riolineboutique.example', 'phone' => '(720) 555-3701', 'company' => 'Rio Line Boutique', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80202', 'address' => '1600 Market St'],
            ['name' => 'Jamie Soto', 'email' => 'jamie.soto@example.com', 'phone' => '(720) 555-3710', 'company' => null, 'city' => 'Boulder', 'state' => 'CO', 'zip' => '80302', 'address' => '1100 Pearl St'],
            ['name' => 'Casey Nguyen', 'email' => 'casey@lohiapparel.example', 'phone' => '(720) 555-3799', 'company' => 'LoHi Apparel Co', 'city' => 'Denver', 'state' => 'CO', 'zip' => '80211', 'address' => '2500 16th St'],
            ['name' => 'Robin Hale', 'email' => 'robin.hale@example.com', 'phone' => '(720) 555-3188', 'company' => null, 'city' => 'Fort Collins', 'state' => 'CO', 'zip' => '80521', 'address' => '200 W Mountain'],
            ['name' => 'Drew Patel', 'email' => 'drew@highplainsteam.example', 'phone' => '(720) 555-3177', 'company' => 'High Plains Team Shop', 'city' => 'Aurora', 'state' => 'CO', 'zip' => '80012', 'address' => '1400 S Havana'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Wholesale capsule — Rio Line', 'service_type' => 'wholesale', 'status' => 'scheduled', 'sq_ft' => 96, 'quoted_amount' => 3840],
            ['customer' => 1, 'title' => 'Drop preorders — Soto', 'service_type' => 'drop', 'status' => 'in_progress', 'sq_ft' => 3, 'quoted_amount' => 504],
            ['customer' => 2, 'title' => 'Essentials restock — LoHi', 'service_type' => 'essentials', 'status' => 'quoted', 'sq_ft' => 48, 'quoted_amount' => 2304],
            ['customer' => 3, 'title' => 'Fitting + order — Hale', 'service_type' => 'fitting', 'status' => 'completed', 'sq_ft' => 2, 'quoted_amount' => 196, 'final_amount' => 190],
            ['customer' => 4, 'title' => 'Custom embroidery — High Plains', 'service_type' => 'custom', 'status' => 'invoiced', 'sq_ft' => 40, 'quoted_amount' => 720, 'final_amount' => 720],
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
                    'notes' => 'Seeded demo job for Northloom ERP.',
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
            ['title' => 'Wholesale review — Rio Line'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'consult',
                'starts_at' => now()->addDays(1)->setTime(13, 0),
                'ends_at' => now()->addDays(1)->setTime(14, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Studio fitting — Hale'],
            [
                'customer_id' => $customers[3]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'fitting',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[3]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Drop Calendars That Prevent Over-Sell',
                'excerpt' => 'Release windows before ads.',
                'cover' => 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?auto=format&fit=crop&w=1200&q=80',
                'body' => "Northloom publishes size runs so preorders and live stock stay honest.",
            ],
            [
                'title' => 'Essentials Restocks Without Size-Curve Guesses',
                'excerpt' => 'Curves on the SKU.',
                'cover' => 'https://images.unsplash.com/photo-1489987707025-941f724b4d3e?auto=format&fit=crop&w=1200&q=80',
                'body' => "We restock against sold history, not hope.",
            ],
            [
                'title' => 'Returns With Ticket Status Customers Can Read',
                'excerpt' => 'RMA without spreadsheet chaos.',
                'cover' => 'https://images.unsplash.com/photo-1558171813-4c088753af8f?auto=format&fit=crop&w=1200&q=80',
                'body' => "Return tickets track restock and refund in one place.",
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
            ['category' => 'issues', 'title' => 'Preorder delayed past ship window', 'body' => "1. Check production note on the drop.
2. Notify affected orders.
3. Offer cancel or wait.
4. Log the decision on each order."],
            ['category' => 'issues', 'title' => 'Wrong size shipped', 'body' => "Open RMA, issue prepaid label, and restock after QC photos."],
            ['category' => 'guides', 'title' => 'Studio fitting prep', 'body' => "1. Book a slot.
2. Bring target sizes.
3. Note preferred fit.
4. Confirm pickup vs ship."],
            ['category' => 'guides', 'title' => 'From drop announce to fulfill', 'body' => "Announce.
Preorder.
Cut size run.
Pack.
Ship.
Close tickets."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create a drop or wholesale order.
3. Schedule fittings.
4. Track SKU inventory.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: packing, fittings, and RMA updates."],
            ['category' => 'troubleshoot', 'title' => 'SKU shows in stock but bin empty', 'body' => "Recount bins, adjust inventory, and pause the SKU until reconciled."],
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
