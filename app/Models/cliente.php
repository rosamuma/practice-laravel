<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cliente extends Model
{
    public function index()
        {
            $clientes = Cliente::all();
            return view('clientes.index', compact('clientes'));
        }
}
