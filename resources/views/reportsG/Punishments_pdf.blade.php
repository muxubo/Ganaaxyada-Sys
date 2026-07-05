<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <title>Punishments Report</title>
    <style>
        body { font-family: Arial, sans-serif; color: #2c3e50; font-size: 12px; margin: 0; }
        .header { border-bottom: 2px solid #c53030; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 20px; font-weight: bold; color: #742a2a; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background-color: #c53030; color: white; padding: 8px; text-align: left; }
        td { padding: 8px; border: 1px solid #e2e8f0; }
        tr:nth-child(even) { background-color: #f7fafc; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Punishments & Sentences Report</div>
        <div><strong>Muddada:</strong> {{ $start_date }} ilaa {{ $end_date }}</div>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nooca Ciqaabta (Punishment Type)</th>
                <th>Muddada ama Ganaaxa</th>
            </tr>
        </thead>
        <tbody>
            @foreach($punishments as $punishment)
            <tr>
                <td>{{ $punishment->id }}</td>
                <td>{{ $punishment->type }}</td>
                <td>{{ $punishment->amount_or_duration }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>