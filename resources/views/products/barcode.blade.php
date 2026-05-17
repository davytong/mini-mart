<!DOCTYPE html>
<html>
<head>
<style>
body { font-family: monospace; }
.label {
    width: 200px;
    text-align: center;
    border: 1px dashed #000;
    padding: 6px;
}
@media print {
    button { display:none; }
}
</style>
</head>
<body>

<button onclick="window.print()">🖨️ Print</button>

<div class="label">
    <b>{{ $product->name }}</b><br>

    <img
        src="https://barcode.tec-it.com/barcode.ashx?data={{ $product->barcode }}&code=Code128&dpi=96"
        alt="barcode"
    >

    <div>{{ $product->barcode }}</div>
    <div>${{ number_format($product->sell_price,2) }}</div>
</div>

</body>
</html>
