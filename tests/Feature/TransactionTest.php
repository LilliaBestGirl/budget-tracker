<?php

use App\Models\Transaction;
use App\Models\User;
use App\Services\TransactionService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('Tests getHistory method to return correct data structure for the graph', function () {
    $user = User::factory()->create();

    Transaction::factory()->create([
        'user_id' => $user->id,
        'name' => 'Test Transaction 1',
        'amount' => 100,
        'category' => 'Groceries',
        'transaction_type' => 'Expense',
        'note' => 'Test note 1',
    ]);

    Transaction::factory()->create([
        'user_id' => $user->id,
        'name' => 'Test Transaction 2',
        'amount' => 50,
        'category' => 'Transportation',
        'transaction_type' => 'Expense',
        'note' => 'Test note 2',
    ]);

    Transaction::factory()->create([
        'user_id' => $user->id,
        'name' => 'Test Transaction 3',
        'amount' => 200,
        'category' => null,
        'transaction_type' => 'Income',
        'note' => 'Test note 3',
    ]);

    $service = new TransactionService();
    $response = $service->getHistory(2025, 11, $user->id);
    $data = $response->getData(true);

    // ['series'][0] is income, ['series'][1] is expense
    expect($data['series'][0]['name'])->toBe('Income');
    expect($data['series'][1]['name'])->toBe('Expense');
});

test('Tests getHistory method to ensure correct grouping of transactions by their transaction type, and the correct sum for each day', function () {
    $user = User::factory()->create();

    Transaction::factory()->create([
        'user_id' => $user->id,
        'name' => 'Test Transaction 1',
        'amount' => 100,
        'category' => 'Groceries',
        'transaction_type' => 'Expense',
        'note' => 'Test note 1',
        'created_at' => '2025-12-01',
    ]);

    Transaction::factory()->create([
        'user_id' => $user->id,
        'name' => 'Test Transaction 2',
        'amount' => 50,
        'category' => null,
        'transaction_type' => 'Income',
        'note' => 'Test note 2',
        'created_at' => '2025-12-01',
    ]);

    Transaction::factory()->create([
        'user_id' => $user->id,
        'name' => 'Test Transaction 3',
        'amount' => 75,
        'category' => 'Transportation',
        'transaction_type' => 'Expense',
        'note' => 'Test note 3',
        'created_at' => '2025-12-01',
    ]);

    Transaction::factory()->create([
        'user_id' => $user->id,
        'name' => 'Test Transaction 4',
        'amount' => 25,
        'category' => 'Transportation',
        'transaction_type' => 'Expense',
        'note' => 'Test note 4',
        'created_at' => '2025-12-02',
    ]);

    $service = new TransactionService();
    $response = $service->getHistory(2025, 12, $user->id);
    $data = $response->getData(true);

    // ['series'][0] is income, ['series'][1] is expense

    expect($data['series'][0]['data'][0][0])->toBe('2025-12-01');
    expect($data['series'][0]['data'][0][1])->toEqual(50);

    expect($data['series'][1]['data'][0][0])->toBe('2025-12-01');
    expect($data['series'][1]['data'][0][1])->toEqual(175);

    expect($data['series'][1]['data'][1][0])->toBe('2025-12-02');
    expect($data['series'][1]['data'][1][1])->toEqual(25);
});

test('Tests getExpenseTotals method to return the correct totals for each category for the specified month and year', function () {
    $user = User::factory()->create();

    Transaction::factory()->create([
        'user_id' => $user->id,
        'name' => 'Test Transaction 1',
        'amount' => 100,
        'category' => 'Groceries',
        'transaction_type' => 'Expense',
        'note' => 'Test note 1',
        'created_at' => '2025-12-01',
    ]);

    Transaction::factory()->create([
        'user_id' => $user->id,
        'name' => 'Test Transaction 2',
        'amount' => 50,
        'category' => 'Transportation',
        'transaction_type' => 'Expense',
        'note' => 'Test note 2',
        'created_at' => '2025-12-03',
    ]); 

    Transaction::factory()->create([
        'user_id' => $user->id,
        'name' => 'Test Transaction 3',
        'amount' => 75,
        'category' => 'Transportation',
        'transaction_type' => 'Expense',
        'note' => 'Test note 3',
        'created_at' => '2025-12-06',
    ]);

    Transaction::factory()->create([
        'user_id' => $user->id,
        'name' => 'Test Transaction 4',
        'amount' => 25,
        'category' => 'Transportation',
        'transaction_type' => 'Expense',
        'note' => 'Test note 4',
        'created_at' => '2025-12-09',
    ]);

    // should not be included
    Transaction::factory()->create([
        'user_id' => $user->id,
        'name' => 'Test Transaction 5',
        'amount' => 25,
        'category' => 'Transportation',
        'transaction_type' => 'Expense',
        'note' => 'Test note 5',
        'created_at' => '2025-11-12',
    ]);

    $service = new TransactionService();
    $data = $service->getExpenseTotals(2025, 12, $user->id);

    expect($data[0]['category'])->toBe('Groceries');
    expect($data[0]['total_amount'])->toEqual(100); 

    expect($data[1]['category'])->toBe('Transportation');
    expect($data[1]['total_amount'])->toEqual(150);
});

test('Test for entering a new transaction for a user', function () {
    $user = User::factory()->create();

    $entry = [
        'name' => 'Test Transaction 1',
        'amount' => 100,
        'transaction_type' => 'Expense',
        'category' => 'Groceries',
        'note' => 'Test note 1',
    ];

    $response = $this->actingAs($user)->post('/transaction', $entry);

    $response->assertSessionHasNoErrors();
    
    $this->assertDatabaseHas('transactions', [
        'name' => 'Test Transaction 1',
    ]);
});

test('Test for entering a transaction without a note', function () {
    $user = User::factory()->create();

    $entry = [
        'name' => 'Test Transaction 2',
        'amount' => 100,
        'transaction_type' => 'Expense',
        'category' => 'Groceries',
        'note' => null,
    ];

    $response = $this->actingAs($user)->post('/transaction', $entry);

    $response->assertSessionHasNoErrors(['note']);

    $this->assertDatabaseHas('transactions', [
        'name' => 'Test Transaction 2',
    ]);
});

test('Test for entering an income transaction, with the category field being allowed to be null', function () {
    $user = User::factory()->create();

    $entry = [
        'name' => 'Test Transaction 3',
        'amount' => 100,
        'transaction_type' => 'Income',
        'category' => null,
        'note' => 'Test note 1',
    ];

    $response = $this->actingAs($user)->post('/transaction', $entry);

    $response->assertSessionHasNoErrors();

    $this->assertDatabaseHas('transactions', [
        'name' => 'Test Transaction 3',
        'category' => null
    ]);
});

test('Test for entering an expense transaction without a category', function () {
    $user = User::factory()->create();

    $entryWithoutCategory = [
        'name' => 'Test Transaction 5',
        'amount' => 50,
        'transaction_type' => 'Expense',
        'category' => null,
        'note' => 'Test note 3',
    ];

    $responseWithoutCategory = $this->actingAs($user)->post('/transaction', $entryWithoutCategory); 

    $responseWithoutCategory->assertSessionHasErrors();
});