<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Customer;
use App\Models\Appointment;
use App\Models\Availability;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class PublicAppointment extends Component
{
    public $codigo;
    public $customer;
    public $mostrarAgenda = false;
    public $modoReagendar = false;
    public $appointmentActual;
    public $showModal = false;
    public $showAlreadyScheduledModal = false;
    public $confirmData = [];
    public int $currentMonth;
    public int $currentYear;

    public function mount(): void
    {
        $this->currentMonth = now()->month;
        $this->currentYear = now()->year;
    }

    public function prevMonth(): void
    {
        $date = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)->subMonth();
        $currentStart = now()->startOfMonth();

        if ($date->lt($currentStart)) {
            return;
        }

        $this->currentMonth = $date->month;
        $this->currentYear = $date->year;
    }

    public function nextMonth(): void
    {
        $date = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1)->addMonth();
        $this->currentMonth = $date->month;
        $this->currentYear = $date->year;
    }

    public function validarCodigo()
    {
        $this->customer = Customer::where('CodigoCustomer', $this->codigo)->first();

        if (! $this->customer) {
            $this->addError('codigo', 'Código no encontrado.');
            return;
        }

        $this->appointmentActual = Appointment::where('IdCustomer', $this->customer->IdCustomer)
            ->latest()
            ->first();

        // =========================
        // NO TIENE CITA
        // =========================
        if (! $this->appointmentActual) {
            $this->mostrarAgenda = true;
            return;
        }

        // =========================
        // PUEDE REAGENDAR
        // =========================
        if ($this->appointmentActual->Status === 'Reagendar') {
            $this->modoReagendar = true;
            $this->mostrarAgenda = true;
            return;
        }

        // =========================
        // BLOQUEO
        // =========================
        if ($this->appointmentActual->Status === 'Agendada') {
            $this->showAlreadyScheduledModal = true;
            return;
        }

        // Cancelada → permite nueva cita
        if ($this->appointmentActual->Status === 'Cancelada') {
            $this->mostrarAgenda = true;
            return;
        }
    }

    public function guardarCita(int $availabilityId)
    {
        $availability = Availability::find($availabilityId);

        if (! $availability || $availability->Status == 1 || $availability->AvailableDate->lt(today())) {
            $this->addError('horario', 'Horario no disponible.');
            return;
        }

        // =========================
        // REAGENDAR (EDITA EXISTENTE)
        // =========================
        if ($this->modoReagendar && $this->appointmentActual) {

            // liberar anterior horario
            Availability::where('IdAvailability', $this->appointmentActual->IdAvailability)
                ->update(['Status' => 0]);

            $this->appointmentActual->update([
                'IdAvailability' => $availability->IdAvailability,
                'Status' => 'Agendada',
                'Notes' => null,
            ]);

        } else {

            // =========================
            // NUEVA CITA
            // =========================
            Appointment::create([
                'IdCustomer' => $this->customer->IdCustomer,
                'IdAvailability' => $availability->IdAvailability,
                'Status' => 'Agendada',
                'Notes' => null,
            ]);
        }

        // bloquear nuevo horario
        $availability->update([
            'Status' => 1,
        ]);

        $this->confirmData = [
            'nombre' => $this->customer->Nombre,
            'codigo' => $this->customer->CodigoCustomer,
            'fecha' => \Carbon\Carbon::parse($availability->AvailableDate)->format('Y-m-d'),
            'hora' => \Carbon\Carbon::parse($availability->AvailableTime)->format('H:i')
        ];
        $this->showModal = true;

        $this->reset(['mostrarAgenda', 'modoReagendar']);
    }

    public function render()
    {
        $startOfMonth = Carbon::createFromDate($this->currentYear, $this->currentMonth, 1);
        $endOfMonth = $startOfMonth->copy()->endOfMonth();
        $today = today();

        $calendarDays = [];
        $firstDayOfWeek = $startOfMonth->dayOfWeek;
        $totalCells = $firstDayOfWeek + $startOfMonth->daysInMonth;
        $remainingCells = $totalCells % 7 === 0 ? 0 : 7 - ($totalCells % 7);

        if ($this->mostrarAgenda && $this->customer) {
            $slotsByDate = Availability::where('Status', 0)
                ->whereDate('AvailableDate', '>=', $today->format('Y-m-d'))
                ->whereBetween('AvailableDate', [
                    $startOfMonth->format('Y-m-d'),
                    $endOfMonth->format('Y-m-d'),
                ])
                ->orderBy('AvailableDate')
                ->orderBy('AvailableTime')
                ->get(['IdAvailability', 'AvailableDate', 'AvailableTime'])
                ->groupBy(fn (Availability $availability) => $availability->AvailableDate->format('Y-m-d'))
                ->map(fn (Collection $slots) => $slots->map(fn (Availability $availability) => [
                    'id' => $availability->IdAvailability,
                    'label' => Carbon::parse($availability->AvailableTime)->format('H:i'),
                ])->values()->all());

            for ($day = 1; $day <= $startOfMonth->daysInMonth; $day++) {
                $date = Carbon::createFromDate($this->currentYear, $this->currentMonth, $day);
                $dateKey = $date->format('Y-m-d');
                $isPast = $date->lt($today);
                $slots = $isPast ? [] : ($slotsByDate->get($dateKey) ?? []);

                $calendarDays[] = [
                    'day' => $day,
                    'date' => $dateKey,
                    'label' => ucfirst($date->translatedFormat('l, d \d\e F \d\e Y')),
                    'isPast' => $isPast,
                    'isToday' => $date->isToday(),
                    'slots' => $slots,
                    'hasAvailability' => ! $isPast && count($slots) > 0,
                ];
            }
        }

        return view('livewire.public-appointment', [
            'monthName' => ucfirst($startOfMonth->translatedFormat('F Y')),
            'canGoPrev' => $startOfMonth->gt($today->copy()->startOfMonth()),
            'firstDayOfWeek' => $firstDayOfWeek,
            'remainingCells' => $remainingCells,
            'calendarDays' => $calendarDays,
        ])
        ->layout('appointment');
    }
}