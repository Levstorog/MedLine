<?php

use App\Models\Doctor;
use App\Models\Order;
use App\Models\Status;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Запись к врачу')] class extends Component {
    public string $specialization = '';
    public string $doctor = '';
    public string $date = '';
    public string $time = '';
    public string $reason = '';
    public string $payment = '';

    public function updatedSpecialization(): void
    {
        $this->doctor = '';
    }

    public function with(): array
    {
        return [
            'specializations' => Doctor::distinct()->pluck('specialization'),
            'doctors' => $this->specialization
                ? Doctor::where('specialization', $this->specialization)->pluck('name')
                : collect(),
        ];
    }

    protected function rules(): array
    {
        return [
            'specialization' => ['required', Rule::exists('doctors', 'specialization')],
            'doctor' => [
                'required',
                Rule::exists('doctors', 'name')->where('specialization', $this->specialization),
            ],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => [
                'required',
                'date_format:H:i',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if ($value < '09:00' || $value > '18:00') {
                        $fail('Клиника работает с 09:00 до 18:00.');
                        return;
                    }
                    $minutes = (int) explode(':', $value)[1];
                    if (! in_array($minutes, [0, 30], true)) {
                        $fail('Запись возможна только с шагом 30 минут (например, 09:00 или 09:30).');
                    }
                },
                Rule::unique('orders')->where(fn ($q) => $q
                    ->where('doctor', $this->doctor)
                    ->where('date', $this->date)
                ),
            ],
            'reason' => ['required', 'string', 'max:1000'],
            'payment' => ['required', Rule::in(Order::PAYMENTS)],
        ];
    }

    public function save(): void
    {
        $data = $this->validate();
        $data['status_id'] = Status::where('title', Status::NEW)->value('id');

        auth()->user()->orders()->create($data);

        session()->flash('success', 'Вы записаны на приём. Статус записи — «новая».');
        $this->redirectRoute('orders.index', navigate: true);
    }
}; ?>

<section class="mx-auto w-full max-w-2xl">
    <flux:heading size="xl" level="1">Запись к врачу</flux:heading>
    <flux:subheading class="mb-6">Заполните форму — менеджер клиники подтвердит запись.</flux:subheading>

    <form wire:submit="save" class="grid gap-6 sm:grid-cols-2">
        <flux:select wire:model.live="specialization" label="Специализация" required>
            <flux:select.option value="">Выберите специализацию</flux:select.option>
            @foreach ($specializations as $item)
                <flux:select.option :value="$item">{{ $item }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model="doctor" label="Врач" :disabled="! $specialization" required>
            <flux:select.option value="">
                {{ $specialization ? 'Выберите врача' : 'Сначала выберите специализацию' }}
            </flux:select.option>
            @foreach ($doctors as $item)
                <flux:select.option :value="$item">{{ $item }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:input wire:model="date" type="date" label="Дата приёма" :min="now()->toDateString()" required />
        <flux:input wire:model="time" type="time" label="Время приёма" min="09:00" max="18:00" step="1800"
            description="Часы работы: 09:00–18:00, шаг 30 мин" required />

        <flux:textarea wire:model="reason" label="Причина обращения" rows="3" class="sm:col-span-2" required
            placeholder="Кратко опишите жалобы" />

        <flux:radio.group wire:model="payment" label="Способ оплаты" class="sm:col-span-2">
            @foreach (\App\Models\Order::PAYMENTS as $item)
                <flux:radio :value="$item" :label="$item" />
            @endforeach
        </flux:radio.group>

        <div class="flex flex-col-reverse gap-3 sm:col-span-2 sm:flex-row sm:justify-end">
            <flux:button :href="route('orders.index')" wire:navigate>Отмена</flux:button>
            <flux:button type="submit" variant="primary">Записаться</flux:button>
        </div>
    </form>
</section>
