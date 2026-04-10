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
        Schema::create('clt_layers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('layup_id')->constrained('clt_layups')->cascadeOnDelete();
            $table->integer('layer_order');
            $table->decimal('thickness', 8, 2)->comment('Thickness in mm');
            $table->decimal('width', 8, 2)->comment('Width in mm');
            $table->decimal('angle', 5, 2)->default(0)->comment('Angle in degrees');
            $table->string('grade')->nullable();
            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('layup_id');
            $table->index(['layup_id', 'layer_order']); // for conflict detection & ordering
            $table->unique(['layup_id', 'layer_order', 'deleted_at']); // prevent duplicate order within layup
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clt_layers');
    }
};
