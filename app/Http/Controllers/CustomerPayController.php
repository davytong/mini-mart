<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Services\KHQRService;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Request;

class CustomerPayController extends Controller
{
   public function show(Sale $sale)
{
    $sale->load('items');

    if (!$sale->khqr_string) {
        $sale->khqr_string = KHQRService::generate($sale->total, $sale->id);
        $sale->save();
    }

    $qrImage = base64_encode(
        QrCode::format('png')->size(320)->generate($sale->khqr_string)
    );

    return view('customer.pay', compact('sale', 'qrImage'));
}
}
