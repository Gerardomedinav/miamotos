<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('agent_query_logs', function (Blueprint $table) {
            $table->id();
            $table->string('query', 160)->index();
            $table->string('moto', 120)->nullable();
            $table->unsignedInteger('results_count')->default(0);
            $table->boolean('out_of_stock_hit')->default(false)->index();
            $table->string('source', 40)->default('n8n');
            $table->string('customer_phone', 40)->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('agent_query_logs');
    }
};
