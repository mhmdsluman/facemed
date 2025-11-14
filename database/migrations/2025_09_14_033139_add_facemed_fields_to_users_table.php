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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('specialty_id')->nullable()->constrained('specialties')->onDelete('set null');
            $table->foreignId('job_role_id')->nullable()->constrained('job_roles')->onDelete('set null');
            $table->string('user_type')->nullable()->comment('e.g., Doctor, Nurse, Student');
            $table->string('workplace')->nullable();
            $table->string('country')->nullable();
            $table->text('bio')->nullable();
            $table->string('headline')->nullable();
            $table->string('profile_image')->nullable();
            $table->string('cover_image')->nullable();
            $table->string('language_preference', 2)->default('en');
            $table->enum('verification_status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->string('verification_document_path')->nullable();
            $table->unsignedBigInteger('xp_points')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['specialty_id']);
            $table->dropForeign(['job_role_id']);
            $table->dropColumn([
                'specialty_id',
                'job_role_id',
                'user_type',
                'workplace',
                'country',
                'bio',
                'headline',
                'profile_image',
                'cover_image',
                'language_preference',
                'verification_status',
                'verification_document_path',
                'xp_points'
            ]);
        });
    }
};
