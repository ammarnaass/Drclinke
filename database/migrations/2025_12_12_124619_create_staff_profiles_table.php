<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('staff_type', ['admin', 'doctor', 'nurse', 'receptionist', 'technician']);

            $table->string('phone')->nullable();

            $table->string('specialization')->nullable();
            $table->json('working_hours')->nullable();
            $table->text('biography')->nullable();

            $table->boolean('active')->default(true);

            $table->timestamps();

            $table->unique('user_id');
            $table->index(['staff_type', 'active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_profiles');
    }
};
