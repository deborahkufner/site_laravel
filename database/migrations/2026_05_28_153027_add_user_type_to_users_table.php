<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


// Esse arquivo adiciona uma nova coluna chamada user_type (tipo do usuário) na tabela users que já existe no seu banco de dados. Por padrão, se ninguém disser o que o usuário é, ele começa com o valor 0
return new class extends Migration
{
    /**
     * Run the migrations.
     * (Este método roda quando você executa o comando 'php artisan migrate')
     */
    public function up(): void
    {// Altera a tabela 'users' já existente no banco de dados
       Schema::table('users', function (Blueprint $table) {
        // Cria uma coluna do tipo INTEIRO chamada 'user_type'
            // O valor padrão dela será 0 caso não seja enviado nada (->default(0))
            // E ela será criada logo após a coluna 'email' (->after('email'))
       $table->integer('user_type')->default(0)->after('email'); 
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('user_type'); // Remove a coluna 'user_type' do banco de dados
    });
    }
};
