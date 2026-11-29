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
                'phone' => '(612) 555-0271',
            ]
        );
        $admin->syncRoles(['admin']);

        User::query()->updateOrCreate(
            ['email' => 'manager@northlineacu.example'],
            [
                'name' => 'Sofia Reyes',
                'password' => Hash::make('password'),
                'role' => 'manager',
                'phone' => '(612) 555-0271',
            ]
        )->syncRoles(['manager']);

        User::query()->updateOrCreate(
            ['email' => 'front@northlineacu.example'],
            [
                'name' => 'Marcus Hale',
                'password' => Hash::make('password'),
                'role' => 'staff',
                'phone' => '(612) 555-0271',
            ]
        )->syncRoles(['staff']);

        $settings = [
            'company_name' => 'Northline Acupuncture',
            'company_phone' => '(612) 555-0271',
            'company_email' => 'hello@northlineacu.example',
            'whatsapp' => '16125550271',
            'service_area' => 'Minneapolis, St. Paul, Uptown, Northeast & Twin Cities metro',
            'tax_rate' => '8.025',
        ];
        foreach ($settings as $key => $value) {
            Setting::setValue($key, $value);
        }

        $products = [
            ['name' => 'Initial Intake Visit', 'sku' => 'AC-INTAKE-1', 'category' => 'service', 'unit_cost' => 40, 'unit_price' => 120, 'stock_qty' => 999],
            ['name' => 'Follow-Up Treatment', 'sku' => 'AC-FU-1', 'category' => 'service', 'unit_cost' => 25, 'unit_price' => 85, 'stock_qty' => 999],
            ['name' => 'Visit Pack (6)', 'sku' => 'AC-PACK-6', 'category' => 'package', 'unit_cost' => 140, 'unit_price' => 450, 'stock_qty' => 35],
            ['name' => 'Needle Box (clinic)', 'sku' => 'SUP-NDL-1', 'category' => 'supplies', 'unit_cost' => 18, 'unit_price' => 0, 'stock_qty' => 40],
            ['name' => 'Herb Formula Dispense', 'sku' => 'HERB-DISP-1', 'category' => 'retail', 'unit_cost' => 12, 'unit_price' => 45, 'stock_qty' => 80],
            ['name' => 'Cupping Set (kit)', 'sku' => 'EQ-CUP-1', 'category' => 'equipment', 'unit_cost' => 35, 'unit_price' => 0, 'stock_qty' => 8],
            ['name' => 'Community Clinic Slot', 'sku' => 'AC-COMM-1', 'category' => 'service', 'unit_cost' => 10, 'unit_price' => 40, 'stock_qty' => 999],
            ['name' => 'Herbal Consult', 'sku' => 'AC-HERB-1', 'category' => 'service', 'unit_cost' => 20, 'unit_price' => 70, 'stock_qty' => 999],
        ];
        foreach ($products as $product) {
            Product::query()->updateOrCreate(['sku' => $product['sku']], $product + ['unit' => 'each', 'is_active' => true]);
        }

        $customers = collect([
            ['name' => 'Dana Okonkwo', 'email' => 'dana@milldistrict.example', 'phone' => '(612) 555-3301', 'company' => 'Mill District Wellness', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55415', 'address' => '700 S 2nd St'],
            ['name' => 'Eli Berg', 'email' => 'eli.berg@example.com', 'phone' => '(612) 555-3310', 'company' => null, 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55408', 'address' => '2800 Lyndale Ave S'],
            ['name' => 'Nora Lind', 'email' => 'nora@northeastlabs.example', 'phone' => '(612) 555-3399', 'company' => 'Northeast Labs', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55413', 'address' => '1500 University Ave NE'],
            ['name' => 'Sam Patel', 'email' => 'sam.patel@example.com', 'phone' => '(651) 555-3188', 'company' => null, 'city' => 'St. Paul', 'state' => 'MN', 'zip' => '55102', 'address' => '400 W 7th St'],
            ['name' => 'Kim Reyes', 'email' => 'kim@uptowncoop.example', 'phone' => '(612) 555-3177', 'company' => 'Uptown Co-op', 'city' => 'Minneapolis', 'state' => 'MN', 'zip' => '55408', 'address' => '2900 Hennepin Ave'],
        ])->map(fn ($c) => Customer::query()->updateOrCreate(['email' => $c['email']], $c));

        $projects = [
            ['customer' => 0, 'title' => 'Intake + plan — Okonkwo', 'service_type' => 'intake', 'status' => 'scheduled', 'sq_ft' => 1, 'quoted_amount' => 120],
            ['customer' => 1, 'title' => 'Visit pack — Berg', 'service_type' => 'followup', 'status' => 'in_progress', 'sq_ft' => 6, 'quoted_amount' => 450],
            ['customer' => 2, 'title' => 'Fertility series — Lind', 'service_type' => 'fertility', 'status' => 'quoted', 'sq_ft' => 8, 'quoted_amount' => 680],
            ['customer' => 3, 'title' => 'Cupping block — Patel', 'service_type' => 'cupping', 'status' => 'completed', 'sq_ft' => 3, 'quoted_amount' => 240, 'final_amount' => 230],
            ['customer' => 4, 'title' => 'Community hours — Uptown Co-op', 'service_type' => 'community', 'status' => 'invoiced', 'sq_ft' => 12, 'quoted_amount' => 480, 'final_amount' => 480],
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
                    'notes' => 'Seeded demo job for Northline ERP.',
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
                    'tax' => round(($project->final_amount ?? $project->quoted_amount) * (8.025/100), 2),
                    'total' => round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2),
                    'amount_paid' => in_array($project->status, ['completed', 'invoiced'], true) ? round(($project->final_amount ?? $project->quoted_amount) * (1+8.025/100), 2) : 0,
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
            ['title' => 'Intake — Okonkwo'],
            [
                'customer_id' => $customers[0]->id,
                'project_id' => $projectModels[0]->id,
                'type' => 'intake',
                'starts_at' => now()->addDays(1)->setTime(9, 0),
                'ends_at' => now()->addDays(1)->setTime(10, 0),
                'status' => 'scheduled',
                'location' => $customers[0]->address,
            ]
        );
        Appointment::query()->updateOrCreate(
            ['title' => 'Follow-up — Berg'],
            [
                'customer_id' => $customers[1]->id,
                'project_id' => $projectModels[1]->id,
                'type' => 'treatment',
                'starts_at' => now()->addDays(2)->setTime(11, 0),
                'ends_at' => now()->addDays(2)->setTime(12, 0),
                'status' => 'confirmed',
                'location' => $customers[1]->address,
            ]
        );

        $posts = [
            [
                'title' => 'What an Intake Visit Actually Covers',
                'excerpt' => 'History beats guessing point strategies.',
                'cover' => 'https://images.unsplash.com/photo-1512290923902-8a9f81dc236c?auto=format&fit=crop&w=1200&q=80',
                'body' => "Northline charts goals, meds, and contraindications before the first needle.",
            ],
            [
                'title' => 'Building a Six-Visit Plan Without Drift',
                'excerpt' => 'Review checkpoints keep series honest.',
                'cover' => 'https://images.unsplash.com/photo-1576091160399-112ba8d25d1d?auto=format&fit=crop&w=1200&q=80',
                'body' => "Packs include mid-series notes so plans adapt to response.",
            ],
            [
                'title' => 'Herb Dispense: Stock Before Promise',
                'excerpt' => 'Formulas should match inventory.',
                'cover' => 'https://images.unsplash.com/photo-1666214280557-f1b5022eb634?auto=format&fit=crop&w=1200&q=80',
                'body' => "We check herb SKUs before committing a dispense on the chart.",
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
            ['category' => 'issues', 'title' => 'Patient anxious about first needles', 'body' => "1. Review intake concerns.
2. Explain retention time.
3. Start conservative.
4. Document comfort response for next visit."],
            ['category' => 'issues', 'title' => 'Herb formula out of stock', 'body' => "Offer equivalent in-stock option after practitioner review, or order and reschedule dispense."],
            ['category' => 'guides', 'title' => 'Preparing for your first visit', 'body' => "1. Complete intake forms.
2. Eat a light meal.
3. Wear accessible clothing.
4. List current medications."],
            ['category' => 'guides', 'title' => 'From intake to six-visit pack', 'body' => "Intake.
Plan note.
Buy pack.
Book weekly.
Mid-series review."],
            ['category' => 'admin', 'title' => 'Admin ERP quick start', 'body' => "Login at /admin with admin@example.com / password.
1. Add patients.
2. Create a treatment plan job.
3. Schedule rooms.
4. Track needles and herbs.
5. Invoice and record payments.
6. Use AI Studio.
7. Update Settings."],
            ['category' => 'admin', 'title' => 'Roles: Admin, Manager, Staff', 'body' => "Admin: full ERP + settings + users.
Manager: patients, inventory, invoices, scheduling.
Staff: check-in and appointment updates."],
            ['category' => 'troubleshoot', 'title' => 'Needle supply below threshold', 'body' => "Check open treatment days. Reorder boxes. Receive into inventory on arrival."],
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
