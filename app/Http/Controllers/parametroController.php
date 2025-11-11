<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class parametroController extends Controller
{
    // Para configurar valores como frete
public function show() { return parametro::first(); }

public function update(parametroRequest $request) { /* atualizar frete */ }

}
