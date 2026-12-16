<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f0f0f0;
            font-weight: bold;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        .badge {
            padding: 3px 6px;
            border-radius: 4px;
            color: #fff;
            font-size: 10px;
        }

        .success { background: #28a745; }
        .danger { background: #dc3545; }
        .warning { background: #ffc107; color: #000; }
        .info { background: #007bff; }
    </style>
</head>

<body>

<h2>Reporte de Clientes</h2>

<table>
    <thead>
        <tr>
            <th>Código</th>
            <th>Cliente</th>
            <th>Teléfono</th>
            <th>Estado Cliente</th>
            <th>Estado Proceso</th>
            <th>Fecha Creación</th>
            <th>Fecha Modificación</th>
        </tr>
    </thead>

    <tbody>
        @foreach($data as $item)
            <tr>
                <td>{{ $item['Codigo'] ?? '-' }}</td>
                <td>{{ $item['Cliente'] ?? '-' }}</td>
                <td>{{ $item['Telefono'] ?? '-' }}</td>

                <td>
                    <span class="badge {{ ($item['Estado Cliente'] ?? '') === 'Pago' ? 'success' : 'danger' }}">
                        {{ $item['Estado Cliente'] ?? '-' }}
                    </span>
                </td>

                <td>
                    @php
                        $estadoProceso = $item['Estado Proceso'] ?? '-';
                    @endphp
                    <span class="badge
                        {{ $estadoProceso === 'Entregado' ? 'success' :
                           (in_array($estadoProceso, ['En Proceso', 'Proceso']) ? 'info' : 'warning') }}">
                        {{ $estadoProceso }}
                    </span>
                </td>

                <td>{{ $item['Fecha Creacion'] ?? '-' }}</td>
                <td>{{ $item['Fecha Modificacion'] ?? '-' }}</td>
            </tr>
        @endforeach
    </tbody>

</table>

</body>
</html>