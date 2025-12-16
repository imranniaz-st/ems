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
        Schema::create('campaigns', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->foreignId('email_account_id')->constrained();
        $table->string('subject');
        $table->longText('body');
        $table->integer('delay_seconds')->default(60); // interval per email
        $table->boolean('is_active')->default(true);
        $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
