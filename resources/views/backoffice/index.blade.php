@extends('layouts.fo')

@section('content')

<div class="container mt-4">
    <h1>Dashboard</h1>
    <p>Olá, {{ Auth::user()->name }}!</p>
    

    @if(Auth::user()->user_type == \App\Models\User::TYPE_ADMIN) <!--melhor usar assim, o caminhp, do que 1 -->
        <div class="alert alert-danger" role="alert">
            Conta de Administrador
        </div>
    @endif
</div>

@endsection

