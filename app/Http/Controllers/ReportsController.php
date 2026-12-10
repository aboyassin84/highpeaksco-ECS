<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\DocumentReceipt;
use App\Models\Reply;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function hrDashboard()
    {
        // 👔 تقارير المديرين
        $responseRates = $this->getResponseRates();
        $unreadDocuments = $this->getUnreadDocuments();

        // 👩‍💼 تقارير الموارد البشرية
        $monthlyHirings = Document::where('category', 'موارد بشرية')
            ->where('title', 'like', '%تعيين%')
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->count();

        $lastMonthHirings = Document::where('category', 'موارد بشرية')
            ->where('title', 'like', '%تعيين%')
            ->whereMonth('issued_at', now()->subMonth()->month)
            ->whereYear('issued_at', now()->year)
            ->count();

        $hiringsByDepartment = Document::where('category', 'موارد بشرية')
            ->where('title', 'like', '%تعيين%')
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->with('sender.profile')
            ->get()
            ->groupBy(function ($doc) {
                return $doc->sender->profile?->department ?? 'غير محدد';
            })
            ->map->count();

        // ✅ إصلاح: استخدام array access بدلاً من object access
        $hiringsByTitle = Document::where('category', 'موارد بشرية')
            ->where('title', 'like', '%تعيين%')
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->get()
            ->pluck('data')
            ->filter(function ($data) {
                return is_array($data) && isset($data['job_title']);
            })
            ->pluck('job_title')
            ->filter()
            ->countBy();

        $monthlyEndings = Document::where('category', 'موارد بشرية')
            ->where(function ($q) {
                $q->where('title', 'like', '%إنهاء%')->orWhere('title', 'like', '%إخلاء%');
            })
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->count();

        $lastMonthEndings = Document::where('category', 'موارد بشرية')
            ->where(function ($q) {
                $q->where('title', 'like', '%إنهاء%')->orWhere('title', 'like', '%إخلاء%');
            })
            ->whereMonth('issued_at', now()->subMonth()->month)
            ->whereYear('issued_at', now()->year)
            ->count();

        // ✅ إصلاح: استخدام array access
        $endingsByReason = Document::where('category', 'موارد بشرية')
            ->where(function ($q) {
                $q->where('title', 'like', '%إنهاء%')->orWhere('title', 'like', '%إخلاء%');
            })
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->get()
            ->pluck('data')
            ->filter(function ($data) {
                return is_array($data) && isset($data['reason']);
            })
            ->pluck('reason')
            ->filter()
            ->countBy();

        $monthlyPermissions = Document::where('category', 'موارد بشرية')
            ->where('title', 'like', '%انصراف%')
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->count();

        $topPermissionUsers = Document::where('category', 'موارد بشرية')
            ->where('title', 'like', '%انصراف%')
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->with('sender.profile')
            ->get()
            ->groupBy('sender.id')
            ->map(function ($documents, $userId) {
                $user = $documents->first()->sender;
                return $user->profile?->official_name ?? $user->name;
            })
            ->countBy()
            ->sortDesc()
            ->take(5);

        // ✅ إصلاح: استخدام array access
        $topPermissionReasons = Document::where('category', 'موارد بشرية')
            ->where('title', 'like', '%انصراف%')
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->get()
            ->pluck('data')
            ->filter(function ($data) {
                return is_array($data) && isset($data['permission_reason']);
            })
            ->pluck('permission_reason')
            ->filter()
            ->countBy()
            ->sortDesc()
            ->take(5);

        // ✅ إصلاح: استخدام array access مع فحص وجود المفاتيح
        $avgPermissionDuration = Document::where('category', 'موارد بشرية')
            ->where('title', 'like', '%انصراف%')
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->get()
            ->filter(function ($doc) {
                return is_array($doc->data) &&
                    isset($doc->data['start_time']) &&
                    isset($doc->data['end_time']);
            })
            ->avg(function ($doc) {
                $start = Carbon::parse($doc->data['start_time'] ?? '00:00');
                $end = Carbon::parse($doc->data['end_time'] ?? '00:00');
                return $start->diffInHours($end);
            }) ?? 0;

        // ✅ إصلاح: استخدام array access مع فحص وجود المفاتيح
        $avgServiceDuration = Document::where('category', 'موارد بشرية')
            ->where(function ($q) {
                $q->where('title', 'like', '%إنهاء%')->orWhere('title', 'like', '%إخلاء%');
            })
            ->whereMonth('issued_at', now()->month)
            ->whereYear('issued_at', now()->year)
            ->get()
            ->filter(function ($doc) {
                return is_array($doc->data) &&
                    isset($doc->data['start_date']) &&
                    isset($doc->data['end_date']);
            })
            ->avg(function ($doc) {
                $start = Carbon::parse($doc->data['start_date']);
                $end = Carbon::parse($doc->data['end_date']);
                return $start->diffInMonths($end);
            }) ?? 0;

        // 📈 تقارير المدير العام
        $dailyDocuments = Document::whereDate('issued_at', today())->count();
        $totalDocuments = Document::count();
        $totalReplies = Reply::count();
        $completionRate = $totalDocuments > 0 ? round(($totalReplies / $totalDocuments) * 100, 1) : 0;
        $totalPending = $unreadDocuments->count(); 
        $delayedReplies = Reply::where('created_at', '<', now()->subHours(48))->count();

        $departmentsActivity = User::with(['profile', 'sentDocuments', 'replies'])
            ->whereHas('profile')
            ->get()
            ->groupBy(function ($user) {
                return $user->profile->department ?? 'غير محدد';
            })
            ->map(function ($users, $dept) {
                $sent = $users->sum(function ($user) {
                    return $user->sentDocuments()->count();
                });
                $replies = $users->sum(function ($user) {
                    return $user->replies()->count();
                });
                $avgResponse = $users->flatMap(function ($user) {
                    return $user->replies->map(function ($reply) {
                        $doc = $reply->document;
                        return $reply->created_at->diffInHours($doc->issued_at);
                    });
                })->avg() ?? 0;

                return [
                    'sent' => $sent,
                    'replies' => $replies,
                    'avg_response_hours' => round($avgResponse, 1)
                ];
            });

        $criticalAlerts = collect();
        $warningAlerts = collect();

        if ($totalPending > 10) {
            $criticalAlerts->push("هناك {$totalPending} وثيقة معلقة — تحتاج متابعة عاجلة!");
        }
        if ($delayedReplies > 5) {
            $warningAlerts->push("هناك {$delayedReplies} ردود متأخرة (>48 ساعة) — تحتاج متابعة.");
        }
        if ($monthlyEndings > $lastMonthEndings) {
            $warningAlerts->push("زيادة في إنهاء الخدمة هذا الشهر — تحتاج مراجعة أسباب الدوران.");
        }

        return view('reports.hr_dashboard', compact(
            'responseRates',
            'unreadDocuments',
            'monthlyHirings',
            'lastMonthHirings',
            'hiringsByDepartment',
            'hiringsByTitle',
            'monthlyEndings',
            'lastMonthEndings',
            'endingsByReason',
            'avgServiceDuration',
            'monthlyPermissions',
            'topPermissionUsers',
            'topPermissionReasons',
            'avgPermissionDuration',
            'dailyDocuments',
            'completionRate',
            'totalPending',
            'delayedReplies',
            'departmentsActivity',
            'criticalAlerts',
            'warningAlerts'
        ));
    }
    private function getResponseRates()
    {
        $replies = Reply::with('user', 'document')
            ->whereHas('document', function ($q) {
                $q->where('issued_at', '>=', now()->subDays(30));
            })
            ->get()
            ->groupBy('user_id');

        $rates = [];
        foreach ($replies as $userId => $userReplies) {
            $user = $userReplies->first()->user;
            $userName = $user->profile?->official_name ?? $user->name;

            $within_24 = $userReplies->filter(function ($reply) {
                return $reply->created_at->diffInHours($reply->document->issued_at) <= 24;
            })->count();

            $within_48 = $userReplies->filter(function ($reply) {
                $hours = $reply->created_at->diffInHours($reply->document->issued_at);
                return $hours > 24 && $hours <= 48;
            })->count();

            $over_48 = $userReplies->filter(function ($reply) {
                return $reply->created_at->diffInHours($reply->document->issued_at) > 48;
            })->count();

            $rates[$userName] = [
                'within_24' => $within_24,
                'within_48' => $within_48,
                'over_48' => $over_48,
                'total' => $userReplies->count()
            ];
        }

        // ترتيب حسب المعدل
        uasort($rates, function ($a, $b) {
            $rateA = $a['total'] > 0 ? ($a['within_24'] + $a['within_48']) / $a['total'] : 0;
            $rateB = $b['total'] > 0 ? ($b['within_24'] + $b['within_48']) / $b['total'] : 0;
            return $rateB <=> $rateA;
        });

        return $rates;
    }
    private function getPendingDocuments()
    {
        return Document::where('issued_at', '<=', now()->subHours(48))
            ->whereDoesntHave('replies')
            ->with('sender')
            ->latest('issued_at')
            ->take(10)
            ->get();
    }
    private function getUnreadDocuments()
    {
        return Document::whereHas('receipts', function ($query) {
                $query->whereNull('read_at')
                      ->where('recipient_type', 'to');
            })
            ->with(['sender', 'receipts' => function ($query) {
                $query->whereNull('read_at')->with('user.profile');
            }, 'attachments'])
            ->withCount(['attachments', 'replies'])
            ->latest('issued_at')
            ->get()
            ->map(function ($document) {
                // إضافة المستلمين الذين لم يقرأوا
                $document->unread_recipients = $document->receipts
                    ->whereNull('read_at')
                    ->map(function ($receipt) {
                        return [
                            'name' => $receipt->user->profile?->official_name ?? $receipt->user->name,
                            'user_id' => $receipt->user_id
                        ];
                    })
                    ->values();
                
                return $document;
            });
    }
    
    
    
    /**
     * تقرير أداء الموظفين - النسخة المبسطة المصححة
     */
    public function employeesPerformance(Request $request)
    {
        // فلتر التاريخ
        $dateFrom = Carbon::parse($request->input('date_from', now()->subDays(30)))->startOfDay();
        $dateTo = Carbon::parse($request->input('date_to', now()))->endOfDay();

        $users = User::with('profile')
            ->whereNot('role', 'admin')
            ->get();

        $performanceData = [];

       foreach ($users as $user) {
        $userId = $user->id;
        $userStats = $this->getUserPerformanceStats($userId, $dateFrom, $dateTo);

        // ✅ التصحيح: استخدام unread_count الجديد في حساب النسبة
        $readRate = 0;
        if ($userStats['total_received'] > 0) {
            $actuallyRead = $userStats['total_received'] - $userStats['unread_count'];
            $readRate = round(($actuallyRead / $userStats['total_received']) * 100, 1);
            $readRate = min(100, max(0, $readRate));
        }


            // ✅ الحصول على تاريخ آخر قراءة
            $lastReadDate = $this->getLastReadDate($userId);

            $performanceData[] = [
                'user' => $user,
                'sent_count' => $userStats['sent_count'],
                'received_count' => $userStats['total_received'],
                'read_count' => $userStats['read_count'],
                'unread_count' => $userStats['unread_count'],
                'replies_sent' => $userStats['replies_sent'],
                'read_rate' => $readRate, // ✅ النسبة المئوية فقط
                'last_read_date' => $lastReadDate, // ✅ تاريخ آخر قراءة
                'debug_info' => $userStats,
                'performance_level' => $this->getSimplePerformanceLevel($readRate, $userStats['total_received']) // ✅ تقييم مبسط
            ];
        }

        // الترتيب حسب نسبة القراءة
        usort($performanceData, function($a, $b) {
            return $b['read_rate'] <=> $a['read_rate'];
        });

        return view('reports.employees_performance_debug', compact(
            'performanceData', 'dateFrom', 'dateTo'
        ));
    }
    /**
     * تحديد مستوى الأداء المبسط (بدون نقاط)
     */
    private function getSimplePerformanceLevel($readRate, $receivedCount)
    {
        if ($receivedCount == 0) {
            return ['لا توجد مراسلات', 'secondary', 'fas fa-envelope'];
        } elseif ($readRate >= 80) {
            return ['ممتاز', 'success', 'fas fa-star'];
        } elseif ($readRate >= 60) {
            return ['جيد', 'info', 'fas fa-thumbs-up'];
        } elseif ($readRate >= 40) {
            return ['متوسط', 'warning', 'fas fa-chart-line'];
        } elseif ($readRate > 0) {
            return ['ضعيف', 'danger', 'fas fa-exclamation-triangle'];
        } else {
            return ['لم يقرأ', 'dark', 'fas fa-envelope'];
        }
    }
    /**
     * إحصائيات أداء المستخدم المحسنة
     */
    public function getUserPerformanceStats($userId, $dateFrom, $dateTo)
    {
        // الوثائق المرسلة
        $sentCount = Document::where('sender_id', $userId)
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->count();

        // جميع الوثائق الموجهة له (سواء فتحها أم لا)
        $receivedAsTo = DB::table('documents')
            ->where(function($query) use ($userId) {
                $query->whereJsonContains('recipient_ids', (string) $userId)
                      ->orWhereJsonContains('recipient_ids', (int) $userId);
            })
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->count();

        $receivedAsCC = DB::table('documents')
            ->where(function($query) use ($userId) {
                $query->whereJsonContains('cc_recipients', (string) $userId)
                      ->orWhereJsonContains('cc_recipients', (int) $userId);
            })
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->count();

        $totalReceived = $receivedAsTo + $receivedAsCC;

        // ✅ التصحيح: حساب الوثائق المقروءة فقط في الفترة المحددة
        $readCount = DocumentReceipt::where('user_id', $userId)
            ->whereNotNull('read_at')
            ->whereBetween('read_at', [$dateFrom, $dateTo])
            ->count();

        // الردود المرسلة
        $repliesSent = Reply::where('user_id', $userId)
            ->whereBetween('created_at', [$dateFrom, $dateTo])
            ->count();
            
              // ✅ إضافة: حساب جميع الوثائق غير المقروءة بغض النظر عن التاريخ
    $allUnreadCount = DB::table('document_receipts')
        ->where('user_id', $userId)
        ->whereNull('read_at')
        ->count();  

        return [
            'sent_count' => $sentCount,
            'received_as_to' => $receivedAsTo,
            'received_as_cc' => $receivedAsCC,
            'total_received' => $totalReceived,
            'read_count' => $readCount,
            'unread_count' =>  $allUnreadCount, 
            'replies_sent' => $repliesSent,
        ];
    }
    /**
     * الحصول على تاريخ آخر رسالة مقروءة
     */
    private function getLastReadDate($userId)
    {
        $lastRead = DocumentReceipt::where('user_id', $userId)
            ->whereNotNull('read_at')
            ->orderBy('read_at', 'desc')
            ->first();

        return $lastRead ? $lastRead->read_at->format('Y-m-d H:i') : null;
    }
}