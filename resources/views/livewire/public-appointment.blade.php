<div>

    <style>
        [x-cloak] {
            display: none !important;
        }

        body[data-theme="dark"] .flow-card{
            background:#1F2937 !important;
            color:white !important;
        }
        body[data-theme="dark"] .flow-card input,
        body[data-theme="dark"] .flow-card select{
            background:#374151;
            color:white;
            border:1px solid #4B5563;
        }
        body[data-theme="dark"] .flow-card input::placeholder{
            color:#D1D5DB;
        }
        body[data-theme="dark"] .flow-modal{
            background:#1F2937 !important;
            color:white;
        }
        body[data-theme="dark"] .flow-close{
            background:#4B5563 !important;
            color: white !important;
        }
        body[data-theme="dark"] label{
            color:white;
        }
        body[data-theme="dark"] .flow-card,
        body[data-theme="dark"] .flow-modal{
            color:#F9FAFB !important;
        }
        body[data-theme="dark"] .flow-card h1,
        body[data-theme="dark"] .flow-card h2,
        body[data-theme="dark"] .flow-card h3,
        body[data-theme="dark"] .flow-card p,
        body[data-theme="dark"] .flow-card label{
            color:#F9FAFB !important;
        }
        body[data-theme="dark"] .flow-modal h1,
        body[data-theme="dark"] .flow-modal h2,
        body[data-theme="dark"] .flow-modal h3,
        body[data-theme="dark"] .flow-modal p{
            color:#F9FAFB !important;
        }
        .flow-modal-title{
            color:#111827;
            margin-bottom:15px;
        }
        body[data-theme="dark"] .flow-modal-title{
            color:#F9FAFB;
        }
        .flow-btn {
            background:#0891b2;
            color:white;
            transition:.3s;
        }
        .flow-btn:hover {
            background:#0e7490;
        }
        .flow-info-box {
            background: #ecfeff;
            border: 1px solid #a5f3fc;
            color: #155e75;
        }
        body[data-theme="dark"] .flow-info-box {
            background: #374151;
            border: 1px solid #4B5563;
            color: #F9FAFB;
        }
        .flow-select-btn {
            background: white;
            color: inherit;
            border: 1px solid #d1d5db;
        }
        .flow-select-btn.active {
            background: #0891b2 !important;
            color: white !important;
            border-color: #0891b2 !important;
        }
        body[data-theme="dark"] .flow-select-btn:not(.active) {
            background: #374151;
            color: white;
            border-color: #4B5563;
        }
        .flow-calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 6px;
        }
        .flow-calendar-weekday {
            text-align: center;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            padding: 8px 4px;
            color: #6b7280;
        }
        body[data-theme="dark"] .flow-calendar-weekday {
            color: #9ca3af;
        }
        .flow-calendar-day {
            min-height: 68px;
            border-radius: 10px;
            padding: 8px 4px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            border: 1px solid #e5e7eb;
            background: #ffffff;
            transition: .2s;
        }
        .flow-calendar-day.available {
            border-color: #0891b2;
            background: #ecfeff;
            color: #0e7490;
            cursor: pointer;
        }
        .flow-calendar-day.available:hover {
            background: #0891b2;
            color: #ffffff;
        }
        .flow-calendar-day.disabled {
            background: #f3f4f6;
            color: #9ca3af;
            border-color: #e5e7eb;
            opacity: 0.55;
            cursor: not-allowed;
        }
        .flow-calendar-day.today {
            box-shadow: inset 0 0 0 2px #0891b2;
        }
        body[data-theme="dark"] .flow-calendar-day {
            background: #1f2937;
            border-color: #374151;
            color: #9ca3af;
        }
        body[data-theme="dark"] .flow-calendar-day.available {
            background: rgba(8, 145, 178, 0.22);
            border-color: #06b6d4;
            color: #67e8f9;
        }
        body[data-theme="dark"] .flow-calendar-day.available:hover {
            background: #0891b2;
            color: #ffffff;
        }
        body[data-theme="dark"] .flow-calendar-day.disabled {
            background: #111827;
            border-color: #374151;
            color: #6b7280;
        }
        .flow-nav-btn {
            padding: 6px 12px;
            border-radius: 8px;
            border: 1px solid #d1d5db;
            background: #ffffff;
            color: #374151;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
        }
        .flow-nav-btn:disabled {
            opacity: 0.4;
            cursor: not-allowed;
        }
        body[data-theme="dark"] .flow-nav-btn {
            background: #374151;
            border-color: #4b5563;
            color: #f9fafb;
        }
        .flow-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 999999;
            padding: 20px;
        }
    </style>

    <div
        class="flow-card"
        style="
            background:white;
            padding:30px;
            border-radius:15px;
            box-shadow:0 10px 30px rgba(0,0,0,.12);
            transition:.3s;
            max-width: 800px;
            margin: 0 auto;
        "
    >
        <h2 style="margin-bottom:10px;text-align:center; font-size: 1.5rem; font-weight: bold;">
            Martina’s Closets
        </h2>
        <p style="text-align:center; margin-bottom: 25px; color: #6b7280;">
            {{ __('appointment.portal_title') }}
        </p>

        {{-- SUCCESS --}}
        @if (session()->has('success'))
            <div style="margin-bottom: 20px; padding: 15px; border-radius: 10px; background: #d1fae5; color: #065f46; border: 1px solid #a7f3d0;">
                {{ session('success') }}
            </div>
        @endif

        {{-- ================= VALIDACIÓN ================= --}}
        @if (!$mostrarAgenda)
            <div style="text-align: center;">
                <h3 style="font-size: 1.25rem; font-weight: bold; margin-bottom: 10px;">{{ __('appointment.welcome') }}</h3>
                <p style="color: #6b7280; margin-bottom: 20px;">{{ __('appointment.enter_code') }}</p>

                <input
                    type="text"
                    wire:model="codigo"
                    placeholder="{{ __('appointment.placeholder_code') }}"
                    style="
                        width:100%;
                        padding:12px;
                        border-radius:10px;
                        border:1px solid #d1d5db;
                        margin-bottom:10px;
                        box-sizing:border-box;
                    "
                >

                @error('codigo')
                    <small style="color:#ef4444; display: block; text-align: left; margin-bottom: 10px;">{{ $message }}</small>
                @enderror

                <button
                    wire:click="validarCodigo"
                    class="flow-btn"
                    style="
                        width:100%;
                        padding:14px;
                        border:none;
                        border-radius:10px;
                        font-weight:bold;
                        cursor:pointer;
                    "
                >
                    {{ __('appointment.validate_btn') }}
                </button>
            </div>
        @endif

        {{-- ================= AGENDA ================= --}}
        @if ($mostrarAgenda && $customer)
            <div x-data="{ modalDia: null, horarioSeleccionado: null }">
            {{-- INFO CLIENTE --}}
            <div class="flow-info-box" style="margin-bottom: 20px; padding: 20px; border-radius: 10px;">
                <h3 style="font-weight: bold; margin-bottom: 15px;">{{ __('appointment.your_info') }}</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 15px; font-size: 0.875rem;">
                    <div><b>{{ __('appointment.name') }}:</b><br>{{ $customer->Nombre }}</div>
                    <div><b>{{ __('appointment.phone') }}:</b><br>{{ $customer->Telefono }}</div>
                    <div><b>{{ __('appointment.code') }}:</b><br>{{ $customer->CodigoCustomer }}</div>
                    <div><b>{{ __('appointment.type') }}:</b><br>{{ $customer->Tipo }}</div>
                </div>
            </div>

            {{-- CALENDARIO --}}
            <div style="margin-bottom: 10px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 15px; gap: 10px;">
                    <h3 style="font-weight: bold; margin: 0;">{{ __('appointment.select_date') }}</h3>

                    <div style="display: flex; align-items: center; gap: 8px;">
                        <button
                            type="button"
                            wire:click="prevMonth"
                            x-on:click="modalDia = null; horarioSeleccionado = null"
                            class="flow-nav-btn"
                            @if(!$canGoPrev) disabled @endif
                        >
                            ←
                        </button>

                        <span style="font-weight: 700; min-width: 130px; text-align: center; text-transform: capitalize;">
                            {{ $monthName }}
                        </span>

                        <button
                            type="button"
                            wire:click="nextMonth"
                            x-on:click="modalDia = null; horarioSeleccionado = null"
                            class="flow-nav-btn"
                        >
                            →
                        </button>
                    </div>
                </div>

                <div class="flow-calendar-grid">
                    @foreach(['Dom', 'Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb'] as $weekday)
                        <div class="flow-calendar-weekday">{{ $weekday }}</div>
                    @endforeach

                    @for($i = 0; $i < $firstDayOfWeek; $i++)
                        <div></div>
                    @endfor

                    @foreach($calendarDays as $dayInfo)
                        @if($dayInfo['hasAvailability'])
                            <button
                                type="button"
                                x-on:click="modalDia = @js($dayInfo); horarioSeleccionado = null"
                                class="flow-calendar-day available {{ $dayInfo['isToday'] ? 'today' : '' }}"
                            >
                                <span style="font-weight: 700; font-size: 1rem;">{{ $dayInfo['day'] }}</span>
                                <span style="font-size: 0.7rem; font-weight: 600;">
                                    {{ count($dayInfo['slots']) }} disp.
                                </span>
                            </button>
                        @else
                            <button
                                type="button"
                                disabled
                                class="flow-calendar-day disabled {{ $dayInfo['isToday'] ? 'today' : '' }}"
                            >
                                <span style="font-weight: 700; font-size: 1rem;">{{ $dayInfo['day'] }}</span>
                                <span style="font-size: 0.65rem;">
                                    {{ $dayInfo['isPast'] ? 'Pasado' : 'Sin cupo' }}
                                </span>
                            </button>
                        @endif
                    @endforeach

                    @for($i = 0; $i < $remainingCells; $i++)
                        <div></div>
                    @endfor
                </div>
            </div>

            {{-- MODAL HORARIOS DISPONIBLES --}}
            <div
                x-cloak
                x-show="modalDia !== null"
                class="flow-modal-overlay"
            >
                <div
                    class="flow-modal"
                    x-on:click.outside="modalDia = null; horarioSeleccionado = null"
                    style="
                        width: 100%;
                        max-width: 460px;
                        max-height: 90vh;
                        overflow-y: auto;
                        margin: 0 auto;
                        background:white;
                        border-radius:15px;
                        padding:25px;
                        box-shadow:0 20px 50px rgba(0,0,0,.25);
                    "
                >
                    <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:10px;">
                        <h3 class="flow-modal-title" style="font-size: 1.15rem; font-weight: bold; margin:0;">
                            {{ __('appointment.select_time') }}
                        </h3>

                        <button
                            type="button"
                            x-on:click="modalDia = null; horarioSeleccionado = null"
                            class="flow-close"
                            style="border:none; background:#f3f4f6; color:#374151; width:32px; height:32px; border-radius:8px; cursor:pointer; font-weight:bold;"
                        >
                            ✖
                        </button>
                    </div>

                    <p style="font-size: 0.9rem; color: #6b7280; margin-bottom: 18px;" x-text="modalDia?.label"></p>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(90px, 1fr)); gap: 10px; margin-bottom: 20px;">
                        <template x-for="horario in (modalDia?.slots ?? [])" :key="horario.id">
                            <button
                                type="button"
                                x-on:click="horarioSeleccionado = horario.id"
                                class="flow-select-btn"
                                :class="{ 'active': horarioSeleccionado === horario.id }"
                                style="
                                    padding: 12px;
                                    border-radius: 10px;
                                    cursor: pointer;
                                    font-weight: 600;
                                    transition: .2s;
                                "
                                x-text="horario.label"
                            ></button>
                        </template>
                    </div>

                    @error('horario')
                        <small style="color:#ef4444; display: block; margin-bottom: 12px;">{{ $message }}</small>
                    @enderror

                    <div style="display: flex; gap: 10px;">
                        <button
                            type="button"
                            x-on:click="modalDia = null; horarioSeleccionado = null"
                            class="flow-close"
                            style="flex: 1; padding: 12px; background: #f3f4f6; color: #374151; border: none; border-radius: 10px; font-weight: 600; cursor: pointer;"
                        >
                            {{ __('appointment.close') }}
                        </button>

                        <button
                            type="button"
                            x-show="horarioSeleccionado !== null"
                            x-on:click="$wire.guardarCita(horarioSeleccionado)"
                            wire:loading.attr="disabled"
                            wire:target="guardarCita"
                            class="flow-btn"
                            style="
                                flex: 2;
                                padding: 12px;
                                border: none;
                                border-radius: 10px;
                                font-weight: bold;
                                cursor: pointer;
                            "
                        >
                            {{ __('appointment.confirm_btn') }}
                        </button>
                    </div>
                </div>
            </div>
            </div>
        @endif

    </div>

    @if($showModal)
        <div
            style="
                position:fixed;
                inset:0;
                background:rgba(0,0,0,.7);
                display:flex;
                align-items:center;
                justify-content:center;
                z-index:999999;
            "
        >
        <div
            class="flow-modal"
            style="
                width: 100%;
                max-width: 400px;
                background:white;
                border-radius:15px;
                padding:30px;
                text-align:center;
                transition:.3s;
                margin: 0 20px;
            "
        >
            <div style="width: 60px; height: 60px; background: #d1fae5; color: #059669; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 24px; margin: 0 auto 15px;">
                ✔
            </div>

            <h2 class="flow-modal-title" style="font-size: 1.25rem; font-weight: bold;">
                {{ __('appointment.confirmed_title') }}
            </h2>

            <div style="background: rgba(8, 145, 178, 0.1); border: 1px solid #0891b2; border-radius: 10px; padding: 15px; margin-bottom: 20px; text-align: left;">
                <p style="margin-bottom: 5px;"><b>{{ __('appointment.name') }}:</b> <span>{{ $confirmData['nombre'] ?? '' }}</span></p>
                <p style="margin-bottom: 5px;"><b>{{ __('appointment.code') }}:</b> <span>{{ $confirmData['codigo'] ?? '' }}</span></p>
                <p style="margin-bottom: 5px;"><b>{{ __('appointment.date') }}:</b> <span>{{ $confirmData['fecha'] ?? '' }}</span></p>
                <p style="margin-bottom: 0;"><b>{{ __('appointment.time') }}:</b> <span>{{ $confirmData['hora'] ?? '' }}</span></p>
            </div>

            {{-- ADVERTENCIA COMPROBANTE --}}
            <div style="background: #fee2e2; border: 1px solid #f87171; border-radius: 10px; padding: 12px; margin-bottom: 20px; color: #b91c1c; font-size: 0.875rem;">
                <strong>{{ __('appointment.warning_title') }}</strong><br>
                {{ __('appointment.warning_text') }}
            </div>

            <div style="display: flex; flex-direction: column; gap: 10px;">
                <a
                    style="display: block; padding: 12px; background: #25D366; color: white; border-radius: 10px; text-decoration: none; font-weight: bold;"
                    href="https://wa.me/?text=📅 Cita confirmada%0ACliente: {{ urlencode($confirmData['nombre'] ?? '') }}%0ACódigo: {{ urlencode($confirmData['codigo'] ?? '') }}%0AFecha: {{ urlencode($confirmData['fecha'] ?? '') }}%0AHora: {{ urlencode($confirmData['hora'] ?? '') }}"
                    target="_blank"
                >
                    {{ __('appointment.share_wa') }}
                </a>

                <a
                    style="display: block; padding: 12px; background: #EA4335; color: white; border-radius: 10px; text-decoration: none; font-weight: bold;"
                    href="mailto:?subject=Confirmación de Cita - FlowAccess&body=Hola, mi cita ha sido confirmada.%0A%0ANombre: {{ urlencode($confirmData['nombre'] ?? '') }}%0ACódigo: {{ urlencode($confirmData['codigo'] ?? '') }}%0AFecha: {{ urlencode($confirmData['fecha'] ?? '') }}%0AHora: {{ urlencode($confirmData['hora'] ?? '') }}"
                >
                    {{ __('appointment.share_email') }}
                </a>

                <button
                    onclick="window.print()"
                    style="width: 100%; padding: 12px; background: #374151; color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer;"
                >
                    {{ __('appointment.print') }}
                </button>

                <button
                    wire:click="$set('showModal', false)"
                    class="flow-close"
                    style="width: 100%; padding: 12px; background: #f3f4f6; color: #374151; border: none; border-radius: 10px; cursor: pointer; margin-top: 5px;"
                >
                    {{ __('appointment.close') }}
                </button>
            </div>
        </div>
    </div>
    @endif
    @if($showAlreadyScheduledModal)
        <div
            style="
                position:fixed;
                inset:0;
                background:rgba(0,0,0,.75);
                display:flex;
                align-items:center;
                justify-content:center;
                z-index:999999;
                padding:20px;
            "
        >
            <div
                class="flow-modal"
                style="
                    width:100%;
                    max-width:500px;
                    background:white;
                    border-radius:18px;
                    padding:35px;
                    text-align:center;
                    box-shadow:0 20px 50px rgba(0,0,0,.25);
                "
            >

                {{-- ICONO --}}
                <div
                    style="
                        width:75px;
                        height:75px;
                        background:#cffafe;
                        color:#0e7490;
                        border-radius:50%;
                        display:flex;
                        align-items:center;
                        justify-content:center;
                        font-size:34px;
                        margin:0 auto 20px;
                    "
                >
                    !
                </div>

                {{-- TITULO --}}
                <h2
                    class="flow-modal-title"
                    style="
                        font-size:1.6rem;
                        font-weight:bold;
                        margin-bottom:15px;
                    "
                >
                    {{ __('appointment.already_scheduled_title') }}
                </h2>

                {{-- MENSAJE --}}
                <p
                    style="
                        font-size:1.1rem;
                        line-height:1.6;
                        color:#6b7280;
                        margin-bottom:25px;
                    "
                >
                    {{ __('appointment.already_scheduled_message') }}
                </p>

                {{-- BOTÓN --}}
                <button
                    wire:click="$set('showAlreadyScheduledModal', false)"
                    class="flow-btn"
                    style="
                        width:100%;
                        padding:14px;
                        border:none;
                        border-radius:10px;
                        font-weight:bold;
                        font-size:1rem;
                        cursor:pointer;
                    "
                >
                    {{ __('appointment.close') }}
                </button>

            </div>
        </div>
    @endif
</div>