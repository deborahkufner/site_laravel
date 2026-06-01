@extends('layouts.fo')
 
@section('content')
    <h5>Info / Edição do User</h5>


<form method="POST" action="{{route('users.update')}}" enctype="multipart/form-data"> <!-- vai receber ficheiors--> 
        @csrf
        @method('PUT') <!-- forma como vai par o servidor-->
        <input type="hidden" name="id" value="{{ $usersFromDb->id }}">
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Nome</label>
            <input value = "{{$usersFromDb->name}}" name ="name" required type="text" class="form-control" id="idname" aria-describedby="emailHelp">
             @error('name')
                <p>Nome inválido ou inexistente</p>
            @enderror
        </div>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Email address</label>
            <input disabled value = "{{$usersFromDb->email}}" name ="email" type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
            <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
        </div>
         <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Morada</label>
            <input value = "{{$usersFromDb->address}}" name ="address" type="text" class="form-control" id="idname" aria-describedby="emailHelp">
        </div>         
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">NIF</label>
            <input value="{{ $usersFromDb->nif }}" name="nif" type="text" class="form-control" id="idname"  aria-describedby="emailHelp">
         </div>
         <div>
            <label for="exampleInputEmail1" class="form-label">Photo</label>
            <input type="file" name = "photo" accept="image/*">
            @error('photo')
                <p>ficheiro inválido</p>
            @enderror
 
        </div>


        <button type="submit" class="btn btn-primary">Atualizar</button>
    </form>



@endsection
 
