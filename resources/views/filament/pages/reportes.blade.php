
<x-filament::page>

    {{-- ENCABEZADO --}}
    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900 dark:text-white">
            Reportes de clientes y procesos
        </h2>

        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            Consulta los procesos creados y sus modificaciones históricas mediante filtros de fechas y estados.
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
                    <option value="En Proceso">Proceso</option>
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
                wire:target="buscar"
                style="background-color: #2563eb !important; color: #ffffff !important; border: 1px solid #1d4ed8 !important;"
                class="px-5 py-2.5 rounded-lg font-bold shadow-md hover:opacity-90 transition"
            >
                <span wire:loading.remove wire:target="buscar">
                    <i class="fas fa-search mr-2"></i>
                    Buscar resultados
                </span>

                <span wire:loading wire:target="buscar">
                    Buscando...
                </span>
            </button>

            {{-- EXCEL --}}
            <button
                wire:click="exportExcel"
                wire:loading.attr="disabled"
                wire:target="exportExcel"
                style="background-color: #15803d !important; color: #ffffff !important; border: 1px solid #166534 !important;"
                class="px-5 py-2.5 rounded-lg font-bold shadow-md hover:opacity-90 transition"
            >
                <i class="fas fa-file-excel mr-2"></i>
                Exportar Excel
            </button>

            {{-- PDF --}}
            <button
                wire:click="exportPdf"
                wire:loading.attr="disabled"
                wire:target="exportPdf"
                style="background-color: #b91c1c !important; color: #ffffff !important; border: 1px solid #991b1b !important;"
                class="px-5 py-2.5 rounded-lg font-bold shadow-md hover:opacity-90 transition"
            >
                <i class="fas fa-file-pdf mr-2"></i>
                Exportar PDF
            </button>

        </div>

    </div>

    {{-- RESULTADOS --}}
    <div class="bg-white dark:bg-gray-900 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden">

        {{-- ENCABEZADO DE RESULTADOS --}}
        <div class="p-5 border-b border-gray-200 dark:border-gray-700">

            <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                Resultados de la consulta
            </h3>

            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                Procesos encontrados y su última modificación histórica dentro del rango seleccionado.
            </p>

            @php
                $totalProcesos = collect($resultados)->sum(function ($cliente) {
                    return $cliente->processes->count();
                });
            @endphp

            <div class="mt-3">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700 dark:bg-blue-900 dark:text-blue-300">
                    {{ $totalProcesos }} procesos encontrados
                </span>
            </div>

        </div>

        {{-- TABLA --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50 dark:bg-gray-800">

                    <tr class="text-left text-gray-700 dark:text-gray-200">

                        <th class="p-4 whitespace-nowrap">
                            Código
                        </th>

                        <th class="p-4 whitespace-nowrap">
                            Cliente
                        </th>

                        <th class="p-4 whitespace-nowrap">
                            Teléfono
                        </th>

                        <th class="p-4 whitespace-nowrap">
                            Estado cliente
                        </th>

                        <th class="p-4 whitespace-nowrap">
                            Estado proceso
                        </th>

                        <th class="p-4 whitespace-nowrap">
                            Fecha creación
                        </th>

                        <th class="p-4 whitespace-nowrap">
                            Fecha modificación
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($resultados as $item)

                        @foreach($item->processes as $proceso)

                            @php
                                // ÚLTIMA MODIFICACIÓN DENTRO DEL RANGO
                                $historial = $proceso->histories->first();

                                // ESTADO ACTUAL DEL PROCESO
                                $estado = $proceso->EstadoActual;

                                $colorProceso = match (trim((string) $estado)) {
                                    'En Proceso', 'Proceso' => 'primary',
                                    'Decorado' => 'warning',
                                    'Entregado' => 'success',
                                    'Pendiente' => 'gray',
                                    default => 'gray',
                                };

                                // ESTADO CONTABLE DEL CLIENTE
                                $estadoContable = $item->EstadoContable;

                                $colorContable = match ($estadoContable) {
                                    'Pago' => 'bg-green-100 text-green-700 dark:bg-green-900 dark:text-green-300',
                                    'Debe' => 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300',
                                    default => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
                                };
                            @endphp

                            <tr class="border-t border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-800 transition">

                                {{-- CODIGO --}}
                                <td class="p-4 font-medium text-gray-800 dark:text-gray-100 whitespace-nowrap">
                                    {{ $item->CodigoCustomer ?? '-' }}
                                </td>

                                {{-- CLIENTE --}}
                                <td class="p-4 font-medium text-gray-800 dark:text-gray-100 whitespace-nowrap">
                                    {{ $item->Nombre }}
                                </td>

                                {{-- TELEFONO --}}
                                <td class="p-4 text-gray-600 dark:text-gray-300 whitespace-nowrap">
                                    {{ $item->Telefono ?? '-' }}
                                </td>

                                {{-- ESTADO CLIENTE --}}
                                <td class="p-4 whitespace-nowrap">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $colorContable }}">
                                        {{ $estadoContable ?? 'Sin estado' }}
                                    </span>
                                </td>

                                {{-- ESTADO PROCESO --}}
                                <td class="p-4 whitespace-nowrap">
                                    <x-filament::badge :color="$colorProceso">
                                        {{ $estado ?? 'Sin estado' }}
                                    </x-filament::badge>
                                </td>

                                {{-- FECHA CREACION DEL PROCESO --}}
                                <td class="p-4 text-gray-600 dark:text-gray-300 whitespace-nowrap">
                                    @if($proceso->created_at)
                                        <div class="font-medium">
                                            {{ $proceso->created_at->format('d/m/Y') }}
                                        </div>

                                        <span class="text-xs text-gray-400">
                                            {{ $proceso->created_at->format('h:i A') }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>

                                {{-- FECHA MODIFICACION --}}
                                <td class="p-4 text-gray-600 dark:text-gray-300 whitespace-nowrap">
                                    @if($historial?->created_at)
                                        <div class="font-medium">
                                            {{ $historial->created_at->format('d/m/Y') }}
                                        </div>

                                        <span class="text-xs text-gray-400">
                                            {{ $historial->created_at->format('h:i A') }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">
                                            -
                                        </span>
                                    @endif
                                </td>

                            </tr>

                        @endforeach

                    @empty

                        <tr>
                            <td colspan="7" class="p-8 text-center text-gray-500 dark:text-gray-400">

                                <div class="flex flex-col items-center gap-2">

                                    <i class="fas fa-search text-3xl text-gray-300"></i>

                                    <span class="font-medium">
                                        No hay resultados para mostrar.
                                    </span>

                                    <span class="text-xs">
                                        Selecciona un rango de fechas y realiza una búsqueda.
                                    </span>

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-filament::page>
