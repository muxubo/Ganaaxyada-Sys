<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <title>Places Report</title>
    <style>
        body { font-family: Arial, sans-serif; color: #2c3e50; font-size: 12px; margin: 0; }
        .header { border-bottom: 2px solid #2b6cb0; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 20px; font-weight: bold; color: #1a365d; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background-color: #2b6cb0; color: white; padding: 8px; text-align: left; }
        td { padding: 8px; border: 1px solid #e2e8f0; }
        tr:nth-child(even) { background-color: #f7fafc; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Places Security Report</div>
        <div><strong>Muddada:</strong> {{ $start_date }} ilaa {{ $end_date }}</div>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Magaca Goobta (Place Name)</th>
                <th>Nooca Goobta</th>
                <th>Xaaladda (Status)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($places as $place)
            <tr>
                <td>{{ $place->id }}</td>
                <td>{{ $place->name }}</td>
                <td>{{ $place->type }}</td>
                <td>{{ $place->status }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>