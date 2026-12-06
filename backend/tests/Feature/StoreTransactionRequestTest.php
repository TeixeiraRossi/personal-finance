<?php

use App\Http\Requests\StoreTransactionRequest;
use Illuminate\Support\Facades\Validator;

test('aceita um lançamento pendente válido', function () {
    $validator = Validator::make([
        'description' => 'Internet',
        'type' => 'expense',
        'expected_amount' => '100.00',
        'expected_on' => '2026-12-10',
    ], (new StoreTransactionRequest())->rules());

    expect($validator->passes())->toBeTrue();
});

test('aceita uma quitação com valor diferente do previsto', function () {
    $validator = Validator::make([
        'description' => 'Energia',
        'type' => 'expense',
        'expected_amount' => '150.00',
        'expected_on' => '2026-12-10',
        'settled_amount' => '137.00',
        'settled_on' => '2026-12-08',
    ], (new StoreTransactionRequest())->rules());

    expect($validator->passes())->toBeTrue();
});

test('rejeita campos inválidos', function (array $changes, string $field) {
    $data = array_replace([
        'description' => 'Internet',
        'type' => 'expense',
        'expected_amount' => '100.00',
        'expected_on' => '2026-12-10',
    ], $changes);

    $validator = Validator::make(
        $data,
        (new StoreTransactionRequest())->rules(),
    );

    expect($validator->fails())->toBeTrue()
        ->and($validator->errors()->has($field))->toBeTrue();
})->with([
    'descrição vazia' => [
        ['description' => ''],
        'description',
    ],
    'tipo desconhecido' => [
        ['type' => 'transfer'],
        'type',
    ],
    'valor previsto zero' => [
        ['expected_amount' => '0'],
        'expected_amount',
    ],
    'valor previsto negativo' => [
        ['expected_amount' => '-10.00'],
        'expected_amount',
    ],
    'mais de duas casas decimais' => [
        ['expected_amount' => '10.001'],
        'expected_amount',
    ],
    'valor acima da capacidade da coluna' => [
        ['expected_amount' => '1000000000000.00'],
        'expected_amount',
    ],
    'data inexistente' => [
        ['expected_on' => '2026-02-30'],
        'expected_on',
    ],
    'pagamento sem data' => [
        ['settled_amount' => '100.00'],
        'settled_on',
    ],
    'data de pagamento sem valor' => [
        ['settled_on' => '2026-12-08'],
        'settled_amount',
    ],
    'valor realizado zero' => [
        [
            'settled_amount' => '0',
            'settled_on' => '2026-12-08',
        ],
        'settled_amount',
    ],
    'proprietário informado pelo cliente' => [
        ['user_id' => 123],
        'user_id',
    ],
]);