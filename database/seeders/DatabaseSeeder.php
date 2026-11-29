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
                'phone' => '(828) 555-0414',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@keepshelf.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(828) 555-0414',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'counter@keepshelf.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(828) 555-0414',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Keepshelf Gift Co',
            'company_phone' => '(828) 555-0414',
            'company_email' => 'hello@keepshelf.example',
            'whatsapp' => '18285550414',
            'service_area' => 'Asheville, Black Mountain, Hendersonville & Buncombe County',
            'tax_rate' => '7.00',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Ceramic Mug (local maker)', 'sku' => 'GF-MG-1', 'category' => 'retail', 'unit_cost' => 14, 'unit_price' => 36, 'stock_qty' => 40],
            ['name' => 'Letterpress Card Set', 'sku' => 'GF-CD-2', 'category' => 'retail', 'unit_cost' => 6, 'unit_price' => 18, 'stock_qty' => 60],
            ['name' => 'Soy Candle (8oz)', 'sku' => 'GF-CN-3', 'category' => 'retail', 'unit_cost' => 11, 'unit_price' => 28, 'stock_qty' => 48],
            ['name' => 'Linen Tea Towel', 'sku' => 'GF-TW-4', 'category' => 'retail', 'unit_cost' => 9, 'unit_price' => 24, 'stock_qty' => 35],
            ['name' => 'Wrap Desk Ticket', 'sku' => 'SVC-WR-1', 'category' => 'service', 'unit_cost' => 2, 'unit_price' => 8, 'stock_qty' => 999],
            ['name' => 'Corporate Tray Build', 'sku' => 'SVC-CT-1', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Occasion Basket Build', 'sku' => 'SVC-BK-1', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 75, 'stock_qty' => 999],
            ['name' => 'Ship-Ready Pack', 'sku' => 'SVC-SH-1', 'category' => 'service', 'unit_cost' => 5, 'unit_price' => 15, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Grace Kim', 'email' => 'grace@example.com', 'phone' => '(828) 555-3301', 'company' => null, 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28801', 'address' => '40 Biltmore Ave'],
            ['name' => 'Owen Hale', 'email' => 'owen@biltmorehr.example', 'phone' => '(828) 555-3310', 'company' => 'Biltmore HR', 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28803', 'address' => '1 Lodge St'],
            ['name' => 'Nora Blake', 'email' => 'nora@blackmountain.example', 'phone' => '(828) 555-3399', 'company' => null, 'city' => 'Black Mountain', 'state' => 'NC', 'zip' => '28711', 'address' => '100 W State St'],
            ['name' => 'Theo Reed', 'email' => 'ops@hendersonville.example', 'phone' => '(828) 555-3188', 'company' => 'Hendersonville Inn', 'city' => 'Hendersonville', 'state' => 'NC', 'zip' => '28792', 'address' => '200 N Main'],
            ['name' => 'Ivy Chen', 'email' => 'ivy@example.com', 'phone' => '(828) 555-3177', 'company' => null, 'city' => 'Asheville', 'state' => 'NC', 'zip' => '28806', 'address' => '800 Haywood Rd'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Wedding wrap set — Kim', 'service_type' => 'wrap', 'status' => 'scheduled', 'sq_ft' => 12, 'quoted_amount' => 96],
            ['customer' => 1, 'title' => 'Corporate trays — Biltmore HR', 'service_type' => 'corp', 'status' => 'in_progress', 'sq_ft' => 40, 'quoted_amount' => 2400],
            ['customer' => 2, 'title' => 'Host basket — Blake', 'service_type' => 'basket', 'status' => 'quoted', 'sq_ft' => 1, 'quoted_amount' => 85],
            ['customer' => 3, 'title' => 'Ship-ready ceramics — Inn', 'service_type' => 'ship', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 220, 'final_amount' => 220],
            ['customer' => 4, 'title' => 'Registry desk — Chen shower', 'service_type' => 'registry', 'status' => 'invoiced', 'sq_ft' => 15, 'quoted_amount' => 480, 'final_amount' => 480],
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
                    'notes' => 'Seeded demo job for Keepshelf ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (7.00/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+7.00/100), 2) : 0,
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
            ['title' => 'Wrap desk — Grace Kim'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'wrap',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Corporate tray review — Biltmore HR'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'corp',
                'starts_at' => now()->addDays(2)->setTime(14, 0),
                'ends_at' => now()->addDays(2)->setTime(15, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'How to Brief a Corporate Gift Tray',
                'excerpt' => 'Audience, budget per unit, and delivery window.',
                'cover' => 'https://images.unsplash.com/photo-1512909006721-3d6018887383?auto=format&fit=crop&w=1200&q=80',
                'body' => "Keepshelf builds trays from maker inventory with invoice-ready counts.",
            ],
            [
                'title' => 'Wrap Specs That Survive Travel',
                'excerpt' => 'Double-wall for ceramics, ribbon that does not crush.',
                'cover' => 'https://images.unsplash.com/photo-1454694161065-9e9c3c7b2c6e?auto=format&fit=crop&w=1200&q=80',
                'body' => "We ticket packing notes for mountain courier runs.",
            ],
            [
                'title' => 'Choosing Local Makers for Host Gifts',
                'excerpt' => 'Story cards beat generic souvenirs.',
                'cover' => 'https://images.unsplash.com/photo-1481391319762-47dff72954d9?auto=format&fit=crop&w=1200&q=80',
                'body' => "Every basket includes maker notes so the gift feels placed.",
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
            ['category' => 'issues', 'title' => 'Wrap color mismatch on multi-gift order', 'body' => "Open the wrap ticket; we re-wrap to the brief before pickup."],
            ['category' => 'issues', 'title' => 'Corporate tray short on SKUs', 'body' => "We substitute from approved alternates listed on the order."],
            ['category' => 'guides', 'title' => 'Planning a registry desk visit', 'body' => "Bring guest count and price bands. We map holds to inventory."],
            ['category' => 'guides', 'title' => 'From order to doorstep', 'body' => "Brief.
Build.
Wrap/pack.
Invoice.
Pickup or courier."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add customers.
2. Create a gift order.
3. Schedule wrap jobs.
4. Track SKUs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: orders, inventory, invoices, scheduling.
Staff: wrap desk and appointments."],
            ['category' => 'troubleshoot', 'title' => 'Maker SKU sold out mid-tray', 'body' => "Mark alternate on order; adjust stock_qty after recount."],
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
