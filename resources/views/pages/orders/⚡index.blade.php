<?php

use App\Models\Status;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Мои записи')] class extends Component {
    public function with(): array
    {
        return [
            'orders' => auth()->user()->orders()->with('status')->latest()->get(),
        ];
    }

    public function cancel(int $orderId): void
    {
        $order = auth()->user()->orders()->with('status')->findOrFail($orderId);

        abort_unless($order->status->title === Status::NEW, 403);

        $canceledStatusId = Status::where('title', 'отменена')->value('id');
        $order->update(['status_id' => $canceledStatusId]);

        \Flux\Flux::toast(variant: 'success', text: 'Запись отменена');
    }
}; ?>

<section class="mx-auto w-full max-w-4xl">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <flux:heading size="xl" level="1">Мои записи</flux:heading>
        <flux:button variant="primary" icon="plus" :href="route('orders.create')" wire:navigate>Записаться к врачу</flux:button>
    </div>

    @if (session('success'))
        <flux:callout variant="success" icon="check-circle" class="mb-6" :heading="session('success')" />
    @endif

    <div class="grid gap-4">
        @forelse ($orders as $order)
            @php
                $color = match ($order->status->title) {
                    'подтверждена' => 'blue',
                    'приём состоялся' => 'green',
                    'отменена' => 'red',
                    default => 'zinc',
                };
            @endphp

            <article wire:key="order-{{ $order->id }}" class="rounded-xl border border-zinc-200 p-4 dark:border-zinc-700">
                <header class="mb-3 flex flex-wrap items-start justify-between gap-2">
                    <div>
                        <flux:heading level="2">{{ $order->specialization }} — {{ $order->doctor }}</flux:heading>
                        <flux:text>
                            <time datetime="{{ $order->date->toDateString() }}T{{ substr($order->time, 0, 5) }}">
                                {{ $order->date->format('d.m.Y') }}, {{ substr($order->time, 0, 5) }}
                            </time>
                        </flux:text>
                    </div>
                    <flux:badge :color="$color">{{ $order->status->title }}</flux:badge>
                </header>

                <dl class="grid gap-x-6 gap-y-2 text-sm sm:grid-cols-[max-content_1fr]">
                    <dt class="text-zinc-500">Причина обращения</dt>
                    <dd class="break-words">{{ $order->reason }}</dd>
                    <dt class="text-zinc-500">Способ оплаты</dt>
                    <dd>{{ $order->payment }}</dd>
                </dl>

                @if ($order->status->title === \App\Models\Status::NEW)
                    <div class="mt-4 flex justify-end border-t border-zinc-200 pt-3 dark:border-zinc-700">
                        <flux:button size="sm" variant="danger" wire:click="cancel({{ $order->id }})"
                            wire:confirm="Вы уверены, что хотите отменить запись?">
                            Отменить
                        </flux:button>
                    </div>
                @endif
            </article>
        @empty
            <flux:text>У вас пока нет записей на приём.</flux:text>
        @endforelse
    </div>
</section>
