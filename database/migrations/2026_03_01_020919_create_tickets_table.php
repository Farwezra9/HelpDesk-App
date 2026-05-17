<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::create('tickets', function (Blueprint $table) {
    $table->id();
    $table->string('ticket_number')->unique(); // Contoh: TKT-2026-0001
    $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Pelapor
    $table->foreignId('category_id')->constrained(); 
    $table->foreignId('department_id')->constrained(); // Departemen tujuan (misal: IT)
    
    // Siapa admin yang pegang?
    $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
    
    $table->string('title');
    $table->text('description');
    
    // Status & Priority
    $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('low');
    $table->enum('status', ['open', 'in_progress', 'pending', 'resolved', 'closed'])->default('open');
    
    // Fitur SLA (Penting untuk Enterprise)
    $table->timestamp('sla_deadline')->nullable();
    $table->timestamp('resolved_at')->nullable();
    
    $table->string('attachment')->nullable();
    $table->softDeletes(); // Keamanan agar data tidak benar-benar hilang
    $table->timestamps();
});
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
