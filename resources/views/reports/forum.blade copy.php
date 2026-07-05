<!DOCTYPE html>
<html>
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
<img src="upload/header.png" style="width: 1090px; height: 100px; margin-left: -6mm;" alt="Header Image">
   
</div>

<p style="font-size: 15px; float: left; margin-top: -1mm;"> Office: dff <br> Printed Date: {{ date("d F Y") }} 
</p>
<p style="font-size: 15px; float: right; margin-top: -1mm;"> From: {{ \Carbon\Carbon::parse($start_date)->format(' d M Y') }} <br> To: {{ \Carbon\Carbon::parse($end_date)->format(' d M Y') }}
</p>


<hr style="margin-top: 9mm;">
                           

                           <table id="customers">
    <tr style="font-weight: bold;">
        <td colspan="2" style="text-align: center; font-size: 14px;">Defective Equipment Reports</td>
    </tr>
    <tr>
        <th class="thead">SL</th>
        <th class="thead">Topic</th>
    </tr>

    
        <tr>
           <td width="5%">1</td>
            <td>Lorem ipsum dolor sit amet consectetur adipisicing elit. Quia, quam. Lorem ipsum dolor sit amet consectetur adipisicing elit. Quia, quam.</td>
        </tr>

      
<tr>
   
    <td colspan="2" style="padding: 5px 10px;">
        <table width="100%" style="border-collapse: collapse; margin-top: 5px;">
            <thead>
                <tr style="background-color: #f2f2f2;">
                    <th style="border: 1px solid #ccc; padding: 4px; text-align: left;">SL</th>
                    <th style="border: 1px solid #ccc; padding: 4px; text-align: left;">Activity Name</th>
                    <th style="border: 1px solid #ccc; padding: 4px; text-align: left;">Section</th>
                    <th style="border: 1px solid #ccc; padding: 4px; text-align: left;">Start Date</th>
                    <th style="border: 1px solid #ccc; padding: 4px; text-align: left;">End Date</th>
                    <th style="border: 1px solid #ccc; padding: 4px; text-align: left;">Progress</th>
                </tr>
            </thead>
            <tbody>
              
                    <tr>
                        <td style="border: 1px solid #ccc; padding: 4px;">1</td>
                        <td style="border: 1px solid #ccc; padding: 4px;"> Lorem ipsum dolor sit amet consectetur adipisicing elit. Expedita possimus, quasi necessitatibus totam maxime eum deleniti facilis ratione odio cumque?</td>
                        <td style="border: 1px solid #ccc; padding: 4px;">Qaybta IT-ga</td>
                        
                        <td style="border: 1px solid #ccc; padding: 4px;">15  Nov 2025</td>
                        <td style="border: 1px solid #ccc; padding: 4px;">20  Nov 2025</td>
                        <td style="border: 1px solid #ccc; padding: 4px;">
                           100%
                        </td>
                    </tr>
               
            </tbody>
        </table>
    </td>
</tr>

</table>

                          

</body>
</html>