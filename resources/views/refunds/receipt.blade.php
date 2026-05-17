<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Refund Receipt</title>
    <style>
        body {
            font-family: 'Courier New', monospace;
            background: #fff;
            display: flex;
            justify-content: center;
        }
        .receipt {
            width: 80mm;
            padding: 10px;
            font-size: 12px;
        }
        .center { text-align: center; }
        .divider {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        .row {
            display: flex;
            justify-content: space-between;
        }
        .total {
            font-weight: bold;
            font-size: 14px;
        }
        @media print {
            button { display: none; }
        }
    </style>
</head>
<body>

<div class="receipt">
    <div class="center">
        <strong>🛒 MINI MART</strong><br>
        Phnom Penh, Cambodia
    </div>

    <div class="divider"></div>

    <div class="row">
        <span>Refund #</span>
        <span>{{ $refund->id }}</span>
    </div>
    <div class="row">
        <span>Sale #</span>
        <span>{{ $refund->sale_id }}</span>
    </div>
    <div class="row">
        <span>Date</span>
        <span>{{ $refund->refund_date->format('d/m/Y H:i') }}</span>
    </div>
    <div class="row">
        <span>Cashier</span>
        <span>{{ $refund->user->name }}</span>
    </div>

    <div class="divider"></div>

    @php $total = 0; @endphp

    @foreach($refund->items as $item)
        @php $sub = $item->qty * $item->price; $total += $sub; @endphp
        <div class="row">
            <span>{{ $item->product->name }} x{{ $item->qty }}</span>
            <span>${{ number_format($sub, 2) }}</span>
        </div>
    @endforeach

    <div class="divider"></div>

    <div class="row total">
        <span>TOTAL REFUND</span>
        <span>${{ number_format($total, 2) }}</span>
    </div>

    <div class="divider"></div>

    <div class="center">
        ✔ Refund Completed<br>
        Please keep this receipt
    </div>

    <div class="center" style="margin-top:10px;">
        <button onclick="window.print()">🖨 Print</button>
    </div>
</div>

</body>
</html>