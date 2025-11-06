<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Order Receipt</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th, td { border: 1px solid #ccc; padding: 2px; text-align: left; }
        .totals td { text-align: right; }

       @page {
    size: A5 portrait; /* or landscape */
    margin: 5mm; /* adjust as needed */
}

@media print {
    body {
        width: 14.8cm;  /* A5 width in portrait */
        height: 21cm;   /* A5 height in portrait */
    }
    .receipt {
        border: none; /* optional */
    }
}

    </style>
</head>
<body>
    <div class="container mt-3">

    <img src="{{ public_path('front-assets/images/logo.jpg') }}"  style="max-width: 50px;"alt="">
    <div class="header">
        <h2>Payment Receipt</h2>
        <p>Thank you for your purchase!</p>
    </div>
    <div class="mb-4">
        <div class="card-header" style="background-color:#f56e00; color:#fff; font-size: 14px; font-weight: bold; padding:2px;">
            ORDER INFORMATION
        </div>
        <table class="table table-bordered table-striped w-50 mx-auto">
            <tbody>
                <tr>
                    <th style="width:50%;">Order Number</th>
                    <td>{{$order->transaction->order_id}}</td>
                </tr>
                <tr>
                    <th style="width:50%;">Date</th>
                    <td>{{$order->created_at->format('d M Y, h:i A')}}</td>
                </tr>
                <tr>
                    <th style="width:50%;">Total</th>
                    <td>RM{{$order->total}}</td>
                </tr>
                <tr>
                    <th style="width:50%;">Payment Method</th>
                    <td>{{$order->transaction->mode}}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Order Items -->
    <div class="mb-4">
        <div class="card-header" style="background-color:#f56e00; color:#fff; font-size: 14px; font-weight: bold; padding:2px;">
            ORDER ITEMS
        </div>
        <table class="table table-bordered table-striped w-100">
            <thead class="bg-secondary">
                <tr>
                    <th class="fs-7" style="width:50%;">PRODUCT</th>
                    <th class="fs-7">SUBTOTAL</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->OrderItems as $item)
                <tr>
                    <td style="width:50%;">{{$item->product->name}} ({{ $item->price}} × {{$item->quantity}})</td>
                    <td>RM{{ $item->price * $item->quantity }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Order Totals -->
    <div class="mb-4">
        <div class="card-header  p-1 fw-bold" style="background-color:#f56e00; color:#fff; font-size: 14px; font-weight: bold; padding:2px;">
            ORDER TOTALS
        </div>
        <table class="table table-bordered w-50 mx-auto">
            <tbody>
                <tr>
                    <th style="width:50%;">SUBTOTAL</th>
                    <td>RM{{$order->subtotal}}</td>
                </tr>
                <tr>
                    <th style="width:50%;">DISCOUNT</th>
                    <td>RM{{$order->discount}}</td>
                </tr>
                <tr>
                    <th style="width:50%;">SHIPPING</th>
                    <td>RM{{$order->delivery_charge}}</td>
                </tr>
                <tr>
                    <th style="width:50%;">VAT</th>
                    <td>RM{{$order->tax}}</td>
                </tr>
                <tr class="table-primary">
                    <th style="width:50%;">TOTAL</th>
                    <td><strong>RM{{$order->total}}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
<p style="margin-top:20px;">Generated on: {{ now()->format('d M Y, h:i A') }}</p>
</div>

</body>
</html>
