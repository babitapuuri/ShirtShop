<?php

namespace App\Http\Controllers;

use App\Models\Orders;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\User;

use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    protected $khaltiBaseUrl;
    protected $secretKey;

    public function __construct()
    {
        $this->khaltiBaseUrl = rtrim(env('KHALTI_BASE_URL', 'https://dev.khalti.com/api/v2/'), '/') . '/';
        $this->secretKey = env('KHALTI_SECRET_KEY');
    }
    public function index()
    {
        $cartItems = $this->getCartItems();

        if (empty($cartItems)) {
            return redirect()->route('user.cart')->with('error', 'Your cart is empty.');
        }

        return view('Pages.checkout', compact('cartItems'));
    }

    public function success()
    {
        return view('Pages.success');
    }

    public function failed()
    {
        return view('Pages.failed');
    }


    public function initiatePayment(Request $request)
    {
        $user = Auth::user();
        $cartItems = $this->getCartItems();

        $validator = Validator::make($request->all(), [
            'location' => 'required|string',
            'transaction_type' => 'required|in:cash on delivery,Paid by khalti',
        ]);

        if ($validator->fails()) {
            return redirect()->route('user.cart')->withErrors($validator)->withInput();
        }
        if(Auth::user()->location == "" ){
            $user = Auth::user()->update(['location',$request->location]);
            $user->save();
        }
        if (empty($cartItems)) {
            return back()->with('error', 'Cart is empty.');
        }

        $totalAmount = collect($cartItems)->sum('price');

        $purchaseOrderId = 'ORD-' . Str::random(10) . '-' . time();

        $order = Orders::create([
            'user_id'          => $user->id,
            'transaction_id'   => '',
            'location'         => $request->location,
            'status'           => 'pending',
            'transaction_type' => $request->transaction_type,
        ]);
        
        foreach ($cartItems as $item) {
            OrderItem::create([
                'user_id'  => $user->id,
                'order_id' => $order->id,
                'cloth_id' => $item['cloth_id'],
                'size'     => $item['size'] ?? null,
                'price'    => $item['price'],
            ]);
        }

        // If Cash on Delivery, no Khalti payment needed
        if ($request->transaction_type === 'cash on delivery') {

            session()->forget('cart');

            return redirect()->route('user.cart')->with('success', 'Order placed successfully.');
        }

        // Khalti Payload
        $payload = [
            "return_url" => env('KHALTI_RETURN_URL'),
            "website_url" => env('KHALTI_WEBSITE_URL'),
            "amount" => $totalAmount,
            "purchase_order_id" => $purchaseOrderId,
            "purchase_order_name" => "Clothing Order #".$order->id,

            "customer_info" => [
                "name" => $user->name ?? 'Customer',
                "email" => $user->email,
                "phone" => $user->phone ?? '9800000000',
            ],

            "amount_breakdown" => [
                [
                    "label" => "Mark Price",
                    "amount" => max($totalAmount - 3, 0),
                ],
                [
                    "label" => "VAT",
                    "amount" => 3,
                ],
            ],

            "product_details" => $this->formatProductDetails($cartItems),
        ];

        try {

            $response = Http::withHeaders([
                'Authorization' => 'Key '.$this->secretKey,
                'Content-Type' => 'application/json',
            ])->post($this->khaltiBaseUrl.'epayment/initiate/', $payload);

            if ($response->successful()) {

                $data = $response->json();

                $order->update([
                    'transaction_id' => $data['pidx'],
                ]);

                return redirect($data['payment_url']);
            }

            \Log::error('Khalti Error: '.$response->body());

            return back()->with('error', 'Failed to initiate payment.');

        } catch (\Exception $e) {

            \Log::error('Khalti Exception: '.$e->getMessage());

            return back()->with('error', 'Something went wrong.');
        }
    }

    private function formatProductDetails($cartItems)
    {
        return array_map(function ($item) {
            return [
                "identity"    => (string) $item['cloth_id'],
                "name"        => $item['name'] ?? 'Clothing Item',
                "total_price" => $item['price'],
                "quantity"    => 1,
                "unit_price"  => $item['price'],
            ];
        }, $cartItems);
    }

    private function getCartItems()
    {
        $user = Auth::user();

        if (!$user) {
            return [];
        }

        $cartCollection = Cart::where('user_id', $user->id)->with('cloth')->orderBy('created_at', 'ASC')->get();

        return $cartCollection->map(function ($cartItem) {
            return [
                'cart_id'  => $cartItem->id,
                'cloth_id' => $cartItem->cloth_id,
                'name'     => optional($cartItem->cloth)->name ?? 'Clothing Item',
                'price'    => (int) $cartItem->price,
                'size'     => $cartItem->size,
            ];
        })->toArray();

    }

    public function paymentCallback(Request $request)
    {
        $pidx = $request->query('pidx');
        $status = $request->query('status');
        $txnId = $request->query('transaction_id');
        $purchaseOrderId = $request->query('purchase_order_id');

        $order = Orders::where('purchase_order_id', $purchaseOrderId)->first();

        if (!$order) {
            return redirect('/')->with('error', 'Order not found.');
        }

        if ($status === 'Completed') {
            $order->update([
                'status' => 'paid',
                'transaction_id' => $txnId
            ]);

            Cart::where('user_id', $order->user_id)->delete();
            return redirect('/order/success')->with('success', 'Payment completed successfully!');
        } else {
            $order->update(['status' => 'cancelled']);
            return redirect('/order/failed')->with('error', 'Payment was cancelled.');
        }
    }
}