<?php

return [
    'required' => 'O campo :attribute é obrigatório.',
    'email' => 'O campo :attribute deve ser um e-mail válido.',
    'unique' => 'O :attribute já está em uso.',
    'confirmed' => 'A confirmação do campo :attribute não corresponde.',
    'string' => 'O campo :attribute deve ser um texto.',
    'min' => ['string' => 'O campo :attribute deve ter pelo menos :min caracteres.'],
    'max' => ['string' => 'O campo :attribute não pode ter mais de :max caracteres.'],
    'password' => [
        'min' => 'O campo :attribute deve ter pelo menos :min caracteres.',
        'mixed' => 'O campo :attribute deve ter letras maiúsculas e minúsculas.',
        'letters' => 'O campo :attribute deve ter pelo menos uma letra.',
        'numbers' => 'O campo :attribute deve ter pelo menos um número.',
        'symbols' => 'O campo :attribute deve ter pelo menos um símbolo.',
        'uncompromised' => 'Essa senha apareceu em vazamentos de dados. Escolha outra.',
    ],
    // nomes dos campos como aparecem nas mensagens
    'attributes' => [
        'name' => 'nome',
        'email' => 'e-mail',
        'password' => 'senha',
        'password_confirmation' => 'confirmação da senha',
    ],
];