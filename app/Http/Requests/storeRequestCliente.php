<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class storeRequestCliente extends FormRequest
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
            'name'=>'required',
            'email'=>'',
            'Telefone'=>'',
            'bi'=>'',
            'Casa'=>'',
            'Bairro'=>'',
            'rua'=>'',
            'provincia_id'=>'required',
            'nacionalidade'=>'',
            'estado_civil'=>'',
            'profissao'=>'',

            
        ];
    }
    public function messages(){
        return [
            'required'=>'O campo :attribute é obrigatorio', 
            'max'=>'Campo :attribute deve ter no minimo :max Caracter',  
            
        ];
    }
}
