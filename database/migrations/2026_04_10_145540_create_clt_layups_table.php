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
        Schema::create('clt_layups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->string('name');
            $table->decimal('thickness', 8, 2)->nullable()->comment('Total thickness in mm');
            $table->integer('ply_count')->default(0)->comment('Number of layers');
            $table->string('species_grade')->nullable();
            $table->string('revision')->nullable();
            $table->enum('status', ['active', 'draft', 'archived'])->default('draft');
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('supplier_id');
            $table->index('name');
            $table->index('status');
            $table->index(['supplier_id', 'name']); // for conflict detection
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clt_layups');
    }
};
