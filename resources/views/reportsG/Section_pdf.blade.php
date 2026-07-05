<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <title>Sections Report</title>
    <style>
        body { font-family: Arial, sans-serif; color: #2c3e50; font-size: 12px; margin: 0; }
        .header { border-bottom: 2px solid #2d3748; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 20px; font-weight: bold; color: #1a202c; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background-color: #2d3748; color: white; padding: 8px; text-align: left; }
        td { padding: 8px; border: 1px solid #e2e8f0; }
        tr:nth-child(even) { background-color: #f7fafc; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Sections Report</div>
        <div><strong>Muddada:</strong> {{ $start_date }} ilaa {{ $end_date }}</div>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Magaca Qaybta (Section Name)</th>
                <th>Sharaxaadda Qaybta</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sections as $section)
            <tr>
                <td>{{ $section->id }}</td>
                <td>{{ $section->name }}</td>
                <td>{{ $section->description }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>