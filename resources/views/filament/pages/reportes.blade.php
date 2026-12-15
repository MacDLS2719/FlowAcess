<x-filament::page>

    {{-- ENCABEZADO --}}
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white">
            Reportes de clientes y procesos
        </h2>

        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            Consulta los clientes y sus procesos mediante filtros de fechas y estados.
        </p>
    </div>

    {{-- FILTROS --}}
    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-700 p-5 mb-6">

        <h3 class="text-base font-semibold text-gray-900 dark:text-white mb-5">
            Filtros de búsqueda
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

            {{-- FECHA INICIAL --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Fecha inicial <span class="text-red-500">*</span>
                    <span class="text-xs text-red-500">(Obligatorio)</span>
                </label>

                <input
                    type="date"
                    wire:model="fechaInicio"
                    class="fi-input w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                >
            </div>

            {{-- FECHA FINAL --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Fecha final <span class="text-red-500">*</span>
                    <span class="text-xs text-red-500">(Obligatorio)</span>
                </label>

                <input
                    type="date"
                    wire:model="fechaFin"
                    class="fi-input w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                >
            </div>

            {{-- ESTADO PROCESO --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Estado del proceso
                    <span class="text-xs text-gray-400">(Opcional)</span>
                </label>

                <select
                    wire:model="estadoProceso"
                    class="fi-select w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                >
                    <option value="">Todos los estados</option>
                    <option value="Pendiente">Pendiente</option>
                    <option value="Proceso">Proceso</option>
                    <option value="Decorado">Decorado</option>
                    <option value="Entregado">Entregado</option>
                </select>
            </div>

            {{-- ESTADO CONTABLE --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                    Estado contable del cliente
                    <span class="text-xs text-gray-400">(Opcional)</span>
                </label>

                <select
                    wire:model="estadoCliente"
                    class="fi-select w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
                >
                    <option value="">Todos los estados</option>
                    <option value="Pago">Pago</option>
                    <option value="Debe">Debe</option>
                </select>
            </div>

        </div>

        <div class="mt-5 text-xs text-gray-500 dark:text-gray-400">
            <span class="text-red-500">*</span>
            Las fechas son obligatorias. Los estados son opcionales.
        </div>
        {{-- BOTONES --}}
        <div class="flex flex-wrap gap-3 mt-6 pt-5 border-t border-gray-200 dark:border-gray-700">

            {{-- BUSCAR --}}
            <button
                wire:click="buscar"
                wire:loading.attr="disabled"
                style="background-color: #2563eb !important; color: #ffffff !important; border: 1px solid #1d4ed8 !important;"
                class="px-5 py-2.5 rounded-lg font-bold shadow-md hover:opacity-90 transition"
            >
                <span wire:loading.remove wire:target="buscar">
                    Buscar resultados
                </span>

                <span wire:loading wire:target="buscar">
                    Buscando...
                </span>
            </button>

            {{-- EXCEL --}}
            <button
                wire:click="exportExcel"
                style="background-color: #15803d !important; color: #ffffff !important; border: 1px solid #166534 !important;"
                class="px-5 py-2.5 rounded-lg font-bold shadow-md hover:opacity-90 transition"
            >
                <i class="fas fa-file-excel mr-2" style="color: #ffffff !important;"></i>
                Exportar Excel
            </button>

            {{-- PDF --}}
            <button
                wire:click="exportPdf"
                style="background-color: #b91c1c !important; color: #ffffff !important; border: 1px solid #991b1b !important;"
                class="px-5 py-2.5 rounded-lg font-bold shadow-md hover:opacity-90 transition"
            >
                <i class="fas fa-file-pdf mr-2" style="color: #ffffff !important;"></i>
                Exportar PDF
            </button>

        </div>

    </div>

    {{-- RESULTADOS --}}
    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">

        <div class="p-5 border-b border-gray-200 dark:border-gray-700">
            <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                Resultados de la consulta
            </h3>

            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Información del cliente, estado contable y proceso asociado.
            </p>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50 dark:bg-gray-800">
                    <tr class="text-left text-gray-700 dark:text-gray-200">
                        <th class="p-4">Nombre</th>
                        <th class="p-4">Teléfono</th>
                        <th class="p-4">Estado cliente</th>
                        <th class="p-4">Estado proceso</th>
                        <th class="p-4">Fecha del proceso</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($resultados as $item)

                        @php
                            $proceso = $item->processes->first();
                            $estado = $proceso?->EstadoActual;

                            $colorProceso = match (trim((string) $estado)) {
                                'En Proceso', 'Proceso' => 'primary',
                                'Decorado' => 'warning',
                                'Entregado' => 'success',
                                default => 'gray',
                            };
                        @endphp

                        <tr class="border-t border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 transition">

                            {{-- NOMBRE --}}
                            <td class="p-4 font-medium text-gray-800 dark:text-gray-100">
                                {{ $item->Nombre }}
                            </td>

                            {{-- TELEFONO --}}
                            <td class="p-4 text-gray-600 dark:text-gray-300">
                                {{ $item->Telefono ?? '-' }}
                            </td>

                            {{-- ESTADO CONTABLE --}}
                            <td class="p-4">
                                @php
                                    $estadoContable = $item->EstadoContable;

                                    $colorContable = match($estadoContable) {
                                        'Pago' => 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
                                        'Debe' => 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
                                        default => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
                                    };
                                @endphp

                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $colorContable }}">
                                    {{ $estadoContable ?? 'Sin estado' }}
                                </span>
                            </td>

                            {{-- ESTADO PROCESO --}}
                            <td class="p-4">
                                @if($proceso)
                                    <x-filament::badge :color="$colorProceso">
                                        {{ $estado ?? 'Sin estado' }}
                                    </x-filament::badge>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-300">
                                        Sin proceso
                                    </span>
                                @endif
                            </td>

                            {{-- FECHA --}}
                            <td class="p-4 text-gray-600 dark:text-gray-300 whitespace-nowrap">
                                @if($proceso?->FechaInicio)
                                    {{ \Carbon\Carbon::parse($proceso->FechaInicio)->format('d/m/Y') }}
                                @else
                                    <span class="text-gray-400">Sin fecha</span>
                                @endif
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="p-8 text-center text-gray-500 dark:text-gray-400">
                                No hay resultados para mostrar.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
    </div>

</x-filament::page>
