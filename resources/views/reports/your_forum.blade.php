<!DOCTYPE html>
<html>
        @php

      
        $forumId = session('selected_forum_id');
        $data = App\Models\Forums::find($forumId);

    @endphp
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
        }

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            width: 100%;
            padding: 10px 20px;
            border-bottom: 2px solid #000;
        }

        .logo {
            width: 120px; /* Adjust as needed */
            height: auto;
        }

        .company-info {
            text-align: right;
            font-size: 14px;
        }

        .company-info strong {
            font-size: 18px;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .report-table, .report-table th, .report-table td {
            border: 1px solid black;
        }

        .report-table th, .report-table td {
            padding: 8px;
            text-align: left;
        }

        .bold-text {
            font-weight: bold;
        }

        .center-text {
            text-align: center;
        }

        .right-text {
            text-align: right;
        }

        .header {
            background-color: #f2f2f2;
            font-weight: bold;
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

        #customers tr:hover {
            background-color: #ddd;
        }

        #customers th {
            padding-top: 12px;
            padding-bottom: 12px;
            text-align: left;
            color: black;
        }
        #customers .thead {
           font-size: 12px;
        }
    </style>
</head>

<body>

<div id="banner">
<img src="upload/banner.png" style="width: 1032px; height: 70px;" alt="Header Image">
   
</div>
<table id="customers" class="table dt-responsive nowrap w-100" style="margin-top: 1px;">
   <td style="font-size: 14px; float: center;"> <center>{{ $data->name ?? 'No forum selected' }}</center></td>
</table>

<p style="font-size: 15px; float: right; margin-top: 3px;;"> Forum: {{ $data->name ?? 'No forum selected' }} <br> Printed Date: {{ date("d F Y") }} 
</p>
<p style="font-size: 15px; float: left; margin-top: 3px;;"> From: {{ \Carbon\Carbon::parse($start_date)->format(' d M Y') }} <br> To: {{ \Carbon\Carbon::parse($end_date)->format(' d M Y') }}
</p>


<hr style="margin-top: 11mm;">
                           

                         <table id="customers">
    <tr style="font-weight: bold;">
        <td colspan="2" style="text-align: center; font-size: 14px;">Meeting Minutes Report</td>
    </tr>

    <tr>
        <th class="thead">SL</th>
        <th class="thead">Objective Topic</th>
    </tr>

    @php $i = 1; @endphp
    @foreach($report as $item)
        <tr>
            <td width="5%">{{ $i++ }}</td>
            <td>{{ $item->topic }}</td>
        </tr>

        {{-- Details Table --}}
        <tr>
            <td colspan="2" style="padding: 5px 10px;">
                <table width="100%" style="border-collapse: collapse; margin-top: 5px;">
                    <thead>
                        <tr style="background-color: #f2f2f2;">
                            <th style="border: 1px solid #ccc; padding: 4px;">SL</th>
                            <th style="border: 1px solid #ccc; padding: 4px;">Activity Name</th>
                            <th style="border: 1px solid #ccc; padding: 4px;">Section</th>
                            <th style="border: 1px solid #ccc; padding: 4px;">Start Date</th>
                            <th style="border: 1px solid #ccc; padding: 4px;">End Date</th>
                            <th style="border: 1px solid #ccc; padding: 4px;">Progress</th>
                        </tr>
                    </thead>

                    <tbody>
                        @php $d = 1; @endphp
                        @foreach($item->details as $det)
                            <tr>
                                <td style="border: 1px solid #ccc; padding: 4px;">{{ $d++ }}</td>
                                <td style="border: 1px solid #ccc; padding: 4px;">{{ $det->name }}</td>
                                <td style="border: 1px solid #ccc; padding: 4px;">
                                     {{ $det['section']['name'] ?? 'N/A' }}
                                </td>
                                <td style="border: 1px solid #ccc; padding: 4px;">
                                    {{ \Carbon\Carbon::parse($det->start_date)->format('d M Y') }}
                                </td>
                                <td style="border: 1px solid #ccc; padding: 4px;">
                                    {{ \Carbon\Carbon::parse($det->end_date)->format('d M Y') }}
                                </td>
                                <td style="border: 1px solid #ccc; padding: 4px;">{{ $det->progress }}%</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </td>
        </tr>

    @endforeach
</table>


                          

</body>
</html>