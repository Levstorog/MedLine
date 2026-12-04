<x-layouts::auth title="Доступ запрещён">
    <div class="flex flex-col items-center gap-4 text-center">
        <flux:badge color="red" size="lg">Ошибка 403</flux:badge>
        <flux:heading size="xl" level="1">Доступ запрещён</flux:heading>
        <flux:text>У вас нет прав для просмотра этой страницы.</flux:text>
        <flux:button :href="route('home')" variant="primary" class="mt-2">
            На главную
        </flux:button>
    </div>
</x-layouts::auth>
