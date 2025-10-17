<?php

use App\Services\MainOperations;

test('Testar se é gerada uma hash com numero de caracteres esperados', function () {

    // "Eu estou à espera que a contagem do número de caracteres da devolução aqui desta expressão seja igual a 32"
    expect(strlen(MainOperations::generateHash()))->toBe(32);
    expect(strlen(MainOperations::generateHash(64)))->toBe(64);
    expect(strlen(MainOperations::generateHash(16)))->toBe(16);
    expect(strlen(MainOperations::generateHash(32)))->toBe(32);
});
