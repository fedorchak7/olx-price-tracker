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
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->string('url');
            $table->string('url_hash', 32)->unique();
            $table->string('title')->nullable();
            $table->decimal('current_price', 12, 2)->nullable();
            $table->decimal('previous_price', 12, 2)->nullable();
            $table->string('currency', 3)->default('UAH');
            $table->string('status')->default('active'); // active|removed|error
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
