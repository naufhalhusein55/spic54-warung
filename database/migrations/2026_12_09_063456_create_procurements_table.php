<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('procurements', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->foreignId('raw_material_id')->constrained()->restrictOnDelete();
            $table->foreignId('requested_by')->constrained('users')->restrictOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->date('procurement_date');
            $table->string('supplier', 120)->nullable();
            $table->decimal('qty_requested', 12, 2);
            $table->decimal('qty_accepted', 12, 2)->default(0);
            $table->decimal('qty_rejected', 12, 2)->default(0);
            $table->decimal('total_cost', 15, 2)->default(0);
            $table->string('receipt_photo')->nullable();
            $table->string('no_receipt_note')->nullable();
            $table->string('quality_note')->nullable();
            $table->enum('status', ['requested', 'purchased', 'received'])->default('requested');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('procurements');
    }
};