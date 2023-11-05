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
            'email'=>'required',
            'Telefone'=>'required',
            'bi'=>'required|max:14',
            'Casa'=>'required',
            'Bairro'=>'required',
            'rua'=>'required',
            'provincia_id'=>'required',

            'nacionalidade'=>'required',
            'estado_civil'=>'required',
            'profissao'=>'required',

            
        ];
    }
    public function messages(){
        return [
            'required'=>'O campo :attribute é obrigatorio', 
            'max'=>'Campo :attribute deve ter no minimo :max Caracter',  
            
        ];
    }
}
