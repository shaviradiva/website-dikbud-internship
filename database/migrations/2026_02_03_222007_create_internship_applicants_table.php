<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('internship_applicants', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nim');
            $table->string('university');
            $table->string('major');
            $table->string('semester');
            $table->string('email');
            $table->string('phone');
            $table->text('skills');
            $table->text('expected_skills');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('duration');
            $table->string('document_path');
            $table->string('status')->default('pending'); // pending, accepted, rejected
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internship_applicants');
    }
};
