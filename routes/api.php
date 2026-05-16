<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/status', function () {
    return response()->json([
        'status' => 'online',
        'mensagem' => 'API de Localização de Restaurantes funcionando!',
        'versao' => '1.0.0'
    ]);
});

Route::get('/restaurantes', function () {
    return response()->json([
        [
            'id' => 1,
            'nome' => 'Sabor do Sertão',
            'categoria' => 'Nordestina',
            'localizacao' => [
                'endereco' => 'Rua das Flores, 123',
                'bairro' => 'Centro',
                'cidade' => 'São Paulo'
            ]
        ],
        [
            'id' => 2,
            'nome' => 'Sushi Zen',
            'categoria' => 'Japonesa',
            'localizacao' => [
                'endereco' => 'Av. Atlântica, 456',
                'bairro' => 'Copacabana',
                'cidade' => 'Rio de Janeiro'
            ]
        ]
    ]);
});

Route::get('/restaurantes/{id}', function ($id) {
    return response()->json([
        'id' => (int) $id,
        'nome' => 'Restaurante Exemplo',
        'descricao' => 'Um ótimo lugar para comer bem.',
        'horario_funcionamento' => '11:00 - 22:00',
        'telefone' => '(11) 99999-8888'
    ]);
});

Route::get('/restaurantes/{id}/cardapio', function ($id) {
    return response()->json([
        'restaurante_id' => (int) $id,
        'itens' => [
            ['id' => 101, 'nome' => 'Prato Feito', 'preco' => 25.50],
            ['id' => 102, 'nome' => 'Suco Natural', 'preco' => 8.00],
            ['id' => 103, 'nome' => 'Sobremesa da Casa', 'preco' => 12.00]
        ]
    ]);
});
