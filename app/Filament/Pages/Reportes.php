<?php

namespace App\Filament\Pages;

use App\Models\Customer;
use Filament\Pages\Page;
use Filament\Notifications\Notification;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class Reportes extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static string $view = 'filament.pages.reportes';

    protected static ?string $navigationLabel = 'Reportes';

    public $fechaInicio;

    public $fechaFin;

    public $estadoProceso;

    public $estadoCliente;

    public $resultados = [];

    /**
     * BUSCAR REPORTES
     *
     * Busca procesos creados dentro del rango seleccionado
     * o procesos que tengan modificaciones dentro de ese rango.
     */
    public function buscar()
    {
        $this->validate([
            'fechaInicio' => ['required', 'date'],
            'fechaFin' => ['required', 'date', 'after_or_equal:fechaInicio'],
            'estadoProceso' => ['nullable', 'string'],
            'estadoCliente' => ['nullable', 'string'],
        ], [
            'fechaInicio.required' => 'La fecha inicial es obligatoria.',
            'fechaFin.required' => 'La fecha final es obligatoria.',
            'fechaFin.after_or_equal' => 'La fecha final debe ser igual o posterior a la fecha inicial.',
        ]);

        $inicio = $this->fechaInicio . ' 00:00:00';
        $fin = $this->fechaFin . ' 23:59:59';

        // FILTRO DE PROCESOS
        $filtrosProceso = function ($query) use ($inicio, $fin) {

            $query->where(function ($q) use ($inicio, $fin) {

                // Procesos creados dentro del rango.
                $q->whereBetween('created_at', [$inicio, $fin])

                    // O procesos con modificaciones dentro del rango.
                    ->orWhereHas('histories', function ($history) use ($inicio, $fin) {
                        $history->whereBetween('created_at', [$inicio, $fin]);
                    });
            });

            // Filtro opcional por estado del proceso.
            if (!empty($this->estadoProceso)) {
                $query->where('EstadoActual', $this->estadoProceso);
            }

            // Cargar el historial ordenado para obtener el último registro del proceso.
            $query->with([
                'histories' => function ($history) {
                    $history
                        ->orderByDesc('created_at')
                        ->orderByDesc('idHistory');
                }
            ]);

            $query->orderByDesc('created_at');
        };

        // CONSULTA DE CLIENTES Y PROCESOS.
        $query = Customer::query()
            ->with([
                'processes' => $filtrosProceso,
            ])
            ->whereHas('processes', $filtrosProceso);

        // Filtro opcional por estado del cliente.
        if (!empty($this->estadoCliente)) {
            $query->where('EstadoContable', $this->estadoCliente);
        }

        $this->resultados = $query->get();
    }

    /**
     * PREPARAR FILAS DEL REPORTE
     *
     * Genera una fila por cada proceso encontrado.
     */
    private function obtenerFilasReporte()
    {
        $filas = [];

        foreach ($this->resultados as $cliente) {

            foreach ($cliente->processes as $proceso) {

                // Último registro del proceso en ProcessHistory.
                $historial = $proceso->histories->first();

                $filas[] = [
                    'Codigo' => $cliente->CodigoCustomer ?? '-',

                    'Cliente' => $cliente->Nombre ?? '-',

                    'Telefono' => $cliente->Telefono ?? '-',

                    'Estado Cliente' => $cliente->EstadoContable ?? '-',

                    'Estado Proceso' => $proceso->EstadoActual ?? '-',

                    'Fecha Creacion' => $proceso->created_at
                        ? $proceso->created_at->format('d/m/Y H:i')
                        : '-',

                    'Fecha Modificacion' => $historial?->created_at
                        ? $historial->created_at->format('d/m/Y H:i')
                        : '-',
                ];
            }
        }

        return collect($filas);
    }

    /**
     * EXPORTAR A EXCEL
     */
    public function exportExcel()
    {
        if (empty($this->resultados) || count($this->resultados) === 0) {
            Notification::make()
                ->title('No hay resultados para exportar')
                ->warning()
                ->send();

            return;
        }

        $data = $this->obtenerFilasReporte();

        return Excel::download(
            new class($data) implements FromCollection, WithHeadings {

                protected $data;

                public function __construct($data)
                {
                    $this->data = $data;
                }

                public function collection()
                {
                    return $this->data;
                }

                public function headings(): array
                {
                    return [
                        'Código',
                        'Cliente',
                        'Teléfono',
                        'Estado Cliente',
                        'Estado Proceso',
                        'Fecha Creación',
                        'Fecha Modificación',
                    ];
                }
            },
            'reporte.xlsx'
        );
    }

    /**
     * EXPORTAR A PDF
     */
    public function exportPdf()
    {
        if (empty($this->resultados) || count($this->resultados) === 0) {
            Notification::make()
                ->title('No hay resultados para exportar')
                ->warning()
                ->send();

            return;
        }

        $pdf = Pdf::loadView('pdf.report', [
            'data' => $this->obtenerFilasReporte(),
        ]);

        return response()->streamDownload(
            fn () => print($pdf->output()),
            'reporte.pdf'
        );
    }
}
