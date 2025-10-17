<?php

test('Verificar se a Welcome Page está disponível', function () {

    $response = $this->get('/');
    // $response->assertStatus(200);
    expect($response->status())->toBe(200);
});
