<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('waste_category_id')->constrained()->restrictOnDelete();
            $table->decimal('weight_kg', 8, 2);                    // berat yang diklaim warga
            $table->decimal('verified_weight_kg', 8, 2)->nullable(); // berat hasil timbang admin
            $table->unsignedInteger('estimated_value')->default(0);  // Rp (snapshot saat verifikasi)
            $table->unsignedInteger('points_earned')->default(0);    // poin (snapshot saat verifikasi)
            $table->string('status', 20)->default('pending');        // pending | verified | rejected
            $table->text('notes')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deposits');
    }
};
