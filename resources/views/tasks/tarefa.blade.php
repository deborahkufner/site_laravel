 @extends('layouts.fo')  <!-- Este arquivo não é uma página completa -->


@section('content')

<h1>Criar nova tarefa</h1>

        <br>
       <form method="POST" action = "{{ route('tasks.update') }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Nome da Tarefa</label>
            <input value = {{$task->name}} name ="name" required type="text" class="form-control" id="idname" aria-describedby="emailHelp">
            @error('name')
            <p>Nome inválido</p>
            @enderror
        </div>

        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Descrição da Tarefa</label>
            <input value = {{$task->description}} name ="description"  type="text" class="form-control" id="idname" aria-describedby="emailHelp"></input> 
            {{-- textarea serve pra aumentar o campo pro utilizador escrever muito --}}
        </div> 

         <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Due date</label>
            <input value = {{$task->due_at}} name ="due_at" required type="date" class="form-control" id="idname" aria-describedby="emailHelp">
        </div> 

       <div class="mb-3">
             <label for="idName" class="form-label">Status</label>
              <select name="status" id="idStatus" class="form-select" required>
             <option value="0">Escolha um status</option>
              <option value="0" {{ $task->status == 0 ? 'selected' : '' }}>Pendente
              </option>
              <option value="1" {{ $task->status == 1 ? 'selected' : '' }}>Concluída
                 </option>
             </select>
        </div>   {{-- o meu value serve pra auto preencher o campo da tarefa --}}

        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">User ID: </label>
            <select required name="user_id" id="pet-select">
             <option value="">--Please choose an option--</option>
                @foreach ($users as $user)
                   <option {{$user->id == $task->user_id? 'selected': ''}}   value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
  
            </select>
        </div>
 
        <button type="submit" class="btn btn-primary">Acrescentar</button>
    </form>

    @endsection
