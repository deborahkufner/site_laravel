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
        // Alterado para 'books' para bater certo com o seu Workbench
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->string('name'); 
            $table->decimal('estimated_price', 8, 2); // Melhor para dinheiro (ex: 999999.99)
            $table->decimal('paid_price', 8, 2)->nullable(); // ->nullable() torna o campo OPCIONAL
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Agora apaga a tabela certa se der rollback
        Schema::dropIfExists('books');
    }
};