@extends('layouts.admin')

@section('title', 'Dashboard - Admin - ' . config('app.name'))

@section('header', 'Dashboard')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
@endpush

@section('content')
{{-- Stat Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 mb-8">
    <a href="{{ route('admin.reports') }}" class="group bg-white border border-neutral-200/80 border-l-4 border-l-emerald-500 shadow-sm hover:shadow-md transition-shadow p-5 block">
        <div class="flex items-center justify-between mb-1">
            <p class="text-xs font-semibold uppercase tracking-widest text-neutral-500 group-hover:text-neutral-800 transition-colors">Revenue</p>
            <span class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center text-emerald-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </span>
        </div>
        <p class="text-2xl font-extrabold tracking-tight text-neutral-900">৳{{ number_format($stats['revenue'] ?? 0) }}</p>
        <p class="text-xs text-emerald-700 font-medium mt-1">৳{{ number_format($stats['month_revenue'] ?? 0) }} this month</p>
    </a>

    <a href="{{ route('admin.orders') }}" class="group bg-white border border-neutral-200/80 border-l-4 border-l-blue-500 shadow-sm hover:shadow-md transition-shadow p-5 block">
        <div class="flex items-center justify-between mb-1">
            <p class="text-xs font-semibold uppercase tracking-widest text-neutral-500 group-hover:text-neutral-800 transition-colors">Orders</p>
            <span class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </span>
        </div>
        <p class="text-2xl font-extrabold tracking-tight text-neutral-900">{{ $stats['total_orders'] ?? 0 }}</p>
        @if(($stats['pending_orders'] ?? 0) > 0)
            <p class="text-xs text-amber-600 font-medium mt-1">{{ $stats['pending_orders'] }} pending &middot; {{ $stats['today_orders'] ?? 0 }} today</p>
        @else
            <p class="text-xs text-neutral-400 mt-1">{{ $stats['delivered_orders'] ?? 0 }} delivered &middot; {{ $stats['today_orders'] ?? 0 }} today</p>
        @endif
    </a>

    <a href="{{ route('admin.books') }}" class="group bg-white border border-neutral-200/80 border-l-4 border-l-violet-500 shadow-sm hover:shadow-md transition-shadow p-5 block">
        <div class="flex items-center justify-between mb-1">
            <p class="text-xs font-semibold uppercase tracking-widest text-neutral-500 group-hover:text-neutral-800 transition-colors">Books</p>
            <span class="w-8 h-8 rounded-lg bg-violet-50 flex items-center justify-center text-violet-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </span>
        </div>
        <p class="text-2xl font-extrabold tracking-tight text-neutral-900">{{ $stats['published_books'] ?? 0 }}</p>
        <p class="text-xs text-neutral-400 mt-1">
            {{ $stats['total_books'] ?? 0 }} total &middot; {{ $stats['total_categories'] ?? 0 }} categories
        </p>
    </a>

    <a href="{{ route('admin.reviews') }}" class="group bg-white border border-neutral-200/80 border-l-4 border-l-rose-500 shadow-sm hover:shadow-md transition-shadow p-5 block">
        <div class="flex items-center justify-between mb-1">
            <p class="text-xs font-semibold uppercase tracking-widest text-neutral-500 group-hover:text-neutral-800 transition-colors">Reviews</p>
            <span class="w-8 h-8 rounded-lg bg-rose-50 flex items-center justify-center text-rose-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
            </span>
        </div>
        <p class="text-2xl font-extrabold tracking-tight text-neutral-900">{{ $stats['total_reviews'] ?? 0 }}</p>
        @if(($stats['pending_reviews'] ?? 0) > 0)
            <p class="text-xs text-rose-600 font-medium mt-1">{{ $stats['pending_reviews'] }} pending approval</p>
        @else
            <p class="text-xs text-neutral-400 mt-1">All moderated</p>
        @endif
    </a>

    <a href="{{ route('admin.authors') }}" class="group bg-white border border-neutral-200/80 border-l-4 border-l-orange-500 shadow-sm hover:shadow-md transition-shadow p-5 block">
        <div class="flex items-center justify-between mb-1">
            <p class="text-xs font-semibold uppercase tracking-widest text-neutral-500 group-hover:text-neutral-800 transition-colors">Authors</p>
            <span class="w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center text-orange-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            </span>
        </div>
        <p class="text-2xl font-extrabold tracking-tight text-neutral-900">{{ $stats['total_authors'] ?? 0 }}</p>
        <p class="text-xs text-neutral-400 mt-1">Registered authors</p>
    </a>

    <a href="{{ route('admin.users') }}" class="group bg-white border border-neutral-200/80 border-l-4 border-l-cyan-500 shadow-sm hover:shadow-md transition-shadow p-5 block">
        <div class="flex items-center justify-between mb-1">
            <p class="text-xs font-semibold uppercase tracking-widest text-neutral-500 group-hover:text-neutral-800 transition-colors">Users</p>
            <span class="w-8 h-8 rounded-lg bg-cyan-50 flex items-center justify-center text-cyan-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>
            </span>
        </div>
        <p class="text-2xl font-extrabold tracking-tight text-neutral-900">{{ $stats['total_users'] ?? 0 }}</p>
        <p class="text-xs text-neutral-400 mt-1">Registered accounts</p>
    </a>

    <a href="{{ route('admin.blogs') }}" class="group bg-white border border-neutral-200/80 border-l-4 border-l-yellow-500 shadow-sm hover:shadow-md transition-shadow p-5 block">
        <div class="flex items-center justify-between mb-1">
            <p class="text-xs font-semibold uppercase tracking-widest text-neutral-500 group-hover:text-neutral-800 transition-colors">Blog Posts</p>
            <span class="w-8 h-8 rounded-lg bg-yellow-50 flex items-center justify-center text-yellow-600">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
            </span>
        </div>
        <p class="text-2xl font-extrabold tracking-tight text-neutral-900">{{ $stats['published_blogs'] ?? 0 }}</p>
        <p class="text-xs text-neutral-400 mt-1">{{ $stats['total_blogs'] ?? 0 }} total posts</p>
    </a>

    @if(stationeryEnabled())
        <a href="{{ route('admin.stationeries') }}" class="group bg-white border border-neutral-200/80 border-l-4 border-l-neutral-800 shadow-sm hover:shadow-md transition-shadow p-5 block">
            <div class="flex items-center justify-between mb-1">
                <p class="text-xs font-semibold uppercase tracking-widest text-neutral-500 group-hover:text-neutral-800 transition-colors">Stationery</p>
                <span class="w-8 h-8 rounded-lg bg-neutral-100 flex items-center justify-center text-neutral-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                </span>
            </div>
            <p class="text-2xl font-extrabold tracking-tight text-neutral-900">{{ $stats['total_stationeries'] ?? 0 }}</p>
            <p class="text-xs text-neutral-400 mt-1">{{ $stats['delivered_orders'] ?? 0 }} orders delivered</p>
        </a>
    @else
        <a href="{{ route('admin.orders') }}" class="group bg-white border border-neutral-200/80 border-l-4 border-l-neutral-800 shadow-sm hover:shadow-md transition-shadow p-5 block">
            <div class="flex items-center justify-between mb-1">
                <p class="text-xs font-semibold uppercase tracking-widest text-neutral-500 group-hover:text-neutral-800 transition-colors">Delivered</p>
                <span class="w-8 h-8 rounded-lg bg-neutral-100 flex items-center justify-center text-neutral-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </span>
            </div>
            <p class="text-2xl font-extrabold tracking-tight text-neutral-900">{{ $stats['delivered_orders'] ?? 0 }}</p>
            <p class="text-xs text-neutral-400 mt-1">{{ $stats['processing_orders'] ?? 0 }} processing</p>
        </a>
    @endif
</div>

{{-- Charts Row 1 --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    {{-- Revenue Line Chart --}}
    <div class="lg:col-span-2 bg-white shadow-sm border border-neutral-200">
        <div class="flex items-center justify-between px-6 py-4 border-b border-neutral-200">
            <h3 class="text-sm font-bold tracking-tight">Revenue Overview</h3>
            <span class="text-xs text-neutral-400">Last 12 months</span>
        </div>
        <div class="p-6">
            <div class="relative h-60">
                <canvas id="revenueChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Order Status Doughnut --}}
    <div class="bg-white shadow-sm border border-neutral-200">
        <div class="flex items-center justify-between px-6 py-4 border-b border-neutral-200">
            <h3 class="text-sm font-bold tracking-tight">Order Status</h3>
            <span class="text-xs text-neutral-400">{{ $stats['total_orders'] ?? 0 }} total</span>
        </div>
        <div class="p-6">
            @if(($stats['total_orders'] ?? 0) > 0 && $orderStatuses->count())
                <div class="relative h-60">
                    <canvas id="orderStatusChart"></canvas>
                </div>
            @else
                <div class="h-60 flex flex-col items-center justify-center text-center text-neutral-400">
                    <svg class="w-8 h-8 mb-2 text-neutral-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <p class="text-sm font-medium text-neutral-500">No orders recorded yet</p>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Charts Row 2 --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
    {{-- Monthly Orders Bar --}}
    <div class="bg-white shadow-sm border border-neutral-200">
        <div class="flex items-center justify-between px-6 py-4 border-b border-neutral-200">
            <h3 class="text-sm font-bold tracking-tight">Monthly Orders</h3>
            <span class="text-xs text-neutral-400">Last 12 months</span>
        </div>
        <div class="p-6">
            <div class="relative h-56">
                <canvas id="ordersChart"></canvas>
            </div>
        </div>
    </div>

    {{-- Top Categories Bar --}}
    <div class="bg-white shadow-sm border border-neutral-200">
        <div class="flex items-center justify-between px-6 py-4 border-b border-neutral-200">
            <h3 class="text-sm font-bold tracking-tight">Top Categories</h3>
            <span class="text-xs text-neutral-400">By book count</span>
        </div>
        <div class="p-6">
            @if($topCategories->count())
                <div class="relative h-56">
                    <canvas id="categoriesChart"></canvas>
                </div>
            @else
                <div class="h-56 flex items-center justify-center text-sm text-neutral-400">No categories found.</div>
            @endif
        </div>
    </div>
</div>

{{-- Recent Orders + Quick Actions & Attention --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
    {{-- Recent Orders --}}
    <div class="lg:col-span-2 bg-white shadow-sm border border-neutral-200">
        <div class="flex items-center justify-between px-6 py-4 border-b border-neutral-200">
            <h3 class="text-sm font-bold tracking-tight">Recent Orders</h3>
            <a href="{{ route('admin.orders') }}" class="text-xs font-semibold uppercase tracking-wider text-neutral-500 hover:text-black transition-colors">View All</a>
        </div>
        @if($recentOrders->count())
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="bg-neutral-50 text-left">
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider">Order</th>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider">Customer</th>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider">Items</th>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider">Payment</th>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider">Delivery</th>
                            <th class="px-6 py-3 text-xs font-semibold uppercase tracking-wider">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200">
                        @foreach($recentOrders as $order)
                            <tr class="hover:bg-neutral-50 transition-colors">
                                <td class="px-6 py-3">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="font-medium hover:text-brand-600 transition-colors">#{{ $order->invoice_no ?? $order->id }}</a>
                                </td>
                                <td class="px-6 py-3 text-neutral-600 truncate max-w-[140px]">{{ $order->user?->name ?? $order->guest_email ?? 'Guest' }}</td>
                                <td class="px-6 py-3 text-neutral-600">{{ $order->items_count }} items</td>
                                <td class="px-6 py-3 font-medium">৳{{ number_format($order->total) }}</td>
                                <td class="px-6 py-3">
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold uppercase tracking-wider
                                        {{ $order->payment_status === 'completed' ? 'text-emerald-600' : ($order->payment_status === 'pending' ? 'text-amber-600' : 'text-neutral-400') }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $order->payment_status === 'completed' ? 'bg-emerald-500' : ($order->payment_status === 'pending' ? 'bg-amber-500' : 'bg-neutral-400') }}"></span>
                                        {{ ucfirst($order->payment_status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-3">
                                    @php
                                        $statusColors = ['pending' => 'text-amber-600', 'processing' => 'text-blue-600', 'shipped' => 'text-violet-600', 'delivered' => 'text-emerald-600', 'cancelled' => 'text-red-600'];
                                        $statusDots = ['pending' => 'bg-amber-500', 'processing' => 'bg-blue-500', 'shipped' => 'bg-violet-500', 'delivered' => 'bg-emerald-500', 'cancelled' => 'bg-red-500'];
                                        $ds = $order->delivery_status ?? 'pending';
                                    @endphp
                                    <span class="inline-flex items-center gap-1 text-xs font-semibold uppercase tracking-wider {{ $statusColors[$ds] ?? 'text-neutral-400' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $statusDots[$ds] ?? 'bg-neutral-400' }}"></span>
                                        {{ ucfirst($ds) }}
                                    </span>
                                </td>
                                <td class="px-6 py-3 text-neutral-500 text-xs whitespace-nowrap">{{ $order->created_at->format('M d, Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-8 text-center text-sm text-neutral-500">No orders yet.</div>
        @endif
    </div>

    {{-- Needs Attention + Quick Actions --}}
    <div class="space-y-6">
        <div class="bg-white shadow-sm border border-neutral-200 p-6">
            <h3 class="text-sm font-bold tracking-tight mb-4">Needs Attention</h3>
            @php
                $attentionItems = array_filter([
                    ($stats['pending_orders'] ?? 0) > 0 ? ['label' => $stats['pending_orders'] . ' pending orders', 'route' => route('admin.orders'), 'cls' => 'bg-amber-50 text-amber-800 hover:bg-amber-100'] : null,
                    ($stats['pending_reviews'] ?? 0) > 0 ? ['label' => $stats['pending_reviews'] . ' pending reviews', 'route' => route('admin.reviews'), 'cls' => 'bg-rose-50 text-rose-800 hover:bg-rose-100'] : null,
                    ($stats['pending_comments'] ?? 0) > 0 ? ['label' => $stats['pending_comments'] . ' pending comments', 'route' => route('admin.comments'), 'cls' => 'bg-blue-50 text-blue-800 hover:bg-blue-100'] : null,
                    ($stats['pending_manuscripts'] ?? 0) > 0 ? ['label' => $stats['pending_manuscripts'] . ' new manuscripts', 'route' => route('admin.manuscripts'), 'cls' => 'bg-violet-50 text-violet-800 hover:bg-violet-100'] : null,
                    ($stats['unread_messages'] ?? 0) > 0 ? ['label' => $stats['unread_messages'] . ' unread messages', 'route' => route('admin.contact-messages'), 'cls' => 'bg-cyan-50 text-cyan-800 hover:bg-cyan-100'] : null,
                    ($stats['low_stock_books'] ?? 0) > 0 ? ['label' => $stats['low_stock_books'] . ' low-stock books', 'route' => route('admin.books'), 'cls' => 'bg-orange-50 text-orange-800 hover:bg-orange-100'] : null,
                ]);
            @endphp

            @if(count($attentionItems))
                <div class="space-y-2">
                    @foreach($attentionItems as $item)
                        <a href="{{ $item['route'] }}" class="flex items-center justify-between px-4 py-2.5 rounded text-sm font-medium transition-colors {{ $item['cls'] }}">
                            <span>{{ $item['label'] }}</span>
                            <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="flex items-center gap-2.5 px-4 py-3 bg-emerald-50 text-emerald-700 rounded text-sm font-medium">
                    <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span>All caught up — no pending actions.</span>
                </div>
            @endif
        </div>

        <div class="bg-white shadow-sm border border-neutral-200 p-6">
            <h3 class="text-sm font-bold tracking-tight mb-4">Quick Actions</h3>
            <div class="space-y-2">
                <a href="{{ route('admin.books') }}" class="flex items-center gap-3 px-4 py-2.5 border border-neutral-200 hover:border-black transition-colors text-sm font-medium group">
                    <svg class="w-4 h-4 text-neutral-400 group-hover:text-black transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Manage Books
                </a>
                @if(stationeryEnabled())
                    <a href="{{ route('admin.stationeries') }}" class="flex items-center gap-3 px-4 py-2.5 border border-neutral-200 hover:border-black transition-colors text-sm font-medium group">
                        <svg class="w-4 h-4 text-neutral-400 group-hover:text-black transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                        Manage Stationeries
                    </a>
                @endif
                <a href="{{ route('admin.blogs.create') }}" class="flex items-center gap-3 px-4 py-2.5 border border-neutral-200 hover:border-black transition-colors text-sm font-medium group">
                    <svg class="w-4 h-4 text-neutral-400 group-hover:text-black transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    Write New Post
                </a>
                <a href="{{ route('admin.reports') }}" class="flex items-center gap-3 px-4 py-2.5 border border-neutral-200 hover:border-black transition-colors text-sm font-medium group">
                    <svg class="w-4 h-4 text-neutral-400 group-hover:text-black transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    View Reports
                </a>
                <a href="{{ route('admin.settings') }}" class="flex items-center gap-3 px-4 py-2.5 border border-neutral-200 hover:border-black transition-colors text-sm font-medium group">
                    <svg class="w-4 h-4 text-neutral-400 group-hover:text-black transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Site Settings
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Inventory & Best Sellers --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Low Stock Books --}}
    <div class="bg-white shadow-sm border border-neutral-200">
        <div class="flex items-center justify-between px-6 py-4 border-b border-neutral-200">
            <h3 class="text-sm font-bold tracking-tight">Low Stock Books</h3>
            <a href="{{ route('admin.books') }}" class="text-xs font-semibold uppercase tracking-wider text-neutral-500 hover:text-black transition-colors">Inventory</a>
        </div>
        @if($lowStockBooks->count())
            <div class="divide-y divide-neutral-200">
                @foreach($lowStockBooks as $book)
                    <div class="flex items-center justify-between px-6 py-3 text-sm">
                        <span class="font-medium text-neutral-800 truncate pr-4">{{ $book->title }}</span>
                        <span class="shrink-0 text-xs font-bold px-2.5 py-0.5 rounded {{ $book->stock <= 0 ? 'bg-red-50 text-red-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $book->stock <= 0 ? 'Out of stock' : $book->stock . ' left' }}
                        </span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-6 text-sm text-neutral-500">All published books have healthy stock (&gt; 5).</div>
        @endif
    </div>

    {{-- Top Selling Books --}}
    <div class="bg-white shadow-sm border border-neutral-200">
        <div class="flex items-center justify-between px-6 py-4 border-b border-neutral-200">
            <h3 class="text-sm font-bold tracking-tight">Top Selling Books</h3>
            <a href="{{ route('admin.reports') }}" class="text-xs font-semibold uppercase tracking-wider text-neutral-500 hover:text-black transition-colors">Full Report</a>
        </div>
        @if($topSellingBooks->count())
            <div class="divide-y divide-neutral-200">
                @foreach($topSellingBooks as $item)
                    <div class="flex items-center justify-between px-6 py-3 text-sm">
                        <div class="min-w-0 pr-4">
                            <p class="font-medium text-neutral-800 truncate">{{ $item->title }}</p>
                            <p class="text-xs text-neutral-400">{{ (int) $item->total_sold }} {{ (int) $item->total_sold === 1 ? 'copy' : 'copies' }} sold</p>
                        </div>
                        <span class="shrink-0 font-semibold text-neutral-900">৳{{ number_format((float) $item->total_revenue) }}</span>
                    </div>
                @endforeach
            </div>
        @else
            <div class="p-6 text-sm text-neutral-500">No book sales recorded yet.</div>
        @endif
    </div>
</div>
@endsection

@push('js')
<script>
function initDashboardCharts() {
    if (typeof Chart === 'undefined') return;

    const gridColor = 'rgba(0,0,0,0.06)';
    const textColor = '#737373';

    const createChart = (id, config) => {
        const el = document.getElementById(id);
        if (!el) return;
        const existing = Chart.getChart(el);
        if (existing) existing.destroy();
        new Chart(el, config);
    };

    // Revenue Chart
    createChart('revenueChart', {
        type: 'line',
        data: {
            labels: @json($monthLabels),
            datasets: [{
                label: 'Revenue',
                data: @json($revenueData),
                borderColor: '#059669',
                backgroundColor: 'rgba(5, 150, 105, 0.08)',
                fill: true,
                tension: 0.4,
                pointRadius: 4,
                pointBackgroundColor: '#059669',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                borderWidth: 2,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: ctx => '৳' + Number(ctx.raw).toLocaleString()
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: textColor,
                        font: { size: 11 },
                        callback: v => '৳' + v.toLocaleString()
                    },
                    grid: { color: gridColor }
                },
                x: {
                    ticks: { color: textColor, font: { size: 11 } },
                    grid: { display: false }
                }
            }
        }
    });

    // Order Status Doughnut
    const statusLabels = @json($orderStatuses->keys());
    const statusData = @json($orderStatuses->values());
    if (statusLabels.length) {
        const colors = {
            pending: '#F59E0B',
            processing: '#3B82F6',
            shipped: '#8B5CF6',
            delivered: '#10B981',
            cancelled: '#EF4444'
        };
        createChart('orderStatusChart', {
            type: 'doughnut',
            data: {
                labels: statusLabels.map(l => l.charAt(0).toUpperCase() + l.slice(1)),
                datasets: [{
                    data: statusData,
                    backgroundColor: statusLabels.map(l => colors[l] || '#737373'),
                    borderWidth: 2,
                    borderColor: '#fff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 12,
                            usePointStyle: true,
                            pointStyleWidth: 8,
                            font: { size: 11 },
                            color: textColor
                        }
                    }
                }
            }
        });
    }

    // Monthly Orders Bar
    createChart('ordersChart', {
        type: 'bar',
        data: {
            labels: @json($monthLabels),
            datasets: [{
                label: 'Orders',
                data: @json($ordersData),
                backgroundColor: 'rgba(59, 130, 246, 0.6)',
                borderColor: '#3B82F6',
                borderWidth: 1,
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        color: textColor,
                        font: { size: 11 },
                        stepSize: 1
                    },
                    grid: { color: gridColor }
                },
                x: {
                    ticks: { color: textColor, font: { size: 11 } },
                    grid: { display: false }
                }
            }
        }
    });

    // Top Categories Bar
    const catNames = @json($topCategories->pluck('name'));
    const catCounts = @json($topCategories->pluck('books_count'));
    if (catNames.length) {
        createChart('categoriesChart', {
            type: 'bar',
            data: {
                labels: catNames,
                datasets: [{
                    label: 'Books',
                    data: catCounts,
                    backgroundColor: [
                        'rgba(139, 92, 246, 0.6)',
                        'rgba(245, 158, 11, 0.6)',
                        'rgba(16, 185, 129, 0.6)',
                        'rgba(239, 68, 68, 0.6)',
                        'rgba(59, 130, 246, 0.6)',
                    ],
                    borderColor: ['#8B5CF6', '#F59E0B', '#10B981', '#EF4444', '#3B82F6'],
                    borderWidth: 1,
                    borderRadius: 4,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    x: {
                        beginAtZero: true,
                        ticks: {
                            color: textColor,
                            font: { size: 11 },
                            stepSize: 1
                        },
                        grid: { color: gridColor }
                    },
                    y: {
                        ticks: { color: textColor, font: { size: 11 } },
                        grid: { display: false }
                    }
                }
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', initDashboardCharts);
document.addEventListener('livewire:navigated', initDashboardCharts);
</script>
@endpush
