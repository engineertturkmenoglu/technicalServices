<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subcontractors', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('tax_number', 20)->unique();
            $table->string('tax_office')->nullable();
            $table->string('contact_name');
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->json('service_regions')->nullable();       // ["İstanbul", "Ankara", ...]
            $table->json('expertise_areas')->nullable();       // ["Elektrik", "Klima", ...]
            $table->date('contract_start')->nullable();
            $table->date('contract_end')->nullable();
            $table->string('contract_file')->nullable();       // dosya yolu
            $table->enum('status', ['active', 'passive', 'suspended'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('subcontractor_technicians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subcontractor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->string('phone', 20);
            $table->string('email')->nullable();
            $table->json('skills')->nullable();                // ["Elektrik", "Soğutma", ...]
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('subcontractor_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subcontractor_id')->constrained()->cascadeOnDelete();
            $table->string('period');                          // "2026-04"
            $table->decimal('amount', 12, 2);
            $table->enum('status', ['pending', 'approved', 'paid'])->default('pending');
            $table->date('due_date')->nullable();
            $table->date('paid_at')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subcontractor_payments');
        Schema::dropIfExists('subcontractor_technicians');
        Schema::dropIfExists('subcontractors');
    }
};
