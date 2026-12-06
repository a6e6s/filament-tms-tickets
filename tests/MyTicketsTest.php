<?php

use Illuminate\Auth\GenericUser;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tms\FilamentTickets\Livewire\MyTickets;
use Tms\FilamentTickets\Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->actingAs(new GenericUser(['id' => 42]));
});

it('lists the signed-in user tickets', function () {
    Http::fake(['tms.test/api/v1/source/tickets*' => Http::response([
        'data' => [['ticket_number' => 'TKT-1', 'title' => 'Broken button', 'status' => 'closed']],
        'current_page' => 1,
        'last_page' => 1,
        'total' => 1,
    ], 200)]);

    Livewire::test(MyTickets::class)
        ->assertSet('tickets.0.ticket_number', 'TKT-1')
        ->assertSet('error', null);

    Http::assertSent(fn ($request) => $request['user_id'] === '42');
});

it('does not send an empty reply to the TMS', function () {
    Http::fake();

    Livewire::test(MyTickets::class)
        ->set('ticket', ['ticket_number' => 'TKT-1', 'title' => 'Broken button', 'status' => 'open', 'comments' => []])
        ->set('reply', '   ')
        ->call('sendReply')
        ->assertHasErrors(['reply']);

    Http::assertNotSent(fn ($request) => $request->method() === 'POST');
});

it('shows a TMS failure inline instead of throwing', function () {
    Http::fake(['tms.test/*' => Http::response(['title' => 'Not Found'], 404)]);

    Livewire::test(MyTickets::class)
        ->call('open', 'TKT-404')
        ->assertSet('ticket', null)
        ->assertSet('error', fn ($error) => filled($error));
});

it('does not send a reply to a closed ticket', function () {
    Http::fake();

    Livewire::test(MyTickets::class)
        ->set('ticket', ['ticket_number' => 'TKT-9', 'title' => 'Old issue', 'status' => 'closed', 'comments' => []])
        ->set('reply', 'Still broken')
        ->call('sendReply')
        ->assertHasErrors(['reply']);

    Http::assertNotSent(fn ($request) => $request->method() === 'POST');
});
