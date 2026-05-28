<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;

class TaskController extends Controller
{
        public function allTasks()
         {
          // query que busco da BD do workbench 
        $tasksFromDb =  DB::table('tasks')    //dd($usersFromDb);
        ->join("users", "tasks.user_id", "=", "users.id")
        ->select("tasks.*", "users.name as responsavel")
        ->get(); // aparece toda tabela
        //->first(); // aparece so a primeira pessoa
           //dd($tasksFromDb);
        return view('tasks.all_tasks', compact ('tasksFromDb'));
        }

        public function funcaoTarefa() {
         $users = db::table('users')
        ->select('users.name', 'users.id')
        ->get();

          return view("tasks.tarefa", compact('users'));
    }

        public function novaTarefa (Request $request) {

        $request->validate([
                'name' => 'required|string|max:50',
                'user_id' => 'required|exists:users,id'
                ]);
        
        DB::table('tasks')->insert([ //aqui serao inseridos os dados recebidos acima na tabela
                'name' => $request->name, // esses dois nomes sao minhas tabelas que estao na BD
                'user_id' => $request->user_id// na BD que vou guardar tudo isso
        ]);
        
        return redirect()->route('Tasks.all')->with('message', 'Tarefa atualizada com sucesso!');
}

        public function viewTask($id){
 
        $users = DB::table('users')->select('users.name', 'users.id')->get();
        $task = DB::table('tasks')
        ->where('tasks.id', $id)
        ->join('users', 'tasks.user_id', 'users.id')
        ->select('tasks.name', 'tasks.description', 'tasks.due_at', 'tasks.status', 'tasks.id', 'users.name as username', 'tasks.user_id')
        ->first();
 
        return view('tasks.tarefa', compact('task', 'users'));


 
    }public function updateTask(Request $request){
 
 
    $request->validate([
        'name' => 'String|required|max:50',
        'user_id' => 'required|exists:users,id'
    ]);

    // vamos enviar a atualizaçao das novas tarefas para a base de daodsn
 
    db::table('tasks')
    ->where('id', $request->id) // aqui estamos a dizer que queremos atualizar a task com o id que é igual ao id que recebemos por parametro, e o where é para dizer que queremos ir buscar a task com o id que é igual ao id que recebemos por parametro
    ->update([
        'name' => $request->name,
        'user_id' => $request->user_id ,
        'description' => $request->description,
        'due_at' => $request->due_at,
        'status' => $request->status,
    ]);
 
    return redirect()->route('Tasks.all')->with('message', 'Task atualizada com sucesso!');     // aqui estamos a dizer que queremos carregar a view tasks.view, e o compact é para dizer que queremos passar a variável task para a view, ou seja, queremos passar os dados da task que obtivemos da base de dados para a view
    }
 
}

