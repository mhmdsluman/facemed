<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('posts', function (Blueprint $table) {
            $table->string('takeaway_title')->nullable()->after('title');
            $table->text('takeaway_content')->nullable()->after('takeaway_title');
        });
    }
    public function down(): void {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn(['takeaway_title', 'takeaway_content']);
        });
    }
};
