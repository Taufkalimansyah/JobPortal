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
        Schema::create('job_applications', function (Blueprint $table) {
            $table->id();
        
            // Relasi ke Job
            $table->foreignId('job_id')->constrained()->onDelete('cascade');
            
            // Relasi ke User (Si Pelamar)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            $table->string('status')->default('applied'); // applied / interview / rejected / hired
            $table->timestamps();
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_applications');
    }
};
