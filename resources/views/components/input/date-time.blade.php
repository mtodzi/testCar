<div
    x-data="{
        date: @entangle($attributes->wire('model')),
        init() {
            flatpickr(this.$refs.input, {
                enableTime: true,
                dateFormat: 'Y-m-d H:i', // Формат для даты и времени
                time_24hr: true,        // 24-часовой формат времени
                onChange: (selectedDates, dateStr, instance) => {
                    this.date = dateStr; // Обновляем данные Alpine, которые связаны с wire:model
                }
            });
        }
    }"
    wire:ignore
>
    <input
        x-ref="input"
        x-bind:value="date"
        {{ $attributes->whereDoesntStartWith('wire:model') }}
        type="text"
        class="border p-2 w-full" <!-- Добавьте свои классы Tailwind CSS -->
    />
</div>
