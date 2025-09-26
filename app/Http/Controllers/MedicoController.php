<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use Illuminate\Http\Request;

class MedicoController
{
    public function store(Request $request)
    {
			  $medico = Medico::create([
                'nome_completo' => $request->nome_completo,
                'especialidade' => $request->especialidade,
                'crm' => $request->crm,
                'data_nascimento' => $request->data_nascimento,
                'cpf' => $request->cpf,
                'email' => $request->email,
                'telefone' => $request->telefone,
                'horarios' => $request->horarios
              ]);
            }
        }
