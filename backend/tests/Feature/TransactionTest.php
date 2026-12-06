<?php

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;

uses(DatabaseTransactions::class);

test('cria um lançamento pendente vinculado ao usuário', function () {
    $user = User::factory()->create();

    $transaction = $user->transactions()->create([
        'description' => 'Internet',
        'type' => 'expense',
        'expected_amount' => '100.00',
        'expected_on' => '2026-12-10',
    ]);

    $savedTransaction = Transaction::query()
        ->findOrFail($transaction->id);

    expect($savedTransaction->user_id)->toBe($user->id)
        ->and($savedTransaction->description)->toBe('Internet')
        ->and($savedTransaction->type)->toBe('expense')
        ->and($savedTransaction->expected_amount)->toBe('100.00')
        ->and($savedTransaction->expected_on->toDateString())
        ->toBe('2026-12-10')
        ->and($savedTransaction->settled_amount)->toBeNull()
        ->and($savedTransaction->settled_on)->toBeNull()
        ->and($savedTransaction->user->id)->toBe($user->id);
});
