<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentReceipt;
use App\Models\Reply;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $currentMonth = Carbon::now()->startOfMonth();

        // إجمالي الوثائق المرسلة هذا الشهر
        $sentDocumentsCount = Document::where('sender_id', $user->id)
            ->where('created_at', '>=', $currentMonth)
            ->count();

        // إجمالي الوثائق المستقبلة هذا الشهر (Inbox) - تم التصحيح
        $receivedDocumentsCount = Document::whereHas('receipts', function ($query) use ($user, $currentMonth) {
            $query->where('user_id', $user->id)
                  ->where('recipient_type', 'to')
                  ->where('received_at', '>=', $currentMonth);
        })->count();

        // إجمالي الردود هذا الشهر
        $repliesCount = Reply::where('user_id', $user->id)
            ->where('created_at', '>=', $currentMonth)
            ->count();

        // إجمالي وثائق CC هذا الشهر - تم التصحيح
        $ccDocumentsCount = Document::where(function($query) use ($user) {
                $query->whereJsonContains('cc_recipients', (string) $user->id)
                      ->orWhereJsonContains('cc_recipients', (int) $user->id);
            })
            ->where('created_at', '>=', $currentMonth)
            ->count();

        // إحصائيات حسب الفئات
        $categoriesCount = Document::where('created_at', '>=', $currentMonth)
            ->groupBy('category')
            ->selectRaw('category, COUNT(*) as count')
            ->pluck('count', 'category')
            ->toArray();

        // أحدث الوثائق المرسلة (آخر 5)
        $latestSentDocuments = Document::where('sender_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get(['id', 'title', 'document_number', 'created_at']);

        // أحدث الوثائق المستقبلة (آخر 5) - Inbox فقط
        $latestReceivedDocuments = Document::whereHas('receipts', function ($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->where('recipient_type', 'to');
        })
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get(['id', 'title', 'document_number', 'created_at']);

        // أحدث وثائق CC (آخر 5)
        $latestCCDocuments = Document::where(function($query) use ($user) {
                $query->whereJsonContains('cc_recipients', (string) $user->id)
                      ->orWhereJsonContains('cc_recipients', (int) $user->id);
            })
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get(['id', 'title', 'document_number', 'created_at']);

        // بيانات للرسم البياني
        $dailyData = $this->getDailyStatistics($user->id);

        // حساب الوثائق غير المقروءة - جميع الوثائق غير المقروءة بغض النظر عن الشهر
        $unreadInboxCount = Document::whereHas('receipts', function ($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->where('recipient_type', 'to')
                  ->whereNull('read_at');
        })->count();

        $unreadCCCount = Document::where(function($query) use ($user) {
            $query->whereJsonContains('cc_recipients', (string) $user->id)
                  ->orWhereJsonContains('cc_recipients', (int) $user->id);
        })
        ->whereDoesntHave('receipts', function ($query) use ($user) {
            $query->where('user_id', $user->id)
                  ->whereNotNull('read_at');
        })
        ->count();

        // إضافة حالة القراءة للوثائق المعروضة
        $this->addReadStatusToDocuments($latestReceivedDocuments, $user->id);
        $this->addReadStatusToDocuments($latestCCDocuments, $user->id);

        return view('dashboard', compact(
            'sentDocumentsCount',
            'receivedDocumentsCount',
            'repliesCount',
            'ccDocumentsCount',
            'categoriesCount',
            'latestSentDocuments',
            'latestReceivedDocuments',
            'latestCCDocuments',
            'dailyData',
            'unreadInboxCount',
            'unreadCCCount'
        ));
    }

    private function getDailyStatistics($userId)
    {
        $currentYear = Carbon::now()->year;
        $currentMonth = Carbon::now()->month;
        $currentMonthStart = Carbon::now()->startOfMonth();
        $daysInMonth = Carbon::create($currentYear, $currentMonth)->daysInMonth;
        
        $dailyData = [
            'labels' => [],
            'sent' => [],
            'received' => [],
            'cc' => []
        ];

        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = Carbon::create($currentYear, $currentMonth, $day);
            
            $dailyData['labels'][] = $day;
            
            // وثائق مرسلة
            $dailyData['sent'][] = Document::where('sender_id', $userId)
                ->whereDate('created_at', $date)
                ->count();
            
            // وثائق مستقبلة (Inbox)
            $dailyData['received'][] = Document::whereHas('receipts', function ($query) use ($userId, $date) {
                $query->where('user_id', $userId)
                      ->where('recipient_type', 'to')
                      ->whereDate('received_at', $date);
            })->count();
                
            // وثائق CC
            $dailyData['cc'][] = Document::where(function($query) use ($userId) {
                    $query->whereJsonContains('cc_recipients', (string) $userId)
                          ->orWhereJsonContains('cc_recipients', (int) $userId);
                })
                ->whereDate('created_at', $date)
                ->count();
        }

        return $dailyData;
    }

    private function addReadStatusToDocuments($documents, $userId)
    {
        // جلب جميع الـ receipts لهذه الوثائق دفعة واحدة لتحسين الأداء
        $documentIds = $documents->pluck('id');
        
        $receipts = DocumentReceipt::whereIn('document_id', $documentIds)
            ->where('user_id', $userId)
            ->get()
            ->keyBy('document_id');

        foreach ($documents as $document) {
            $receipt = $receipts->get($document->id);
            
            if ($receipt) {
                $document->is_unread = is_null($receipt->read_at);
            } else {
                // إذا لم يكن هناك receipt، تعتبر غير مقروءة
                $document->is_unread = true;
            }
        }
    }
}