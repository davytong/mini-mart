<!DOCTYPE html>
<html>
<head>
    <title>Customer Display</title>

    <!-- POPPINS -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg,#eef2ff,#fdf2f8);
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: #ffffff;
            border-radius: 18px;
            padding: 30px;
            box-shadow: 0 20px 45px rgba(0,0,0,.12);
            animation: fade .35s ease;
        }

        @keyframes fade {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            font-weight: 700;
            font-size: 34px;
            color: #4f46e5;
        }

        .layout {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }

        .item {
            display: flex;
            justify-content: space-between;
            padding: 14px 0;
            border-bottom: 1px dashed #ddd;
            font-size: 18px;
        }

        .panel {
            background: #f9fafb;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
        }

        .total {
            font-size: 40px;
            font-weight: 700;
            margin: 20px 0;
            color: #111827;
        }

        .total small {
            display: block;
            font-size: 18px;
            color: #6b7280;
        }

        .status {
            margin-top: 18px;
            font-size: 22px;
            font-weight: 600;
        }

        .waiting { color: #f59e0b; }
        .paid { color: #10b981; }

        .qr img {
            margin-top: 15px;
        }

        .footer {
            margin-top: 25px;
            text-align: center;
            color: #9ca3af;
        }

        .idle {
            text-align: center;
            font-size: 22px;
            color: #6b7280;
        }
    </style>
</head>
<body>

<div class="container" id="app">
    <h1>🛒 MINI MART</h1>
    <div class="idle">Waiting for cashier…</div>
</div>
<script>
const SALE_ID = {{ $saleId ?? 'null' }};
const RATE = 4100;

let lastHash = '';

const usd = n => '$' + Number(n).toFixed(2);
const khr = n => Math.round(n * RATE).toLocaleString() + ' ៛';

function showIdle(text = 'Waiting for cashier…') {
    document.getElementById('app').innerHTML = `
        <h1>🛒 MINI MART</h1>
        <div class="idle">${text}</div>
    `;
}

/* ================= SALE MODE ================= */
function renderSale(res) {
    const data = res.sale;
    const hash = JSON.stringify(data.items) + data.paid_amount;
    if (hash === lastHash) return;
    lastHash = hash;

    let items = '';
    data.items.forEach(i => {
        items += `
            <div class="item">
                <div>${i.product.name}<br><small>x${i.qty}</small></div>
                <div>${usd(i.subtotal)}<br><small>${khr(i.subtotal)}</small></div>
            </div>
        `;
    });

    const paid = data.paid_amount >= data.total_amount;

    document.getElementById('app').innerHTML = `
        <h1>🛒 MINI MART</h1>
        <div class="layout">
            <div>${items}</div>
            <div class="panel">
                <div class="total">
                    ${usd(data.total_amount)}
                    <small>${khr(data.total_amount)}</small>
                </div>
                ${
                    paid
                    ? `<div class="status paid">✅ Payment Completed</div>`
                    : `
                        <img src="/storage/khqr/${SALE_ID}.png" width="220">
                        <div class="status waiting">Scan to pay</div>
                      `
                }
            </div>
        </div>
    `;
}

/* ================= LIVE CART MODE ================= */
function renderCart(res) {
    let items = '';
    res.items.forEach(i => {
        items += `
            <div class="item">
                <div>${i.name}<br><small>x${i.qty}</small></div>
                <div>${usd(i.subtotal)}<br><small>${khr(i.subtotal)}</small></div>
            </div>
        `;
    });

    document.getElementById('app').innerHTML = `
        <h1>🛒 MINI MART</h1>
        <div class="layout">
            <div>${items}</div>
            <div class="panel">
                <div class="total">
                    ${usd(res.total)}
                    <small>${khr(res.total)}</small>
                </div>
                <div class="status waiting">Waiting for checkout…</div>
            </div>
        </div>
    `;
}

/* ================= POLLER ================= */
function poll() {

    // 1️⃣ Try SALE first
    if (SALE_ID) {
        fetch(`/api/customer-sale/${SALE_ID}`)
            .then(r => r.json())
            .then(res => {
                if (res.status === 'sale') {
                    renderSale(res);
                    return;
                }
            });
    }

    // 2️⃣ Fallback to LIVE CART
    fetch('/api/customer-live')
        .then(r => r.json())
        .then(res => {
            if (res.status === 'cart') renderCart(res);
            else showIdle();
        });
}

setInterval(poll, 1200);
poll();
</script>
</body>
</html>