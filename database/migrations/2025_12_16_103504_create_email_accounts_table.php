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
       Schema::create('email_accounts', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('smtp_host');
        $table->integer('smtp_port');
        $table->string('smtp_username');
        $table->string('smtp_password');
        $table->string('smtp_encryption')->nullable();

        $table->string('imap_host')->nullable();
        $table->integer('imap_port')->nullable();
        $table->string('imap_username')->nullable();
        $table->string('imap_password')->nullable();

        $table->integer('daily_limit')->default(500);
        $table->integer('sent_today')->default(0);

        $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_accounts');
    }
};
