<?php

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Laravel\Sanctum\Sanctum;

uses(DatabaseTransactions::class);

test('exige autenticação para cadastrar um lançamento', function () {
    $this->postJson('/api/transactions', [
        'description' => 'Conta de energia',
        'type' => 'expense',
        'expected_amount' => '150.00',
        'expected_on' => '2026-12-10',
    ])->assertUnauthorized();
});

test('cadastra um lançamento pendente para o usuário autenticado', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/transactions', [
        'description' => 'Conta de energia',
        'type' => 'expense',
        'expected_amount' => '150.00',
        'expected_on' => '2026-12-10',
    ]);

    $response
        ->assertCreated()
        ->assertJsonStructure(['data' => ['settled_amount', 'settled_on']])
        ->assertJsonPath('data.user_id', $user->id)
        ->assertJsonPath('data.description', 'Conta de energia')
        ->assertJsonPath('data.type', 'expense')
        ->assertJsonPath('data.expected_amount', '150.00')
        ->assertJsonPath('data.expected_on', '2026-12-10')
        ->assertJsonPath('data.settled_amount', null)
        ->assertJsonPath('data.settled_on', null);

    $this->assertDatabaseHas('transactions', [
        'id' => $response->json('data.id'),
        'user_id' => $user->id,
        'description' => 'Conta de energia',
        'type' => 'expense',
        'expected_amount' => '150.00',
        'expected_on' => '2026-12-10',
        'settled_amount' => null,
        'settled_on' => null,
    ]);
});

test('cadastra uma receita quitada com valor e data diferentes da previsão', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/transactions', [
        'description' => 'Rendimento',
        'type' => 'income',
        'expected_amount' => '0.01',
        'expected_on' => '2026-12-10',
        'settled_amount' => '0.02',
        'settled_on' => '2026-12-08',
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.expected_amount', '0.01')
        ->assertJsonPath('data.expected_on', '2026-12-10')
        ->assertJsonPath('data.settled_amount', '0.02')
        ->assertJsonPath('data.settled_on', '2026-12-08');

    $this->assertDatabaseHas('transactions', [
        'id' => $response->json('data.id'),
        'user_id' => $user->id,
        'type' => 'income',
        'expected_amount' => '0.01',
        'expected_on' => '2026-12-10',
        'settled_amount' => '0.02',
        'settled_on' => '2026-12-08',
    ]);
});

test('rejeita valor previsto inválido sem criar um lançamento', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $this->postJson('/api/transactions', [
        'description' => 'Conta de energia',
        'type' => 'expense',
        'expected_amount' => '0.00',
        'expected_on' => '2026-12-10',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['expected_amount']);

    $this->assertDatabaseMissing('transactions', [
        'user_id' => $user->id,
    ]);
});

test('retorna 422 e não grava o lançamento quando a quitação está incompleta', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $this->postJson('/api/transactions', [
        'description' => 'Conta de energia',
        'type' => 'expense',
        'expected_amount' => '150.00',
        'expected_on' => '2026-12-10',
        'settled_amount' => '137.00',
        'settled_on' => null,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['settled_on']);

    $this->assertDatabaseMissing('transactions', ['user_id' => $user->id]);
});

test('rejeita tentativa de informar outro proprietário', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();

    Sanctum::actingAs($user);

    $this->postJson('/api/transactions', [
        'description' => 'Conta de energia',
        'type' => 'expense',
        'expected_amount' => '150.00',
        'expected_on' => '2026-12-10',
        'user_id' => $otherUser->id,
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['user_id']);

    $this->assertDatabaseMissing('transactions', [
        'user_id' => $user->id,
    ]);

    $this->assertDatabaseMissing('transactions', [
        'user_id' => $otherUser->id,
    ]);
});
