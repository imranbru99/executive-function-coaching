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
                'phone' => '(206) 555-0154',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@planridgeef.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(206) 555-0154',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'coaches@planridgeef.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(206) 555-0154',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Planridge EF Coaching',
            'company_phone' => '(206) 555-0154',
            'company_email' => 'hello@planridgeef.example',
            'whatsapp' => '12065550154',
            'service_area' => 'Seattle, Bellevue, Redmond, Tacoma & Puget Sound',
            'tax_rate' => '10.25',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'EF Coaching Hour', 'sku' => 'EF-HOUR', 'category' => 'service', 'unit_cost' => 55, 'unit_price' => 135, 'stock_qty' => 999],
            ['name' => 'EF Assessment', 'sku' => 'EF-ASSESS', 'category' => 'service', 'unit_cost' => 120, 'unit_price' => 280, 'stock_qty' => 999],
            ['name' => 'Skill Lab Seat', 'sku' => 'EF-LAB', 'category' => 'service', 'unit_cost' => 45, 'unit_price' => 95, 'stock_qty' => 999],
            ['name' => 'Planning Board Kit', 'sku' => 'SUP-BOARD', 'category' => 'supplies', 'unit_cost' => 22, 'unit_price' => 58, 'stock_qty' => 40],
            ['name' => 'Cue Card Pack', 'sku' => 'SUP-CUE', 'category' => 'supplies', 'unit_cost' => 7, 'unit_price' => 18, 'stock_qty' => 100],
            ['name' => 'Timer & Dock Loaner', 'sku' => 'EQ-TIMER', 'category' => 'equipment', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 20],
            ['name' => 'Semester Map Pack', 'sku' => 'DOC-SEM', 'category' => 'supplies', 'unit_cost' => 6, 'unit_price' => 0, 'stock_qty' => 160],
            ['name' => 'Follow-Through Binder', 'sku' => 'SUP-BIND', 'category' => 'supplies', 'unit_cost' => 14, 'unit_price' => 36, 'stock_qty' => 45],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Harper Quinn', 'email' => 'harper@example.com', 'phone' => '(206) 555-3301', 'company' => null, 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98101', 'address' => '600 Pine St'],
            ['name' => 'Noah Kim', 'email' => 'noah@bellevuefamilies.org', 'phone' => '(206) 555-3310', 'company' => 'Bellevue Families Network', 'city' => 'Bellevue', 'state' => 'WA', 'zip' => '98004', 'address' => '11100 NE 8th St'],
            ['name' => 'Ava Chen', 'email' => 'ops@redmondstudents.org', 'phone' => '(206) 555-3399', 'company' => 'Redmond Student Hub', 'city' => 'Redmond', 'state' => 'WA', 'zip' => '98052', 'address' => '8701 160th Ave NE'],
            ['name' => 'Miles Ortega', 'email' => 'miles.ortega@example.com', 'phone' => '(253) 555-3188', 'company' => null, 'city' => 'Tacoma', 'state' => 'WA', 'zip' => '98402', 'address' => '900 Broadway'],
            ['name' => 'Riley Sato', 'email' => 'riley@pugetsoundpros.org', 'phone' => '(206) 555-3177', 'company' => 'Puget Sound Pros', 'city' => 'Seattle', 'state' => 'WA', 'zip' => '98109', 'address' => '500 Boren Ave N'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'EF assessment — Quinn', 'service_type' => 'assess', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 280],
            ['customer' => 1, 'title' => 'Planning board — Bellevue family', 'service_type' => 'board', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 810],
            ['customer' => 2, 'title' => 'Semester system — Redmond student', 'service_type' => 'student', 'status' => 'quoted', 'sq_ft' => 10, 'quoted_amount' => 1350],
            ['customer' => 3, 'title' => 'Initiation coaching — Ortega', 'service_type' => 'start', 'status' => 'completed', 'sq_ft' => 8, 'quoted_amount' => 1080, 'final_amount' => 1040],
            ['customer' => 4, 'title' => 'Follow-through lab — Sato', 'service_type' => 'pro', 'status' => 'invoiced', 'sq_ft' => 4, 'quoted_amount' => 380, 'final_amount' => 380],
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
                    'notes' => 'Seeded demo job for Planridge ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (10.25/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+10.25/100), 2) : 0,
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
            ['title' => 'Assessment — Harper Quinn'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'assessment',
                'starts_at' => now()->addDays(1)->setTime(11, 0),
                'ends_at' => now()->addDays(1)->setTime(12, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Skill lab — Puget Sound Pros'],
            [
                'customer_id' => $customers[4]->id,
                'project_id' => $projectModels[4]->id,
                'type' => 'lab',
                'starts_at' => now()->addDays(2)->setTime(15, 0),
                'ends_at' => now()->addDays(2)->setTime(16, 0),
                'status' => 'confirmed',
                'location' => $customers[4]->address,
            ]
        );

        $posts = [
            [
                'title' => 'Why Your Planning Lives Better Outside Your Head',
                'excerpt' => 'Working memory is a limited desk.',
                'cover' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1200&q=80',
                'body' => "Planridge boards capture commitments so your brain can do the work instead of holding the list.",
            ],
            [
                'title' => 'Initiation Cues That Do Not Rely on Motivation',
                'excerpt' => 'Starts are designed, not wished.',
                'cover' => 'https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1200&q=80',
                'body' => "We shrink first steps until action is available on low-energy days.",
            ],
            [
                'title' => 'Semester Systems Students Actually Open',
                'excerpt' => 'Syllabus dumps are not plans.',
                'cover' => 'https://images.unsplash.com/photo-1506784983877-45594efa4cbe?auto=format&fit=crop&w=1200&q=80',
                'body' => "We convert due dates into weekly pipelines with recovery buffers.",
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
            ['category' => 'issues', 'title' => 'Board looks good but unused by day three', 'body' => "1. Reduce columns to three.
2. Move the board into the morning path.
3. Add one initiation cue.
4. Book a short coaching reset."],
            ['category' => 'issues', 'title' => 'Projects start but never close', 'body' => "Use a follow-through lab seat. Close one loop fully before opening new work."],
            ['category' => 'guides', 'title' => 'Prep for an EF assessment', 'body' => "1. List recurring unfinished loops.
2. Note school or work deadlines.
3. Bring current calendar tools.
4. Expect clarity, not judgment."],
            ['category' => 'guides', 'title' => 'From assessment to steady systems', 'body' => "Assessment.
Board design.
Initiation coaching.
Labs.
Review.
Maintenance."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add clients.
2. Create an EF system case.
3. Schedule sessions and labs.
4. Track kits.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: systems, inventory, invoices, scheduling.
Staff: session notes and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Timer dock still checked out', 'body' => "Return gear on completed cases. Adjust stock. Close open equipment holds."],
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
