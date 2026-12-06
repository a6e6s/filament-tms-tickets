@php
    $statusClasses = [
        'open' => 'bg-info-50 text-info-700 ring-info-600/20 dark:bg-info-400/10 dark:text-info-400 dark:ring-info-400/30',
        'triaged' => 'bg-warning-50 text-warning-700 ring-warning-600/20 dark:bg-warning-400/10 dark:text-warning-400 dark:ring-warning-400/30',
        'pushed_to_pms' => 'bg-primary-50 text-primary-700 ring-primary-600/20 dark:bg-primary-400/10 dark:text-primary-400 dark:ring-primary-400/30',
        'in_progress' => 'bg-primary-50 text-primary-700 ring-primary-600/20 dark:bg-primary-400/10 dark:text-primary-400 dark:ring-primary-400/30',
        'resolved' => 'bg-success-50 text-success-700 ring-success-600/20 dark:bg-success-400/10 dark:text-success-400 dark:ring-success-400/30',
        'closed' => 'bg-gray-50 text-gray-700 ring-gray-600/20 dark:bg-white/5 dark:text-gray-400 dark:ring-white/10',
    ];
    $statusPill = fn (string $status) => 'inline-flex items-center rounded-md px-2 py-0.5 text-xs font-medium ring-1 ring-inset '.($statusClasses[$status] ?? $statusClasses['closed']);
@endphp

