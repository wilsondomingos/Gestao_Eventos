<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class storeRequestEvento extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }
   
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'tipo_id'=>'required',
            'data_marcacao'=>'required',
            'data_entrega'=>'required',
            'hora_marcacao'=>'required',
            'hora_entrega'=>'required',
            'primeira_parcela'=>'required',
            'Pacote'=>'required',
            'Cliente'=>'required',

            'qtdCrianca'=>'required',
            'Contemplado'=>'required',
            'tema_evento'=>'required',

            'Cidade'=>'required',
            'descricao'=>'required',
            'Bairro'=>'required',
            'Casa'=>'required',

            
        ];
    }
    public function messages(){
        return [
            'required'=>'O campo :attribute é obrigatorio', 
            'max'=>'Campo :attribute deve ter no minimo :max Caracter',  
            
        ];
    }
}
