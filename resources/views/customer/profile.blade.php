@extends('layouts.app')

@section('title', 'My Profile - ShopNext')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">My Profile</h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Manage your personal information and default shipping address</p>
    </div>

    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm">
        <form action="{{ route('customer.profile.update') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Email Address (Read-only)</label>
                    <input type="email" value="{{ $user->email }}" disabled class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-500 text-sm outline-none cursor-not-allowed">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Contact Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required placeholder="e.g. 01700000000" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">City</label>
                    <input type="text" name="city" value="{{ old('city', $user->city) }}" placeholder="e.g. Dhaka" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-bold text-slate-700 mb-1">Default Delivery Address</label>
                    <textarea name="address" rows="3" placeholder="House, Road, Area, Thana..." class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('address', $user->address) }}</textarea>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between">
                <div class="text-xs text-slate-400">
                    Account Role: <strong class="uppercase text-slate-600">{{ $user->role }}</strong>
                </div>

                <button type="submit" class="px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow-sm transition">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
