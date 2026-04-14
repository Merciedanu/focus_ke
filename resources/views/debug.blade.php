<!DOCTYPE html>
<html>

<head>
    <title>Debug Information - FOCUS Kenya</title>
    <style>
        body {
            font-family: monospace;
            background: #0f172a;
            color: white;
            padding: 20px;
        }

        h1 {
            color: #f97316;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #334155;
        }

        th {
            background: #1e293b;
            color: #f97316;
        }

        tr:hover {
            background: #1e293b;
        }

        .success {
            color: #22c55e;
        }

        .error {
            color: #ef4444;
        }
    </style>
</head>

<body>
    <h1>🔧 FOCUS Kenya Debug Information</h1>
    <table>
        <thead>
            <tr>
                <th>Setting</th>
                <th>Value</th>
            </tr>
        </thead>
        <tbody>
            @foreach($debugInfo as $key => $value)
            <tr>
                <td>{{ $key }}</td>
                <td class="{{ str_contains($value, 'Connected') || str_contains($value, 'Yes') ? 'success' : '' }}">{{ $value }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>