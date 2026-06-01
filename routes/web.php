<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UtilController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;


// funcao
Route::get('/', [UtilController::class, 'welcomeFunction']
)->name('welcome');


//primeira rota, hello world
Route::get('/hello', [UtilController::class, 'helloWorld']);

// segunda rota
// plicas simples= imprime literalmente
// aspas = mais força, processam a var

Route::get('/testevariaveis', [UtilController::class, 'variavel']
)->name('Variaveis');



// ********************************************* BOOKS *****************

//books - abre a tabela principal
Route::get('/bookOffer', [BookController::class, 'bookOffer']
)->name('books.book');

// 2. Rotas para Criar Novo Livro
Route::get('/bookOffer/novo', [BookController::class, 'create'])->name('books.create');
Route::post('/bookOffer/salvar', [BookController::class, 'store'])->name('books.store');

// 3. Rotas para Editar Livro
Route::get('/bookOffer/{id}/editar', [BookController::class, 'edit']
)->name('books.edit');

Route::post('/bookOffer/{id}/atualizar', [BookController::class, 'update']
)->name('books.update');

// 4. Rota para Apagar Livro
Route::get('/bookOffer/{id}/excluir', [BookController::class, 'destroy']
)->name('books.destroy');


// ***************************************************************************************


// Rotas com parâmetros
Route::get('/parametros/{name}', function ($name) {
    return "<h1>Hello, $name!</h1>" ;
});

//DELETAR usuario
Route::get('/delete_user/{id}', [UserController::class, 'deleteUser']
)->name('users.delete');
 

//primeira view
Route::get('/home', [UtilController::class, 'homePage']
)->name('homepage');


//users
Route::get('/utilizador', [UserController::class, 'usuarios']
)->name('Adicionar_Utilizador'); //nome da rota -- (name): referencia a rota pelo nome Adicionar Ut....
    
// rota com parametros que recebe dados do formulario e os insere na base de dados 
Route::post('/store_user', [UserController::class, 'storeUser'])->name('users.store');


//rota com parametros que carrega a ficha de cada user
Route::get('/view_user/{id}', [UserController::class, 'viewUser']
)->name('users.view');
 
//ROTA que recebe os dados do user
Route::put('/update-user', [UserController::class, 'updateUser'])->name('users.update');

//Rota para Dashboard
Route::get('/backoffice', [DashboardController::class, 'index']
)->middleware('auth')->name('backoffice.index'); // middleware bloqueia a rota aonde apenas o utilizadores com autenticacao podem aceder. é um bloqueio, e encaminha direto pro login

//usuarios
Route::get('/Usuarios', [UserController::class, 'todosUsuarios']
)->name('Todos_Usuarios'); 

//formulario de tarefas
Route::get('/novaTarefa', [TaskController::class, 'funcaoTarefa']
)->name('novaTarefa'); 


//TAREFAS
// tasks = o que aparece na url, entao carrega o task controler, funcao allTasks, 
//name; como chamarei

//TASKS 
Route::get('/tasks', [TaskController::class, 'allTasks']
)->name('Tasks.all')->middleware('auth'); // middleware protege certas rotas dependendo do login

// nova tarefa na lista
Route::post('/taskssave', [TaskController::class, 'novaTarefa']
)->name('tasks.novaTarefa');

Route::put('/update_task', [TaskController::class, 'updateTask']
)->name('tasks.update');
 

//editar as tarefas
Route::get('/tasks/{id}', [TaskController::class, 'viewTask']
)->name('tasks.show');



// *********************************** FALLBACK **********************

//rota de erro sempre no final das rotas
Route::fallback ([UtilController::class, 'fallbackFunction']);





