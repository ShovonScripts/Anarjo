<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $order->invoice_no }}</title>
    <style>
        @page {
            margin: 14mm 14mm 16mm 14mm;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'solaimanlipi', sans-serif;
            color: #1c1917;
            font-size: 12px;
            line-height: 1.55;
            background: #ffffff;
        }
        .invoice {
            width: 100%;
        }

        /* Top Crimson Brand Accent Bar */
        .brand-bar {
            height: 5px;
            background-color: #c7254e;
            margin-bottom: 18px;
        }

        /* Header */
        .header {
            width: 100%;
            border-bottom: 1.5px solid #e7e5e4;
            padding-bottom: 16px;
            margin-bottom: 18px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .header-table td {
            vertical-align: middle;
        }
        .brand-identity-table {
            border-collapse: collapse;
        }
        .brand-identity-table td {
            vertical-align: middle;
        }
        .logo-cell {
            padding-right: 12px;
        }
        .company-logo {
            max-height: 52px;
            max-width: 140px;
            border-radius: 4px;
            border: 1px solid #e7e5e4;
        }
        .company-name {
            font-size: 20px;
            font-weight: 700;
            color: #1c1917;
            line-height: 1.25;
            margin-bottom: 2px;
        }
        .company-meta {
            font-size: 11px;
            color: #57534e;
            line-height: 1.45;
        }

        .header-right {
            text-align: right;
            vertical-align: top;
        }
        .invoice-title {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: 3px;
            color: #c7254e;
            text-transform: uppercase;
            line-height: 1.1;
            margin-bottom: 8px;
        }
        .meta-pill-table {
            margin-left: auto;
            border-collapse: collapse;
        }
        .meta-pill-table td {
            padding: 2px 0;
            font-size: 11.5px;
        }
        .meta-key {
            color: #78716c;
            padding-right: 10px;
            text-align: right;
            text-transform: uppercase;
            font-size: 9.5px;
            letter-spacing: 0.8px;
        }
        .meta-val {
            color: #1c1917;
            font-weight: 700;
            text-align: right;
        }

        /* Status badges */
        .badge {
            display: inline-block;
            padding: 2px 9px;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            border-radius: 3px;
        }
        .badge-pending   { background: #fef3c7; color: #92400e; border: 1px solid #fcd34d; }
        .badge-completed { background: #dcfce7; color: #166534; border: 1px solid #86efac; }
        .badge-failed    { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .badge-cancelled { background: #f5f5f4; color: #44403c; border: 1px solid #d6d3d1; }
        .badge-delivery  { background: #fdf2f4; color: #a61d3d; border: 1px solid #f9d0d9; }

        /* Billing & Shipping Cards */
        .info-grid-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        .info-card-cell {
            width: 48.5%;
            vertical-align: top;
            background-color: #fafaf9;
            border: 1px solid #e7e5e4;
            border-top: 3px solid #1c1917;
            padding: 12px 14px;
        }
        .info-card-cell.bill-card {
            border-top-color: #c7254e;
        }
        .info-spacer-cell {
            width: 3%;
        }
        .info-title {
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            color: #78716c;
            margin-bottom: 6px;
        }
        .info-name {
            font-size: 13.5px;
            font-weight: 700;
            color: #1c1917;
            margin-bottom: 3px;
        }
        .info-line {
            font-size: 11.5px;
            color: #44403c;
            margin-bottom: 2px;
        }

        /* Items Table */
        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        table.items thead th {
            background-color: #1c1917;
            color: #ffffff;
            padding: 9px 10px;
            font-size: 9.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            text-align: left;
            border-bottom: 2px solid #c7254e;
        }
        table.items thead th.col-num { width: 6%; text-align: center; }
        table.items thead th.col-qty { width: 9%; text-align: center; }
        table.items thead th.col-price { width: 17%; text-align: right; }
        table.items thead th.col-total { width: 18%; text-align: right; }

        table.items tbody td {
            padding: 9px 10px;
            border-bottom: 1px solid #e7e5e4;
            font-size: 12px;
            color: #1c1917;
            vertical-align: top;
        }
        table.items tbody tr:nth-child(even) td {
            background-color: #fafaf9;
        }
        table.items tbody td.col-num {
            text-align: center;
            color: #78716c;
        }
        table.items tbody td.col-qty {
            text-align: center;
            font-weight: 600;
        }
        table.items tbody td.col-price {
            text-align: right;
            color: #44403c;
        }
        table.items tbody td.col-total {
            text-align: right;
            font-weight: 700;
            color: #1c1917;
        }
        .item-title {
            font-weight: 700;
            color: #1c1917;
        }
        .item-sub {
            font-size: 10.5px;
            color: #78716c;
            margin-top: 2px;
        }
        .item-tag {
            display: inline-block;
            background: #fdf2f4;
            color: #a61d3d;
            border: 1px solid #f9d0d9;
            padding: 1px 6px;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
            border-radius: 2px;
            margin-left: 5px;
        }

        /* Bottom Summary Split (Payment Info + Totals) */
        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }
        .summary-left {
            width: 52%;
            vertical-align: top;
            padding-right: 16px;
        }
        .summary-right {
            width: 48%;
            vertical-align: top;
        }

        .payment-box {
            background-color: #fafaf9;
            border: 1px solid #e7e5e4;
            border-left: 3px solid #c7254e;
            padding: 11px 13px;
            margin-bottom: 10px;
        }
        .payment-box .meta-label {
            font-size: 9.5px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #78716c;
            margin-bottom: 4px;
            font-weight: 700;
        }
        .payment-box .meta-value {
            font-size: 12px;
            font-weight: 700;
            color: #1c1917;
        }
        .notes-box {
            background-color: #ffffff;
            border: 1px dashed #d6d3d1;
            padding: 10px 12px;
        }
        .notes-box .meta-label {
            font-size: 9.5px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: #78716c;
            margin-bottom: 3px;
            font-weight: 700;
        }
        .notes-box p {
            font-size: 11px;
            color: #44403c;
        }

        /* Totals Card */
        .totals-card {
            width: 100%;
            border-collapse: collapse;
            border: 1px solid #e7e5e4;
            background-color: #fafaf9;
        }
        .totals-card td {
            padding: 7px 14px;
            font-size: 12px;
            border-bottom: 1px solid #e7e5e4;
        }
        .totals-card td:first-child {
            text-align: left;
            color: #57534e;
        }
        .totals-card td:last-child {
            text-align: right;
            font-weight: 600;
            color: #1c1917;
        }
        .totals-card tr.discount-row td {
            color: #a61d3d;
        }
        .totals-card tr.grand-total td {
            background-color: #1c1917;
            color: #ffffff;
            border-bottom: none;
            border-top: 2px solid #c7254e;
            padding: 10px 14px;
            font-size: 14.5px;
            font-weight: 700;
        }

        /* Footer */
        .footer {
            border-top: 1.5px solid #e7e5e4;
            padding-top: 14px;
            text-align: center;
        }
        .footer-motto {
            font-size: 13px;
            font-weight: 700;
            color: #c7254e;
            margin-bottom: 5px;
        }
        .footer-thankyou {
            font-size: 11.5px;
            font-weight: 600;
            color: #1c1917;
            margin-bottom: 3px;
        }
        .footer-meta {
            font-size: 10.5px;
            color: #78716c;
        }

        .avoid-break {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
@php
    $siteName = setting('site_name', config('app.name', 'অনার্য পাবলিকেশন্স লি.'));
    $companyAddress = setting('contact_address') ?: setting('site_address') ?: 'ঢাকা, বাংলাদেশ';
    $companyEmail = setting('contact_email');
    $companyPhone = setting('contact_phone');
    $currency = setting('currency_symbol', '৳');
@endphp
    <div class="invoice">
        <div class="brand-bar"></div>

        {{-- Header --}}
        <div class="header avoid-break">
            <table class="header-table">
                <tr>
                    <td style="width: 58%;">
                        <table class="brand-identity-table">
                            <tr>
                                @if(!empty($logoDataUri))
                                    <td class="logo-cell">
                                        <img src="{{ $logoDataUri }}" alt="{{ $siteName }}" class="company-logo">
                                    </td>
                                @endif
                                <td>
                                    <div class="company-name">{{ $siteName }}</div>
                                    <div class="company-meta">
                                        <div>{{ $companyAddress }}</div>
                                        @if($companyPhone || $companyEmail)
                                            <div>
                                                @if($companyPhone){{ $companyPhone }}@endif
                                                @if($companyPhone && $companyEmail) &nbsp;|&nbsp; @endif
                                                @if($companyEmail){{ $companyEmail }}@endif
                                            </div>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </td>
                    <td class="header-right" style="width: 42%;">
                        <div class="invoice-title">Invoice</div>
                        <table class="meta-pill-table">
                            <tr>
                                <td class="meta-key">Invoice No</td>
                                <td class="meta-val">{{ $order->invoice_no }}</td>
                            </tr>
                            <tr>
                                <td class="meta-key">Order Date</td>
                                <td class="meta-val">{{ $order->created_at->format('d M, Y') }}</td>
                            </tr>
                            <tr>
                                <td class="meta-key">Payment</td>
                                <td class="meta-val">
                                    @if($order->payment_status === 'completed')
                                        <span class="badge badge-completed">Paid</span>
                                    @elseif($order->payment_status === 'failed')
                                        <span class="badge badge-failed">Failed</span>
                                    @elseif($order->payment_status === 'cancelled')
                                        <span class="badge badge-cancelled">Cancelled</span>
                                    @else
                                        <span class="badge badge-pending">Pending</span>
                                    @endif
                                </td>
                            </tr>
                            @if($order->delivery_status)
                                <tr>
                                    <td class="meta-key">Order Status</td>
                                    <td class="meta-val">
                                        <span class="badge badge-delivery">{{ ucfirst($order->delivery_status) }}</span>
                                    </td>
                                </tr>
                            @endif
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        {{-- Billing & Shipping Cards --}}
        <table class="info-grid-table avoid-break">
            <tr>
                <td class="info-card-cell bill-card">
                    <div class="info-title">Billed To</div>
                    @if($order->user)
                        <div class="info-name">{{ $order->user->name }}</div>
                        <div class="info-line">{{ $order->user->email }}</div>
                    @elseif($order->guest_email)
                        <div class="info-name">{{ $order->address?->name ?? 'Guest Customer' }}</div>
                        <div class="info-line">{{ $order->guest_email }}</div>
                    @endif
                    @if($order->address?->phone)
                        <div class="info-line">{{ $order->address->phone }}</div>
                    @endif
                </td>
                <td class="info-spacer-cell"></td>
                <td class="info-card-cell">
                    <div class="info-title">Shipped To</div>
                    @if($order->address)
                        <div class="info-name">{{ $order->address->name }}</div>
                        <div class="info-line">{{ $order->address->phone }}</div>
                        <div class="info-line">{{ $order->address->address }}</div>
                        <div class="info-line">
                            {{ $order->address->area }}, {{ $order->address->district }}
                            @if($order->address->postal_code) &ndash; {{ $order->address->postal_code }} @endif
                        </div>
                    @else
                        <div class="info-line">No shipping address provided</div>
                    @endif
                </td>
            </tr>
        </table>

        {{-- Items Table --}}
        <table class="items">
            <thead>
                <tr>
                    <th class="col-num">#</th>
                    <th>Item Description</th>
                    <th class="col-qty">Qty</th>
                    <th class="col-price">Unit Price</th>
                    <th class="col-total">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $index => $item)
                    @php
                        $product = $item->product;
                        $isStationery = $item->item_type === 'stationery';
                        $authorName = ! $isStationery ? $item->book?->author?->name : null;
                    @endphp
                    <tr>
                        <td class="col-num">{{ $index + 1 }}</td>
                        <td>
                            <div class="item-title">
                                {{ $product?->title ?? 'Product #' . $item->book_id }}
                                @if($isStationery)
                                    <span class="item-tag">Stationery</span>
                                @endif
                            </div>
                            @if($authorName)
                                <div class="item-sub">{{ $authorName }}</div>
                            @endif
                        </td>
                        <td class="col-qty">{{ $item->qty }}</td>
                        <td class="col-price">{{ $currency }}{{ number_format($item->price, 2) }}</td>
                        <td class="col-total">{{ $currency }}{{ number_format($item->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- Payment Info & Totals Split --}}
        <table class="summary-table avoid-break">
            <tr>
                <td class="summary-left">
                    @if($order->payment_method)
                        <div class="payment-box">
                            <div class="meta-label">Payment Method</div>
                            <div class="meta-value">
                                {{ $order->payment_method === 'bkash' ? 'Manual bKash' : strtoupper($order->payment_method) }}
                                @if($order->payment_id)
                                    <span style="font-weight: 400; color: #57534e;"> &nbsp;|&nbsp; TrxID: <strong>{{ $order->payment_id }}</strong></span>
                                @endif
                            </div>
                            @if($order->coupon?->code)
                                <div style="margin-top: 6px; font-size: 11px; color: #a61d3d;">
                                    Coupon Applied: <strong>{{ $order->coupon->code }}</strong>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if($order->notes)
                        <div class="notes-box">
                            <div class="meta-label">Order Notes</div>
                            <p>{{ $order->notes }}</p>
                        </div>
                    @endif
                </td>
                <td class="summary-right">
                    <table class="totals-card">
                        <tr>
                            <td>Subtotal</td>
                            <td>{{ $currency }}{{ number_format($order->subtotal, 2) }}</td>
                        </tr>
                        <tr>
                            <td>Shipping Fee</td>
                            <td>{{ $currency }}{{ number_format($order->shipping, 2) }}</td>
                        </tr>
                        @if($order->discount > 0)
                            <tr class="discount-row">
                                <td>Discount</td>
                                <td>-{{ $currency }}{{ number_format($order->discount, 2) }}</td>
                            </tr>
                        @endif
                        <tr class="grand-total">
                            <td>Total Amount</td>
                            <td>{{ $currency }}{{ number_format($order->total, 2) }}</td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>

        {{-- Footer --}}
        <div class="footer avoid-break">
            <div class="footer-motto">শূদ্রের বীণায় বাজুক রুদ্রের সুর</div>
            <div class="footer-thankyou">Thank you for choosing {{ $siteName }}!</div>
            <div class="footer-meta">
                {{ $companyAddress }}
                @if($companyEmail) &nbsp;&bull;&nbsp; {{ $companyEmail }} @endif
                @if($companyPhone) &nbsp;&bull;&nbsp; {{ $companyPhone }} @endif
            </div>
        </div>
    </div>
</body>
</html>
