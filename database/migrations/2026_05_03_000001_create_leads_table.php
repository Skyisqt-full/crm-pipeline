<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('company');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('source')->index();
            $table->string('status')->default('new')->index();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('estimated_budget', 12, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['owner_id', 'status']);
            $table->index(['company', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
