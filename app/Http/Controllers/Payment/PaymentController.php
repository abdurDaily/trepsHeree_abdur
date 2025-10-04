<?php

namespace App\Http\Controllers\Payment;

use App\Models\Order\Order;
use App\Models\TourPackage\TourPackage;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;

class PaymentController extends Controller
{
    //* PAYMENT PAGE
    public function paymentIndex($id)
    {
        $tourPackage = TourPackage::with('duration', 'images')->findOrFail($id);
        return response()
            ->view('frontend.payment', compact('tourPackage'))
            ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    //* CASH ON DELIVERY HANDLER
    private function cashOnDelivery(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:50',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'zip' => 'required|string|max:20',
            'package_id' => 'required|integer|exists:tour_packages,id',
            'shipping' => 'nullable|numeric',
            'persons' => 'required|integer|min:1',
        ]);

        try {
            $package = TourPackage::findOrFail($request->package_id);
            $persons = max($request->persons, 1); // Ensure at least 1 person
            $subtotal = $package->sale_price * $persons;
            $shipping = $request->shipping ?? 0;
            $total = $subtotal + $shipping;

            $uniqueId = 'ORD-' . strtoupper(uniqid());

            $order = Order::create([
                'unique_id'      => $uniqueId,
                'name'           => $request->name,
                'email'          => $request->email,
                'phone'          => $request->phone,
                'address'        => $request->address,
                'city'           => $request->city,
                'zip'            => $request->zip,
                'persons'        => $persons,
                'payment_method' => 'cod',
                'payment_status' => 'pending',
                'subtotal'       => $subtotal,
                'shipping_cost'  => $shipping,
                'total'          => $total,
                'title'          => $package->title,
            ]);

            return $this->handlePaymentSuccess($order);
        } catch (\Exception $e) {
            Log::error('PaymentController@cashOnDelivery Error', ['message' => $e->getMessage()]);
            return redirect()->back()->with('error', 'Something went wrong while placing COD order.');
        }
    }

    //* HANDLE PAYMENT SUCCESS
    private function handlePaymentSuccess($order)
    {
        Log::info("Transaction Info", ['order' => $order->toArray()]);
        return to_route('order.confirm', $order->unique_id);
    }

    //* PAYMENT HANDLER (COD + ONLINE)
    public function payment(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:cod,online',
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|max:255',
            'phone'          => 'required|string|max:50',
            'address'        => 'required|string',
            'city'           => 'required|string|max:100',
            'zip'            => 'required|string|max:20',
            'package_id'     => 'required|integer|exists:tour_packages,id',
            'shipping'       => 'nullable|numeric',
            'persons'        => 'required|integer|min:1',
        ]);

        $package = TourPackage::findOrFail($request->package_id);
        $persons = max($request->persons, 1); // Ensure at least 1 person
        $subtotal = $package->sale_price * $persons;
        $shipping = $request->shipping ?? 0;
        $total = $subtotal + $shipping;

        //* COD
        if ($request->payment_method === 'cod') {
            $request->merge([
                'subtotal' => $subtotal,
                'total'    => $total,
                'persons'  => $persons,
            ]);
            return $this->cashOnDelivery($request);
        }

        //* ONLINE PAYMENT
        $tran_id  = "ORD" . rand(1111111, 9999999);
        $uniqueId = 'ORD-' . strtoupper(uniqid());
        $currency = "BDT";

        $store_id      = env('AAMARPAY_STORE_ID', 'aamarpaytest');
        $signature_key = env('AAMARPAY_SIGNATURE_KEY', 'dbb74894e82415a2f7ff0ec3a97e4183');
        $url           = env('AAMARPAY_URL', 'https://sandbox.aamarpay.com/jsonpost.php');

        //* Save order with pending status
        $order = Order::create([
            'unique_id'      => $uniqueId,
            'name'           => $request->name,
            'email'          => $request->email,
            'phone'          => $request->phone,
            'address'        => $request->address,
            'city'           => $request->city,
            'zip'            => $request->zip,
            'persons'        => $persons,
            'payment_method' => 'online',
            'payment_status' => 'pending',
            'transaction_id' => $tran_id,
            'subtotal'       => $subtotal,
            'shipping_cost'  => $shipping,
            'total'          => $total,
            'title'          => $package->title,
        ]);

        $payload = [
            "store_id"      => $store_id,
            "tran_id"       => $tran_id,
            "success_url"   => route('payment.success'),
            "fail_url"      => route('payment.fail'),
            "cancel_url"    => route('payment.cancel'),
            "amount"        => $total,
            "currency"      => $currency,
            "signature_key" => $signature_key,
            "desc"          => "Order Payment",
            "cus_name"      => $request->name,
            "cus_email"     => $request->email,
            "cus_add1"      => $request->address,
            "cus_add2"      => '',
            "cus_city"      => $request->city,
            "cus_state"     => $request->city,
            "cus_postcode"  => $request->zip,
            "cus_country"   => "Bangladesh",
            "cus_phone"     => $request->phone,
            "type"          => "json"
        ];

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_SLASHES),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $responseObj = json_decode($response);

        if (isset($responseObj->payment_url) && !empty($responseObj->payment_url)) {
            return redirect($responseObj->payment_url);
        }

        Log::error('Online Payment Error', ['response' => $responseObj]);
        return redirect()->back()->with('error', 'Something went wrong with online payment. Please try again.');
    }

    //* ONLINE PAYMENT SUCCESS
    public function success(Request $request)
    {
        Log::info('AamarPay callback', $request->all());

        $request_id = $request->mer_txnid ?? $request->tran_id ?? null;

        if (!$request_id) {
            return redirect()->route('payment.index', 1)->with('error', 'Invalid payment response.');
        }

        $order = Order::where('transaction_id', $request_id)->first();

        if (!$order) {
            return redirect()->route('payment.index', 1)->with('error', 'Order not found.');
        }

        $order->payment_status = 'paid';
        $order->save();

        return $this->handlePaymentSuccess($order);
    }

    public function fail()
    {
        return redirect()->route('payment.index', 1)->with('error', 'Payment failed.');
    }

    public function cancel()
    {
        return redirect()->route('payment.index', 1)->with('error', 'Payment was cancelled.');
    }

    //* CONFIRMATION PAGE
    public function orderConfirm($unique_id)
    {
        $order = Order::where('unique_id', $unique_id)->firstOrFail();
        return view('frontend.payment_confirmation', compact('order'));
    }

    //* INVOICE
    public function downloadInvoice($unique_id)
    {
        $order = Order::where('unique_id', $unique_id)->firstOrFail();
        $pdf = Pdf::loadView('frontend.invoice', compact('order'));
        return $pdf->stream("Invoice-{$order->unique_id}.pdf");
    }
}
