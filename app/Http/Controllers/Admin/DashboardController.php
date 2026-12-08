<?php

namespace App\Http\Controllers\Admin;

use App\Enums\DeliveryStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Author;
use App\Models\Blog;
use App\Models\Book;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Manuscript;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Review;
use App\Models\Stationery;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $monthStart = now()->startOfMonth();
        $todayStart = now()->startOfDay();

        $orderAgg = Order::selectRaw(
            'COUNT(*) as total_orders,
            COALESCE(SUM(CASE WHEN payment_status = ? THEN total ELSE 0 END), 0) as revenue,
            COALESCE(SUM(CASE WHEN payment_status = ? AND created_at >= ? THEN total ELSE 0 END), 0) as month_revenue,
            COALESCE(SUM(CASE WHEN created_at >= ? THEN 1 ELSE 0 END), 0) as today_orders,
            COALESCE(SUM(CASE WHEN delivery_status = ? THEN 1 ELSE 0 END), 0) as pending_orders,
            COALESCE(SUM(CASE WHEN delivery_status = ? THEN 1 ELSE 0 END), 0) as processing_orders,
            COALESCE(SUM(CASE WHEN delivery_status = ? THEN 1 ELSE 0 END), 0) as delivered_orders,
            COALESCE(SUM(CASE WHEN delivery_status = ? THEN 1 ELSE 0 END), 0) as cancelled_orders',
            [
                PaymentStatus::Completed->value,
                PaymentStatus::Completed->value,
                $monthStart,
                $todayStart,
                DeliveryStatus::Pending->value,
                DeliveryStatus::Processing->value,
                DeliveryStatus::Delivered->value,
                DeliveryStatus::Cancelled->value,
            ]
        )->first();

        $bookAgg = Book::selectRaw(
            'COUNT(*) as total_books,
            COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) as published_books,
            COALESCE(SUM(CASE WHEN status = ? AND stock <= 5 THEN 1 ELSE 0 END), 0) as low_stock_books',
            ['published', 'published']
        )->first();

        $reviewAgg = Review::selectRaw(
            'COUNT(*) as total_reviews,
            COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) as pending_reviews',
            ['pending']
        )->first();

        $blogAgg = Blog::selectRaw(
            'COUNT(*) as total_blogs,
            COALESCE(SUM(CASE WHEN status = ? THEN 1 ELSE 0 END), 0) as published_blogs',
            ['published']
        )->first();

        $stats = [
            'total_books' => (int) ($bookAgg?->total_books ?? 0),
            'published_books' => (int) ($bookAgg?->published_books ?? 0),
            'low_stock_books' => (int) ($bookAgg?->low_stock_books ?? 0),
            'total_orders' => (int) ($orderAgg?->total_orders ?? 0),
            'today_orders' => (int) ($orderAgg?->today_orders ?? 0),
            'total_authors' => Author::count(),
            'total_users' => User::count(),
            'total_reviews' => (int) ($reviewAgg?->total_reviews ?? 0),
            'pending_reviews' => (int) ($reviewAgg?->pending_reviews ?? 0),
            'pending_comments' => Comment::where('status', 'pending')->count(),
            'pending_manuscripts' => Manuscript::where('status', 'pending')->count(),
            'unread_messages' => ContactMessage::whereNull('read_at')->count(),
            'total_blogs' => (int) ($blogAgg?->total_blogs ?? 0),
            'published_blogs' => (int) ($blogAgg?->published_blogs ?? 0),
            'total_categories' => Category::count(),
            'total_stationeries' => stationeryEnabled() ? Stationery::count() : 0,
            'revenue' => (float) ($orderAgg?->revenue ?? 0),
            'month_revenue' => (float) ($orderAgg?->month_revenue ?? 0),
            'pending_orders' => (int) ($orderAgg?->pending_orders ?? 0),
            'processing_orders' => (int) ($orderAgg?->processing_orders ?? 0),
            'delivered_orders' => (int) ($orderAgg?->delivered_orders ?? 0),
            'cancelled_orders' => (int) ($orderAgg?->cancelled_orders ?? 0),
        ];

        $recentOrders = Order::with('user')
            ->withCount('items')
            ->latest()
            ->take(5)
            ->get();

        $lowStockBooks = Book::where('status', 'published')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->take(5)
            ->get(['id', 'title', 'stock']);

        $topSellingBooks = OrderItem::query()
            ->where('item_type', 'book')
            ->join('books', 'order_items.book_id', '=', 'books.id')
            ->select(
                'books.id',
                'books.title',
                DB::raw('SUM(order_items.qty) as total_sold'),
                DB::raw('COALESCE(SUM(order_items.subtotal), 0) as total_revenue')
            )
            ->groupBy('books.id', 'books.title')
            ->orderByDesc('total_sold')
            ->take(5)
            ->get();

        $dateFormat = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', created_at)"
            : "DATE_FORMAT(created_at, '%Y-%m')";

        $monthlyRevenue = Order::where('payment_status', PaymentStatus::Completed->value)
            ->where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->select(
                DB::raw("{$dateFormat} as month"),
                DB::raw('COALESCE(SUM(total), 0) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        $monthlyOrders = Order::where('created_at', '>=', now()->subMonths(11)->startOfMonth())
            ->select(
                DB::raw("{$dateFormat} as month"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->keyBy('month');

        $months = collect();
        for ($i = 11; $i >= 0; $i--) {
            $months->push(now()->subMonths($i));
        }

        $monthLabels = $months->map(fn ($d) => $d->format('M'))->toArray();
        $revenueData = $months->map(fn ($d) => (float) ($monthlyRevenue->get($d->format('Y-m'))?->total ?? 0))->toArray();
        $ordersData = $months->map(fn ($d) => (int) ($monthlyOrders->get($d->format('Y-m'))?->total ?? 0))->toArray();

        $orderStatuses = Order::select('delivery_status', DB::raw('COUNT(*) as total'))
            ->groupBy('delivery_status')
            ->pluck('total', 'delivery_status');

        $topCategories = Category::withCount('books')
            ->orderBy('books_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'stats', 'recentOrders', 'lowStockBooks', 'topSellingBooks',
            'monthLabels', 'revenueData', 'ordersData', 'orderStatuses', 'topCategories'
        ));
    }
}
