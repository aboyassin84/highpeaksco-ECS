<?php

namespace App\Http\Controllers;

use App\Models\Reminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ReminderController extends Controller
{
    public function index(Request $request)
    {
        // فلتر التاريخ - افتراضيًا من بداية الشهر الحالي لنهايته
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // التنبيهات النشطة (غير المكتملة) مع pagination وفلتر التاريخ
        $activeReminders = Reminder::where('user_id', Auth::id())
            ->where('is_completed', false)
            ->whereBetween('remind_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->orderBy('remind_at')
            ->paginate(10);
        
        // التنبيهات المكتملة مع فلتر التاريخ
        $completedReminders = Reminder::where('user_id', Auth::id())
            ->where('is_completed', true)
            ->whereBetween('remind_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->orderBy('updated_at', 'desc')
            ->get();
        
        // إحصائيات الشهر الحالي فقط
        $currentMonthStart = Carbon::now()->startOfMonth();
        $currentMonthEnd = Carbon::now()->endOfMonth();
        
        $monthlyReminders = Reminder::where('user_id', Auth::id())
            ->whereBetween('remind_at', [$currentMonthStart, $currentMonthEnd])
            ->get();
            
        $monthlyTotal = $monthlyReminders->count();
        $monthlyCompleted = $monthlyReminders->where('is_completed', true)->count();
            
        return view('reminders.index', compact(
            'activeReminders', 
            'completedReminders',
            'monthlyTotal', 
            'monthlyCompleted',
            'startDate',
            'endDate'
        ));
    }

    public function notifications()
    {
        // التنبيهات المتأخرة (المستحقة الآن)
        $overdueReminders = Reminder::where('user_id', Auth::id())
            ->where('is_completed', false)
            ->where('remind_at', '<', now())
            ->orderBy('remind_at')
            ->get();

        // التنبيهات القادمة خلال الـ 24 ساعة القادمة
        $upcomingReminders = Reminder::where('user_id', Auth::id())
            ->where('is_completed', false)
            ->whereBetween('remind_at', [now(), now()->addHours(24)])
            ->orderBy('remind_at')
            ->get();

        return view('reminders.notifications', compact('upcomingReminders', 'overdueReminders'));
    }

    public function getUpcomingReminders()
{
    $reminders = Reminder::where('user_id', Auth::id())
        ->where('is_completed', false)
        ->whereBetween('remind_at', [now(), now()->addHours(24)])
        ->orderBy('remind_at')
        ->get()
        ->map(function ($reminder) {
            $timeDiff = $reminder->remind_at->diff(now());
            
            if ($timeDiff->h < 1) {
                $timeText = 'بعد ' . $timeDiff->i . ' دقيقة';
                $type = 'soon';
            } elseif ($timeDiff->h < 24) {
                $timeText = 'بعد ' . $timeDiff->h . ' ساعة';
                $type = 'upcoming';
            } else {
                $timeText = 'غداً ' . $reminder->remind_at->format('H:i');
                $type = 'tomorrow';
            }

            return [
                'id' => $reminder->id,
                'title' => $reminder->title,
                'description' => $reminder->description,
                'time' => $reminder->remind_at->format('H:i'),
                'date' => $reminder->remind_at->format('Y-m-d'),
                'time_text' => $timeText,
                'type' => $type,
                'is_urgent' => $reminder->remind_at->diffInMinutes(now()) < 60
            ];
        });

    return response()->json($reminders);
}

      public function getUrgentReminders()
    {
        $now = Carbon::now();
        $oneHourFromNow = Carbon::now()->addHour();
        
        $urgentReminders = Reminder::where('user_id', Auth::id())
            ->where('is_completed', false)
            ->whereBetween('remind_at', [$now->copy()->subMinutes(10), $oneHourFromNow])
            ->orderBy('remind_at')
            ->get()
            ->map(function ($reminder) use ($now) {
                $remindTime = Carbon::parse($reminder->remind_at);
                $timeDiff = $remindTime->diffInMinutes($now);
                
                if ($remindTime->isPast()) {
                    $timeText = 'مستحق الآن - تأخر ' . abs($timeDiff) . ' دقيقة';
                    $type = 'urgent';
                    $isUrgent = true;
                } elseif ($timeDiff <= 5) {
                    $timeText = 'خلال ' . $timeDiff . ' دقائق';
                    $type = 'urgent';
                    $isUrgent = true;
                } elseif ($timeDiff <= 30) {
                    $timeText = 'خلال ' . $timeDiff . ' دقيقة';
                    $type = 'soon';
                    $isUrgent = true;
                } else {
                    $timeText = 'خلال ' . $timeDiff . ' دقيقة';
                    $type = 'upcoming';
                    $isUrgent = false;
                }

                return [
                    'id' => $reminder->id,
                    'title' => $reminder->title,
                    'description' => $reminder->description,
                    'time_text' => $timeText,
                    'type' => $type,
                    'is_urgent' => $isUrgent,
                    'remind_at' => $reminder->remind_at,
                    'is_past' => $remindTime->isPast()
                ];
            })
            ->filter(function ($reminder) {
                // عرض فقط التنبيهات العاجلة (المتأخرة أو خلال 30 دقيقة)
                return $reminder['is_urgent'];
            })
            ->values();

        \Log::info('Urgent reminders checked', [
            'count' => $urgentReminders->count(),
            'time' => $now->format('Y-m-d H:i:s'),
            'reminders' => $urgentReminders->toArray()
        ]);

        return response()->json($urgentReminders);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'remind_date' => 'required|date',
            'remind_time' => 'required',
        ]);

        $remind_at = $request->remind_date . ' ' . $request->remind_time;

        Reminder::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'remind_at' => $remind_at,
            'is_recurring' => $request->has('is_recurring'),
            'recurrence_type' => $request->recurrence_type,
        ]);

        return redirect()->route('reminders.index')->with('success', 'تم إضافة التنبيه بنجاح');
    }

    public function update(Request $request, $id)
    {
        $reminder = Reminder::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'remind_date' => 'required|date',
            'remind_time' => 'required',
        ]);

        $remind_at = $request->remind_date . ' ' . $request->remind_time;

        $reminder->update([
            'title' => $request->title,
            'description' => $request->description,
            'remind_at' => $remind_at,
            'is_recurring' => $request->has('is_recurring'),
            'recurrence_type' => $request->recurrence_type,
        ]);

        return redirect()->route('reminders.index')->with('success', 'تم تحديث التنبيه بنجاح');
    }

    public function destroy($id)
    {
        $reminder = Reminder::where('user_id', Auth::id())->findOrFail($id);
        $reminder->delete();

        return redirect()->route('reminders.index')->with('success', 'تم حذف التنبيه بنجاح');
    }

   public function markAsDone($id)
{
    // التحقق من أن التذكير يخص المستخدم الحالي
    $reminder = Reminder::where('user_id', Auth::id())->findOrFail($id);
    
    // وضع علامة "مكتمل"
    $reminder->update(['is_completed' => true]);

    // إذا كان التذكير متكررًا، أنشئ تكرارًا جديدًا تلقائيًا
    if ($reminder->is_recurring) {
        $nextReminder = $reminder->duplicateForNextOccurrence();
        $nextReminder->save();
    }

    return redirect()->route('reminders.index')->with('success', 'تم تحديد التنبيه كمكتمل');
}
}