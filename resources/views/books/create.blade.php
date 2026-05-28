@extends('layouts.fo')

@section('content')


<!-- adicionar novo livro -->
<div class="container" style="padding: 20px; max-width: 600px; font-family: sans-serif;">
    <h5 style="margin-bottom: 20px; font-weight: bold;">Adicionar Livro</h5>

    <form action="{{ route('books.store') }}" method="POST" style="background-color: #fff; padding: 25px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.05); border: 1px solid #e0e0e0;">
        @csrf
        
        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; display: block; margin-bottom: 5px; color: #333;">Nome do Livro (Obrigatório):</label>
            <input type="text" name="name" required placeholder="Ex: Dom Casmurro" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; display: block; margin-bottom: 5px; color: #333;">Preço Estimado (Obrigatório):</label>
            <input type="number" step="0.01" name="estimated_price" required placeholder="0.00" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
        </div>

        <div style="margin-bottom: 15px;">
            <label style="font-weight: bold; display: block; margin-bottom: 5px; color: #333;">Preço Pago (Obrigatório):</label>
            <input type="number" step="0.01" name="paid_price" required placeholder="Digite o valor pago" style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box;">
</div>

        <div style="margin-bottom: 25px;">
            <label style="font-weight: bold; display: block; margin-bottom: 5px; color: #333;">Atribuir a Utilizador:</label>
            <select name="user_id" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; background-color: white;">
                <option value="">Selecione um utilizador da lista...</option>
                @foreach($usersFromDb as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <div style="display: flex; align-items: center;">
            <button type="submit" style="padding: 10px 20px; background-color: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: bold; font-size: 14px; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                Salvar Livro
            </button>
            
            <a href="{{ route('books.book') }}" style="margin-left: 15px; color: #6c757d; text-decoration: none; font-size: 14px; font-weight: bold;">
                Cancelar e Voltar
            </a>
        </div>
    </form>
</div>
@endsection