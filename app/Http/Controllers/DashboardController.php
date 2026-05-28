<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
   public function index()
    {
        // Retorna a view que criaremos dentro de resources/views/backoffice/index.blade.php
        return view('backoffice.index');
    }
}
