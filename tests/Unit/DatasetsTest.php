<?php

describe('Testes com Datasets', function () {

    // coleção de dados 
    $clients = [
        ['Joao', 18],
        ['Carlos', 22],
        ['Ana', 35],
    ];

    // executa o teste para cada dado da coleção
    it('verifires if all clients have name', function ($name, $age) {
        expect($name)->toBeString();
    })->with($clients);

    it('verifires if all clients are adults', function ($name, $age) {
        expect($age)->toBeGreaterThanOrEqual(18)->toBeInt();
    })->with($clients);
});
