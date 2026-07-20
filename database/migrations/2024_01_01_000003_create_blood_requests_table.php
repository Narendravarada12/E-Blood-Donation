<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('blood_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('blood_group', ['A+','A-','B+','B-','O+','O-','AB+','AB-']);
            $table->unsignedTinyInteger('units_required');
            $table->string('hospital_name');
            $table->string('hospital_address');
            $table->string('city', 100);
            $table->string('state', 100);
            $table->enum('urgency_level', ['normal','urgent','critical'])->default('normal');
            $table->string('patient_name');
            $table->string('contact_number', 20);
            $table->text('notes')->nullable();
            $table->enum('status', ['pending','approved','rejected','fulfilled'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blood_requests');
    }
};
