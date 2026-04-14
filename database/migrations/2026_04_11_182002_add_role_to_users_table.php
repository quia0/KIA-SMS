<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['student', 'admin'])->default('student')->after('email');
            $table->string('school')->nullable()->after('role');
            $table->string('course')->nullable()->after('school');
            $table->string('contact_number')->nullable()->after('course');
            $table->string('address')->nullable()->after('contact_number');
            $table->year('year_level')->nullable()->after('address');
            $table->decimal('gpa', 4, 2)->nullable()->after('year_level');
        });
    }
    public function down(): void {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role','school','course','contact_number','address','year_level','gpa']);
        });
    }
};
