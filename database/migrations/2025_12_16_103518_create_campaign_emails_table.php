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
        Schema::create('campaign_emails', function (Blueprint $table) {
        $table->id();
        $table->foreignId('campaign_id')->constrained();
        $table->string('email');
        $table->timestamp('sent_at')->nullable();
        $table->timestamp('opened_at')->nullable();
        $table->string('status')->default('pending'); // pending, sent, opened, failed
        $table->string('message_id')->nullable();
        $table->timestamps();

        $table->unique(['campaign_id', 'email']); // 🔥 NO DUPLICATES
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaign_emails');
    }
};
