<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class statusPedidoController extends Controller
{
    
public function index() { return statusPedido::all(); }

public function show(statusPedido $status) { return $status; }

}
