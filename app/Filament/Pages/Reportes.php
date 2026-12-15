<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Customer;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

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

        // FILTROS DE LOS PROCESOS
        $filtrosProceso = function ($query) {
            $query->whereDate('FechaInicio', '>=', $this->fechaInicio)
                ->whereDate('FechaInicio', '<=', $this->fechaFin);

            if (!empty($this->estadoProceso)) {
                $query->where('EstadoActual', $this->estadoProceso);
            }

            $query->orderByDesc('FechaInicio');
        };

        $query = Customer::query()
            ->with([
                'processes' => $filtrosProceso
            ])
            ->whereHas('processes', $filtrosProceso);

        // ESTADO CONTABLE DEL CLIENTE
        if (!empty($this->estadoCliente)) {
            $query->where('EstadoContable', $this->estadoCliente);
        }

        $this->resultados = $query->get();
    }



    /**
     * EXPORTAR A EXCEL
     */
    public function exportExcel()
    {
        $data = collect($this->resultados)->map(function ($item) {

            $proceso = $item->processes->first();

            return [
                'Nombre' => $item->Nombre,
                'Telefono' => $item->Telefono,
                'Estado Cliente' => $item->EstadoCustomer,
                'Estado Proceso' => $proceso->EstadoActual ?? 'Sin proceso',
                'Fecha Inicio' => $proceso->FechaInicio ?? '-',
                'Fecha Cierre' => $proceso->FechaCierre ?? '-',
            ];
        });

        return Excel::download(
            new class($data) implements \Maatwebsite\Excel\Concerns\FromCollection {

                protected $data;

                public function __construct($data)
                {
                    $this->data = $data;
                }

                public function collection()
                {
                    return collect($this->data);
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
        $pdf = Pdf::loadView('pdf.report', [
            'data' => $this->resultados
        ]);

        return response()->streamDownload(
            fn () => print($pdf->output()),
            'reporte.pdf'
        );
    }
}
