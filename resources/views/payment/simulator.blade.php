@extends('layouts.app')

@section('title', 'SSLCommerz Payment Gateway')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-12">
    <div class="bg-white rounded-3xl border border-slate-200 shadow-xl overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-900 to-indigo-700 px-8 py-6 text-white flex items-center justify-between">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-indigo-200">SSLCommerz Sandbox Gateway</div>
                <div class="text-xl font-black mt-0.5">ShopNext Secure Payment</div>
            </div>
            <div class="text-right">
                <div class="text-xs text-indigo-200">Amount Payable</div>
                <div class="text-2xl font-black">৳{{ number_format($payment->amount, 2) }}</div>
            </div>
        </div>

        <div class="p-8">
            <div class="mb-6 p-4 rounded-2xl bg-indigo-50 border border-indigo-100 flex items-center justify-between text-xs">
                <div>
                    <span class="text-slate-500">Order Number:</span>
                    <strong class="text-slate-800 ml-1">{{ $payment->order->order_number }}</strong>
                </div>
                <div>
                    <span class="text-slate-500">Payment Type:</span>
                    <strong class="text-indigo-700 ml-1 uppercase font-bold">{{ str_replace('_', ' ', $payment->payment_type) }}</strong>
                </div>
            </div>

            <p class="text-xs text-slate-500 mb-4 font-bold uppercase tracking-wider">
                Select Your Payment Channel
            </p>

            <!-- Payment Channel Tabs -->
            <div class="grid grid-cols-3 gap-3 mb-6" id="channel-tabs">
                <button type="button" onclick="selectChannel('bKash')" id="tab-bkash" class="channel-btn p-4 rounded-2xl border-2 border-pink-500 bg-pink-50/50 flex flex-col items-center justify-center gap-1 font-extrabold text-pink-700 transition">
                    <span class="text-lg">📱</span>
                    <span class="text-xs">bKash</span>
                </button>
                <button type="button" onclick="selectChannel('Nagad')" id="tab-nagad" class="channel-btn p-4 rounded-2xl border border-slate-200 hover:border-orange-500 flex flex-col items-center justify-center gap-1 font-extrabold text-slate-700 hover:text-orange-600 transition">
                    <span class="text-lg">📲</span>
                    <span class="text-xs">Nagad</span>
                </button>
                <button type="button" onclick="selectChannel('VISA Card')" id="tab-card" class="channel-btn p-4 rounded-2xl border border-slate-200 hover:border-indigo-500 flex flex-col items-center justify-center gap-1 font-extrabold text-slate-700 hover:text-indigo-600 transition">
                    <span class="text-lg">💳</span>
                    <span class="text-xs">Card Payment</span>
                </button>
            </div>

            <!-- Form to simulate SSLCommerz success response -->
            <form action="{{ route('payment.sslcommerz.success') }}" method="POST" id="payment-form">
                @csrf
                <input type="hidden" name="tran_id" value="{{ $payment->transaction_id }}">
                <input type="hidden" name="val_id" value="VAL_{{ rand(10000000, 99999999) }}">
                <input type="hidden" name="card_type" id="selected-card-type" value="bKash">
                <input type="hidden" name="bank_tran_id" value="TXN_{{ rand(100000, 999999) }}">

                <div id="channel-details" class="mb-6 p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
                    <div class="font-bold text-slate-800 mb-1" id="channel-title">bKash Online Checkout</div>
                    <p id="channel-desc">Clicking "Confirm & Complete Payment" simulates the OTP and PIN verification of SSLCommerz bKash payment.</p>
                </div>

                <div class="flex items-center gap-4">
                    <button type="submit" class="flex-1 py-3.5 px-6 rounded-2xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm shadow-sm transition">
                        Confirm & Complete Payment (৳{{ number_format($payment->amount, 2) }})
                    </button>

                    <a href="{{ route('payment.sslcommerz.cancel', ['tran_id' => $payment->transaction_id]) }}" class="py-3.5 px-4 rounded-2xl bg-slate-100 hover:bg-rose-50 text-slate-600 hover:text-rose-600 font-bold text-xs transition">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function selectChannel(channel) {
        document.getElementById('selected-card-type').value = channel;
        document.querySelectorAll('.channel-btn').forEach(btn => {
            btn.className = 'channel-btn p-4 rounded-2xl border border-slate-200 flex flex-col items-center justify-center gap-1 font-extrabold text-slate-700 transition';
        });

        const title = document.getElementById('channel-title');
        const desc = document.getElementById('channel-desc');

        if (channel === 'bKash') {
            document.getElementById('tab-bkash').className = 'channel-btn p-4 rounded-2xl border-2 border-pink-500 bg-pink-50/50 flex flex-col items-center justify-center gap-1 font-extrabold text-pink-700 transition';
            title.textContent = 'bKash Payment Gateway';
            desc.textContent = 'Simulate instant bKash payment verification through SSLCommerz.';
        } else if (channel === 'Nagad') {
            document.getElementById('tab-nagad').className = 'channel-btn p-4 rounded-2xl border-2 border-orange-500 bg-orange-50/50 flex flex-col items-center justify-center gap-1 font-extrabold text-orange-700 transition';
            title.textContent = 'Nagad Payment Gateway';
            desc.textContent = 'Simulate instant Nagad wallet payment verification through SSLCommerz.';
        } else {
            document.getElementById('tab-card').className = 'channel-btn p-4 rounded-2xl border-2 border-indigo-500 bg-indigo-50/50 flex flex-col items-center justify-center gap-1 font-extrabold text-indigo-700 transition';
            title.textContent = 'VISA / Mastercard Payment Gateway';
            desc.textContent = 'Simulate 3D Secure 2.0 card authorization through SSLCommerz.';
        }
    }
</script>
@endsection
