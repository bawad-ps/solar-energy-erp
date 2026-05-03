<?php

namespace Database\Factories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProjectFactory extends Factory
{
    public function definition(): array
    {
        $startDate = fake()->dateTimeBetween('-6 months', 'now');

        return [
            // إذا لم يتم تمرير عميل، سيقوم بإنشاء واحد جديد
            'customer_id' => Customer::factory(),
            'title' => 'تركيب نظام طاقة شمسية - ' . fake()->city(),
            'status' => fake()->randomElement(['lead', 'site_visit', 'permitting', 'installation', 'completed']),
            'estimated_kw' => fake()->randomFloat(2, 3, 50), // حجم النظام بالـ kW
            'start_date' => $startDate,
            'completion_date' => fake()->optional()->dateTimeBetween($startDate, '+1 month'),
        ];
    }
}
