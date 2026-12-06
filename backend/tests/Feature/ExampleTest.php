<?php

test('a aplicação responde com sucesso', function () {
    $response = $this->get('/');

    $response->assertOk();
});
