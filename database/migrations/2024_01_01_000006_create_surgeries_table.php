<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surgeries', function (Blueprint $table) {
            $table->id();
            $table->string('surgery_number')->unique();
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->foreignId('appointment_id')->nullable()->constrained()->onDelete('set null');
            $table->string('surgery_type');
            $table->text('description');
            $table->dateTime('scheduled_date');
            $table->dateTime('actual_start')->nullable();
            $table->dateTime('actual_end')->nullable();
            $table->integer('duration_minutes')->nullable();
            $table->enum('status', ['scheduled', 'in_progress', 'completed', 'cancelled', 'postponed'])->default('scheduled');
            $table->string('operating_room')->nullable();
            $table->text('anesthesia_type')->nullable();
            $table->text('complications')->nullable();
            $table->text('outcome')->nullable();
            $table->text('post_op_instructions')->nullable();
            $table->text('notes')->nullable();
            $table->json('assistant_doctors')->nullable();
            $table->json('nursing_team')->nullable();
            $table->decimal('cost', 10, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('surgery_follow_ups', function (Blueprint $table) {
            $table->id();
            $table->foreignId('surgery_id')->constrained()->onDelete('cascade');
            $table->date('follow_up_date');
            $table->text('condition_assessment');
            $table->text('pain_level')->nullable();
            $table->text('mobility_status')->nullable();
            $table->text('wound_condition')->nullable();
            $table->text('recommendations')->nullable();
            $table->text('next_steps')->nullable();
            $table->foreignId('examined_by')->constrained('doctors')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surgery_follow_ups');
        Schema::dropIfExists('surgeries');
    }
};
