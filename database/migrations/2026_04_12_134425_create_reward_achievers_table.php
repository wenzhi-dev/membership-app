<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reward_achievers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignId('promotion_id')->constrained('promotions')->cascadeOnDelete();
            $table->string('tier'); // e.g. 'Tier 1', 'Tier 2', 'Tier 3', 'Tier 4 (110)', etc.
            $table->unsignedInteger('referral_count');
            $table->decimal('reward_amount', 10, 2);
            $table->timestamp('awarded_at');
            $table->timestamps();

            $table->index(['member_id', 'promotion_id']);
            $table->index('awarded_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reward_achievers');
    }
};
