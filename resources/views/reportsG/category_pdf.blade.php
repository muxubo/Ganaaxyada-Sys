<!DOCTYPE html>
<html lang="so">
<head>
    <meta charset="UTF-8">
    <title>Category Report</title>
    <style>
        body { font-family: Arial, sans-serif; color: #2c3e50; font-size: 12px; margin: 0; }
        .header { border-bottom: 2px solid #b7791f; padding-bottom: 10px; margin-bottom: 20px; }
        .title { font-size: 20px; font-weight: bold; color: #744210; text-transform: uppercase; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background-color: #b7791f; color: white; padding: 8px; text-align: left; }
        td { padding: 8px; border: 1px solid #e2e8f0; }
        tr:nth-child(even) { background-color: #f7fafc; }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Category Incident Report</div>
        <div><strong>Muddada:</strong> {{ $start_date }} ilaa {{ $end_date }}</div>
    </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Qaybta (Category Name)</th>
                <th>Sharaxaadda (Description)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
            <tr>
                <td>{{ $category->id }}</td>
                <td>{{ $category->name }}</td>
                <td>{{ $category->description }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>