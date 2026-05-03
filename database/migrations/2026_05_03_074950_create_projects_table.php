<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', [
                'lead',
                'site_visit',
                'permitting',
                'installation',
                'completed',
                'cancelled'
            ])->default('lead');
            $table->decimal('estimated_kw', 8, 2)->nullable();
            $table->decimal('actual_kw', 8, 2)->nullable();
            $table->string('panel_count')->nullable();
            $table->string('roof_type')->nullable(); // flat, pitched, ground-mount
            $table->string('installation_address')->nullable();
            $table->date('site_visit_date')->nullable();
            $table->date('permit_submitted_date')->nullable();
            $table->date('permit_approved_date')->nullable();
            $table->date('start_date')->nullable();
            $table->date('completion_date')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
