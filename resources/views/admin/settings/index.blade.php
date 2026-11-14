@extends('layouts.app')

@section('title', 'Platform Database Settings - ShopNext Admin')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center justify-between mb-8">
        <div>
            <div class="mb-2">
                <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200/80 text-xs font-bold transition shadow-2xs group">
                    <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-indigo-600 group-hover:-translate-x-0.5 transition-all" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
                    </svg>
                    <span>Back to Admin Dashboard</span>
                </a>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 font-display">Dynamic Platform Settings</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1">All website information is stored dynamically in MySQL database (<code>platform_settings</code> table)</p>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-bold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf

        @foreach($settings as $group => $items)
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200/90 shadow-sm mb-6">
                <div class="flex items-center justify-between pb-4 mb-6 border-b border-slate-100">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900 uppercase tracking-wider">
                            {{ ucfirst($group) }} Configuration
                        </h3>
                        <p class="text-xs text-slate-400 mt-0.5">Stored in database &bull; group: {{ $group }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[10px] font-black uppercase bg-indigo-50 text-indigo-700 border border-indigo-200">
                        {{ $items->count() }} Parameters
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    @foreach($items as $setting)
                        <div class="{{ strlen($setting->value ?? '') > 60 ? 'sm:col-span-2' : '' }}">
                            <label class="block text-xs font-extrabold text-slate-700 mb-1">
                                {{ $setting->description ?? ucwords(str_replace('_', ' ', $setting->key)) }}
                                <span class="text-[10px] text-slate-400 font-normal">({{ $setting->key }})</span>
                            </label>

                            @if(strlen($setting->value ?? '') > 80 || in_array($setting->key, ['site_description', 'site_sub_tagline']))
                                <textarea 
                                    name="{{ $setting->key }}" 
                                    rows="2" 
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white text-slate-900 text-xs font-semibold focus:ring-2 focus:ring-indigo-500 outline-none transition"
                                >{{ $setting->value }}</textarea>
                            @else
                                <input 
                                    type="text" 
                                    name="{{ $setting->key }}" 
                                    value="{{ $setting->value }}" 
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white text-slate-900 text-xs font-semibold focus:ring-2 focus:ring-indigo-500 outline-none transition"
                                >
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach

        <!-- Save Button Bar -->
        <div class="sticky bottom-6 z-20 bg-slate-900 text-white p-4 rounded-2xl shadow-xl flex items-center justify-between gap-4">
            <div class="text-xs text-slate-300 font-medium">
                Changes will immediately update the live website database.
            </div>
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-extrabold text-xs shadow-md transition-all cursor-pointer">
                <span>Save All Settings to Database</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2.3" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                </svg>
            </button>
        </div>
    </form>
</div>
@endsection
