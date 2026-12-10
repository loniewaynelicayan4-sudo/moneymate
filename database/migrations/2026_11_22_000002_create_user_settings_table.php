<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->char('default_currency', 3)->default('PHP');
            $table->char('country_code', 2)->default('PH');
            $table->string('date_format', 20)->default('MMM DD, YYYY');
            $table->string('timezone', 64)->default('Asia/Manila');
            $table->boolean('weekly_summary_enabled')->default(true);
            $table->boolean('two_step_enabled')->default(false);
            $table->decimal('opening_balance', 12, 2)->default(0);
            $table->date('opening_balance_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
