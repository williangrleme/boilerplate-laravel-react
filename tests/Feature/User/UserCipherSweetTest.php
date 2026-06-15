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
