@extends('layouts.app')

@section('title', __('Make a Donation') . ' | ' . \App\Models\SiteSetting::get('site_name', 'Abhedya Foundation'))
@section('meta_description', 'Instructions and secure verification submission for contributing via bKash, Nagad, Rocket, or direct Bank Transfer to Abhedya Foundation.')

@section('content')

    <!-- Header Banner -->
    <section class="bg-gradient-to-b from-[#1771bf] via-[#1565a8] to-[#0c243c] text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl space-y-4">
                <span class="text-sm font-semibold text-amber-300 uppercase tracking-wider block">{{ __('Support Our Mission') }}</span>
                <h1 class="text-3xl sm:text-4xl font-bold text-white leading-tight">
                    {{ \App\Models\SiteSetting::get('donate_banner_title', 'Donate to Abhedya Foundation') }}
                </h1>
                <p class="text-base sm:text-lg text-blue-100 leading-relaxed font-normal">
                    {{ \App\Models\SiteSetting::get('donate_banner_subtitle', 'Transparent, accountable humanitarian aid. Every contribution empowers rural education, delivers life-saving flood relief, and sustains emergency healthcare.') }}
                </p>
            </div>
        </div>
    </section>

    <!-- Main Donation Guide & Reporting Form -->
    <section class="py-16 bg-[#f0f7fd]/40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Submission Confirmation Banner -->
            @if(session('donation_submitted'))
                <div class="mb-12 p-8 rounded-2xl bg-amber-50 border-2 border-amber-300 text-amber-950 shadow-sm space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-amber-500 text-white flex items-center justify-center font-bold text-lg">
                            ✓
                        </div>
                        <div>
                            <h2 class="text-xl font-bold">{{ __('Transaction Report Submitted (Pending Verification)') }}</h2>
                            <p class="text-sm text-amber-800 font-normal">{{ __('Tracking Reference ID:') }} #{{ session('tracking_id') }} • {{ session('donor_name') }} • ৳{{ bn_num(number_format(session('amount'))) }}</p>
                        </div>
                    </div>
                    <div class="text-sm leading-relaxed space-y-2 border-t border-amber-200 pt-4 font-normal">
                        <p>
                            <strong>{{ __('Important Verification Policy:') }}</strong> {{ __('Your submission has been entered into our financial queue with status') }} <em>"{{ __('Pending Verification') }}"</em>.
                        </p>
                        <p class="text-xs text-amber-800">
                            {{ __('In accordance with strict non-profit financial governance, donations are confirmed and reflected in campaign fundraising totals only after our finance team cross-verifies the bank or mobile financial service (MFS) transaction statement. Thank you for your partnership!') }}
                        </p>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">

                <!-- Left Column: Step-by-Step Payment Instructions -->
                <div class="lg:col-span-7 space-y-8" id="payment-methods">

                    <!-- MFS Options (bKash, Nagad, Rocket) -->
                    <div class="space-y-6">
                        <!-- bKash -->
                        <div class="interactive-card bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-sm space-y-4 hover:border-pink-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-pink-100 text-pink-700 font-bold flex items-center justify-center text-sm shadow-sm">
                                        bK
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-slate-900">{{ __('bKash Payment') }}</h3>
                                        <span class="text-sm text-slate-500 font-normal">{{ __('Send Money / Merchant Payment') }}</span>
                                    </div>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-pink-50 text-pink-700 border border-pink-200">{{ __('MFS') }}</span>
                            </div>

                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 font-mono text-base font-semibold text-slate-800 flex items-center justify-between">
                                <span>{{ bn_num($donationInfo['bkash']) }}</span>
                            </div>

                            @if(!empty($donationInfo['bkash_steps']))
                            <ol class="text-sm text-slate-600 space-y-1.5 list-decimal pl-5 leading-relaxed font-normal">
                                @foreach($donationInfo['bkash_steps'] as $step)
                                    <li>{{ $step }}</li>
                                @endforeach
                            </ol>
                            @endif
                        </div>

                        <!-- Nagad -->
                        <div class="interactive-card bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-sm space-y-4 hover:border-orange-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-700 font-bold flex items-center justify-center text-sm shadow-sm">
                                        Ng
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-slate-900">{{ __('Nagad Payment') }}</h3>
                                        <span class="text-sm text-slate-500 font-normal">{{ __('Send Money / Merchant Payment') }}</span>
                                    </div>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-orange-50 text-orange-700 border border-orange-200">{{ __('MFS') }}</span>
                            </div>

                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 font-mono text-base font-semibold text-slate-800 flex items-center justify-between">
                                <span>{{ bn_num($donationInfo['nagad']) }}</span>
                            </div>

                            @if(!empty($donationInfo['nagad_steps']))
                            <ol class="text-sm text-slate-600 space-y-1.5 list-decimal pl-5 leading-relaxed font-normal">
                                @foreach($donationInfo['nagad_steps'] as $step)
                                    <li>{{ $step }}</li>
                                @endforeach
                            </ol>
                            @endif
                        </div>

                        <!-- Rocket -->
                        <div class="interactive-card bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-sm space-y-4 hover:border-purple-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-purple-100 text-purple-700 font-bold flex items-center justify-center text-sm shadow-sm">
                                        Rk
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-slate-900">{{ __('Rocket Payment') }}</h3>
                                        <span class="text-sm text-slate-500 font-normal">{{ __('DBBL Mobile Banking') }}</span>
                                    </div>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">{{ __('MFS') }}</span>
                            </div>

                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 font-mono text-base font-semibold text-slate-800">
                                <span>{{ bn_num($donationInfo['rocket']) }}</span>
                            </div>

                            @if(!empty($donationInfo['rocket_steps']))
                            <ol class="text-sm text-slate-600 space-y-1.5 list-decimal pl-5 leading-relaxed font-normal">
                                @foreach($donationInfo['rocket_steps'] as $step)
                                    <li>{{ $step }}</li>
                                @endforeach
                            </ol>
                            @endif
                        </div>

                        <!-- Bank Transfer -->
                        <div class="interactive-card bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-sm space-y-4 hover:border-blue-300">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-blue-100 text-[#2375b8] font-bold flex items-center justify-center text-sm shadow-sm">
                                        BK
                                    </div>
                                    <div>
                                        <h3 class="text-lg font-bold text-slate-900">{{ __('Direct Bank Transfer (NPSB / BEFTN)') }}</h3>
                                        <span class="text-sm text-slate-500 font-normal">{{ __('Corporate & Institutional Donations') }}</span>
                                    </div>
                                </div>
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#f0f7fd] text-[#2375b8] border border-blue-200">{{ __('Bank') }}</span>
                            </div>

                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-100 font-mono text-sm text-slate-700 whitespace-pre-line leading-relaxed font-normal">
{{ bn_bank_details($donationInfo['bank']) }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Donation Verification Reporting Form -->
                <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-sm sticky top-28">
                    <h2 class="text-xl font-bold text-slate-900 mb-1.5">{{ __('Submit Donation Details') }}</h2>
                    <p class="text-sm text-slate-500 mb-5 leading-relaxed font-normal">
                        {{ $donationInfo['guidelines'] }}
                    </p>

                    @if ($errors->any())
                        <div class="p-4 mb-6 rounded-xl bg-red-50 border border-red-200 text-red-700 text-xs space-y-1">
                            <span class="font-bold block">{{ __('Please fix the following issues:') }}</span>
                            <ul class="list-disc pl-4 space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('donate.store') }}" method="POST" class="space-y-4">
                        @csrf

                        <!-- Honeypot anti-spam field -->
                        <div class="hidden">
                            <input type="text" name="website" tabindex="-1" autocomplete="off">
                        </div>

                        <!-- Target Campaign -->
                        <div>
                            <label for="campaign_id" class="block text-sm font-medium text-slate-700 mb-1">
                                {{ __('Designated Purpose') }}
                            </label>
                            <select name="campaign_id" id="campaign_id" class="w-full text-sm rounded-xl border-slate-200 p-2.5 bg-slate-50 border focus:bg-white focus:ring-2 focus:ring-[#2375b8] focus:outline-none text-slate-800 font-normal">
                                <option value="">{{ __('General Foundation Fund (Where Needed Most)') }}</option>
                                @foreach($activeCampaigns as $c)
                                    <option value="{{ $c->id }}" {{ (old('campaign_id') == $c->id || (isset($selectedCampaign) && $selectedCampaign->id == $c->id)) ? 'selected' : '' }}>
                                        {{ $c->display_title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Donor Name -->
                        <div>
                            <label for="donor_name" class="block text-sm font-medium text-slate-700 mb-1">
                                {{ __('Donor Full Name') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="donor_name" id="donor_name" required value="{{ old('donor_name') }}" placeholder="{{ __('e.g. Mohammad Rahman / Anonymous') }}" class="w-full text-sm rounded-xl border-slate-200 p-2.5 bg-slate-50 border focus:bg-white focus:ring-2 focus:ring-[#2375b8] focus:outline-none text-slate-800 font-normal">
                        </div>

                        <!-- Email & Phone -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="donor_email" class="block text-sm font-medium text-slate-700 mb-1">{{ __('Email') }}</label>
                                <input type="email" name="donor_email" id="donor_email" value="{{ old('donor_email') }}" placeholder="donor@example.com" class="w-full text-sm rounded-xl border-slate-200 p-2.5 bg-slate-50 border focus:bg-white focus:ring-2 focus:ring-[#2375b8] focus:outline-none text-slate-800 font-normal">
                            </div>
                            <div>
                                <label for="donor_phone" class="block text-sm font-medium text-slate-700 mb-1">{{ __('Phone') }}</label>
                                <input type="text" name="donor_phone" id="donor_phone" value="{{ old('donor_phone') }}" placeholder="017XXXXXXXX" class="w-full text-sm rounded-xl border-slate-200 p-2.5 bg-slate-50 border focus:bg-white focus:ring-2 focus:ring-[#2375b8] focus:outline-none text-slate-800 font-normal">
                            </div>
                        </div>

                        <!-- Amount & Payment Method -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label for="amount" class="block text-sm font-medium text-slate-700 mb-1">
                                    {{ __('Amount (BDT)') }} <span class="text-red-500">*</span>
                                </label>
                                <input type="number" step="0.01" min="10" name="amount" id="amount" required value="{{ old('amount') }}" placeholder="{{ __('e.g. 5000') }}" class="w-full text-sm rounded-xl border-slate-200 p-2.5 bg-slate-50 border focus:bg-white focus:ring-2 focus:ring-[#2375b8] focus:outline-none text-slate-800 font-normal">
                            </div>
                            <div>
                                <label for="payment_method" class="block text-sm font-medium text-slate-700 mb-1">
                                    {{ __('Method') }} <span class="text-red-500">*</span>
                                </label>
                                <select name="payment_method" id="payment_method" required class="w-full text-sm rounded-xl border-slate-200 p-2.5 bg-slate-50 border focus:bg-white focus:ring-2 focus:ring-[#2375b8] focus:outline-none text-slate-800 font-normal">
                                    <option value="bkash" {{ old('payment_method') === 'bkash' ? 'selected' : '' }}>{{ __('bKash') }}</option>
                                    <option value="nagad" {{ old('payment_method') === 'nagad' ? 'selected' : '' }}>{{ __('Nagad') }}</option>
                                    <option value="rocket" {{ old('payment_method') === 'rocket' ? 'selected' : '' }}>{{ __('Rocket') }}</option>
                                    <option value="bank_transfer" {{ old('payment_method') === 'bank_transfer' ? 'selected' : '' }}>{{ __('Bank Transfer') }}</option>
                                </select>
                            </div>
                        </div>

                        <!-- Transaction ID -->
                        <div>
                            <label for="transaction_id" class="block text-sm font-medium text-slate-700 mb-1">
                                {{ __('Transaction ID (TrxID)') }} <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="transaction_id" id="transaction_id" required value="{{ old('transaction_id') }}" placeholder="{{ __('e.g. BKS982341ABC or Bank Slip No.') }}" class="w-full text-sm rounded-xl border-slate-200 p-2.5 bg-slate-50 border focus:bg-white focus:ring-2 focus:ring-[#2375b8] focus:outline-none font-mono text-slate-800 font-normal">
                        </div>

                        <!-- Notes -->
                        <div>
                            <label for="notes" class="block text-sm font-medium text-slate-700 mb-1">
                                {{ __('Message or Reference (Optional)') }}
                            </label>
                            <textarea name="notes" id="notes" rows="2" placeholder="{{ __('Any dedication or note for the foundation...') }}" class="w-full text-sm rounded-xl border-slate-200 p-2.5 bg-slate-50 border focus:bg-white focus:ring-2 focus:ring-[#2375b8] focus:outline-none text-slate-800 font-normal">{{ old('notes') }}</textarea>
                            <span class="text-xs text-slate-400 font-normal block mt-1">{{ __('Never write PINs or passwords in notes.') }}</span>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="w-full py-3.5 rounded-xl font-semibold text-base text-white bg-orange-500 hover:bg-orange-600 shadow-md shadow-orange-500/25 transition">
                                {{ __('Submit Record for Verification') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

@endsection
