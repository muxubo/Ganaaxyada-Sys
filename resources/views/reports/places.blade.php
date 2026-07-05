<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Places Report</title>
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
            background-color: #e2e2e2;
            color: black;
            font-weight: bold;
        }
        #customers .thead {
           font-size: 12px;
        }
    </style>
</head>

<body>

<div id="banner">
    <img src="{{ public_path('upload/banner.png') }}" style="width: 100%; height: 70px;" alt="Header Image">
</div>

<table id="customers" style="margin-top: 5px; width: 100%;">
    <tr>
        <td style="font-size: 14px; text-align: center; font-weight: bold; padding: 10px;"> 
            {{ $forumData->name ?? 'General Places Report' }}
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
        <tr style="font-weight: bold; background-color: #e2e2e2;">
            <td colspan="4" style="text-align: center; font-size: 14px; padding: 10px;">Places Registration Report</td>
        </tr>
        <tr>
            <th class="thead" width="5%">SL</th>
            <th class="thead">Place Name (Goobta)</th>
            <th class="thead">Status (Xaaladda)</th>
            <th class="thead" width="25%">Created At (Taariikhda)</th>
        </tr>
    </thead>
    <tbody>
        @php $i = 1; @endphp
        @forelse($report as $item)
            <tr>
                <td>{{ $i++ }}</td>
                <td style="font-weight: bold;">{{ $item->name ?? $item->place_name }}</td>
                <td>
                    @if(isset($item->status))
                        {{ $item->status == 1 ? 'Active' : 'Inactive' }}
                    @else
                        Registered
                    @endif
                </td>
                <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y H:i A') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="text-align: center; padding: 15px; color: red; font-size: 13px;">No places found between these dates.</td>
            </tr>
        @endforelse
    </tbody>
</table>

</body>
</html>