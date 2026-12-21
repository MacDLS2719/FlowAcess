<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Availability;
use App\Models\Appointment;
use App\Models\Customer;
use Carbon\Carbon;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class AgendaCalendario extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    protected static ?string $navigationLabel = 'Calendario de Agenda';
    protected static ?string $title = 'Calendario de Disponibilidad';
    protected static ?string $navigationGroup = 'Operaciones';
    protected static string $view = 'filament.pages.agenda-calendario';

    // =========================
    // CALENDARIO / VISTA
    // =========================
    public string $viewMode = 'month'; // 'month' | 'week'
    public int $currentMonth;
    public int $currentYear;
    public string $currentWeekStart; // Y-m-d (Domingo de la semana)

    // =========================
    // MODAL
    // =========================
    public $showModal = false;
    public ?Customer $customer = null;
    public ?Appointment $appointment = null;
    public ?Collection $histories = null;
    public $hasAppointment = false;

    public $editMode = false;

    public $EstadoGeneral;
    public $Observacion;

    public $appointmentStatus;
    public $appointmentNotes;
    public $appointmentDate;
    public $appointmentTime;

    public bool $rescheduleMode = false;
    public ?string $rescheduleDate = null;
    public ?int $rescheduleAvailabilityId = null;
    public array $availableDates = [];
    public array $availableTimes = [];

    // =========================
    // INIT
    // =========================
    public function mount(): void
    {
        $today = now()->startOfDay();
        $this->currentMonth = $today->month;
        $this->currentYear = $today->year;
        $this->currentWeekStart = $today->copy()->startOfWeek(Carbon::SUNDAY)->format('Y-m-d');

        $customerId = request()->integer('customer');

        if ($customerId > 0 && Customer::whereKey($customerId)->exists()) {
            $this->openModal($customerId, true);
        }
    }

    public function setViewMode(string $mode): void
    {
        if (! in_array($mode, ['month', 'week'], true)) {
            return;
        }

        $this->viewMode = $mode;

        if ($mode === 'week') {
            $anchor = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1);

            if ($this->currentYear === now()->year && $this->currentMonth === now()->month) {
                $anchor = now()->startOfDay();
            }

            $this->currentWeekStart = $anchor->copy()->startOfWeek(Carbon::SUNDAY)->format('Y-m-d');
        } else {
            $weekDate = Carbon::parse($this->currentWeekStart);
            $this->currentMonth = $weekDate->month;
            $this->currentYear = $weekDate->year;
        }
    }

    // =========================
    // CALENDARIO NAV
    // =========================
    public function prevPeriod(): void
    {
        if ($this->viewMode === 'week') {
            $start = Carbon::parse($this->currentWeekStart)->subWeek();
            $this->currentWeekStart = $start->format('Y-m-d');
            $this->currentMonth = $start->month;
            $this->currentYear = $start->year;
            return;
        }

        $date = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)->subMonth();
        $this->currentMonth = $date->month;
        $this->currentYear = $date->year;
    }

    public function nextPeriod(): void
    {
        if ($this->viewMode === 'week') {
            $start = Carbon::parse($this->currentWeekStart)->addWeek();
            $this->currentWeekStart = $start->format('Y-m-d');
            $this->currentMonth = $start->month;
            $this->currentYear = $start->year;
            return;
        }

        $date = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)->addMonth();
        $this->currentMonth = $date->month;
        $this->currentYear = $date->year;
    }

    public function goToToday(): void
    {
        $today = now()->startOfDay();
        $this->currentMonth = $today->month;
        $this->currentYear = $today->year;
        $this->currentWeekStart = $today->copy()->startOfWeek(Carbon::SUNDAY)->format('Y-m-d');
    }

    // =========================
    // VIEW DATA (CALENDARIO)
    // =========================
    protected function getViewData(): array
    {
        if ($this->viewMode === 'week') {
            $weekStart = Carbon::parse($this->currentWeekStart)->startOfDay();
            $weekEnd = $weekStart->copy()->addDays(6)->endOfDay();

            $availabilities = $this->fetchAvailabilities($weekStart->format('Y-m-d'), $weekEnd->format('Y-m-d'));

            $availabilitiesByDate = [];
            foreach ($availabilities as $availability) {
                $dateKey = Carbon::parse($availability->AvailableDate)->format('Y-m-d');
                $availabilitiesByDate[$dateKey][] = $availability;
            }

            $weekDays = [];
            for ($i = 0; $i < 7; $i++) {
                $dayCarbon = $weekStart->copy()->addDays($i);
                $dateKey = $dayCarbon->format('Y-m-d');

                $weekDays[] = [
                    'date' => $dateKey,
                    'dayNumber' => $dayCarbon->day,
                    'shortLabel' => ucfirst($dayCarbon->translatedFormat('D d/m')),
                    'isToday' => $dayCarbon->isToday(),
                    'availabilities' => $availabilitiesByDate[$dateKey] ?? [],
                ];
            }

            $weekEndDisplay = $weekStart->copy()->addDays(6);
            $periodTitle = $weekStart->month === $weekEndDisplay->month
                ? ucfirst($weekStart->translatedFormat('j')) . ' - ' . $weekEndDisplay->translatedFormat('j \d\e F Y')
                : ucfirst($weekStart->translatedFormat('j M')) . ' - ' . $weekEndDisplay->translatedFormat('j M Y');

            return [
                'periodTitle' => $periodTitle,
                'weekDays' => $weekDays,
                'daysInMonth' => 0,
                'firstDayOfWeek' => 0,
                'availabilitiesByDay' => [],
            ];
        }

        $startOfMonth = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1);
        $endOfMonth = $startOfMonth->copy()->endOfMonth();

        $availabilities = $this->fetchAvailabilities($startOfMonth->format('Y-m-d'), $endOfMonth->format('Y-m-d'));

        $availabilitiesByDay = [];

        foreach ($availabilities as $availability) {
            $day = Carbon::parse($availability->AvailableDate)->day;

            if (!isset($availabilitiesByDay[$day])) {
                $availabilitiesByDay[$day] = [];
            }

            $availabilitiesByDay[$day][] = $availability;
        }

        return [
            'periodTitle' => ucfirst($startOfMonth->translatedFormat('F Y')),
            'weekDays' => [],
            'daysInMonth' => $startOfMonth->daysInMonth,
            'firstDayOfWeek' => $startOfMonth->dayOfWeek,
            'availabilitiesByDay' => $availabilitiesByDay,
        ];
    }

    protected function fetchAvailabilities(string $startDate, string $endDate): Collection
    {
        return Availability::query()
            ->select(['IdAvailability', 'AvailableDate', 'AvailableTime', 'Status'])
            ->with([
                'appointments' => fn ($query) => $query
                    ->where('Status', '!=', 'Cancelada')
                    ->select([
                        'IdAppointment',
                        'IdAvailability',
                        'IdCustomer',
                        'Status',
                        'EstadoAgen',
                    ]),
                'appointments.customer' => fn ($query) => $query->select([
                    'IdCustomer',
                    'Nombre',
                    'Telefono',
                    'CodigoCustomer',
                    'EstadoGeneral',
                ]),
            ])
            ->whereBetween('AvailableDate', [$startDate, $endDate])
            ->orderBy('AvailableTime')
            ->get();
    }

    // =========================
    // OPEN MODAL (NUEVO FLUJO)
    // =========================
    public function openModal(int $customerId, bool $edit = false): void
    {
        $this->customer = Customer::findOrFail($customerId);

        $this->editMode = $edit;

        $this->EstadoGeneral = $this->customer->EstadoGeneral;
        $this->Observacion = '';

        // Historial
        $process = $this->customer->processes()->first();

        $this->histories = $process
            ? $process->histories()
                ->latest()
                ->get(['idHistory', 'idProcess', 'Estado', 'Observacion', 'created_at'])
            : new Collection();

        // Appointment
        $this->appointment = $this->customer->appointments()
            ->with('availability')
            ->latest()
            ->first();

        $this->hasAppointment = $this->appointment !== null;

        if ($this->appointment) {
            $this->appointmentStatus = $this->appointment->EstadoAgen ?? null;
            $this->appointmentNotes = $this->appointment->Notes ?? null;
            $this->appointmentDate = $this->appointment->availability?->AvailableDate instanceof \Carbon\Carbon
                ? $this->appointment->availability->AvailableDate->format('Y-m-d')
                : $this->appointment->availability?->AvailableDate;
            $this->appointmentTime = $this->appointment->availability?->AvailableTime;
        }

        $this->showModal = true;
    }

    // =========================
    // CLOSE MODAL
    // =========================
    public function closeModal(): void
    {
        $this->reset([
            'showModal',
            'customer',
            'appointment',
            'histories',
            'EstadoGeneral',
            'Observacion',
            'hasAppointment',
            'appointmentStatus',
            'appointmentNotes',
            'appointmentDate',
            'appointmentTime',
            'editMode',
            'rescheduleMode',
            'rescheduleDate',
            'rescheduleAvailabilityId',
            'availableDates',
            'availableTimes',
        ]);
    }

    // =========================
    // REAGENDAR CITA
    // =========================
    public function toggleReschedule(): void
    {
        $this->rescheduleMode = ! $this->rescheduleMode;
        $this->rescheduleDate = null;
        $this->rescheduleAvailabilityId = null;
        $this->availableTimes = [];

        if (! $this->rescheduleMode) {
            $this->availableDates = [];
            return;
        }

        $this->loadAvailableDates();
    }

    public function updatedRescheduleDate(?string $value): void
    {
        $this->rescheduleAvailabilityId = null;

        if (blank($value)) {
            $this->availableTimes = [];
            return;
        }

        $this->availableTimes = Availability::query()
            ->where('Status', 0)
            ->whereDate('AvailableDate', $value)
            ->orderBy('AvailableTime')
            ->get(['IdAvailability', 'AvailableTime'])
            ->mapWithKeys(fn ($slot) => [
                $slot->IdAvailability => Carbon::parse($slot->AvailableTime)->format('H:i'),
            ])
            ->toArray();
    }

    public function rescheduleAppointment(): void
    {
        if (! $this->appointment) {
            return;
        }

        $this->validate([
            'rescheduleDate' => ['required', 'date'],
            'rescheduleAvailabilityId' => ['required', 'integer'],
        ], [
            'rescheduleDate.required' => 'Selecciona una fecha disponible.',
            'rescheduleAvailabilityId.required' => 'Selecciona una hora disponible.',
        ]);

        $reagendada = DB::transaction(function (): bool {
            $newAvailability = Availability::query()
                ->whereKey($this->rescheduleAvailabilityId)
                ->lockForUpdate()
                ->first();

            if (! $newAvailability || $newAvailability->Status) {
                return false;
            }

            if ($this->appointment->IdAvailability) {
                Availability::query()
                    ->where('IdAvailability', $this->appointment->IdAvailability)
                    ->update(['Status' => 0]);
            }

            $newAvailability->update(['Status' => 1]);

            $this->appointment->update([
                'IdAvailability' => $newAvailability->IdAvailability,
                'Status' => 'Agendada',
                'EstadoAgen' => null,
                'Notes' => $this->appointmentNotes,
            ]);

            return true;
        });

        if (! $reagendada) {
            Notification::make()
                ->title('El horario seleccionado ya no está disponible')
                ->warning()
                ->send();

            $this->updatedRescheduleDate($this->rescheduleDate);
            return;
        }

        $this->appointment->refresh()->load('availability');

        $this->appointmentStatus = null;
        $this->appointmentDate = $this->appointment->availability?->AvailableDate instanceof Carbon
            ? $this->appointment->availability->AvailableDate->format('Y-m-d')
            : $this->appointment->availability?->AvailableDate;
        $this->appointmentTime = $this->appointment->availability?->AvailableTime;

        $this->rescheduleMode = false;
        $this->rescheduleDate = null;
        $this->rescheduleAvailabilityId = null;
        $this->availableDates = [];
        $this->availableTimes = [];

        Notification::make()
            ->title('Cita reagendada correctamente')
            ->success()
            ->send();
    }

    protected function loadAvailableDates(): void
    {
        $this->availableDates = Availability::query()
            ->where('Status', 0)
            ->whereDate('AvailableDate', '>=', today())
            ->orderBy('AvailableDate')
            ->pluck('AvailableDate')
            ->mapWithKeys(function ($date) {
                $parsed = $date instanceof Carbon ? $date : Carbon::parse($date);
                return [$parsed->format('Y-m-d') => $parsed->format('d/m/Y')];
            })
            ->toArray();
    }

    // =========================
    // SAVE CHANGES
    // =========================
    public function save(): void
    {
        if (! $this->customer) {
            return;
        }

        $userId = auth()->id();

        $this->customer->update([
            'EstadoGeneral' => $this->EstadoGeneral,
        ]);

        $process = $this->customer->processes()->first();

        if (! $process) {
            $process = $this->customer->processes()->create([
                'EstadoActual' => $this->EstadoGeneral,
                'FechaInicio' => now(),
            ]);
        } else {
            $process->update([
                'EstadoActual' => $this->EstadoGeneral,
            ]);
        }

        if ($this->EstadoGeneral === 'Entregado') {
            $process->update([
                'FechaCierre' => now(),
            ]);
        }

        $process->histories()->create([
            'idUser' => $userId,
            'Estado' => $this->EstadoGeneral,
            'Observacion' => $this->Observacion,
        ]);

        if ($this->appointment) {

            $status = $this->appointment->Status;

            if ($this->appointmentStatus === 'No Asistio') {
                $status = 'Reagendar';
            } elseif ($this->appointmentStatus === 'Cancelada') {
                $status = 'Cancelada';

                if ($this->appointment->IdAvailability) {
                    Availability::query()
                        ->where('IdAvailability', $this->appointment->IdAvailability)
                        ->update(['Status' => 0]);
                }
            }

            $this->appointment->update([
                'EstadoAgen' => $this->appointmentStatus,
                'Status' => $status,
                'Notes' => $this->appointmentNotes,
            ]);
        }

        Notification::make()
            ->title('Cambios guardados correctamente')
            ->success()
            ->send();

        $this->closeModal();
    }
}