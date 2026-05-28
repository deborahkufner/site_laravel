<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class bookController extends Controller
{
    // Listar os livros (Tabela Principal)
    public function bookOffer()
    {
        $booksFromDb = DB::table('books')
            ->join('users', 'books.user_id', '=', 'users.id')
            ->select('books.*', 'users.name as user_name')
            ->get();

        return view('books.book', compact('booksFromDb'));
    }

    // Mostrar o formulário de cadastro de um novo livro
    public function create()
    {
        // Precisamos listar todos os utilizadores para o <select> do formulário
        $usersFromDb = DB::table('users')->get();
        return view('books.create', compact('usersFromDb'));
    }

    // Salvar o novo livro na Base de Dados
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'estimated_price' => 'required|numeric',
            'paid_price' => 'required|numeric', // CORRIGIDO: Mudado para required
            'user_id' => 'required',
        ]);

        DB::table('books')->insert([
            'name' => $request->name,
            'estimated_price' => $request->estimated_price,
            'paid_price' => $request->paid_price,
            'user_id' => $request->user_id,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->route('books.book')->with('success', 'Livro adicionado com sucesso!');
    }

    // MOSTRAR O FORMULÁRIO DE EDIÇÃO
    public function edit($id)
    {
        // Procura o livro específico pelo ID
        $book = DB::table('books')->where('id', $id)->first();
        
        // Se o livro não existir, volta para a lista
        if (!$book) {
            return redirect()->route('books.book')->with('error', 'Livro não encontrado.');
        }

        // Pega todos os utilizadores para o <select>
        $usersFromDb = DB::table('users')->get();

        return view('books.edit', compact('book', 'usersFromDb'));
    }

    // PROCESSAR A ATUALIZAÇÃO DOS DADOS
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'estimated_price' => 'required|numeric',
            'paid_price' => 'required|numeric', // CORRIGIDO: Mudado para required
            'user_id' => 'required',
        ]);

        DB::table('books')
            ->where('id', $id)
            ->update([
                'name' => $request->name,
                'estimated_price' => $request->estimated_price,
                'paid_price' => $request->paid_price,
                'user_id' => $request->user_id,
                'updated_at' => now()
            ]);

        return redirect()->route('books.book')->with('success', 'Livro atualizado com sucesso!');
    }

    // ELIMINAR O LIVRO
    public function destroy($id)
    {
        DB::table('books')->where('id', $id)->delete();

        return redirect()->route('books.book')->with('success', 'Livro removido com sucesso!');
    }
}