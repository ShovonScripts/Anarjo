<div>
    <x-breadcrumbs :items="[['label' => 'Cart', 'url' => route('cart')], ['label' => 'Checkout']]" />

    {{-- Order Progress --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-4">
        <div class="flex items-center gap-2 md:gap-4 text-xs font-semibold uppercase tracking-widest">
            <span class="flex items-center gap-2 text-brand-600">
                <span class="w-6 h-6 rounded-full bg-brand-600 text-white flex items-center justify-center text-[10px] font-bold">1</span>
                Cart
            </span>
            <span class="flex-1 h-px bg-brand-600"></span>
            <span class="flex items-center gap-2 text-brand-600">
                <span class="w-6 h-6 rounded-full bg-brand-600 text-white flex items-center justify-center text-[10px] font-bold">2</span>
                Checkout
            </span>
            <span class="flex-1 h-px bg-neutral-200"></span>
            <span class="flex items-center gap-2 text-neutral-400">
                <span class="w-6 h-6 rounded-full border-2 border-neutral-300 flex items-center justify-center text-[10px] font-bold">3</span>
                Confirmation
            </span>
        </div>
    </div>

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6">
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 text-sm font-medium flex items-center gap-3">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ session('error') }}
            </div>
        </div>
    @endif

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <form wire:submit="placeOrder" class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        {{-- Address Form --}}
        <div class="lg:col-span-2">
            <div class="border border-neutral-200 p-6 md:p-8 bg-white">
                <h2 class="text-lg font-bold uppercase tracking-wider mb-8">Shipping Address</h2>
                <div class="space-y-5">
                    {{-- Saved Addresses Dropdown (Logged-in Users) --}}
                    @if(auth()->check() && count($savedAddresses) > 0)
                        <div class="bg-neutral-50 border border-neutral-200 p-4 rounded-none">
                            <label class="block text-xs font-semibold uppercase tracking-widest mb-2">Saved Addresses</label>
                            <div class="flex items-center gap-4">
                                <select wire:model.live="selected_address_id" class="flex-1 input-field appearance-none bg-white">
                                    <option value="0">-- Select a saved address --</option>
                                    @foreach($savedAddresses as $addr)
                                        <option value="{{ $addr['id'] }}">
                                            {{ $addr['name'] }} — {{ $addr['address'] }}, {{ $addr['area'] }}, {{ $addr['district'] }} ({{ $addr['phone'] }})
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" wire:click="useNewAddress" class="text-sm font-semibold text-brand-600 hover:text-brand-700 whitespace-nowrap">
                                    Use New Address
                                </button>
                            </div>
                            <p class="text-xs text-neutral-500 mt-2">Select an address to auto-fill the form below, or click "Use New Address".</p>
                        </div>
                    @endif
                    <div class="grid grid-cols-2 gap-5">
                        @guest
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold uppercase tracking-widest mb-2">Email Address</label>
                            <input type="email" wire:model="email" class="input-field" placeholder="For order confirmation">
                            @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        @endguest
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest mb-2">Full Name</label>
                            <input wire:model="name" class="input-field" placeholder="Full name as per ID">
                            @error('name') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest mb-2">Phone</label>
                            <input wire:model="phone" class="input-field" placeholder="01XXXXXXXXX">
                            @error('phone') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest mb-2">District</label>
                            <input wire:model.live="district" class="input-field" placeholder="e.g. Dhaka, Chattogram">
                            @error('district') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest mb-2">Area</label>
                            <input wire:model="area" class="input-field" placeholder="e.g. Dhanmondi, Banani">
                            @error('area') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-span-2">
                            <label class="block text-xs font-semibold uppercase tracking-widest mb-2">Full Address</label>
                            <textarea wire:model="address" rows="2" class="input-field" placeholder="House #, Road #, Building, Floor, Flat..."></textarea>
                            @error('address') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-widest mb-2">Postal Code</label>
                            <input wire:model="postal_code" class="input-field" placeholder="e.g. 1205">
                        </div>
                    </div>

                    {{-- Shipping Cost Live Update --}}
                    @if($district)
                        <div class="bg-neutral-50 border border-neutral-200 px-4 py-3 text-sm flex items-center gap-3">
                            <svg class="w-4 h-4 text-neutral-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 17l4 4 4-4m-4-5v9M20.88 18.09A5 5 0 0018 9h-1.26A8 8 0 103 16.29"/></svg>
                            <span class="text-neutral-600">
                                Shipping to <span class="font-semibold">{{ $district }}</span>:
                                @if($shipping > 0)
                                    <span class="font-semibold">{{ $currency }}{{ number_format($shipping) }}</span>
                                @else
                                    <span class="font-semibold text-black">Free</span> — You qualify for free shipping!
                                @endif
                            </span>
                        </div>
                    @endif

                    <div class="pt-6 border-t border-neutral-200">
                        <h3 class="text-xs font-semibold uppercase tracking-widest mb-4">Payment Method</h3>
                        <div class="space-y-3">
                            @foreach($paymentMethods as $pm)
                                <label class="border {{ $payment_method === $pm['id'] ? 'border-black bg-neutral-50' : 'border-neutral-200' }} p-4 flex items-center gap-4 cursor-pointer hover:border-black transition-all duration-200 group">
                                    <input type="radio" wire:model.live="payment_method" value="{{ $pm['id'] }}" class="text-black focus:ring-black w-4 h-4">
                                    <div class="flex-1">
                                        <span class="text-sm font-semibold">{{ $pm['label'] }}</span>
                                        <p class="text-xs text-neutral-500 mt-0.5">{{ $pm['description'] }}</p>
                                    </div>
                                    @if($pm['icon'] === 'cash')
                                        <svg class="w-6 h-6 text-neutral-400 group-hover:text-black transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                                    @else
                                        <svg class="w-6 h-6 text-neutral-400 group-hover:text-[#E2136E] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    @endif
                                </label>
                            @endforeach
                        </div>
                        @error('payment_method') <span class="text-xs text-red-600 mt-2 block">{{ $message }}</span> @enderror

                        @if($payment_method === 'bkash')
                            @php
                                $bkashNumber = setting('bkash_number');
                                $bkashType = setting('bkash_account_type', 'Personal');
                                $bkashActionEn = match ($bkashType) {
                                    'Merchant' => 'Make Payment',
                                    'Agent' => 'Cash Out',
                                    default => 'Send Money',
                                };
                                $bkashActionBn = match ($bkashType) {
                                    'Merchant' => 'পেমেন্ট (Make Payment)',
                                    'Agent' => 'ক্যাশ আউট (Cash Out)',
                                    default => 'সেন্ড মানি (Send Money)',
                                };
                                $bkashTypeBn = match ($bkashType) {
                                    'Merchant' => 'মার্চেন্ট',
                                    'Agent' => 'এজেন্ট',
                                    default => 'পার্সোনাল',
                                };
                            @endphp
                            <div class="mt-4 border border-[#E2136E]/30 bg-[#FDF2F8]/60 p-5 space-y-5" x-data="{ copied: false }">
                                {{-- Header & Account Number --}}
                                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-pink-200/70 pb-4">
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-wider text-[#BE185D]">
                                            Manual bKash Payment Instructions
                                        </p>
                                        <p class="text-xs font-semibold text-[#9D174D] mt-0.5">
                                            ম্যানুয়াল বিকাশ পেমেন্ট নির্দেশনা
                                        </p>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <div class="bg-white border border-pink-200 px-3 py-2 text-right">
                                            <p class="text-[10px] uppercase tracking-wider text-neutral-400">Payable / পরিশোধযোগ্য</p>
                                            <p class="text-sm font-extrabold font-mono text-neutral-900">{{ $currency }}{{ number_format($total) }}</p>
                                        </div>
                                        @if($bkashNumber)
                                            <div class="bg-white border border-pink-200 px-3 py-2 flex items-center gap-3">
                                                <div>
                                                    <p class="text-[10px] uppercase tracking-wider text-neutral-400">{{ $bkashType }} ({{ $bkashTypeBn }})</p>
                                                    <p class="text-sm font-bold font-mono text-[#E2136E]">{{ $bkashNumber }}</p>
                                                </div>
                                                <button type="button"
                                                    @click="navigator.clipboard.writeText('{{ $bkashNumber }}'); copied = true; setTimeout(() => copied = false, 2000)"
                                                    class="text-[11px] font-semibold px-2.5 py-1 bg-[#E2136E] text-white hover:bg-[#BE185D] transition-colors shrink-0">
                                                    <span x-show="!copied">Copy / কপি</span>
                                                    <span x-show="copied" x-cloak>Copied!</span>
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                @if(! $bkashNumber)
                                    <div class="bg-amber-50 border border-amber-200 text-amber-800 px-3.5 py-2.5 text-xs space-y-1">
                                        <p class="font-semibold">Store bKash number is not configured yet. Please check Admin Settings &rarr; Payment or choose Cash on Delivery.</p>
                                        <p>দোকানের বিকাশ নম্বর এখনো সেট করা হয়নি। অনুগ্রহ করে অ্যাডমিন সেটিংস থেকে নম্বর যোগ করুন অথবা ক্যাশ অন ডেলিভারি বেছে নিন।</p>
                                    </div>
                                @endif

                                {{-- Custom Admin Note (if set) --}}
                                @if(setting('bkash_instructions'))
                                    <div class="bg-white border border-pink-200/80 px-3.5 py-2.5 text-xs text-neutral-700 leading-relaxed">
                                        {{ setting('bkash_instructions') }}
                                    </div>
                                @endif

                                {{-- Step-by-Step Bilingual Guide --}}
                                <div class="bg-white border border-pink-100 p-4 space-y-3 text-xs">
                                    <div class="flex items-start gap-2.5">
                                        <span class="w-5 h-5 rounded-full bg-[#E2136E] text-white flex items-center justify-center text-[10px] font-bold shrink-0 mt-0.5">1</span>
                                        <div class="space-y-0.5 text-neutral-700">
                                            <p>Open your <strong>bKash App</strong> or dial <code class="font-mono font-bold text-[#BE185D]">*247#</code>, then select <strong>{{ $bkashActionEn }}</strong>.</p>
                                            <p class="text-neutral-500">আপনার <strong>বিকাশ অ্যাপ</strong> খুলুন অথবা <code class="font-mono font-bold text-[#BE185D]">*247#</code> ডায়াল করে <strong>{{ $bkashActionBn }}</strong> অপশনে যান।</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-2.5">
                                        <span class="w-5 h-5 rounded-full bg-[#E2136E] text-white flex items-center justify-center text-[10px] font-bold shrink-0 mt-0.5">2</span>
                                        <div class="space-y-0.5 text-neutral-700">
                                            <p>Enter our {{ $bkashType }} bKash number @if($bkashNumber)<strong class="font-mono text-[#E2136E]">{{ $bkashNumber }}</strong>@endif and send the exact amount <strong class="text-neutral-900">{{ $currency }}{{ number_format($total) }}</strong>.</p>
                                            <p class="text-neutral-500">আমাদের {{ $bkashTypeBn }} বিকাশ নম্বরে @if($bkashNumber)<strong class="font-mono text-[#E2136E]">{{ $bkashNumber }}</strong>@endif সঠিক পরিমাণ <strong class="text-neutral-900">{{ $currency }}{{ number_format($total) }}</strong> পাঠান।</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-2.5">
                                        <span class="w-5 h-5 rounded-full bg-[#E2136E] text-white flex items-center justify-center text-[10px] font-bold shrink-0 mt-0.5">3</span>
                                        <div class="space-y-0.5 text-neutral-700">
                                            <p>Note down the <strong>Transaction ID (TrxID)</strong> from the bKash confirmation SMS or app receipt.</p>
                                            <p class="text-neutral-500">পেমেন্ট সম্পন্ন হলে বিকাশ কনফার্মেশন মেসেজ বা অ্যাপ থেকে প্রাপ্ত <strong>Transaction ID (TrxID)</strong> সংগ্রহ করুন।</p>
                                        </div>
                                    </div>
                                    <div class="flex items-start gap-2.5">
                                        <span class="w-5 h-5 rounded-full bg-[#E2136E] text-white flex items-center justify-center text-[10px] font-bold shrink-0 mt-0.5">4</span>
                                        <div class="space-y-0.5 text-neutral-700">
                                            <p>Enter <strong>Your bKash Number</strong> and the <strong>TrxID</strong> below, then click <strong>Place Order</strong>. Our team will verify your payment.</p>
                                            <p class="text-neutral-500">নিচের ঘরে <strong>আপনার বিকাশ নম্বর</strong> ও <strong>TrxID</strong> লিখে <strong>Place Order</strong> বাটনে ক্লিক করুন। আমরা যাচাই করে অর্ডার কনফার্ম করব।</p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Input Fields --}}
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-semibold uppercase tracking-wider mb-1">Your bKash Number</label>
                                        <p class="text-[11px] text-neutral-500 mb-2">যে বিকাশ নম্বর থেকে টাকা পাঠিয়েছেন</p>
                                        <input type="text" wire:model="bkash_sender_number" class="input-field bg-white" placeholder="01XXXXXXXXX">
                                        @error('bkash_sender_number') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                    <div>
                                        <label class="block text-xs font-semibold uppercase tracking-wider mb-1">bKash Transaction ID (TrxID)</label>
                                        <p class="text-[11px] text-neutral-500 mb-2">বিকাশ মেসেজে প্রাপ্ত TrxID লিখুন</p>
                                        <input type="text" wire:model="bkash_trx_id" class="input-field bg-white uppercase font-mono" placeholder="e.g. C8N2K4M9P1">
                                        @error('bkash_trx_id') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-widest mb-2">Order Notes (optional)</label>
                        <textarea wire:model="notes" rows="2" class="input-field" placeholder="Any special delivery instructions..."></textarea>
                    </div>
                </div>

                @error('cart')
                    <div class="bg-red-50 border border-red-200 text-red-700 text-sm px-4 py-3 mt-6 flex items-center gap-3">
                        <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4.5c-.77-.833-2.694-.833-3.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z"/></svg>
                        {{ $message }}
                    </div>
                @enderror

                {{-- Mobile: Show order summary + submit inline --}}
                <div class="lg:hidden mt-8 pt-6 border-t border-neutral-200">
                    <div class="space-y-3 text-sm mb-6">
                        <div class="flex justify-between"><span class="text-neutral-600">Subtotal</span><span class="font-semibold">{{ $currency }}{{ number_format($subtotal) }}</span></div>
                        <div class="flex justify-between"><span class="text-neutral-600">Shipping</span><span class="font-semibold">{{ $shipping > 0 ? $currency . number_format($shipping) : 'Free' }}</span></div>
                        @if($discount > 0)
                            <div class="flex justify-between text-green-600"><span>Discount</span><span>-{{ $currency }}{{ number_format($discount) }}</span></div>
                        @endif
                        <div class="border-t border-neutral-200 pt-2 flex justify-between font-bold text-lg">
                            <span>Total</span>
                            <span>{{ $currency }}{{ number_format($total) }}</span>
                        </div>
                    </div>
                    <button type="submit" wire:loading.attr="disabled" class="btn-primary w-full text-center">
                        <span wire:loading.remove wire:target="placeOrder">Place Order — {{ $currency }}{{ number_format($total) }}</span>
                        <span wire:loading wire:target="placeOrder" class="inline-flex items-center gap-2">
                            <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                            Placing your order…
                        </span>
                    </button>
                </div>
            </div>
        </div>

        {{-- Order Summary Sidebar --}}
        <div class="hidden lg:block">
            <div class="border border-neutral-200 p-6 sticky top-24 bg-white">
                <h3 class="text-sm font-semibold uppercase tracking-widest mb-6">Order Summary</h3>
                <div class="space-y-4">
                    @foreach($items as $item)
                        <div class="flex gap-3">
                            <div class="w-12 h-16 bg-neutral-100 flex-shrink-0 flex items-center justify-center text-sm overflow-hidden">
                                @if($item['image'])
                                    <img src="{{ asset('storage/' . $item['image']) }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-neutral-300">+</span>
                                @endif
                            </div>
                            <div class="flex-1 text-sm min-w-0">
                                <p class="font-semibold text-xs uppercase tracking-wider truncate">{{ $item['title'] }}</p>
                                <p class="text-neutral-500 text-xs mt-1">Qty: {{ $item['qty'] }}</p>
                                <p class="font-bold mt-1">{{ $currency }}{{ number_format($item['price'] * $item['qty']) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Coupon --}}
                <div class="border-t border-neutral-200 pt-4 mt-4">
                    @if($appliedCoupon)
                        <div class="flex justify-between items-center">
                            <div class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span class="font-semibold text-green-700 text-sm uppercase">{{ $appliedCoupon->code }}</span>
                            </div>
                            <button wire:click="removeCoupon" type="button" class="text-xs text-red-600 hover:text-red-700 font-semibold transition-colors">Remove</button>
                        </div>
                    @else
                        <div class="flex gap-2">
                            <input type="text" wire:model="coupon_code" placeholder="Coupon code" class="flex-1 px-3 py-2 border border-neutral-300 text-sm focus:outline-none focus:border-black transition-colors uppercase">
                            <button type="button" wire:click="applyCoupon" wire:loading.attr="disabled" class="px-4 py-2 text-sm font-semibold bg-black text-white hover:bg-neutral-800 transition-colors disabled:opacity-50">
                                <span wire:loading.remove wire:target="applyCoupon">Apply</span>
                                <span wire:loading wire:target="applyCoupon">
                                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                                </span>
                            </button>
                        </div>
                        @error('coupon_code') <span class="text-xs text-red-600 mt-2 block">{{ $message }}</span> @enderror
                    @endif
                </div>

                <div class="border-t border-neutral-200 pt-4 mt-4 space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-neutral-600">Subtotal</span><span class="font-semibold">{{ $currency }}{{ number_format($subtotal) }}</span></div>
                    <div class="flex justify-between">
                        <span class="text-neutral-600">Shipping</span>
                        <span class="font-semibold">{{ $shipping > 0 ? $currency . number_format($shipping) : 'Free' }}</span>
                    </div>
                    @if($discount > 0)
                        <div class="flex justify-between text-green-600"><span>Discount</span><span>-{{ $currency }}{{ number_format($discount) }}</span></div>
                    @endif
                    <div class="border-t border-neutral-200 pt-2 flex justify-between font-bold text-lg">
                        <span>Total</span>
                        <span>{{ $currency }}{{ number_format($total) }}</span>
                    </div>
                </div>

                <button type="submit" wire:loading.attr="disabled" class="btn-primary w-full text-center mt-6">
                    <span wire:loading.remove wire:target="placeOrder">Place Order — {{ $currency }}{{ number_format($total) }}</span>
                    <span wire:loading wire:target="placeOrder" class="inline-flex items-center gap-2">
                        <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/></svg>
                        Placing your order…
                    </span>
                </button>

                <p class="text-xs text-neutral-400 text-center mt-4">
                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Secure checkout. Your data is protected.
                </p>
            </div>
        </div>
    </form>
    </div>
</div>
