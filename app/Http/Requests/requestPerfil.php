<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class requestPerfil extends FormRequest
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
      
            'senhaAntiga'=>'required',
            'senhanova'=>'required|min:8',
            'confirmarSenha'=>'required|min:8',
             
        ];
    }
    public function messages(){
        return [
            'required'=>'O campo :attribute é obrigatorio',  
            'min'=>'Campo :attribute deve ter no minimo :min Caracter', 
            'regex'=>'Campo :attribute deve ter numeros e letras', 
        ];
    }
}