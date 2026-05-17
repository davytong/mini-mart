<!DOCTYPE html>
<html>
<head>
    <title>Customer Display</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 20px;
            text-align: center;
        }

        h1 {
            margin-bottom: 10px;
        }

        table {
            width: 90%;
            margin: 0 auto;
            border-collapse: collapse;
            background: #fff;
        }

        td {
            padding: 8px;
            border-bottom: 1px solid #ddd;
            font-size: 18px;
        }

        .summary {
            width: 90%;
            margin: 15px auto;
            font-size: 20px;
        }

        .summary div {
            display: flex;
            justify-content: space-between;
            margin: 6px 0;
        }

        .discount {
            color: red;
        }

        .total {
            font-size: 28px;
            font-weight: bold;
        }

        img {
            margin-top: 15px;
        }

        .status {
            margin-top: 10px;
            font-size: 18px;
            color: orange;
        }
    </style>
</head>
<body>

<h1>MINI MART</h1>

<table>
@foreach ($sale->items as $item)
<tr>
    <td align="left">{{ $item->product_name }}</td>
    <td align="center">x{{ $item->qty }}</td>
    <td align="right">{{ number_format($item->price * $item->qty) }} KHR</td>
</tr>
@endforeach
</table>

<div class="summary">
    <div>
        <span>Subtotal</span>
        <span>{{ number_format($sale->subtotal) }} KHR</span>
    </div>

    <div class="discount">
        <span>Discount</span>
        <span>-{{ number_format($sale->discount_amount) }} KHR</span>
    </div>

    <div class="total">
        <span>TOTAL</span>
        <span>{{ number_format($sale->total) }} KHR</span>
    </div>
</div>

<img src="data:image/png;base64,{{ $qrImage }}" width="260">

<p>Scan with ABA / Bakong</p>

<div class="status">Waiting for payment…</div>

<script>
    setInterval(() => {
        fetch('/api/sale-status/{{ $sale->id }}')
            .then(r => r.json())
            .then(d => {
                if (d.status === 'PAID') {
                    document.body.innerHTML =
                        '<h1 style="color:green">PAYMENT SUCCESSFUL</h1>';
                    setTimeout(() => window.close(), 2000);
                }
            });
    }, 3000);

    document.documentElement.requestFullscreen?.();
</script>

</body>
</html>