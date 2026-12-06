<?php

namespace Tms\FilamentTickets\Livewire;

use Filament\Notifications\Notification;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Tms\FilamentTickets\Exceptions\TicketSubmissionException;
use Tms\FilamentTickets\Services\TmsTicketClient;

class MyTickets extends Component
{
    /** @var array<int, array<string, mixed>> */
    public array $tickets = [];

    public int $page = 1;

    public int $lastPage = 1;

    /** @var array<string, mixed>|null */
    public ?array $ticket = null;

    public string $reply = '';

    public ?string $error = null;

    public function mount(): void
    {
        $this->loadPage(1);
    }

    public function loadPage(int $page): void
    {
        $this->run(function (TmsTicketClient $client) use ($page): void {
            $result = $client->listTickets($this->userId(), max(1, $page));

            $this->tickets = $result['data'];
            $this->page = $result['current_page'];
            $this->lastPage = max(1, $result['last_page']);
        });
    }

    public function open(string $ticketNumber): void
    {
        $this->run(function (TmsTicketClient $client) use ($ticketNumber): void {
            $this->ticket = $client->showTicket($ticketNumber, $this->userId());
            $this->reply = '';
        });
    }

    public function close(): void
    {
        $this->ticket = null;
        $this->reply = '';
        $this->error = null;
    }

    public function sendReply(): void
    {
        $this->reply = trim($this->reply);

        if ($this->ticket !== null && $this->isClosed()) {
            $this->addError('reply', __('tms-tickets::tickets.my_tickets.reply_closed'));

            return;
        }

        if ($this->reply === '' || $this->ticket === null) {
            $this->addError('reply', __('tms-tickets::tickets.my_tickets.reply_required'));

            return;
        }

        $this->validate(['reply' => ['required', 'string', 'max:10000']]);

        $ticketNumber = (string) $this->ticket['ticket_number'];

        $this->run(function (TmsTicketClient $client) use ($ticketNumber): void {
            $client->replyToTicket($ticketNumber, $this->userId(), $this->reply);

            Notification::make()
                ->success()
                ->title(__('tms-tickets::tickets.my_tickets.reply_sent'))
                ->send();

            $this->ticket = $client->showTicket($ticketNumber, $this->userId());
            $this->reply = '';
        });
    }

    public function render(): View
    {
        return view('tms-tickets::my-tickets');
    }

    public function isClosed(): bool
    {
        return ($this->ticket['status'] ?? null) === 'closed';
    }

    private function userId(): string
    {
        return (string) auth()->id();
    }

    /**
     * Surfaces TMS failures inline instead of breaking the modal.
     */
    private function run(callable $callback): void
    {
        $this->error = null;

        try {
            $callback(app(TmsTicketClient::class));
        } catch (TicketSubmissionException $exception) {
            $this->error = $exception->getMessage();
        }
    }
}
