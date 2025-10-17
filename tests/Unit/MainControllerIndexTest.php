<?php

// indicar que queremos usar uma instância do MainController
use App\Http\Controllers\MainController;

// indicar que queremos efeturar um teste ao método index

test('Estou a testar o MainController|index', function () {

    // criar uma instância do MainController
    $mainController = new MainController();

    // chamar o método index
    $result = $mainController->index();

    // verificar se o resultado é uma string
    expect($result)->toBeString();

    // verificar se o resultado é igual a 'Hello, World!'
    expect($result)->toEqual('Hello, World!');
});
