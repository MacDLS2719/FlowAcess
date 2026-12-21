<x-filament-panels::page>
    <style>
        .agenda-calendar-save {
            background-color: #0891b2;
            color: #fff;
        }

        .agenda-calendar-save:hover {
            background-color: #0e7490;
        }
    </style>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 dark:bg-gray-900 dark:border-gray-800">

        {{-- ================= HEADER SUPERIOR (VISTA MES/SEMANA + NAVEGACIÓN) ================= --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-4 border-b border-gray-200 dark:border-gray-800">
            <div class="flex flex-wrap items-center gap-3">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white capitalize">
                    {{ $periodTitle }}
                </h2>

                {{-- Selector Mes / Semana --}}
                <div class="inline-flex rounded-lg border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800 p-0.5">
                    <button
                        wire:click="setViewMode('month')"
                        type="button"
                        class="px-3 py-1 text-xs font-semibold rounded-md transition {{ $viewMode === 'month' ? 'bg-white dark:bg-gray-900 text-primary-600 dark:text-primary-400 shadow-sm' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}"
                    >
                        Por Mes
                    </button>

                    <button
                        wire:click="setViewMode('week')"
                        type="button"
                        class="px-3 py-1 text-xs font-semibold rounded-md transition {{ $viewMode === 'week' ? 'bg-white dark:bg-gray-900 text-primary-600 dark:text-primary-400 shadow-sm' : 'text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white' }}"
                    >
                        Por Semana
                    </button>
                </div>
            </div>

            <div class="flex items-center space-x-2">
                <button wire:click="prevPeriod" type="button"
                    class="px-3 py-1 text-sm font-medium border rounded-md hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700 dark:hover:bg-gray-700">
                    ← Anterior
                </button>

                <button wire:click="goToToday" type="button"
                    class="px-3 py-1 text-sm font-medium border rounded-md hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700 dark:hover:bg-gray-700">
                    Hoy
                </button>

                <button wire:click="nextPeriod" type="button"
                    class="px-3 py-1 text-sm font-medium border rounded-md hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-200 dark:border-gray-700 dark:hover:bg-gray-700">
                    Siguiente →
                </button>
            </div>
        </div>

        {{-- ================= CONTENIDO CALENDARIO ================= --}}
        <div class="p-4">
            @if($viewMode === 'week')
                {{-- VISTA SEMANAL AMPLIA --}}
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-7 gap-3">
                    @foreach($weekDays as $wDay)
                        @php
                            $dayCount = count($wDay['availabilities']);
                        @endphp

                        <div class="rounded-xl border flex flex-col min-h-[420px] transition {{ $wDay['isToday'] ? 'bg-primary-50/40 dark:bg-primary-950/20 border-primary-300 dark:border-primary-700 ring-1 ring-primary-500/20' : 'bg-gray-50/60 dark:bg-gray-900 border-gray-200 dark:border-gray-800' }}">

                            {{-- Cabecera del día --}}
                            <div class="p-3 rounded-t-xl border-b {{ $wDay['isToday'] ? 'bg-primary-100/60 dark:bg-primary-900/30 border-primary-200 dark:border-primary-800' : 'bg-white dark:bg-gray-800/70 border-gray-200 dark:border-gray-800' }}">
                                <div class="flex items-center justify-between gap-2">
                                    <div>
                                        <div class="text-[11px] font-bold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                            {{ $wDay['shortLabel'] }}
                                        </div>
                                        <div class="text-[11px] text-gray-400 dark:text-gray-500 mt-0.5">
                                            {{ $dayCount }} {{ $dayCount === 1 ? 'horario' : 'horarios' }}
                                        </div>
                                    </div>

                                    <span class="text-sm font-bold w-8 h-8 flex items-center justify-center rounded-full shadow-xs {{ $wDay['isToday'] ? 'bg-primary-600 text-white' : 'bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 border border-gray-200 dark:border-gray-700' }}">
                                        {{ $wDay['dayNumber'] }}
                                    </span>
                                </div>
                            </div>

                            {{-- Lista amplia de horarios y citas --}}
                            <div class="p-2.5 flex-1 overflow-y-auto space-y-2.5">
                                @forelse($wDay['availabilities'] as $avail)
                                    @php
                                        $time = \Carbon\Carbon::parse($avail->AvailableTime)->format('H:i');
                                        $appointment = $avail->appointments->first();
                                        $cust = $appointment?->customer;
                                    @endphp

                                    @if($avail->Status == 0)
                                        <div class="rounded-lg border border-emerald-200 dark:border-emerald-800/70 bg-emerald-50/90 dark:bg-emerald-950/30 px-3 py-2 text-xs text-emerald-800 dark:text-emerald-300 flex items-center justify-between">
                                            <span class="font-semibold">🟢 {{ $time }}</span>
                                            <span class="text-[11px] font-medium opacity-85">Disponible</span>
                                        </div>
                                    @else
                                        @if($appointment && $cust)
                                            <button
                                                wire:click="openModal({{ $cust->IdCustomer }}, true)"
                                                type="button"
                                                class="w-full text-left rounded-xl border border-rose-200 dark:border-rose-800/80 bg-white dark:bg-gray-800/90 hover:bg-rose-50/70 dark:hover:bg-rose-950/30 p-3 shadow-xs hover:shadow transition space-y-1.5 group"
                                            >
                                                <div class="flex items-center justify-between gap-1.5">
                                                    <span class="text-xs font-bold text-rose-700 dark:text-rose-400">
                                                        🔴 {{ $time }}
                                                    </span>

                                                    @if($cust->CodigoCustomer)
                                                        <span class="text-[11px] font-mono font-semibold px-2 py-0.5 rounded-md bg-gray-100 dark:bg-gray-900 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700">
                                                            {{ $cust->CodigoCustomer }}
                                                        </span>
                                                    @endif
                                                </div>

                                                <div class="text-sm font-semibold text-gray-900 dark:text-white leading-snug break-words">
                                                    {{ $cust->Nombre ?? 'Sin nombre' }}
                                                </div>

                                                <div class="text-xs text-gray-600 dark:text-gray-300 flex items-center gap-1">
                                                    <span>📞</span>
                                                    <span>{{ $cust->Telefono ?? 'N/A' }}</span>
                                                </div>

                                                @if($cust->EstadoGeneral)
                                                    <div class="pt-0.5">
                                                        <span class="inline-flex items-center text-[11px] font-semibold px-2 py-0.5 rounded-full bg-rose-100 dark:bg-rose-900/50 text-rose-800 dark:text-rose-200">
                                                            {{ $cust->EstadoGeneral }}
                                                        </span>
                                                    </div>
                                                @endif
                                            </button>
                                        @else
                                            <div class="rounded-lg border border-rose-200 dark:border-rose-800/70 bg-rose-50 dark:bg-rose-950/30 px-3 py-2 text-xs text-rose-800 dark:text-rose-300 font-semibold">
                                                🔴 {{ $time }} — Ocupado
                                            </div>
                                        @endif
                                    @endif
                                @empty
                                    <div class="h-full min-h-[260px] flex flex-col items-center justify-center text-center px-3 py-8 rounded-lg border border-dashed border-gray-200 dark:border-gray-800">
                                        <span class="text-xs font-medium text-gray-400 dark:text-gray-500">
                                            Sin horarios programados
                                        </span>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                {{-- VISTA MENSUAL --}}
                <div class="grid grid-cols-7 gap-px bg-gray-200 dark:bg-gray-700 rounded-lg overflow-hidden border">

                    {{-- Días semana --}}
                    @foreach(['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'] as $day)
                        <div class="bg-gray-50 dark:bg-gray-800 py-2 text-center text-xs font-semibold uppercase">
                            {{ $day }}
                        </div>
                    @endforeach

                    {{-- Espacios vacíos inicio --}}
                    @for($i = 0; $i < $firstDayOfWeek; $i++)
                        <div class="bg-white dark:bg-gray-900 min-h-[140px] p-2"></div>
                    @endfor

                    {{-- Días del mes --}}
                    @for($day = 1; $day <= $daysInMonth; $day++)
                        <div class="bg-white dark:bg-gray-900 min-h-[140px] p-2 flex flex-col hover:bg-gray-50 dark:hover:bg-gray-800/50 transition">

                            {{-- número día --}}
                            <div class="flex justify-end">
                                <span class="text-sm font-medium w-7 h-7 flex items-center justify-center rounded-full
                                    {{ ($day == now()->day && $currentMonth == now()->month && $currentYear == now()->year)
                                        ? 'bg-primary-600 text-white'
                                        : 'text-gray-900 dark:text-gray-100' }}">
                                    {{ $day }}
                                </span>
                            </div>

                            {{-- citas --}}
                            <div class="mt-1.5 flex-1 overflow-y-auto space-y-1.5">

                                @if(isset($availabilitiesByDay[$day]))
                                    @foreach($availabilitiesByDay[$day] as $avail)

                                        @php
                                            $time = \Carbon\Carbon::parse($avail->AvailableTime)->format('H:i');
                                            $appointment = $avail->appointments->first();
                                            $cust = $appointment?->customer;
                                        @endphp

                                        @if($avail->Status == 0)
                                            {{-- DISPONIBLE --}}
                                            <div class="text-xs px-2 py-1 rounded bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 truncate">
                                                🟢 {{ $time }}
                                            </div>
                                        @else

                                            {{-- AGENDADO (CLICK ABRE TU MODAL NUEVO) --}}
                                            @if($appointment && $cust)

                                                <button
                                                    wire:click="openModal({{ $cust->IdCustomer }}, true)"
                                                    type="button"
                                                    class="w-full text-left text-xs px-2 py-1.5 rounded bg-red-100 text-red-900 dark:bg-red-900/30 dark:text-red-200 border border-red-200 dark:border-red-800 hover:bg-red-200 dark:hover:bg-red-800/60 transition space-y-0.5"
                                                >
                                                    <div class="flex items-center justify-between gap-1 font-semibold">
                                                        <span>🔴 {{ $time }}</span>
                                                        @if($cust->CodigoCustomer)
                                                            <span class="text-[10px] font-mono bg-white/70 dark:bg-gray-900/60 px-1 rounded truncate">
                                                                {{ $cust->CodigoCustomer }}
                                                            </span>
                                                        @endif
                                                    </div>
                                                    <div class="font-medium truncate">{{ $cust->Nombre ?? 'Sin nombre' }}</div>
                                                    <div class="text-[11px] opacity-90 truncate">{{ $cust->Telefono ?? 'N/A' }}</div>
                                                    @if($cust->EstadoGeneral)
                                                        <div class="inline-block text-[10px] font-semibold px-1.5 py-0.5 rounded bg-red-200/80 dark:bg-red-950/80 text-red-900 dark:text-red-300 truncate max-w-full">
                                                            {{ $cust->EstadoGeneral }}
                                                        </div>
                                                    @endif
                                                </button>

                                            @else
                                                <div class="text-xs px-2 py-1 rounded bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400 opacity-80">
                                                    🔴 {{ $time }}
                                                </div>
                                            @endif

                                        @endif

                                    @endforeach
                                @endif

                            </div>
                        </div>
                    @endfor

                    {{-- Espacios fin mes --}}
                    @php
                        $totalCells = $firstDayOfWeek + $daysInMonth;
                        $remaining = $totalCells % 7 == 0 ? 0 : 7 - ($totalCells % 7);
                    @endphp

                    @for($i = 0; $i < $remaining; $i++)
                        <div class="bg-white dark:bg-gray-900 min-h-[140px] p-2"></div>
                    @endfor

                </div>
            @endif
        </div>
    </div>

    {{-- ================= MODAL ================= --}}
    <div wire:loading.flex wire:target="openModal"
        class="fixed inset-0 items-center justify-center z-[60]"
        style="background-color: rgba(0, 0, 0, 0.75); backdrop-filter: blur(2px);">
        <div class="rounded-lg bg-white dark:bg-gray-900 px-6 py-4 text-gray-900 dark:text-white shadow-xl">
            Cargando información...
        </div>
    </div>

    @if($showModal)
        <div data-agenda-modal class="fixed inset-0 flex items-center justify-center z-50"
            style="background-color: rgba(0, 0, 0, 0.75); backdrop-filter: blur(2px);">

            <div class="bg-white dark:bg-gray-900 w-[95%] max-w-6xl rounded-xl shadow-xl p-6 overflow-y-auto max-h-[90vh]">

                {{-- HEADER MODAL --}}
                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-lg font-bold text-gray-900 dark:text-white">
                        Cliente: {{ $customer?->CodigoCustomer }}
                    </h2>

                    <button wire:click="closeModal"
                        x-on:click="$el.closest('[data-agenda-modal]').classList.add('hidden')"
                        class="text-gray-500 hover:text-red-500 text-xl">
                        ✖
                    </button>
                </div>

                {{-- GRID --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- CLIENTE --}}
                    <div class="bg-gray-100 dark:bg-gray-800 p-4 rounded-lg">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <h3 class="font-semibold">Información del Cliente</h3>

                            @if($editMode && $customer)
                                <x-filament::button
                                    tag="a"
                                    href="{{ \App\Filament\Resources\CustomerResource::getUrl('edit', ['record' => $customer]) }}"
                                    size="sm"
                                    color="primary"
                                    icon="heroicon-o-pencil-square"
                                >
                                    Editar cliente
                                </x-filament::button>
                            @endif
                        </div>

                        <p><b>Código:</b> {{ $customer->CodigoCustomer }}</p>
                        <p><b>Nombre:</b> {{ $customer->Nombre }}</p>
                        <p><b>Teléfono:</b> {{ $customer->Telefono }}</p>
                        <p><b>Sexo:</b> {{ $customer->Sexo }}</p>
                    </div>

                    {{-- PROCESO --}}
                    <div class="bg-gray-100 dark:bg-gray-800 p-4 rounded-lg">
                        <h3 class="font-semibold mb-3">Gestión del Proceso</h3>

                        <select wire:model="EstadoGeneral"
                            @if(!$editMode) disabled @endif
                            class="w-full p-2 border rounded dark:bg-gray-900">
                            <option>Pendiente</option>
                            <option>En Proceso</option>
                            <option>Decorado</option>
                            <option>Entregado</option>
                        </select>

                        <textarea wire:model="Observacion"
                            @if(!$editMode) disabled @endif
                            class="w-full mt-2 p-2 border rounded dark:bg-gray-900"
                            rows="3"></textarea>
                    </div>

                    {{-- AGENDAMIENTO --}}
                    <div class="bg-gray-100 dark:bg-gray-800 p-4 rounded-lg">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <h3 class="font-semibold">Agendamiento</h3>

                            @if($hasAppointment && $editMode)
                                <x-filament::button
                                    type="button"
                                    size="sm"
                                    color="{{ $rescheduleMode ? 'gray' : 'warning' }}"
                                    wire:click="toggleReschedule"
                                >
                                    {{ $rescheduleMode ? 'Cancelar reagendamiento' : 'Reagendar' }}
                                </x-filament::button>
                            @endif
                        </div>

                        @if($hasAppointment)

                            <p><b>Fecha:</b> {{ $appointmentDate }}</p>
                            <p><b>Hora:</b> {{ $appointmentTime }}</p>

                            @if($rescheduleMode && $editMode)
                                <div class="mt-3 p-3 rounded-lg border border-primary-300 dark:border-primary-700 bg-white dark:bg-gray-900 space-y-3">
                                    <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">
                                        Seleccionar nueva disponibilidad
                                    </p>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                                            Fecha disponible
                                        </label>

                                        <select
                                            wire:model.live="rescheduleDate"
                                            class="w-full p-2 border rounded dark:bg-gray-800 dark:border-gray-700"
                                        >
                                            <option value="">Seleccione una fecha</option>
                                            @foreach($availableDates as $dateValue => $dateLabel)
                                                <option value="{{ $dateValue }}">{{ $dateLabel }}</option>
                                            @endforeach
                                        </select>
                                        @error('rescheduleDate')
                                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div>
                                        <label class="block text-xs font-medium text-gray-600 dark:text-gray-400 mb-1">
                                            Hora disponible
                                        </label>

                                        <select
                                            wire:model="rescheduleAvailabilityId"
                                            @if(empty($availableTimes)) disabled @endif
                                            class="w-full p-2 border rounded dark:bg-gray-800 dark:border-gray-700"
                                        >
                                            <option value="">
                                                {{ empty($rescheduleDate) ? 'Primero seleccione una fecha' : (empty($availableTimes) ? 'Sin horas disponibles' : 'Seleccione una hora') }}
                                            </option>
                                            @foreach($availableTimes as $availabilityId => $timeLabel)
                                                <option value="{{ $availabilityId }}">{{ $timeLabel }}</option>
                                            @endforeach
                                        </select>
                                        @error('rescheduleAvailabilityId')
                                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <div class="flex justify-end">
                                        <x-filament::button
                                            type="button"
                                            size="sm"
                                            color="success"
                                            wire:click="rescheduleAppointment"
                                        >
                                            Confirmar reagendamiento
                                        </x-filament::button>
                                    </div>
                                </div>
                            @endif

                            <select wire:model="appointmentStatus"
                                class="w-full mt-2 p-2 border rounded dark:bg-gray-900">
                                <option value="">Seleccione</option>
                                <option value="Asistio">Asistió</option>
                                <option value="No Asistio">No asistió</option>
                                <option value="Cancelada">Cancelar</option>
                            </select>

                            <textarea wire:model="appointmentNotes"
                                class="w-full mt-2 p-2 border rounded dark:bg-gray-900"
                                rows="3"></textarea>

                        @else
                            <p class="text-gray-500">Sin cita registrada</p>
                        @endif
                    </div>

                    {{-- HISTORIAL --}}
                    <div class="bg-gray-100 dark:bg-gray-800 p-4 rounded-lg max-h-[300px] overflow-y-auto">
                        <h3 class="font-semibold mb-3">Historial</h3>

                        @forelse($histories as $history)
                            <div class="border-b py-2">
                                <p class="text-xs text-gray-500">{{ $history->created_at }}</p>
                                <p><b>{{ $history->Estado }}</b></p>
                                <p class="text-sm">{{ $history->Observacion }}</p>
                            </div>
                        @empty
                            <p class="text-gray-500">Sin historial</p>
                        @endforelse
                    </div>

                </div>

                {{-- BOTÓN --}}
                @if($editMode)
                    <div class="mt-6 flex justify-end">
                        <button type="button"
                            wire:click="save"
                            wire:loading.attr="disabled"
                            wire:target="save"
                            class="agenda-calendar-save px-6 py-2 rounded-lg transition disabled:opacity-50">
                            Guardar Cambios
                        </button>
                    </div>
                @endif

            </div>
        </div>
    @endif

</x-filament-panels::page>