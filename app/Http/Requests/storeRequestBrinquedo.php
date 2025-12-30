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
        'nome_bringuedo' => 'required|string|max:255',
        'quantidade' => 'nullable|integer|min:0',
        'preco' => 'required|numeric|min:0',
        'imagem' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048', // opcional, até 2MB
    ];
}

public function messages()
{
    return [
        'nome_bringuedo.required' => 'O campo Nome do Brinquedo é obrigatório.',
        'quantidade.integer' => 'A quantidade deve ser um número inteiro.',
        'preco.required' => 'O campo Preço é obrigatório.',
        'preco.numeric' => 'O preço deve ser um valor numérico.',
        'imagem.image' => 'O arquivo enviado deve ser uma imagem.',
        'imagem.mimes' => 'A imagem deve ser do tipo: jpeg, png, jpg, gif ou webp.',
        'imagem.max' => 'A imagem não pode ultrapassar 2MB.',
    ];
}

}
