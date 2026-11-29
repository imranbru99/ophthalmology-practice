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
                'phone' => '(512) 555-0171',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@lumenfieldeye.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(512) 555-0171',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'clinic@lumenfieldeye.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(512) 555-0171',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Lumenfield Eye Care',
            'company_phone' => '(512) 555-0171',
            'company_email' => 'hello@lumenfieldeye.example',
            'whatsapp' => '15125550171',
            'service_area' => 'Austin, Round Rock, Cedar Park & Central Texas',
            'tax_rate' => '8.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Comprehensive Eye Exam', 'sku' => 'OPH-EXAM', 'category' => 'service', 'unit_cost' => 85, 'unit_price' => 220, 'stock_qty' => 999],
            ['name' => 'Cataract Consult', 'sku' => 'OPH-CAT', 'category' => 'service', 'unit_cost' => 100, 'unit_price' => 275, 'stock_qty' => 999],
            ['name' => 'Glaucoma Follow-Up', 'sku' => 'OPH-GLA', 'category' => 'service', 'unit_cost' => 70, 'unit_price' => 175, 'stock_qty' => 999],
            ['name' => 'Dry Eye Clinic Visit', 'sku' => 'OPH-DRY', 'category' => 'service', 'unit_cost' => 65, 'unit_price' => 165, 'stock_qty' => 999],
            ['name' => 'Optical Lens Package', 'sku' => 'OPT-LENS', 'category' => 'equipment', 'unit_cost' => 40, 'unit_price' => 180, 'stock_qty' => 80],
            ['name' => 'Frame Inventory Unit', 'sku' => 'OPT-FRM', 'category' => 'equipment', 'unit_cost' => 25, 'unit_price' => 140, 'stock_qty' => 60],
            ['name' => 'Post-Op Kit', 'sku' => 'SUP-PO', 'category' => 'supplies', 'unit_cost' => 8, 'unit_price' => 28, 'stock_qty' => 100],
            ['name' => 'Retinal Screening Visit', 'sku' => 'OPH-RET', 'category' => 'service', 'unit_cost' => 75, 'unit_price' => 195, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Helen Brooks', 'email' => 'helen@example.com', 'phone' => '(512) 555-3301', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78705', 'address' => '2400 Guadalupe St'],
            ['name' => 'Omar Rahman', 'email' => 'omar@roundrockmed.com', 'phone' => '(512) 555-3310', 'company' => 'Round Rock Med Group', 'city' => 'Round Rock', 'state' => 'TX', 'zip' => '78664', 'address' => '2000 S IH 35'],
            ['name' => 'Claire Nguyen', 'email' => 'ops@cedarparkfamilies.example', 'phone' => '(512) 555-3399', 'company' => 'Cedar Park Families', 'city' => 'Cedar Park', 'state' => 'TX', 'zip' => '78613', 'address' => '600 N Bell Blvd'],
            ['name' => 'James Ortiz', 'email' => 'james.ortiz@example.com', 'phone' => '(512) 555-3188', 'company' => null, 'city' => 'Austin', 'state' => 'TX', 'zip' => '78745', 'address' => '4200 S Lamar Blvd'],
            ['name' => 'Rita Singh', 'email' => 'rita@austinhr.co', 'phone' => '(512) 555-3177', 'company' => 'Austin HR Co', 'city' => 'Austin', 'state' => 'TX', 'zip' => '78701', 'address' => '300 W 6th St'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Comprehensive exam — Helen', 'service_type' => 'exam', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 220],
            ['customer' => 1, 'title' => 'Cataract pathway — Round Rock', 'service_type' => 'cataract', 'status' => 'in_progress', 'sq_ft' => 5, 'quoted_amount' => 3200],
            ['customer' => 2, 'title' => 'Glaucoma care — Cedar Park', 'service_type' => 'glaucoma', 'status' => 'quoted', 'sq_ft' => 4, 'quoted_amount' => 700],
            ['customer' => 3, 'title' => 'Dry eye clinic — James', 'service_type' => 'dry_eye', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 495, 'final_amount' => 480],
            ['customer' => 4, 'title' => 'Optical dispense — Austin HR', 'service_type' => 'optical', 'status' => 'invoiced', 'sq_ft' => 2, 'quoted_amount' => 640, 'final_amount' => 620],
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
                    'notes' => 'Seeded demo job for Lumenfield ERP.',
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
            ['title' => 'Exam — Helen Brooks'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'exam',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Cataract post-op — Omar Rahman'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'postop',
                'starts_at' => now()->addDays(2)->setTime(13, 0),
                'ends_at' => now()->addDays(2)->setTime(14, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What to Expect on Cataract Surgery Day',
                'excerpt' => 'Logistics matter as much as the OR itself.',
                'cover' => 'https://images.unsplash.com/photo-1579684453423-f84349ef60b0?auto=format&fit=crop&w=1200&q=80',
                'body' => "Lumenfield pathways list arrival, driver needs, and post-op drop timing in advance.",
            ],
            [
                'title' => 'Glaucoma Follow-Ups Are Not Optional Busywork',
                'excerpt' => 'Trends beat single readings.',
                'cover' => 'https://images.unsplash.com/photo-1559757175-5700dde67548?auto=format&fit=crop&w=1200&q=80',
                'body' => "We keep imaging and IOP cadence on the chart so gaps are obvious.",
            ],
            [
                'title' => 'Dry Eye: Why One Drop Rarely Fixes Everything',
                'excerpt' => 'Surface disease needs staged plans.',
                'cover' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Clinic visits sequence therapies and measure response over time.",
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
            ['category' => 'issues', 'title' => 'Blurred vision after dilating drops', 'body' => "1. Avoid driving until cleared.
2. Use sunglasses outdoors.
3. Call if pain or sudden vision loss occurs.
4. Note symptoms on the visit record."],
            ['category' => 'issues', 'title' => 'Optical order delayed at lab', 'body' => "Confirm lab status on the order, notify the patient of the new pickup window, and update inventory when frames arrive."],
            ['category' => 'guides', 'title' => 'Prep for a comprehensive eye exam', 'body' => "1. Bring current glasses.
2. List medications.
3. Note vision complaints.
4. Arrange a driver if dilation is likely."],
            ['category' => 'guides', 'title' => 'From cataract consult to post-op clearance', 'body' => "Consult.
Measurements.
OR date.
Surgery day.
Day-1 post-op.
Week follow-ups."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients.
2. Create a pathway/case.
3. Schedule exams and procedures.
4. Track optical stock.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: cases, inventory, invoices, scheduling.
Staff: optical and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Optical order shows ready but shelves empty', 'body' => "Reconcile lab receipts, adjust stock, and check open jobs holding frames."],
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
