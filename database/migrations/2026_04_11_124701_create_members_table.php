<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female']);
            $table->string('referral_code', 20)->unique();
            $table->foreignId('referred_by')->nullable()->constrained('members')->nullOnDelete();
            $table->enum('status', ['pending', 'approved', 'rejected', 'terminated'])->default('pending');
            $table->timestamps();
            $table->softDeletes();

            $table->index('referral_code');
            $table->index('referred_by');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
