
<x-filament::section>
    <x-slot name="heading">
        <div class="flex items-center gap-2">
            <x-heroicon-o-calendar-days class="w-5 h-5" />
            Agenda de citas
        </div>
    </x-slot>

    <x-slot name="description">
        Citas programadas para hoy,
        {{ $fecha->translatedFormat('d \d\e F \d\e Y') }}
    </x-slot>

    <div class="mb-5 flex items-center justify-between">
        <div>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Total de citas agendadas
            </p>

            <p class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ $totalCitas }}
            </p>
        </div>

        <x-filament::badge color="success" size="lg">
            {{ $totalCitas }} {{ $totalCitas === 1 ? 'Cita' : 'Citas' }}
        </x-filament::badge>
    </div>

    @if($citas->isEmpty())

        <div class="flex flex-col items-center justify-center py-10 text-center">
            <x-heroicon-o-calendar-days
                class="w-14 h-14 text-gray-400"
            />

            <h3 class="mt-3 text-base font-semibold text-gray-900 dark:text-white">
                No hay citas para hoy
            </h3>

            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                Cuando se registren citas para esta fecha,
                aparecerán aquí.
            </p>
        </div>

    @else

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">

            @foreach($citas as $cita)
                @php
                    $customerUrl = $cita->customer
                        ? \App\Filament\Pages\AgendaCalendario::getUrl(['customer' => $cita->customer->IdCustomer])
                        : null;
                @endphp

                @if($customerUrl)
                    <a
                        href="{{ $customerUrl }}"
                        class="block rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-4 shadow-sm transition hover:border-primary-500 hover:shadow-md dark:hover:border-primary-400"
                    >
                @else
                    <div class="rounded-xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-4 shadow-sm">
                @endif

                    {{-- ENCABEZADO --}}
                    <div class="flex items-center justify-between mb-4">

                        <div class="flex items-center gap-2">
                            <div class="p-2 rounded-lg bg-primary-50 dark:bg-primary-500/10">
                                <x-heroicon-o-clock
                                    class="w-5 h-5 text-primary-600 dark:text-primary-400"
                                />
                            </div>

                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    Hora de la cita
                                </p>

                                <p class="font-bold text-lg text-gray-900 dark:text-white">
                                    {{ $cita->availability?->AvailableTime ?? 'No definida' }}
                                </p>
                            </div>
                        </div>

                        <x-filament::badge color="success">
                            Agendada
                        </x-filament::badge>

                    </div>

                    {{-- CLIENTE --}}
                    <div class="border-t border-gray-100 dark:border-gray-700 pt-3">

                        <h3 class="text-base font-bold text-gray-900 dark:text-white">
                            {{ $cita->customer?->Nombre ?? 'Cliente no disponible' }}
                        </h3>

                        <div class="mt-3 space-y-2">

                            <div class="flex justify-between gap-2 text-sm">
                                <span class="text-gray-500 dark:text-gray-400">
                                    Código
                                </span>

                                <span class="font-medium text-gray-800 dark:text-gray-200">
                                    {{ $cita->customer?->CodigoCustomer ?? 'N/A' }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-2 text-sm">
                                <span class="text-gray-500 dark:text-gray-400">
                                    Teléfono
                                </span>

                                <span class="font-medium text-gray-800 dark:text-gray-200">
                                    {{ $cita->customer?->Telefono ?? 'N/A' }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-2 text-sm">
                                <span class="text-gray-500 dark:text-gray-400">
                                    Fecha
                                </span>

                                <span class="font-medium text-gray-800 dark:text-gray-200">
                                    {{ $cita->availability?->AvailableDate?->format('d/m/Y') }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-2 text-sm">
                                <span class="text-gray-500 dark:text-gray-400">
                                    Hora
                                </span>

                                <span class="font-medium text-gray-800 dark:text-gray-200">
                                    {{ $cita->availability?->AvailableTime ?? 'N/A' }}
                                </span>
                            </div>

                        </div>
                    </div>

                @if($customerUrl)
                    </a>
                @else
                    </div>
                @endif

            @endforeach

        </div>

    @endif

</x-filament::section>
