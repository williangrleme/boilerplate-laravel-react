<?php

declare(strict_types=1);

use App\Models\User;
use Illuminate\Support\Facades\DB;

it('encripta o cpf no banco e devolve em claro pelo model', function (): void {
    $user = User::factory()->create(['cpf' => '12345678901']);

    $raw = DB::table('users')->where('id', $user->id)->value('cpf');

    $this->assertNotSame('12345678901', $raw);
    $this->assertNotNull($raw);
    $this->assertSame('12345678901', $user->fresh()->cpf);
});

it('encontra o usuario por cpf via blind index', function (): void {
    $user = User::factory()->create(['cpf' => '98765432100']);

    $found = User::whereBlind('cpf', 'cpf_index', '98765432100')->first();

    $this->assertNotNull($found);
    $this->assertTrue($found->is($user));
});

it('deixa o cpf nulo sem encriptar', function (): void {
    $user = User::factory()->create(['cpf' => null]);

    $this->assertNull(DB::table('users')->where('id', $user->id)->value('cpf'));
});

it('encripta o email no banco e devolve em claro pelo model', function (): void {
    $user = User::factory()->create(['email' => 'pessoa@example.test']);

    $raw = DB::table('users')->where('id', $user->id)->value('email');

    $this->assertNotSame('pessoa@example.test', $raw);
    $this->assertSame('pessoa@example.test', $user->fresh()->email);
});

it('faz login por blind index ignorando a caixa do email', function (): void {
    User::factory()->create([
        'email' => 'Pessoa@Example.test',
        'password' => 'secret123',
    ]);

    $token = auth('api')->attempt([
        'email' => 'pessoa@example.test',
        'password' => 'secret123',
    ]);

    $this->assertIsString($token);
});
