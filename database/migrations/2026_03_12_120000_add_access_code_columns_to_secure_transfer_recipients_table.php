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
        Schema::table('secure_transfer_recipients', function (Blueprint $table) {
            $table->string('access_code_hash')->nullable()->after('token');
            $table->timestamp('access_code_sent_at')->nullable()->after('access_code_hash');
            $table->timestamp('access_code_expires_at')->nullable()->after('access_code_sent_at');
            $table->timestamp('verified_at')->nullable()->after('access_code_expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('secure_transfer_recipients', function (Blueprint $table) {
            $table->dropColumn([
                'access_code_hash',
                'access_code_sent_at',
                'access_code_expires_at',
                'verified_at',
            ]);
        });
    }
};
