<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\People;

use Carbon\Carbon;

class PeopleController extends Controller
{


    public function deletePeoples($id){
        People::findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => "Removido com sucesso!"
        ]);
    }
    public function putPeoples(Request $request){
            if (!$request->id) {
                return response()->json([
                    'success' => false,
                    'message' => 'People não informado.'
                ], 400);
            }


            $people = People::findOrFail($request->id);


            $people->update([
                'nome'  => $request->nome,
                'idade' => $request->idade,
                'CPF'   => $request->CPF,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Pessoa atualizada com sucesso!',
                'data'    => $people
            ]);

    }
    public function getAllPeoples(){

        return People::select('nome', 'idade', 'CPF', 'data_criacao')->get();
    }

    public function postPeoples(Request $peoples){
        $validated = $peoples->validate([
            'nome' => 'required',
            'idade'=> 'required',
            'CPF' => 'required',
        ]);

        $people = new People();
        $people->nome = $peoples->nome;
        $people->idade = $peoples->idade;
        $people->CPF = $peoples->CPF;
        $people->data_criacao = Carbon::now();

        $people->save();

        return $this->getAllPeoples();
    }
}
