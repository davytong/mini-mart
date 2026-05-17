<!DOCTYPE html>
<html>
<head>
    <title>ABA Payment</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6f9;
            padding: 40px;
        }
        .box {
            max-width: 420px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,.1);
        }
        button {
            width: 100%;
            padding: 14px;
            font-size: 18px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }
        .aba {
            background: #0057ff;
            color: white;
        }
        .demo {
            background: #16a34a;
            color: white;
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Pay with ABA</h2>
    <p>Invoice: <b>{{ $sale->invoice_no }}</b></p>
    <h1>${{ number_format($sale->total_amount, 2) }}</h1>

    <!-- REAL ABA BUTTON (later) -->
    <button class="aba" disabled>
        Open ABA App (Real)
    </button>

    <!-- DEMO BUTTON -->
    <form method="POST" action="{{ route('payway.demoPaid', $sale->id) }}">
        @csrf
        <button class="demo">
            ✅ Simulate Paid (Demo)
        </button>
    </form>

    <p style="margin-top:15px;color:#666;font-size:13px;">
        Demo mode – replace with ABA webhook later
    </p>
</div>

</body>
</html>