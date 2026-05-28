<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UtilController extends Controller
{
    
    public function welcomeFunction () {
        return view('welcome');
}
    public function helloWorld() {
    return "<h1>Hello, world!</h1>" ;

}
    public function variavel () {   // ir a base de dados buscar o login com select * from users where name='Deborah'    
    $name = 'Deborah' ;
    $name = 'Rodolfo' ;       // reatribuiu valores à variavel name 
    return "<h5>Variáveis $name </h5>" ;

}
    public function homePage() { 
        
        $class = 'Software Developer';// uma funcao que vai apontar pro ficheiro da minha homepage.
        $students = ['Pedro', 'Deborah', 'João', 'Paula']; //Consulta à base de dados select * from students
        $cesaeInfo = [
        'name' => 'CESAE DIGITAL',
        'address' => 'Rua Ciríaco Cardoso, 186, 4150-212 Porto',
        'email'=> 'cesae@cesae.pt'
        ];

    return view ('utils.homepage', compact('class', 'students', 'cesaeInfo'));

}
      
    public function fallbackFunction () {
    return view ('utils.fallback');
}
}