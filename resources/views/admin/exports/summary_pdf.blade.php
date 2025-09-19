<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 30px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #444;
            padding-bottom: 10px;
        }
        .logo {
            height: 50px;
            margin-bottom: 5px;
        }
        h1 {
            font-size: 22px;
            font-weight: bold;
            margin: 5px 0;
            color: #111;
        }
        h2 {
            font-size: 16px;
            margin: 5px 0;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 25px;
        }
        th, td {
            border: 1px solid #999;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .no-data {
            text-align: center;
            padding: 15px;
            font-style: italic;
        }
        .summary {
            margin-top: 20px;
            font-weight: bold;
        }
        .footer {
            position: fixed;
            bottom: 30px;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 10px;
            color: #777;
            border-top: 1px solid #ccc;
            padding-top: 5px;
        }
        .page-number:after {
            content: counter(page);
        }

        /* Watermark style */
        .watermark {
            position: fixed;
            top: 40%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-45deg);
            font-size: 60px;
            color: rgba(200,200,200,0.2);
            text-align: center;
            width: 100%;
            z-index: -1000;
            pointer-events: none;
        }
    </style>
</head>
<body>

    <!-- Watermark -->
    <div class="watermark">Eye-Equip</div>

    <div class="header">
        <img src="{{ public_path('images/logo.png') }}" alt="Logo" class="logo">
        <h1>Eye-Equip Ordering Portal</h1>
        <h2>{{ $title }}</h2>
    </div>

    <table>
        <thead>
            <tr>
                <th>Optical Name</th>
                <th>Ref No</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $totalOrders = 0;
                
            @endphp

           @forelse($orders as $order)
            @php $totalOrders++; @endphp
            @foreach($order->items as $item)
            <tr>
                <td>{{ $order->optical_name }}</td>
                <td>{{ $item->optician_ref_no }}</td>
                <td>{{ ucfirst($order->status) }}</td>
                <td>{{ $order->created_at->format('d-m-Y') }}</td>
            </tr>
            @endforeach
        @empty
        <tr>
            <td colspan="4" class="no-data">No records found for this period</td>
        </tr>
        @endforelse

        </tbody>
    </table>

    <div class="summary">
        Total Orders: {{ $totalOrders }} <br>
       
    </div>

    <div class="footer">
        Eye-Equip Pvt. Ltd. &nbsp;|&nbsp; Generated on {{ now('Asia/Colombo')->format('d M Y, h:i A') }} &nbsp;|&nbsp; Page <span class="page-number"></span>
    </div>

</body>
</html>
