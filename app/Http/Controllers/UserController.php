<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
   
    public function usuarios () {
    return view ('users.add_users');
    
    //  view()função que carrega um ficheiro Blade.
}public function todosUsuarios (){
     //ir à base de dados buscar o responsável pela gestão
        $contactInfo = [
            'name' => 'Márcia',
            'email' => 'marcia@gmail.com'
        ];

       $contacts = [
            ['id'=>1, 'name'=>'Sara', 'email'=>'sara@gmail.com'],
            ['id'=>2, 'name'=>'Bruno', 'email'=>'bruno@gmail.com'],
            ['id'=>3, 'name'=>'Márcia', 'email'=>'marcia@gmail.com'],
 
        ];

        // // oficialmente dados da BD, yay. agora vamos importar dados da BD. Clicamos em DB e importamos a classe.
        // $usersFromDb =  DB::table('users')
        // ->whereNull('address')
        // ->get();    
        // //dd($usersFromDb);

        //query usando o model
        $search =  request()->query('search')? request()->query('search'): null;
        $usersFromDb = Db::table('users'); 
        if($search) {
            $usersFromDb->where('name',  'LIKE', "%{$search}%" ); // a pesquisa do user pode ser tbm pelo conteudo do email
            $usersFromDb->orwhere('email','LIKE', "%{$search}%" );
        }

        $usersFromDb = $usersFromDb->get();
        
           return view('users.check_users', compact ('contactInfo', 'contacts', 'usersFromDb'));  //chamo aqui
    }

        public function viewUser($id){
 
            $usersFromDb  = DB::table('users')->where('id', $id)->first();
            return view('users.view', compact('usersFromDb'));
 
    }

        public function deleteUser($id){
 
            DB::table('tasks')->where('user_id', $id)->delete();
             DB::table('users')->where('id', $id)->delete();
             return back();
 
    }
        public function storeUser(Request $request){
            //dd($request->all());
        $request->validate ([
            'name' => 'required|string|max:50',
            'email' => 'required|email|unique:users',
            'password' => 'min:8|required'
        ]);

        User::insert([
            'name' => $request->name,
            'email' => $request->email,
            'password'=> Hash::make($request->password) //encripta a palavra passe
        ]);

            return redirect()->route('Todos_Usuarios')->with('message', 'user adicionado com sucesso!'); //essa msg vai aparecer pro utilizador
       
        }
        public function updateUser(Request $request) {
                $request->validate([
            'name'=>'required|string|max:50',
            ]);

           $imagePath = null;
 
        if($request->hasFile('photo')){
             $imagePath = Storage::putFile('profilePics', $request->photo);
        }

         db::table('users')
        ->where('id',$request->id)
        ->update([
            'name' =>$request->name,
             'address' =>$request->address,
             'nif' =>$request->nif,
             'photo' =>$imagePath
        ]);
 
        return redirect()->route('Todos_Usuarios')->with('message', 'User atualizado com sucesso!'); //essa msg vai aparecer pro utilizador
       
       }
           
    }








//dd($contactInfo['name']); //dump and die, serve pra fazer debbug
// var_dump($contactInfo); // outra forma de debugar