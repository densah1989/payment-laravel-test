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
        Schema::table('payments', function (Blueprint $table) {
            $table->string('provider');
            $table->string('external_id')->nullable();
            $table->string('payment_url')->nullable();
            $table->string('notes')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn('provider');
            $table->dropColumn('external_id');
            $table->dropColumn('payment_url');
            $table->jsonb('notes')->change();
        });
    }
};
