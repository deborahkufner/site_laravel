 
 @extends('layouts.fo')  <!-- Este arquivo não é uma página completa -->


@section('content')

   @if(session('message'))
    <div class="alert alert-success">
        {{session('message')}}
     </div>
     @endif
<h1>Lista de Tarefas</h1>
<p>Aqui vão aparecer todas as tasks.</p>

 <table class="table">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Nome</th>
              <th scope="col">Descriçao</th>
              <th scope="col">ID</th>
              <th scope="col">Data de conclusao</th>
              <th scope="col">Status</th>
              <th scope="col">Responsável</th>
               <th></th>
            </tr>
          </thead>
          <tbody>
            
          @foreach ($tasksFromDb as $tasks)
            <tr>
              <th scope="row">1</th>
              <td>{{$tasks->name}}</td>
              <td>{{$tasks->description}}</td>
              <td>{{$tasks->user_id}}</td>
              <td>{{$tasks->due_at}}</td>
              <td>{{$tasks->status ? 'Completed' : 'Pending'}}</td>
              <td>{{$tasks->responsavel}}</td>
              <td><a href="{{route('tasks.show', $tasks->id )}}" class="btn btn-info">Ver</a></td>
            </tr>

          @endforeach
          </tbody>
        </table>

     
        


@endsection