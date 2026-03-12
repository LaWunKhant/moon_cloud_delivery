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
        Schema::create('secure_transfer_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transfer_id')->constrained('secure_transfers')->onDelete('cascade');
            $table->string('recipient_email');
            $table->string('token', 64)->unique();
            $table->timestamp('expires_at');
            $table->boolean('downloaded')->default(false);
            $table->timestamp('downloaded_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('secure_transfer_recipients');
    }
};
