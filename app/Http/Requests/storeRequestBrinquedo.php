<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class storeRequestBrinquedo extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function rules()
    {
        return [
            'nome_bringuedo'=>'required',
            'quantidade'=>'required'
            
        ];
    }
    public function messages(){
        return [
            'required'=>'O campo :attribute é obrigatorio',  
            
        ];
    }
}
