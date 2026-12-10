<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\BookStock;
use App\Models\BookType;
use App\Models\Notification;
use App\Observers\NotificationObserver;
use App\Support\Impersonation;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Notification::observe(NotificationObserver::class);

        View::composer('*', function ($view) {
            $impersonating = ! app()->runningInConsole() && Impersonation::active();
            $view->with('impersonating', $impersonating);
            $view->with('impersonatorName', $impersonating ? Impersonation::actorName() : null);
        });

        // مشاركة بيانات المخزون المنخفض مع جميع الواجهات
        View::composer('*', function ($view) {
            // استخدام join للحصول على المخزون المنخفض بناءً على الحد الأدنى للطلب
            $lowStockBooks = BookStock::join('book_types', 'book_stocks.book_type_id', '=', 'book_types.id')
                ->where('book_stocks.total_books', '<', DB::raw('book_types.minimum_order'))
                ->where('book_stocks.total_books', '>', 0)
                ->select('book_stocks.*', 'book_types.name as book_type_name', 'book_types.minimum_order')
                ->get();
            
            $lowStockCount = $lowStockBooks->count();
            
            $view->with([
                'lowStockCount' => $lowStockCount,
                'lowStockBooks' => $lowStockBooks
            ]);
        });
    }
}