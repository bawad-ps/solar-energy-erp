<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use App\Models\Product;
use App\Models\Project;
use App\Models\Invoice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. إنشاء حساب مدير النظام (لكي تتمكن من تسجيل الدخول)
        User::factory()->create([
            'name' => 'Admin Solar',
            'email' => 'admin@solar.com',
            'password' => Hash::make('password'), // كلمة المرور: password
        ]);

        // 2. إنشاء 20 منتج في المخزن
        Product::factory(20)->create();

        // 3. إنشاء 15 عميل
        $customers = Customer::factory(15)->create();

        // 4. لكل عميل، سنقوم بإنشاء من 1 إلى 3 مشاريع
        $customers->each(function ($customer) {
            $projects = Project::factory(rand(1, 3))->create([
                'customer_id' => $customer->id,
            ]);

            // 5. لكل مشروع، سنقوم بإنشاء فاتورة أو فاتورتين
            $projects->each(function ($project) {
                Invoice::factory(rand(1, 2))->create([
                    'project_id' => $project->id,
                ]);
            });
        });
    }
}
