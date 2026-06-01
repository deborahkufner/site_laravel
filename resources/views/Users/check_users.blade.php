t  @extends('layouts.fo')  <!-- Este arquivo não é uma página completa -->


    @section('content')
     @if(session('message'))
    <div class="alert alert-success">
        {{session('message')}}
     </div>

   
      @endif
      <h5>A pesssoa de contacto é a {{$contactInfo['name']}} e o e-mail é: {{$contactInfo['email']}}</h5>
       
      
      <h3> Aqui estão todos os usuários (Simulação da BD)</h3>
      <br>
      <ul>
        @foreach ($contacts as $user)
        <li>{{$user['id']}}: {{$user['name']}}-- {{$user['email']}}</li>
            
        @endforeach
      </ul>

      <h3>Aqui você tem todos os usuários (dados reais)</h3>

      <form action="">
         <input type="text" name = "search">
        <button type = 'submit'> Procurar</button>
        <br>
      </form>

      <table class="table">
          <thead>
            <tr>
              <th scope="col">#</th>
              <th scope="col">Nome</th>
              <th scope="col">Email</th>
              <th scope="col">Nif</th>
              <th></th>
              <th></th>
              
            </tr>
          </thead>
          <tbody>
            
          @foreach ($usersFromDb as $user)
            <tr>
              <th scope="row">{{$user->id}}</th>
              <td><img 
                class="img-thumbnail" style="max-width: 100px; max-height: 100px;"
                src="{{$user->photo? asset('storage/'.$user->photo): asset('images/noimg.avif')}}"</td> 
              <td>{{$user->name}}</td>
              <td>{{$user->email}}</td>
              <td>{{$user->nif}}</td>
              @auth
                  <td><a href="{{route('users.view',$user->id )}}" class="btn btn-info">Ver</a></td>

                @if (Auth::user()->email == 'admin@gmail.com')
                  <td><a href="{{route('users.delete',$user->id )}}" class="btn btn-danger">Deletar</a></td>
                @endif
              @endauth
                        

            </tr>
            @endforeach
          </tbody>
        </table>
      @endsection

