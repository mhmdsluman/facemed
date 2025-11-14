<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('job_listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // The user who posted the job
            $table->string('title');
            $table->string('company_name');
            $table->string('location');
            $table->text('description');
            $table->enum('employment_type', ['full-time', 'part-time', 'contract', 'internship']);
            $table->enum('status', ['active', 'expired', 'filled'])->default('active');
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('job_listings');
    }
};
