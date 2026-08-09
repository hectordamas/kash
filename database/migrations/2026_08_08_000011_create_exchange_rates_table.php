<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exchange_rates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->date('date');
            $table->string('currency_from', 3)->default('VES');
            $table->string('currency_to', 3)->default('USD');
            $table->decimal('rate', 12, 4);
            $table->enum('source', ['official', 'manual'])->default('official');
            $table->timestamps();

            $table->unique(['date', 'currency_from', 'currency_to']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exchange_rates');
    }
};
