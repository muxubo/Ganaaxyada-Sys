<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Punishments Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        #customers {
            font-family: Arial, Helvetica, sans-serif;
            border-collapse: collapse;
            width: 100%;
            margin-top: 20px;
        }

        #customers th, #customers td {
            border: 1px solid #ddd;
            padding: 8px;
            font-size: 11px;
        }

        #customers tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        #customers th {
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            color: black;
        }
        .thead {
           font-size: 12px;
           font-weight: bold;
        }
    </style>
</head>

<body>

<div id="banner">
    <img src="{{ public_path('upload/banner.png') }}" style="width: 100%; height: 70px;" alt="Header Image">
</div>

<table id="customers" style="margin-top: 5px; width: 100%;">
    <tr>
        <td style="font-size: 14px; text-align: center; font-weight: bold;"> 
            Punishments & Violations Report
        </td>
    </tr>
</table>

<div style="width: 100%; margin-top: 10px;">
    <div style="float: left; font-size: 13px;">
        <strong>From:</strong> {{ \Carbon\Carbon::parse($start_date)->format('d M Y') }} <br>
        <strong>To:</strong> {{ \Carbon\Carbon::parse($end_date)->format('d M Y') }}
    </div>
    <div style="float: right; text-align: right; font-size: 13px;">
        <strong>Printed Date:</strong> {{ date("d F Y") }}
    </div>
</div>

<br><br><br>
<hr style="margin-top: 15px;">

<table id="customers">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th class="thead" width="5%">SL</th>
            <th class="thead">Punishment Type</th>
            <th class="thead">Reason / Details</th>
            <th class="thead" width="15%">Date Given</th>
        </tr>
    </thead>
    <tbody>
        @if(isset($reports) && count($reports) > 0)
            @php $i = 1; @endphp
            @foreach($reports as $report)
                <tr>
                    <td>{{ $i++ }}</td>
                    <td>{{ $report->type ?? 'N/A' }}</td>
                    <td>{{ $report->reason ?? 'No reason specified' }}</td>
                    <td>{{ \Carbon\Carbon::parse($report->date)->format('d M Y') }}</td>
                </tr>
            @endforeach
        @else
            <tr>
                <td colspan="4" style="text-align: center; padding: 15px; color: red; font-size: 13px; font-weight: bold;">
                    No punishment reports found between these dates.
                </td>
            </tr>
        @endif
    </tbody>
</table>

</body>
</html>