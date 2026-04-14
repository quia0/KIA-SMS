<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('scholarship_id')->constrained()->onDelete('cascade');
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('remarks')->nullable();
            $table->text('essay')->nullable();
            $table->decimal('gpa_at_application', 4, 2)->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'scholarship_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('applications'); }
};
