<?php

use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;

uses(DatabaseTransactions::class);

test('o PostgreSQL rejeita lançamentos inválidos gravados diretamente', function (array $changes, string $constraint) {
    $user = User::factory()->create();
    $data = array_replace([
        'user_id' => $user->id,
        'description' => 'Internet',
        'type' => 'expense',
        'expected_amount' => '100.00',
        'expected_on' => '2026-12-10',
    ], $changes);

    // A transação interna cria um savepoint para recuperar a conexão após o erro.
    $insert = fn () => DB::table('transactions')->insert($data);

    expect(fn () => DB::transaction($insert))
        ->toThrow(function (QueryException $exception) use ($constraint) {
            expect($exception->getCode())->toBe('23514')
                ->and($exception->getMessage())->toContain($constraint);
        });

    $this->assertDatabaseMissing('transactions', ['user_id' => $user->id]);
})->with([
    'valor previsto zero' => [
        ['expected_amount' => '0.00'],
        'transactions_expected_amount_positive',
    ],
    'valor previsto negativo' => [
        ['expected_amount' => '-0.01'],
        'transactions_expected_amount_positive',
    ],
    'valor previsto NaN' => [
        ['expected_amount' => 'NaN'],
        'transactions_expected_amount_positive',
    ],
    'valor quitado zero' => [
        ['settled_amount' => '0.00', 'settled_on' => '2026-12-08'],
        'transactions_settled_amount_positive',
    ],
    'valor quitado negativo' => [
        ['settled_amount' => '-0.01', 'settled_on' => '2026-12-08'],
        'transactions_settled_amount_positive',
    ],
    'valor quitado NaN' => [
        ['settled_amount' => 'NaN', 'settled_on' => '2026-12-08'],
        'transactions_settled_amount_positive',
    ],
    'quitação sem data' => [
        ['settled_amount' => '100.00'],
        'transactions_settlement_complete',
    ],
    'quitação sem valor' => [
        ['settled_on' => '2026-12-08'],
        'transactions_settlement_complete',
    ],
]);
