<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('work_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_no')->unique();              // "IS-2026-00001"
            $table->foreignId('location_id')->constrained()->restrictOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('assigned_subcontractor_id')->nullable()->constrained('subcontractors')->nullOnDelete();
            $table->foreignId('assigned_technician_id')->nullable()->constrained('subcontractor_technicians')->nullOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('category')->nullable();            // "Elektrik", "Klima", "Tesisat"
            $table->enum('priority', ['urgent', 'normal', 'planned'])->default('normal');
            $table->enum('status', [
                'pending',
                'assigned',
                'en_route',
                'started',
                'completed',
                'cancelled',
            ])->default('pending');

            // SLA
            $table->integer('sla_hours')->nullable();
            $table->timestamp('sla_due_at')->nullable();
            $table->boolean('sla_breached')->default(false);

            // Tarihler
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            // Kapanış raporu
            $table->text('closure_notes')->nullable();
            $table->string('customer_signature')->nullable();  // imza dosya yolu
            $table->string('customer_approved_by')->nullable();
            $table->timestamp('customer_approved_at')->nullable();

            $table->text('cancel_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('priority');
            $table->index('sla_due_at');
        });

        Schema::create('work_order_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->text('note')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->timestamps();
        });

        Schema::create('work_order_attachments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('work_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_type');                       // "image", "document"
            $table->unsignedBigInteger('file_size')->nullable();
            $table->string('stage')->nullable();               // "before", "after", "report"
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('work_order_attachments');
        Schema::dropIfExists('work_order_status_logs');
        Schema::dropIfExists('work_orders');
    }
};
