<?php

namespace App\Filament\General\Widgets;

use App\Models\Appointment;
use Filament\Widgets\Widget;
use Illuminate\Database\Eloquent\Builder;

class CitasDelDia extends Widget
{
    protected static string $view = 'filament.widgets.citas-del-dia';

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $citas = Appointment::query()
            ->with([
                'customer',
                'availability',
            ])
            ->where('Status', 'Agendada')
            ->whereHas('availability', function (Builder $query) {
                $query->whereDate('AvailableDate', today());
            })
            ->get()
            ->sortBy(function ($cita) {
                return $cita->availability?->AvailableTime;
            })
            ->values();

        return [
            'citas' => $citas,
            'fecha' => today(),
            'totalCitas' => $citas->count(),
        ];
    }
}
