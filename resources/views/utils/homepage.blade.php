
    @extends('layouts.fo')  <!-- Este arquivo não é uma página completa -->

    @section('content')

   
    <h4>Bem vinda à aplicação de servidor</h4>
   
       @auth
        <h5>Olá {{Auth::user()->name}}</h5>
       @endauth
 
 
 
        @if ($class) 
    <h3>Olá, turma {{$class}}</h3>

    <ul>
        @foreach ($students as $item )
            <li>{{$item}}</li>
        @endforeach
    </ul>   
        
        @endif

     <img src="{{asset('images/snoppy.jpg')}}" alt="">
    <ul>
        <li><a href="{{ route ('welcome') }}">Welcome</a></li>
        <li><a href="{{ route ('Variaveis') }}">Variáveis</a></li>
        <li><a href="{{ route ('Adicionar_Utilizador') }}">Utilizador novo</a></li>
        <li><a href="{{ route ('Todos_Usuarios') }}">Todos Utilizadores</a></li>
        <li><a href="{{ route ('Tasks.all') }}">Lista de tarefas</a></li>
        <li><a href="{{ route ('novaTarefa') }}">Nova tarefa</a></li>
        <li><a href="{{ route('books.book') }}">Livros para o Verão</a></li>
    </ul>

        <h3>CESAE</h3>
        <h5> {{$cesaeInfo ['name']}}, {{$cesaeInfo ['address']}}, {{$cesaeInfo ['email']}}</h5>
        
      
        @endsection

  
<!-- http://127.0.0.1:8000/home    para acessar a pagina desse conteudo-->