<div class="space-y-4">
    @if ($error)
        <div class="rounded-lg bg-danger-50 p-3 text-sm text-danger-700 dark:bg-danger-950 dark:text-danger-300">
            {{ $error }}
        </div>
    @endif

    @if ($ticket === null)
        @if (count($tickets) === 0)
            <p class="text-sm text-gray-500 dark:text-gray-400">{{ __('tms-tickets::tickets.my_tickets.empty') }}</p>
        @else
            <div class="overflow-x-auto rounded-xl ring-1 ring-gray-950/5 dark:ring-white/10">
                <table class="min-w-full divide-y divide-gray-200 text-start text-sm dark:divide-white/10">
                    <thead class="bg-gray-50 dark:bg-white/5">
                        <tr class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                            <th scope="col" class="px-4 py-2.5 text-start">{{ __('tms-tickets::tickets.my_tickets.table.ticket') }}</th>
                            <th scope="col" class="px-4 py-2.5 text-start">{{ __('tms-tickets::tickets.my_tickets.table.title') }}</th>
                            <th scope="col" class="px-4 py-2.5 text-start">{{ __('tms-tickets::tickets.my_tickets.table.status') }}</th>
                            <th scope="col" class="px-4 py-2.5 text-start">{{ __('tms-tickets::tickets.my_tickets.table.updated') }}</th>
                            <th scope="col" class="px-4 py-2.5"><span class="sr-only">{{ __('tms-tickets::tickets.my_tickets.table.actions') }}</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white dark:divide-white/10 dark:bg-transparent">
                        @foreach ($tickets as $item)
                            <tr class="hover:bg-gray-50 dark:hover:bg-white/5">
                                <td class="whitespace-nowrap px-4 py-3 font-mono text-xs text-gray-500 dark:text-gray-400">{{ $item['ticket_number'] }}</td>
                                <td class="max-w-xs px-4 py-3 font-medium text-gray-950 dark:text-white">
                                    <span class="block truncate">{{ $item['title'] }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    <span class="{{ $statusPill($item['status']) }}">{{ __('tms-tickets::tickets.statuses.'.$item['status']) }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-gray-500 dark:text-gray-400">
                                    @if (! empty($item['updated_at']))
                                        {{ \Illuminate\Support\Carbon::parse($item['updated_at'])->diffForHumans() }}
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-end">
                                    <button
                                        type="button"
                                        wire:click="open('{{ $item['ticket_number'] }}')"
                                        class="rounded-lg px-3 py-1.5 text-sm font-medium text-primary-600 hover:bg-primary-50 dark:text-primary-400 dark:hover:bg-white/5"
                                    >
                                        {{ __('tms-tickets::tickets.my_tickets.open') }}
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if ($lastPage > 1)
            <div class="flex items-center justify-between text-sm">
                <button type="button" wire:click="loadPage({{ $page - 1 }})" @disabled($page <= 1) class="font-medium disabled:opacity-40">
                    {{ __('tms-tickets::tickets.my_tickets.previous') }}
                </button>
                <span class="text-gray-500 dark:text-gray-400">
                    {{ __('tms-tickets::tickets.my_tickets.page', ['current' => $page, 'last' => $lastPage]) }}
                </span>
                <button type="button" wire:click="loadPage({{ $page + 1 }})" @disabled($page >= $lastPage) class="font-medium disabled:opacity-40">
                    {{ __('tms-tickets::tickets.my_tickets.next') }}
                </button>
            </div>
        @endif
    @else
        <button type="button" wire:click="close" class="text-sm font-medium text-primary-600 dark:text-primary-400">
            ← {{ __('tms-tickets::tickets.my_tickets.back') }}
        </button>

        <div class="rounded-xl bg-white p-4 ring-1 ring-gray-950/5 dark:bg-white/5 dark:ring-white/10">
            <div class="flex items-start gap-3">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-primary-50 text-primary-600 dark:bg-primary-400/10 dark:text-primary-400">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" />
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="truncate text-sm font-semibold text-gray-950 dark:text-white">{{ $ticket['title'] }}</p>
                        <span class="{{ $statusPill($ticket['status']) }}">{{ __('tms-tickets::tickets.statuses.'.$ticket['status']) }}</span>
                    </div>
                    <p class="mt-0.5 font-mono text-xs text-gray-500 dark:text-gray-400">{{ $ticket['ticket_number'] }}</p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                        @if (count($ticket['comments'] ?? []) === 0)
                            {{ __('tms-tickets::tickets.my_tickets.no_comments') }}
                        @else
                            {{ __('tms-tickets::tickets.my_tickets.comments_count', ['count' => count($ticket['comments'])]) }}
                        @endif
                    </p>
                </div>
            </div>
        </div>

        @if (count($ticket['comments'] ?? []) > 0)
            <div class="space-y-3">
                @foreach ($ticket['comments'] as $comment)
                    <div class="rounded-lg bg-gray-50 p-3 dark:bg-white/5">
                        <p class="text-xs font-medium text-gray-500 dark:text-gray-400">
                            {{ $comment['author'] === 'client' ? __('tms-tickets::tickets.my_tickets.you') : __('tms-tickets::tickets.my_tickets.support') }}
                            @if (! empty($comment['created_at']))
                                · {{ \Illuminate\Support\Carbon::parse($comment['created_at'])->diffForHumans() }}
                            @endif
                        </p>
                        <p class="mt-1 whitespace-pre-line text-sm text-gray-950 dark:text-white">{{ $comment['body'] }}</p>
                    </div>
                @endforeach
            </div>
        @endif

        @if ($this->isClosed())
            <p class="rounded-xl bg-gray-50 p-4 text-sm text-gray-500 ring-1 ring-gray-950/5 dark:bg-white/5 dark:text-gray-400 dark:ring-white/10">
                {{ __('tms-tickets::tickets.my_tickets.reply_closed') }}
            </p>
        @else
        <form wire:submit="sendReply" class="space-y-2 rounded-xl bg-white p-4 ring-1 ring-gray-950/5 dark:bg-white/5 dark:ring-white/10">
            <label for="tms-reply" class="text-sm font-medium text-gray-950 dark:text-white">
                {{ __('tms-tickets::tickets.my_tickets.reply_label') }}
            </label>
            <textarea
                id="tms-reply"
                wire:model="reply"
                rows="4"
                maxlength="10000"
                placeholder="{{ __('tms-tickets::tickets.my_tickets.reply_placeholder') }}"
                class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm placeholder:text-gray-400 focus:border-primary-500 focus:ring-1 focus:ring-primary-500 dark:border-white/10 dark:bg-white/5 dark:text-white dark:placeholder:text-gray-500"
            ></textarea>
            @error('reply')
                <p class="text-sm text-danger-600">{{ $message }}</p>
            @enderror
            <div class="flex items-center justify-between gap-2">
                <span class="text-xs text-gray-500 dark:text-gray-400">{{ mb_strlen($reply) }} / 10000</span>
                <div class="flex items-center gap-2">
                    <button type="button" wire:click="$set('reply', '')" class="rounded-lg px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-white/10">
                        {{ __('tms-tickets::tickets.my_tickets.cancel') }}
                    </button>
                    <button type="submit" class="rounded-lg bg-primary-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-primary-500 disabled:opacity-50" wire:loading.attr="disabled">
                        {{ __('tms-tickets::tickets.my_tickets.reply_send') }}
                    </button>
                </div>
            </div>
        </form>
        @endif
    @endif
</div>
