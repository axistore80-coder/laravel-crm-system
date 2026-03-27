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
        Schema::create('deals', function (Blueprint $table) {
            $table->id();
            $table->string('title')->notNull();
            $table->text('description')->nullable();
            $table->decimal('amount', 12, 2)->notNull();
            $table->unsignedBigInteger('customer_id')->constrained('customers')->onDelete('cascade');
            $table->unsignedBigInteger('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('stage', ['lead', 'proposal', 'negotiation', 'won', 'lost'])->default('lead');
            $table->date('expected_close_date')->nullable();
            $table->date('closed_date')->nullable();
            $table->integer('probability')->default(0)->comment('Probability of winning (0-100)');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deals');
    }
};
