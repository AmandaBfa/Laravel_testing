<?php

// definir um valor antes de cada teste
beforeEach(function () {
    $this->number1 = 10;
    $this->number2 = 20;
});

// os testes serem executados
describe('Testes com hooks', function () {
    it('test 1', function () {
        // echo "Teste 1" . PHP_EOL;
        // echo "number1" . $this->number1 . PHP_EOL;
        // echo "number2" . $this->number2 . PHP_EOL;
        expect($this->number1)->toBe(10);
    });

    it('test 2', function () {
        expect($this->number2)->toBe(20);
    });
});

// Limpeza após cada teste
afterEach(function () {
    unset($this->number1);
    unset($this->number2);
});
