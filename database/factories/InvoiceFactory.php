<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;

class InvoiceFactory extends Factory
{
    public function definition(): array
    {
        // توليد تاريخ إصدار في أي وقت خلال الأشهر الثلاثة الماضية
        $issueDate = fake()->dateTimeBetween('-3 months', 'now');
        return [
            'project_id' => Project::factory(),
            'customer_id' => \App\Models\Customer::factory(),
            'invoice_number' => 'INV-' . fake()->unique()->numerify('#####'),
            'issue_date' => $issueDate,
            'due_date' => fake()->dateTimeBetween($issueDate, '+30 days'),
            'total_amount' => fake()->randomFloat(2, 1500, 25000), // تكلفة الفاتورة
            'status' => fake()->randomElement(['draft', 'sent', 'paid', 'overdue']),
            'due_date' => fake()->dateTimeBetween('now', '+30 days'),
        ];
    }
}
