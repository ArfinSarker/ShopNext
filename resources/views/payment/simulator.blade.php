@extends('layouts.app')

@section('title', 'SSLCommerz - Secure Payment Gateway')

@section('content')
<div class="max-w-xl mx-auto px-4 py-8 sm:py-12">
    <!-- SSLCommerz EasyCheckout Container -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-2xl overflow-hidden relative" id="sslcz-gateway-card">

        <!-- Processing Overlay -->
        <div id="sslcz-processing-overlay" class="hidden absolute inset-0 z-50 bg-slate-900/85 backdrop-blur-sm flex flex-col items-center justify-center text-white p-6 text-center">
            <div class="w-14 h-14 rounded-full border-4 border-indigo-400/30 border-t-emerald-400 animate-spin mb-4"></div>
            <h3 class="text-lg font-black tracking-tight" id="sslcz-processing-title">Connecting to Payment Network...</h3>
            <p class="text-xs text-slate-300 mt-1 max-w-xs" id="sslcz-processing-sub">Please do not close or refresh this window while we verify your transaction.</p>
        </div>

        <!-- Authentic SSLCommerz Top Header -->
        <div class="bg-gradient-to-r from-[#0B2253] via-[#13387D] to-[#1A4B9C] px-6 py-5 text-white">
            <div class="flex items-start justify-between gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-white/15 border border-white/20 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6 text-emerald-300" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-base font-black tracking-tight">ShopNext</span>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-400/20 border border-emerald-300/30 text-emerald-200 text-[10px] font-bold uppercase tracking-wider">Verified</span>
                        </div>
                        <div class="text-[11px] text-blue-200 font-medium mt-0.5">
                            Powered by <strong class="text-white">SSLCommerz</strong> &bull; EasyCheckout
                        </div>
                    </div>
                </div>

                <a href="{{ route('payment.sslcommerz.cancel', ['tran_id' => $payment->transaction_id]) }}"
                   class="w-8 h-8 rounded-full bg-white/10 hover:bg-rose-500/80 text-white flex items-center justify-center transition text-sm font-bold"
                   title="Cancel & Return to Merchant">
                    ✕
                </a>
            </div>

            <!-- Amount & Order Summary Strip -->
            <div class="mt-4 pt-4 border-t border-white/15 flex flex-wrap items-center justify-between gap-3">
                <div class="text-[11px] text-blue-100 space-y-0.5">
                    <div>Order: <strong class="text-white font-bold">{{ $payment->order->order_number }}</strong></div>
                    <div>Txn ID: <span class="font-mono text-blue-200">{{ $payment->transaction_id }}</span></div>
                </div>
                <div class="text-right">
                    <div class="text-[10px] uppercase tracking-wider text-blue-200 font-bold">
                        {{ $payment->payment_type === 'advance_delivery_charge' ? 'Advance Delivery Fee' : 'Total Payable' }}
                    </div>
                    <div class="text-2xl font-black text-white tabular-nums">৳{{ number_format($payment->amount, 2) }}</div>
                </div>
            </div>
        </div>

        <!-- 3-Tab Gateway Navigation (Cards / Mobile Banking / Net Banking) -->
        <div class="grid grid-cols-3 border-b border-slate-200 bg-slate-50 text-xs font-extrabold">
            <button type="button" onclick="switchGatewayTab('cards')" id="gw-tab-cards"
                    class="gw-tab py-3.5 px-2 flex items-center justify-center gap-1.5 border-b-2 border-transparent text-slate-600 hover:text-indigo-600 transition cursor-pointer">
                <span>💳</span>
                <span>CARDS</span>
            </button>
            <button type="button" onclick="switchGatewayTab('mobile')" id="gw-tab-mobile"
                    class="gw-tab py-3.5 px-2 flex items-center justify-center gap-1.5 border-b-2 border-[#13387D] bg-white text-[#13387D] transition cursor-pointer">
                <span>📱</span>
                <span>MOBILE BANKING</span>
            </button>
            <button type="button" onclick="switchGatewayTab('net')" id="gw-tab-net"
                    class="gw-tab py-3.5 px-2 flex items-center justify-center gap-1.5 border-b-2 border-transparent text-slate-600 hover:text-indigo-600 transition cursor-pointer">
                <span>🏦</span>
                <span>NET BANKING</span>
            </button>
        </div>

        <!-- Actual Success Form (Submitted after gateway verification) -->
        <form action="{{ route('payment.sslcommerz.success') }}" method="POST" id="sslcz-success-form">
            @csrf
            <input type="hidden" name="tran_id" value="{{ $payment->transaction_id }}">
            <input type="hidden" name="val_id" value="VAL_{{ rand(10000000, 99999999) }}">
            <input type="hidden" name="card_type" id="selected-card-type" value="bKash">
            <input type="hidden" name="bank_tran_id" value="SSLCZ_BNK_{{ rand(100000, 999999) }}">
        </form>

        <!-- Fail Form -->
        <form action="{{ route('payment.sslcommerz.fail') }}" method="POST" id="sslcz-fail-form" class="hidden">
            @csrf
            <input type="hidden" name="tran_id" value="{{ $payment->transaction_id }}">
        </form>

        <div class="p-6 sm:p-7">
            <!-- TAB 1: MOBILE BANKING (bKash / Nagad / Rocket / Upay) -->
            <div id="gw-panel-mobile" class="gw-panel space-y-5">
                <div>
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Select Mobile Wallet</span>
                        <button type="button" onclick="fillDemoMobile()" class="text-[11px] font-bold text-indigo-600 hover:underline cursor-pointer">
                            Auto-fill Demo Wallet
                        </button>
                    </div>
                    <div class="grid grid-cols-4 gap-2.5">
                        <button type="button" onclick="selectMobileWallet('bKash', '#E2136E')" data-wallet="bKash"
                                class="wallet-btn p-3 rounded-2xl border-2 border-[#E2136E] bg-pink-50/70 flex flex-col items-center gap-1 transition cursor-pointer">
                            <span class="w-8 h-8 rounded-full bg-[#E2136E] text-white font-black text-xs flex items-center justify-center">bK</span>
                            <span class="text-[11px] font-extrabold text-slate-800">bKash</span>
                        </button>
                        <button type="button" onclick="selectMobileWallet('Nagad', '#F6921E')" data-wallet="Nagad"
                                class="wallet-btn p-3 rounded-2xl border border-slate-200 bg-white flex flex-col items-center gap-1 hover:border-orange-400 transition cursor-pointer">
                            <span class="w-8 h-8 rounded-full bg-[#F6921E] text-white font-black text-xs flex items-center justify-center">Na</span>
                            <span class="text-[11px] font-extrabold text-slate-700">Nagad</span>
                        </button>
                        <button type="button" onclick="selectMobileWallet('Rocket', '#8C3494')" data-wallet="Rocket"
                                class="wallet-btn p-3 rounded-2xl border border-slate-200 bg-white flex flex-col items-center gap-1 hover:border-purple-400 transition cursor-pointer">
                            <span class="w-8 h-8 rounded-full bg-[#8C3494] text-white font-black text-xs flex items-center justify-center">Rk</span>
                            <span class="text-[11px] font-extrabold text-slate-700">Rocket</span>
                        </button>
                        <button type="button" onclick="selectMobileWallet('Upay', '#0072BC')" data-wallet="Upay"
                                class="wallet-btn p-3 rounded-2xl border border-slate-200 bg-white flex flex-col items-center gap-1 hover:border-sky-400 transition cursor-pointer">
                            <span class="w-8 h-8 rounded-full bg-[#0072BC] text-white font-black text-xs flex items-center justify-center">Up</span>
                            <span class="text-[11px] font-extrabold text-slate-700">Upay</span>
                        </button>
                    </div>
                </div>

                <!-- Branded Wallet Checkout Box -->
                <div id="mobile-wallet-box" class="rounded-2xl border border-pink-200 bg-pink-50/40 p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span id="wallet-badge" class="px-2.5 py-1 rounded-lg bg-[#E2136E] text-white text-xs font-black">bKash</span>
                            <span class="text-xs font-bold text-slate-700">Secured Wallet Checkout</span>
                        </div>
                        <span class="text-xs font-black text-slate-900">৳{{ number_format($payment->amount, 2) }}</span>
                    </div>

                    <!-- Step 1: Account Number -->
                    <div id="mobile-step-1" class="space-y-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Your <span class="wallet-name-label">bKash</span> Account Number</label>
                            <input type="tel" id="mobile-account-input" value="{{ $payment->order->customer_phone }}" placeholder="01XXXXXXXXX" maxlength="11"
                                   class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-bold text-slate-900 tracking-wider focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                        <label class="flex items-center gap-2 text-[11px] text-slate-600 cursor-pointer">
                            <input type="checkbox" id="mobile-terms" checked class="rounded text-indigo-600">
                            <span>I agree to the SSLCommerz &amp; <span class="wallet-name-label">bKash</span> payment terms</span>
                        </label>
                        <button type="button" onclick="goMobileStep2()" id="mobile-proceed-btn"
                                class="w-full py-3 rounded-xl bg-[#E2136E] hover:opacity-95 text-white font-extrabold text-sm shadow-md transition cursor-pointer">
                            PROCEED TO VERIFY
                        </button>
                    </div>

                    <!-- Step 2: OTP + PIN -->
                    <div id="mobile-step-2" class="hidden space-y-3">
                        <div class="p-3 rounded-xl bg-white border border-slate-200 text-xs text-slate-600 flex items-center justify-between">
                            <span>OTP sent to <strong id="mobile-masked-num" class="text-slate-900">017****0000</strong></span>
                            <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 font-bold text-[10px]">Demo OTP: 123456</span>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Verification OTP</label>
                                <input type="text" id="mobile-otp-input" placeholder="123456" maxlength="6"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-black text-center tracking-widest text-slate-900 focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1"><span class="wallet-name-label">bKash</span> PIN</label>
                                <input type="password" id="mobile-pin-input" placeholder="••••" maxlength="5"
                                       class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-black text-center tracking-widest text-slate-900 focus:ring-2 focus:ring-indigo-500 outline-none">
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <button type="button" onclick="backMobileStep1()" class="px-4 py-3 rounded-xl bg-slate-200 text-slate-700 font-bold text-xs cursor-pointer">
                                Back
                            </button>
                            <button type="button" onclick="confirmMobilePayment()" id="mobile-confirm-btn"
                                    class="flex-1 py-3 rounded-xl bg-[#E2136E] hover:opacity-95 text-white font-extrabold text-sm shadow-md transition cursor-pointer">
                                CONFIRM PAYMENT (৳{{ number_format($payment->amount, 2) }})
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB 2: CARDS (Visa / Mastercard / Amex) -->
            <div id="gw-panel-cards" class="gw-panel hidden space-y-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-1 rounded-md bg-blue-900 text-white text-[10px] font-black tracking-wider">VISA</span>
                        <span class="px-2.5 py-1 rounded-md bg-red-600 text-white text-[10px] font-black tracking-wider">Mastercard</span>
                        <span class="px-2.5 py-1 rounded-md bg-sky-700 text-white text-[10px] font-black tracking-wider">AMEX</span>
                    </div>
                    <button type="button" onclick="fillDemoCard()" class="text-[11px] font-bold text-indigo-600 hover:underline cursor-pointer">
                        Use Test Visa Card
                    </button>
                </div>

                <div id="card-step-1" class="space-y-3.5">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Card Number</label>
                        <div class="relative">
                            <input type="text" id="card-number-input" placeholder="4111 1111 1111 1111" maxlength="19"
                                   class="w-full pl-4 pr-20 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-bold tracking-wider text-slate-900 focus:ring-2 focus:ring-indigo-500 outline-none">
                            <span id="detected-card-brand" class="absolute right-3 top-1/2 -translate-y-1/2 text-[11px] font-black text-indigo-600">VISA</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Expiry Date</label>
                            <input type="text" id="card-expiry-input" placeholder="MM / YY" maxlength="7"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-bold text-slate-900 focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">CVC / CVV</label>
                            <input type="password" id="card-cvv-input" placeholder="123" maxlength="4"
                                   class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-bold text-slate-900 focus:ring-2 focus:ring-indigo-500 outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Card Holder Name</label>
                        <input type="text" id="card-holder-input" value="{{ $payment->order->customer_name }}" placeholder="NAME ON CARD"
                               class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-bold text-slate-900 uppercase focus:ring-2 focus:ring-indigo-500 outline-none">
                    </div>

                    <button type="button" onclick="goCardOtpStep()"
                            class="w-full py-3.5 rounded-xl bg-[#13387D] hover:bg-[#0B2253] text-white font-extrabold text-sm shadow-md transition cursor-pointer">
                        PAY ৳{{ number_format($payment->amount, 2) }} NOW
                    </button>
                </div>

                <!-- 3D Secure OTP Step -->
                <div id="card-step-2" class="hidden space-y-3.5 p-4 rounded-2xl bg-slate-50 border border-slate-200">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-black text-slate-800">3D Secure Verification</span>
                        <span class="px-2 py-0.5 rounded bg-emerald-100 text-emerald-700 text-[10px] font-bold">Demo OTP: 123456</span>
                    </div>
                    <p class="text-[11px] text-slate-600">Enter the 6-digit One-Time Password (OTP) sent to your bank-registered mobile number.</p>
                    <input type="text" id="card-otp-input" placeholder="123456" maxlength="6"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 bg-white text-center text-base font-black tracking-widest text-slate-900 focus:ring-2 focus:ring-indigo-500 outline-none">
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="backCardStep1()" class="px-4 py-3 rounded-xl bg-slate-200 text-slate-700 font-bold text-xs cursor-pointer">Back</button>
                        <button type="button" onclick="confirmCardPayment()"
                                class="flex-1 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-extrabold text-sm shadow-md transition cursor-pointer">
                            VERIFY &amp; COMPLETE PAYMENT
                        </button>
                    </div>
                </div>
            </div>

            <!-- TAB 3: NET BANKING -->
            <div id="gw-panel-net" class="gw-panel hidden space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2">Select Your Bank</label>
                    <div class="grid grid-cols-2 gap-2.5">
                        <button type="button" onclick="selectBank('Citytouch (City Bank)', this)" class="bank-btn p-3 rounded-xl border-2 border-indigo-600 bg-indigo-50 text-left text-xs font-extrabold text-indigo-800 cursor-pointer">
                            Citytouch (City Bank)
                        </button>
                        <button type="button" onclick="selectBank('BRAC Bank Astha', this)" class="bank-btn p-3 rounded-xl border border-slate-200 bg-white text-left text-xs font-extrabold text-slate-700 hover:border-indigo-300 cursor-pointer">
                            BRAC Bank Astha
                        </button>
                        <button type="button" onclick="selectBank('EBL Skybanking', this)" class="bank-btn p-3 rounded-xl border border-slate-200 bg-white text-left text-xs font-extrabold text-slate-700 hover:border-indigo-300 cursor-pointer">
                            EBL Skybanking
                        </button>
                        <button type="button" onclick="selectBank('DBBL NexusPay', this)" class="bank-btn p-3 rounded-xl border border-slate-200 bg-white text-left text-xs font-extrabold text-slate-700 hover:border-indigo-300 cursor-pointer">
                            DBBL NexusPay
                        </button>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Internet Banking User ID / Account</label>
                    <input type="text" id="net-user-input" value="{{ $payment->order->customer_email }}" placeholder="Enter Bank User ID"
                           class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 bg-white text-sm font-bold text-slate-900 focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <button type="button" onclick="confirmNetBanking()"
                        class="w-full py-3.5 rounded-xl bg-[#13387D] hover:bg-[#0B2253] text-white font-extrabold text-sm shadow-md transition cursor-pointer">
                    AUTHORIZE &amp; PAY ৳{{ number_format($payment->amount, 2) }}
                </button>
            </div>

            <!-- Secondary Sandbox Controls (Fail / Cancel) -->
            <div class="mt-6 pt-4 border-t border-slate-200 flex items-center justify-between text-xs">
                <button type="button" onclick="simulateFailure()" class="text-rose-600 hover:text-rose-700 font-bold hover:underline cursor-pointer">
                    Simulate Failed Payment
                </button>
                <a href="{{ route('payment.sslcommerz.cancel', ['tran_id' => $payment->transaction_id]) }}"
                   class="text-slate-500 hover:text-slate-800 font-bold">
                    Cancel &amp; Return
                </a>
            </div>
        </div>

        <!-- SSLCommerz Trust Footer -->
        <div class="bg-slate-50 px-6 py-3.5 border-t border-slate-200 flex flex-wrap items-center justify-between gap-2 text-[10px] font-bold text-slate-500">
            <span class="flex items-center gap-1.5">
                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                256-Bit SSL Encrypted &bull; PCI-DSS Certified
            </span>
            <span>SSLCommerz Sandbox Environment</span>
        </div>
    </div>
</div>

<script>
    let currentTab = 'mobile';
    let currentWallet = 'bKash';
    let currentBank = 'Citytouch (City Bank)';

    function switchGatewayTab(tab) {
        currentTab = tab;
        document.querySelectorAll('.gw-panel').forEach(p => p.classList.add('hidden'));
        document.getElementById('gw-panel-' + tab).classList.remove('hidden');

        document.querySelectorAll('.gw-tab').forEach(btn => {
            btn.className = 'gw-tab py-3.5 px-2 flex items-center justify-center gap-1.5 border-b-2 border-transparent text-slate-600 hover:text-indigo-600 transition cursor-pointer';
        });
        document.getElementById('gw-tab-' + tab).className = 'gw-tab py-3.5 px-2 flex items-center justify-center gap-1.5 border-b-2 border-[#13387D] bg-white text-[#13387D] transition cursor-pointer';

        if (tab === 'mobile') {
            document.getElementById('selected-card-type').value = currentWallet;
        } else if (tab === 'cards') {
            document.getElementById('selected-card-type').value = document.getElementById('detected-card-brand').textContent + ' Card';
        } else {
            document.getElementById('selected-card-type').value = currentBank;
        }
    }

    function selectMobileWallet(name, color) {
        currentWallet = name;
        document.getElementById('selected-card-type').value = name;
        document.querySelectorAll('.wallet-btn').forEach(btn => {
            const active = btn.getAttribute('data-wallet') === name;
            btn.style.borderColor = active ? color : '';
            btn.className = active
                ? 'wallet-btn p-3 rounded-2xl border-2 bg-slate-50 flex flex-col items-center gap-1 transition cursor-pointer shadow-xs'
                : 'wallet-btn p-3 rounded-2xl border border-slate-200 bg-white flex flex-col items-center gap-1 transition cursor-pointer';
        });

        const badge = document.getElementById('wallet-badge');
        badge.textContent = name;
        badge.style.backgroundColor = color;
        document.getElementById('mobile-proceed-btn').style.backgroundColor = color;
        document.getElementById('mobile-confirm-btn').style.backgroundColor = color;
        document.querySelectorAll('.wallet-name-label').forEach(el => el.textContent = name);
        backMobileStep1();
    }

    function fillDemoMobile() {
        document.getElementById('mobile-account-input').value = '01711223344';
        if (!document.getElementById('mobile-step-2').classList.contains('hidden')) {
            document.getElementById('mobile-otp-input').value = '123456';
            document.getElementById('mobile-pin-input').value = '1234';
        }
    }

    function goMobileStep2() {
        const num = document.getElementById('mobile-account-input').value.trim();
        if (num.length < 11) {
            showShopNextToast('Please enter a valid 11-digit mobile number (e.g. 01711223344).', 'warning');
            return;
        }
        if (!document.getElementById('mobile-terms').checked) {
            showShopNextToast('Please accept the payment terms to proceed.', 'warning');
            return;
        }
        document.getElementById('mobile-masked-num').textContent = num.slice(0, 3) + '****' + num.slice(-4);
        document.getElementById('mobile-step-1').classList.add('hidden');
        document.getElementById('mobile-step-2').classList.remove('hidden');
        document.getElementById('mobile-otp-input').value = '123456';
        document.getElementById('mobile-pin-input').value = '1234';
    }

    function backMobileStep1() {
        document.getElementById('mobile-step-2').classList.add('hidden');
        document.getElementById('mobile-step-1').classList.remove('hidden');
    }

    function confirmMobilePayment() {
        const otp = document.getElementById('mobile-otp-input').value.trim();
        const pin = document.getElementById('mobile-pin-input').value.trim();
        if (otp.length < 4 || pin.length < 4) {
            showShopNextToast('Please enter OTP (123456) and your Wallet PIN (1234).', 'warning');
            return;
        }
        submitSuccessWithOverlay('Authorizing ' + currentWallet + ' Transaction...', 'Verifying PIN & wallet balance with ' + currentWallet + ' server');
    }

    // Cards logic
    const cardInput = document.getElementById('card-number-input');
    if (cardInput) {
        cardInput.addEventListener('input', function () {
            let v = this.value.replace(/\D/g, '').slice(0, 16);
            this.value = v.replace(/(.{4})/g, '$1 ').trim();
            const brand = v.startsWith('5') ? 'Mastercard' : (v.startsWith('3') ? 'AMEX' : 'VISA');
            document.getElementById('detected-card-brand').textContent = brand;
            if (currentTab === 'cards') {
                document.getElementById('selected-card-type').value = brand + ' Card';
            }
        });
    }

    function fillDemoCard() {
        document.getElementById('card-number-input').value = '4111 1111 1111 1111';
        document.getElementById('card-expiry-input').value = '12 / 28';
        document.getElementById('card-cvv-input').value = '123';
        document.getElementById('detected-card-brand').textContent = 'VISA';
        document.getElementById('selected-card-type').value = 'VISA Card';
    }

    function goCardOtpStep() {
        const num = document.getElementById('card-number-input').value.replace(/\s/g, '');
        const exp = document.getElementById('card-expiry-input').value.trim();
        const cvv = document.getElementById('card-cvv-input').value.trim();
        if (num.length < 13 || !exp || cvv.length < 3) {
            showShopNextToast('Please enter valid card details or click "Use Test Visa Card".', 'warning');
            return;
        }
        document.getElementById('card-step-1').classList.add('hidden');
        document.getElementById('card-step-2').classList.remove('hidden');
        document.getElementById('card-otp-input').value = '123456';
    }

    function backCardStep1() {
        document.getElementById('card-step-2').classList.add('hidden');
        document.getElementById('card-step-1').classList.remove('hidden');
    }

    function confirmCardPayment() {
        const otp = document.getElementById('card-otp-input').value.trim();
        if (otp.length < 4) {
            showShopNextToast('Please enter the 3D Secure OTP (123456).', 'warning');
            return;
        }
        submitSuccessWithOverlay('Processing 3D Secure Authorization...', 'Contacting issuing bank for card verification');
    }

    // Net banking logic
    function selectBank(bankName, btn) {
        currentBank = bankName;
        document.getElementById('selected-card-type').value = bankName;
        document.querySelectorAll('.bank-btn').forEach(b => {
            b.className = 'bank-btn p-3 rounded-xl border border-slate-200 bg-white text-left text-xs font-extrabold text-slate-700 hover:border-indigo-300 cursor-pointer';
        });
        btn.className = 'bank-btn p-3 rounded-xl border-2 border-indigo-600 bg-indigo-50 text-left text-xs font-extrabold text-indigo-800 cursor-pointer';
    }

    function confirmNetBanking() {
        const uid = document.getElementById('net-user-input').value.trim();
        if (!uid) {
            showShopNextToast('Please enter your Internet Banking User ID.', 'warning');
            return;
        }
        submitSuccessWithOverlay('Connecting to ' + currentBank + '...', 'Verifying internet banking authorization');
    }

    function submitSuccessWithOverlay(title, sub) {
        document.getElementById('sslcz-processing-title').textContent = title;
        document.getElementById('sslcz-processing-sub').textContent = sub;
        document.getElementById('sslcz-processing-overlay').classList.remove('hidden');
        setTimeout(function () {
            document.getElementById('sslcz-success-form').submit();
        }, 900);
    }

    function simulateFailure() {
        document.getElementById('sslcz-processing-title').textContent = 'Simulating Gateway Decline...';
        document.getElementById('sslcz-processing-sub').textContent = 'Returning failure callback to ShopNext';
        document.getElementById('sslcz-processing-overlay').classList.remove('hidden');
        setTimeout(function () {
            document.getElementById('sslcz-fail-form').submit();
        }, 600);
    }
</script>
@endsection
