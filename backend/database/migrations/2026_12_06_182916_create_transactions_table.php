<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->restrictOnDelete();

            $table->string('description');

            $table->enum('type', ['income', 'expense']);

            $table->decimal('expected_amount', 14, 2);
            $table->decimal('settled_amount', 14, 2)->nullable();

            $table->date('expected_on');
            $table->date('settled_on')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'expected_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
