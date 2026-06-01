@extends('layouts.fo')

@section('content')

 <h4>Aqui podes adicionar utilizadores!</h4>
    <form method="POST" action="{{route('login')}}">
        @csrf
       
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Email address</label>
            <input name ="email" required type="email" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
            @error('email')
                <p>Email inválido ou inexistente</p>
            @enderror

            <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input name ="password" required type="password" class="form-control" id="exampleInputPassword1">
            @error('password')
                <p>Palavra-passe inválida ou inexistente</p>
            @enderror
        </div>
        <p>Esqueceu-se da palavra-passe? Clique <a href="{{ route('password.request') }}">aqui</a></p>
        <button type="submit" class="btn btn-primary">Login</button>
        
    </form>

@endsection