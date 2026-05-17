<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Receipt #{{ $sale->invoice_no }}</title>

    <!-- POPPINS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        @page {
            size: auto;
            margin: 0;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            font-size: 11px;
            line-height: 1.5;
            background: #fff;
            color: #111;

            display: flex;
            justify-content: center;
        }

        /* ================= RECEIPT ================= */
        .receipt {
            width: 80mm;
            padding: 10px 8px;
        }

        /* ================= HEADER ================= */
        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .store-name {
            font-size: 15px;
            font-weight: 700;
            letter-spacing: .5px;
        }

        .store-info {
            font-size: 10px;
            color: #555;
            margin-top: 2px;
        }

        /* ================= DIVIDERS ================= */
        .divider {
            border-top: 1px dashed #aaa;
            margin: 8px 0;
        }

        .divider-solid {
            border-top: 1px solid #000;
            margin: 8px 0;
        }

        /* ================= INFO ================= */
        .row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 4px;
        }

        .label {
            font-weight: 600;
            color: #333;
        }

        /* ================= ITEMS ================= */
        .items-header {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            font-weight: 600;
            border-bottom: 1px dashed #aaa;
            padding-bottom: 4px;
            margin-bottom: 4px;
        }

        .item-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 2px;
        }

        .item-qty { width: 14%; }
        .item-name { width: 50%; }
        .item-price { width: 36%; text-align: right; }

        .item-detail {
            font-size: 9px;
            color: #666;
            margin-left: 14px;
            margin-bottom: 4px;
        }

        /* ================= TOTALS ================= */
        .totals {
            margin-top: 6px;
        }

        .total-amount {
            display: flex;
            justify-content: space-between;
            font-size: 16px;
            font-weight: 700;
            margin: 6px 0;
        }

        /* ================= FOOTER ================= */
        .footer {
            text-align: center;
            font-size: 10px;
            margin-top: 10px;
            color: #444;
        }

        /* ================= BUTTONS ================= */
        .print-controls {
            margin-top: 12px;
            display: flex;
            gap: 6px;
        }

        .btn {
            flex: 1;
            padding: 8px;
            border: none;
            border-radius: 6px;
            background: #111;
            color: #fff;
            font-weight: 600;
            cursor: pointer;
            font-size: 11px;
        }

        .btn-secondary {
            background: #555;
        }

        @media print {
            .print-controls {
                display: none;
            }
        }
    </style>
</head>

<body>
<div class="receipt">

    <!-- HEADER -->
    <div class="header">
        <div class="store-name">🛒 MINI-MART Group 5</div>
        <div class="store-info">
            Phnom Penh, Cambodia<br>
            Tel: 088 28 13 022
        </div>
    </div>

    <div class="divider"></div>

    <!-- INFO -->
    <div class="row">
        <span class="label">Receipt</span>
        <span>{{ $sale->invoice_no }}</span>
    </div>
    <div class="row">
        <span class="label">Date</span>
        <span>{{ $sale->sale_date->format('d/m/Y H:i') }}</span>
    </div>
    <div class="row">
        <span class="label">Cashier</span>
        <span>{{ $sale->user->name }}</span>
    </div>

    <div class="divider"></div>

    <!-- ITEMS -->
    <div class="items-header">
        <span>QTY</span>
        <span>ITEM</span>
        <span>TOTAL</span>
    </div>

    @foreach($sale->items as $item)
        <div class="item-row">
            <div class="item-qty">{{ $item->qty }}×</div>
            <div class="item-name">{{ $item->product->name }}</div>
            <div class="item-price">${{ number_format($item->subtotal, 2) }}</div>
        </div>
        <div class="item-detail">
            @ ${{ number_format($item->price, 2) }}
        </div>
    @endforeach

    <div class="divider-solid"></div>

    <!-- TOTALS -->
    <div class="totals">
        <div class="row">
            <span>Subtotal</span>
            <span>${{ number_format($sale->subtotal, 2) }}</span>
        </div>

        @if($sale->discount_amount > 0)
        <div class="row">
            <span>Discount</span>
            <span>- ${{ number_format($sale->discount_amount, 2) }}</span>
        </div>
        @endif

        <div class="total-amount">
            <span>TOTAL</span>
            <span>${{ number_format($sale->total_amount, 2) }}</span>
        </div>
    </div>

    <div class="divider"></div>

    <!-- PAYMENT -->
    <div class="row">
        <span class="label">Paid</span>
        <span>${{ number_format($sale->paid_amount, 2) }}</span>
    </div>

    @if($sale->payment_type === 'cash')
    <div class="row">
        <span class="label">Change</span>
        <span>${{ number_format($sale->paid_amount - $sale->total_amount, 2) }}</span>
    </div>
    @endif

    <div class="row">
        <span class="label">Payment</span>
        <span>{{ strtoupper($sale->payment_type) }}</span>
    </div>

    <div class="divider"></div>

    <!-- FOOTER -->
    <div class="footer">
        <strong>✓ Thank you for shopping!</strong><br>
        Please keep this receipt
    </div>

    @if ($sale->paid_amount < $sale->total_amount)
    <form method="POST" action="{{ route('sales.confirm', $sale->id) }}" style="margin-top:10px;">
        @csrf
        <button class="btn">✅ Confirm QR Payment</button>
    </form>
    @endif

    <!-- CONTROLS -->
    <div class="print-controls">
        <button class="btn" onclick="window.print()">🖨 Print</button>
        <a href="{{ route('pos.create') }}">
            <button type="button" class="btn btn-secondary">⬅ POS</button>
        </a>
    </div>

</div>

@if(session('print'))
<script>
    window.onload = function () {
        window.print();
        setTimeout(() => window.close(), 800);
    };
</script>
@endif

</body>
</html>