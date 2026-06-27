<?php

namespace App\Services\AI;

use App\Enums\Category;
use App\Enums\UrgencyLevel;
use App\Models\Request;
use App\Models\Service;
use App\Models\Event;
use App\Models\Opportunity;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Log;

class ChatEngineService
{
    private array $greetings = ['مرحباً', 'مرحبا', 'السلام عليكم', 'سلام', 'اهلا', 'أهلا', 'هلا', 'hi', 'hello', 'hey'];
    private array $thanks = ['شكراً', 'شكرا', 'يسلمو', 'تسلم', 'thanks', 'thank you', 'thx', 'مشكور'];
    private array $howAreYou = ['كيف حالك', 'كيفك', 'كيف الحال', 'ازيك', 'عاملة ايه', 'عامل ايه'];
    private array $whoAreYou = ['من انت', 'من أنت', 'مين انت', 'اسمك', 'what is your name', 'who are you'];
    private array $whatCanYouDo = ['ماذا تستطيع', 'تقدر', 'تقدرين', 'ماذا تفعل', 'شو بتعرف', 'ايش بتقدر', 'what can you do', 'what do you do', 'help', 'ساعدني', 'المساعدة', 'مساعدة'];

    private array $statusLabels = [
        'Excellent' => 'ممتازة',
        'Good' => 'جيدة',
        'Warning' => 'تحتاج انتباه',
        'Critical' => 'حرجة',
    ];

    private array $typeLabels = [
        'service' => 'خدمة',
        'request' => 'طلب',
        'opportunity' => 'فرصة',
        'event' => 'فعالية',
    ];

    private array $directionLabels = [
        'increasing' => 'متزايد',
        'slightly_increasing' => 'متزايد قليلاً',
        'stable' => 'مستقر',
        'slightly_decreasing' => 'متناقص قليلاً',
        'decreasing' => 'متناقص',
    ];

    public function __construct(
        private readonly ContextBuilder $context,
        private readonly QueryInterpreterService $interpreter,
        private readonly StatisticsService $statistics,
        private readonly CommunityInsightService $insights,
        private readonly TrendAnalysisService $trends,
        private readonly RiskDetectionService $risks,
        private readonly RecommendationService $recommendations,
        private readonly CommunityHealthService $health,
        private readonly DecisionEngine $decisions,
        private readonly SmartSearchService $search,
    ) {}

    public function answer(string $question): array
    {
        $startTime = microtime(true);

        try {
            $interpreted = $this->interpreter->interpret($question);
            $result = $this->handleQuestion($question, $interpreted);

            Log::info('AI Chat: Success', [
                'question' => $question,
                'intent' => $interpreted['intent'],
                'duration_ms' => round((microtime(true) - $startTime) * 1000),
            ]);

            return [
                'question' => $question,
                'answer' => $result['answer'],
                'data' => $result['data'] ?? null,
                'explanation' => $result['explanation'] ?? '',
                'confidence' => $result['confidence'] ?? 80,
                'suggestions' => $result['suggestions'] ?? [],
                'intent' => $interpreted['intent'],
                'generated_at' => now()->toIso8601String(),
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::error('AI Chat: Error', [
                'question' => $question,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
                'duration_ms' => round((microtime(true) - $startTime) * 1000),
            ]);

            return [
                'question' => $question,
                'answer' => $this->safeFallback(),
                'data' => null,
                'explanation' => 'حدث خطأ أثناء المعالجة. تم تقديم رد بديل.',
                'confidence' => 30,
                'suggestions' => ['ما حالة المجتمع؟', 'اعرض الخدمات', 'اعرض الطلبات'],
                'intent' => 'fallback',
                'generated_at' => now()->toIso8601String(),
            ];
        }
    }

    private function handleQuestion(string $question, array $interpreted): array
    {
        $q = mb_strtolower(trim($question));

        foreach ($this->greetings as $greeting) {
            if ($q === mb_strtolower($greeting) || str_starts_with($q, mb_strtolower($greeting))) {
                return $this->greetingResponse();
            }
        }

        foreach ($this->thanks as $t) {
            if (mb_str_contains($q, mb_strtolower($t))) {
                return $this->thanksResponse();
            }
        }

        foreach ($this->howAreYou as $h) {
            if (mb_str_contains($q, mb_strtolower($h))) {
                return $this->howAreYouResponse();
            }
        }

        foreach ($this->whoAreYou as $w) {
            if (mb_str_contains($q, mb_strtolower($w))) {
                return $this->whoAreYouResponse();
            }
        }

        foreach ($this->whatCanYouDo as $w) {
            if (mb_str_contains($q, mb_strtolower($w)) && !mb_str_contains($q, 'طلب')) {
                return $this->whatCanYouDoResponse();
            }
        }

        return $this->resolveSystemQuestion($q, $interpreted);
    }

    private function greetingResponse(): array
    {
        return [
            'answer' => 'أهلاً بك! كيف أستطيع مساعدتك اليوم؟ يمكنك سؤالي عن الخدمات، الطلبات، الفعاليات، الفرص، أو حالة المجتمع بشكل عام.',
            'data' => null,
            'explanation' => 'تم التعرف على رسالة ترحيبية.',
            'confidence' => 98,
            'suggestions' => ['ما حالة المجتمع؟', 'اعرض الخدمات المتاحة', 'كم طلب مفتوح؟', 'ما الفعاليات القادمة؟'],
        ];
    }

    private function thanksResponse(): array
    {
        return [
            'answer' => 'على الرحب والسعة! لا تتردد في سؤالي عن أي شيء يتعلق بالمجتمع.',
            'data' => null,
            'explanation' => 'تم التعرف على رسالة شكر.',
            'confidence' => 98,
            'suggestions' => ['ما حالة المجتمع؟', 'اعرض الخدمات', 'اعرض الطلبات'],
        ];
    }

    private function howAreYouResponse(): array
    {
        return [
            'answer' => 'أنا بخير، شكراً لسؤالك! أنا هنا لمساعدتك في استكشاف المجتمع. هل لديك أي سؤال؟',
            'data' => null,
            'explanation' => 'تم التعرف على سؤال عن الحال.',
            'confidence' => 95,
            'suggestions' => ['ما حالة المجتمع؟', 'اعرض الخدمات', 'ما الفعاليات القادمة؟'],
        ];
    }

    private function whoAreYouResponse(): array
    {
        return [
            'answer' => 'أنا مساعد المجتمع الذكي! أستخدم تقنيات الذكاء الاصطناعي المحلية لتحليل بيانات المجتمع والرد على استفساراتك. يمكنني مساعدتك في معرفة حالة الخدمات، الطلبات، الفعاليات، الفرص، والإحصائيات.',
            'data' => null,
            'explanation' => 'تم التعرف على سؤال عن هوية المساعد.',
            'confidence' => 98,
            'suggestions' => ['ماذا تستطيع أن تفعل؟', 'ما حالة المجتمع؟', 'اعرض الخدمات'],
        ];
    }

    private function whatCanYouDoResponse(): array
    {
        return [
            'answer' => 'أستطيع مساعدتك في الكثير! 😊 إليك ما يمكنني فعله:

• عرض حالة المجتمع وصحته العامة
• عرض الخدمات المتاحة والمزودين
• الإجابة عن الطلبات والفرص والفعاليات
• تحليل المخاطر والتوصيات
• عرض الإحصائيات والاتجاهات
• البحث الذكي عن أي شيء في النظام
• عرض الملخصات اليومية والأسبوعية

فقط اسألني بأي كلمة!',
            'data' => null,
            'explanation' => 'تم التعرف على سؤال عن قدرات المساعد.',
            'confidence' => 98,
            'suggestions' => ['ما حالة المجتمع؟', 'اعرض الخدمات', 'اعرض الطلبات', 'ما الفعاليات القادمة؟'],
        ];
    }

    private function resolveSystemQuestion(string $q, array $interpreted): array
    {
        $intent = $interpreted['intent'];
        $categories = $interpreted['categories'];
        $entityTypes = $interpreted['entity_types'];

        $patterns = [
            ['keys' => ['حالة المجتمع', 'حالة الصحة', 'كيف المجتمع', 'صحة المجتمع', 'health'], 'handler' => 'healthQuestion'],
            ['keys' => ['اكثر طلب', 'اكثر الخدمات', 'الخدمة الاكثر', 'الخدمات الاكثر', 'most requested', 'most demand'], 'handler' => 'mostRequested'],
            ['keys' => ['كم طلب', 'عدد الطلبات', 'كم مطلوب', 'how many request'], 'handler' => 'requestCount'],
            ['keys' => ['عاجل', 'حرج', 'urgent', 'critical', 'خطير'], 'handler' => 'urgentCount'],
            ['keys' => ['كم خدمة', 'عدد الخدمات', 'كم مزود', 'how many service'], 'handler' => 'serviceCount'],
            ['keys' => ['فعاليات قادمة', 'الفعاليات القادمة', 'ايه الفعاليات', 'فعاليات اليوم', 'ما الفعاليات', 'upcoming event', 'what event'], 'handler' => 'upcomingEvents'],
            ['keys' => ['اكثر مزود', 'افضل مزود', 'من اكثر مزود', 'top provider', 'best provider'], 'handler' => 'topProvider'],
            ['keys' => ['اكثر منطقة', 'المنطقة الاكثر', 'اكثر نشاط', 'most active area'], 'handler' => 'mostActiveArea'],
            ['keys' => ['مخاطر', 'risk', 'danger', 'خطر', 'مشاكل', 'مشكلة'], 'handler' => 'risks'],
            ['keys' => ['توصيات', 'recommend', 'اقتراحات', 'يقترح', 'suggestion', 'what should'], 'handler' => 'recommendations'],
            ['keys' => ['فرص', 'فرصة', 'وظيفة', 'opportunity', 'training', 'تدريب', 'تطوع'], 'handler' => 'opportunitiesSummary'],
            ['keys' => ['الخدمة', 'خدمة', 'service', 'services', 'خدمات', 'مزود'], 'handler' => 'handleServiceRelated'],
            ['keys' => ['طلب', 'requests', 'طلبات', 'مساعدة', 'help', 'احتياج'], 'handler' => 'handleRequestRelated'],
            ['keys' => ['فعالية', 'event', 'حدث', 'لقاء', 'gathering'], 'handler' => 'handleEventRelated'],
            ['keys' => ['ملخص', 'summary', 'موجز', 'تقرير', 'report', 'ملخص'], 'handler' => 'summary'],
            ['keys' => ['اتجاه', 'trend', 'نمو', 'تطور', 'تحليل'], 'handler' => 'trends'],
            ['keys' => ['نشاط', 'نشاطات', 'اخر نشاط', 'recent activity', 'recent', 'الاعمال', 'last'], 'handler' => 'recentActivity'],
            ['keys' => ['مستخدم', 'users', 'user', 'المستخدمين', 'عضو', 'اعضاء'], 'handler' => 'userStats'],
            ['keys' => ['خريطة', 'map', 'الخريطة', 'امكن', 'مكان'], 'handler' => 'mapInfo'],
            ['keys' => ['إحصائيات', 'احصائيات', 'statistics', 'stats', 'analytic', 'بيانات'], 'handler' => 'analytics'],
            ['keys' => ['طبي', 'medical', 'صحي', 'علاج', 'مستشفى', 'doctor'], 'handler' => 'medicalRequests'],
            ['keys' => ['نقل', 'transport', 'مواصلات', 'سيارة', 'bus', 'توصيل'], 'handler' => 'transportRequests'],
            ['keys' => ['تعليم', 'education', 'مدرسة', 'school', 'تعلم', 'course', 'تدريب'], 'handler' => 'educationRequests'],
        ];

        foreach ($patterns as $pattern) {
            foreach ($pattern['keys'] as $key) {
                if (mb_str_contains($q, $key)) {
                    $handler = $pattern['handler'];
                    if (method_exists($this, $handler)) {
                        return $this->$handler();
                    }
                }
            }
        }

        return $this->generalSearch($q);
    }

    private function healthQuestion(): array
    {
        try {
            $health = $this->health->assess();
            $statusAr = $this->statusLabels[$health['status']] ?? $health['status'];

            $answer = "حالة المجتمع اليوم: {$statusAr} (النتيجة: {$health['score']}/100)\n\n{$health['explanation']}";

            return [
                'answer' => $answer,
                'data' => $health,
                'explanation' => 'تم التحليل بناءً على 6 معايير: معدل الحل، التوازن بين الطلبات المفتوحة والحلة، تغطية الخدمات، العبء الحرج، مستوى النشاط، وصحة الفرص.',
                'confidence' => min(95, 60 + $health['score']),
                'suggestions' => ['ما المخاطر الحالية؟', 'ما أفضل توصية؟', 'اعرض تفاصيل الصحة'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: healthQuestion failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من تحليل صحة المجتمع حالياً.');
        }
    }

    private function mostRequested(): array
    {
        try {
            $most = $this->insights->mostRequestedCategory();
            if (!$most) {
                return $this->emptyDataResponse('لا توجد بيانات كافية لتحديد الخدمة الأكثر طلباً.');
            }

            $label = $most['label'] ?? $most['category'];
            $count = $most['count'];
            $pct = round($most['percentage'] ?? 0, 1);
            $svcCount = ($this->context->serviceCountByCategory())[$most['category']] ?? 0;

            $answer = "الخدمة الأكثر طلباً هي: {$label}\n\n";
            $answer .= "عدد الطلبات: {$count} طلب ({$pct}% من إجمالي الطلبات).\n\n";
            $answer .= $svcCount > 0
                ? "يوجد {$svcCount} خدمة نشطة في هذه الفئة."
                : "لا توجد خدمات نشطة في هذه الفئة - وهذا يمثل فجوة خطيرة.";

            return [
                'answer' => $answer,
                'data' => ['category' => $most['category'], 'count' => $count, 'percentage' => $pct, 'services_available' => $svcCount],
                'explanation' => "تم حساب هذا من أصل " . $this->context->openRequests()->count() . " طلب مفتوح.",
                'confidence' => 90,
                'suggestions' => ["ما الخدمات المتاحة في {$label}؟", 'ما المخاطر الحالية؟', 'اعرض التوصيات'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: mostRequested failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من تحديد الخدمة الأكثر طلباً.');
        }
    }

    private function requestCount(): array
    {
        try {
            $open = $this->context->openRequests()->count();
            $resolved = $this->context->resolvedRequestsCount();
            $total = Request::count();
            $rate = $total > 0 ? round(($resolved / $total) * 100, 1) : 0;

            $answer = "إحصائيات الطلبات:\n\n";
            $answer .= "• الطلبات المفتوحة: {$open}\n";
            $answer .= "• الطلبات المحلولة: {$resolved}\n";
            $answer .= "• إجمالي الطلبات: {$total}\n";
            $answer .= "• معدل الحل: {$rate}%";

            return [
                'answer' => $answer,
                'data' => ['open' => $open, 'resolved' => $resolved, 'total' => $total, 'resolution_rate' => $rate],
                'explanation' => 'البيانات مستخرجة مباشرة من قاعدة البيانات.',
                'confidence' => 98,
                'suggestions' => ['كم طلب عاجل؟', 'ما الفئات الأكثر طلباً؟', 'اعرض الإحصائيات'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: requestCount failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من حساب عدد الطلبات حالياً.');
        }
    }

    private function urgentCount(): array
    {
        try {
            $urgent = $this->context->urgentRequests();
            $count = $urgent->count();
            $total = $this->context->openRequests()->count();
            $pct = $total > 0 ? round(($count / $total) * 100, 1) : 0;

            $answer = "يوجد {$count} طلب عاجل من أصل {$total} طلب مفتوح ({$pct}%).";

            if ($count > 0) {
                $list = $urgent->take(3)->map(fn ($r) => "- {$r->title}")->implode("\n");
                $answer .= "\n\nأبرز الطلبات العاجلة:\n{$list}";
            }

            return [
                'answer' => $answer,
                'data' => ['urgent_count' => $count, 'total_open' => $total, 'percentage' => $pct],
                'explanation' => 'تم حساب الطلبات العاجلة بناءً على مستوى الإلحاح (حرج).',
                'confidence' => 95,
                'suggestions' => ['ما المخاطر الحالية؟', 'ما التوصيات؟'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: urgentCount failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من حساب الطلبات العاجلة.');
        }
    }

    private function serviceCount(): array
    {
        try {
            $active = $this->context->activeServices()->count();
            $total = Service::count();
            $cats = $this->context->serviceCountByCategory();

            $catList = collect($cats)->sortDesc()->take(3)
                ->map(fn ($c, $cat) => "- {$cat}: {$c} خدمة")
                ->implode("\n");

            $answer = "الخدمات النشطة: {$active} من أصل {$total}.\n\nأبرز الفئات:\n{$catList}";

            return [
                'answer' => $answer,
                'data' => ['active' => $active, 'total' => $total, 'categories' => $cats],
                'explanation' => 'الخدمات النشطة هي التي حالتها نشطة وموثقة.',
                'confidence' => 95,
                'suggestions' => ['ما الفئات التي تحتاج خدمات؟', 'كم طلب مفتوح؟'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: serviceCount failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من حساب عدد الخدمات.');
        }
    }

    private function upcomingEvents(): array
    {
        try {
            $events = $this->context->scheduledEvents();
            $count = $events->count();

            if ($count === 0) {
                return $this->emptyDataResponse('لا توجد فعاليات قادمة حالياً.');
            }

            $list = $events->take(5)->map(fn ($e) => "- {$e->title} | " . ($e->event_date?->format('Y-m-d') ?? 'تاريخ غير محدد'))->implode("\n");
            $answer = "يوجد {$count} فعالية قادمة:\n\n{$list}";

            return [
                'answer' => $answer,
                'data' => ['count' => $count, 'events' => $events->take(10)->toArray()],
                'explanation' => 'الفعاليات القادمة هي المجدولة والتي لم يقم تاريخها بعد.',
                'confidence' => 95,
                'suggestions' => ['ما الفرص المتاحة؟', 'ما حالة المجتمع؟'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: upcomingEvents failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من عرض الفعاليات.');
        }
    }

    private function topProvider(): array
    {
        try {
            $providers = $this->insights->topProviders(5);
            if (empty($providers)) {
                return $this->emptyDataResponse('لا يوجد مزودو خدمات نشطون حالياً.');
            }

            $list = collect($providers)->map(fn ($p, $i) => ($i + 1) . ". {$p['name']} — {$p['services_count']} خدمة")->implode("\n");
            $answer = "أفضل مزودي الخدمات:\n\n{$list}";

            return [
                'answer' => $answer,
                'data' => $providers,
                'explanation' => 'الترتيب حسب عدد الخدمات المسجلة النشطة لكل مزود.',
                'confidence' => 85,
                'suggestions' => ['ما أكثر الفئات طلباً؟', 'كم طلب مفتوح؟'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: topProvider failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من عرض مزودي الخدمات.');
        }
    }

    private function mostActiveArea(): array
    {
        try {
            $cats = $this->context->requestCountByCategory();
            if (empty($cats)) {
                return $this->emptyDataResponse('لا توجد بيانات كافية.');
            }

            arsort($cats);
            $top = array_key_first($cats);
            $topCount = $cats[$top];
            $label = Category::tryFrom($top)?->label() ?? $top;

            $list = collect($cats)->take(5)->map(fn ($c, $k) => "- {$k}: {$c} طلب")->implode("\n");
            $answer = "أكثر الفئات نشاطاً: {$label} ({$topCount} طلب)\n\nالتوزيع:\n{$list}";

            return [
                'answer' => $answer,
                'data' => ['top_category' => $top, 'top_count' => $topCount, 'distribution' => $cats],
                'explanation' => 'التحليل بناءً على عدد الطلبات المسجلة لكل فئة.',
                'confidence' => 85,
                'suggestions' => ['ما المخاطر الحالية؟', 'ما الخدمات المتاحة في هذه الفئة؟'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: mostActiveArea failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من تحديد المناطق النشطة.');
        }
    }

    private function risks(): array
    {
        try {
            $risks = $this->risks->detect();
            if ($risks['count'] === 0) {
                return [
                    'answer' => 'لا توجد مخاطر حرجة حالياً. المجتمع في حالة مستقرة.',
                    'data' => $risks,
                    'explanation' => 'تم فحص جميع معايير المخاطر.',
                    'confidence' => 80,
                    'suggestions' => ['ما حالة المجتمع؟', 'ما التوصيات الحالية؟'],
                ];
            }

            $list = collect($risks['risks'])->take(5)->map(fn ($r) =>
                "• {$r['title']} (الشدة: {$r['severity']}/100)"
            )->implode("\n\n");

            $answer = "تم اكتشاف {$risks['count']} مخاطرة ({$risks['critical_count']} حرجة):\n\n{$list}";

            return [
                'answer' => $answer,
                'data' => $risks,
                'explanation' => 'تم الكشف عن المخاطر عبر 7 كواشف.',
                'confidence' => 85,
                'suggestions' => ['ما التوصيات لمعالجة هذه المخاطر؟', 'ما الطلبات العاجلة؟'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: risks failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من تحليل المخاطر حالياً.');
        }
    }

    private function recommendations(): array
    {
        try {
            $recs = $this->recommendations->generate();
            if ($recs['count'] === 0) {
                return [
                    'answer' => 'لا توجد توصيات حالياً. المجتمع يعمل بكفاءة.',
                    'data' => $recs,
                    'explanation' => 'لم يتم اكتشاف أي فجوات.',
                    'confidence' => 80,
                    'suggestions' => ['ما المخاطر؟', 'اعرض ملخصاً يومياً'],
                ];
            }

            $list = collect($recs['recommendations'])->take(5)->map(fn ($r) =>
                "• {$r['title']} (الأولوية: {$r['priority']}/100)"
            )->implode("\n\n");

            $answer = "أفضل التوصيات:\n\n{$list}";

            return [
                'answer' => $answer,
                'data' => $recs,
                'explanation' => 'التوصيات مبنية على تحليل الفجوات بين الطلبات والخدمات المتاحة.',
                'confidence' => 80,
                'suggestions' => ['ما المخاطر؟', 'اعرض ملخصاً يومياً'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: recommendations failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من إنشاء توصيات حالياً.');
        }
    }

    private function opportunitiesSummary(): array
    {
        try {
            $active = $this->context->activeOpportunities()->count();
            $total = Opportunity::count();

            $types = $this->context->activeOpportunities()->groupBy(fn ($o) => $o->type?->value ?? 'unknown');
            $typeList = $types->map(fn ($items, $type) => "- {$type}: " . $items->count())->implode("\n");

            $answer = "الفرص النشطة: {$active} من أصل {$total}.\n\nالتوزيع:\n{$typeList}";

            return [
                'answer' => $answer,
                'data' => ['active' => $active, 'total' => $total],
                'explanation' => 'الفرص النشطة هي التي حالتها نشطة ولم تنته صلاحيتها.',
                'confidence' => 90,
                'suggestions' => ['ما الفعاليات القادمة؟', 'ما التوصيات؟'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: opportunitiesSummary failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من عرض الفرص.');
        }
    }

    private function summary(): array
    {
        try {
            $decision = $this->decisions->decide();
            $health = $this->health->assess();
            $counts = $this->context->totalEntityCounts();

            $answer = "ملخص المجتمع:\n\n";
            $answer .= "• الصحة: {$health['status']} ({$health['score']}/100)\n";
            $answer .= "• الخدمات: {$counts['active_services']} نشطة\n";
            $answer .= "• الطلبات: {$counts['open_requests']} مفتوحة / {$counts['resolved_requests']} محلولة\n";
            $answer .= "• الفرص: {$counts['active_opportunities']} نشطة\n";
            $answer .= "• الفعاليات: {$counts['upcoming_events']} قادمة\n";
            $answer .= "• المستخدمون: {$counts['users']} مستخدم\n";
            $answer .= "• القرار: {$decision['community_status']} (الثقة: {$decision['confidence']}%)";

            return [
                'answer' => $answer,
                'data' => ['counts' => $counts, 'decision' => $decision, 'health' => $health],
                'explanation' => 'ملخص شامل يجمع بيانات جميع الكيانات.',
                'confidence' => 90,
                'suggestions' => ['ما المخاطر؟', 'ما التوصيات؟'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: summary failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من إنشاء ملخص.');
        }
    }

    private function trends(): array
    {
        try {
            $trends = $this->trends->analyze();
            $demand = $trends['demand_trends'];
            $dirLabel = $this->directionLabels[$demand['direction']] ?? $demand['direction'];

            $answer = "اتجاهات المجتمع:\n\n";
            $answer .= "• الاتجاه: {$dirLabel}\n";
            $answer .= "• التغيير: {$demand['change_percent']}%\n\n";

            if (!empty($trends['patterns'])) {
                $answer .= "الأنماط المكتشفة:\n";
                foreach (array_slice($trends['patterns'], 0, 3) as $pattern) {
                    $answer .= "• {$pattern['description']}\n";
                }
            }

            return [
                'answer' => $answer,
                'data' => $trends,
                'explanation' => 'تم تحليل الاتجاهات لآخر 3 أشهر.',
                'confidence' => 75,
                'suggestions' => ['ما المخاطر المترتبة؟', 'ما التوصيات؟'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: trends failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من تحليل الاتجاهات.');
        }
    }

    private function recentActivity(): array
    {
        try {
            $recent = $this->context->recentActivityLogs(48);
            $count = $recent->count();

            if ($count === 0) {
                return $this->emptyDataResponse('لا توجد نشاطات في آخر 48 ساعة.');
            }

            $list = $recent->take(5)->map(fn ($a) =>
                "- {$a->description} (" . $a->created_at->diffForHumans() . ")"
            )->implode("\n");

            $answer = "آخر {$count} نشاط (48 ساعة):\n\n{$list}";

            return [
                'answer' => $answer,
                'data' => ['count' => $count, 'activities' => $recent->take(10)->toArray()],
                'explanation' => 'تشمل النشاطات إنشاء وتحديث الخدمات والطلبات والفرص والفعاليات.',
                'confidence' => 90,
                'suggestions' => ['ما اتجاه النشاط؟', 'ما حالة المجتمع؟'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: recentActivity failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من عرض النشاطات الأخيرة.');
        }
    }

    private function userStats(): array
    {
        try {
            $counts = $this->context->totalEntityCounts();
            $topUsers = $this->insights->mostActiveUsers(3);

            $answer = "إحصائيات المستخدمين:\n\n";
            $answer .= "• الإجمالي: {$counts['users']}\n";
            $answer .= "• مزودو الخدمات: {$counts['providers']}\n\n";

            if (!empty($topUsers)) {
                $answer .= "أكثر المستخدمين نشاطاً:\n";
                foreach ($topUsers as $u) {
                    $answer .= "• {$u['name']}: {$u['total_actions']} إجراء\n";
                }
            }

            return [
                'answer' => $answer,
                'data' => $counts,
                'explanation' => 'التصنيف حسب عدد الإجراءات المسجلة.',
                'confidence' => 85,
                'suggestions' => ['من أكثر مزودي الخدمات؟', 'ما الفئات الأكثر طلباً؟'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: userStats failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من عرض إحصائيات المستخدمين.');
        }
    }

    private function mapInfo(): array
    {
        try {
            $counts = $this->context->totalEntityCounts();
            $total = $counts['active_services'] + $counts['open_requests'] + $counts['active_opportunities'];

            $answer = "معلومات الخريطة:\n\n";
            $answer .= "• إجمالي النقاط: {$total}\n";
            $answer .= "• خدمات: {$counts['active_services']}\n";
            $answer .= "• طلبات: {$counts['open_requests']}\n";
            $answer .= "• فرص: {$counts['active_opportunities']}\n";
            $answer .= "• يمكنك زيارة صفحة الخريطة لمشاهدة التوزيع الجغرافي.";

            return [
                'answer' => $answer,
                'data' => $counts,
                'explanation' => 'إجمالي النقاط على الخريطة التفاعلية.',
                'confidence' => 90,
                'suggestions' => ['اعرض الخدمات', 'اعرض الطلبات المفتوحة'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: mapInfo failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من عرض معلومات الخريطة.');
        }
    }

    private function analytics(): array
    {
        try {
            $rate = $this->statistics->resolutionRate();
            $counts = $this->context->totalEntityCounts();

            $answer = "إحصائيات سريعة:\n\n";
            $answer .= "• معدل الحل: {$rate['rate']}%\n";
            $answer .= "• خدمات نشطة: {$counts['active_services']}\n";
            $answer .= "• طلبات مفتوحة: {$counts['open_requests']}\n";
            $answer .= "• فرص نشطة: {$counts['active_opportunities']}\n";
            $answer .= "• فعاليات قادمة: {$counts['upcoming_events']}";
            $answer .= "\n\nيمكنك زيارة صفحة الإحصائيات للتفاصيل الكاملة.";

            return [
                'answer' => $answer,
                'data' => ['rate' => $rate, 'counts' => $counts],
                'explanation' => 'ملخص إحصائي سريع.',
                'confidence' => 90,
                'suggestions' => ['ما حالة المجتمع؟', 'اعرض التحليلات الكاملة'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: analytics failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من عرض الإحصائيات.');
        }
    }

    private function medicalRequests(): array
    {
        return $this->categoryRequests('medical', 'الطبية');
    }

    private function transportRequests(): array
    {
        return $this->categoryRequests('transport', 'النقل');
    }

    private function educationRequests(): array
    {
        return $this->categoryRequests('education', 'التعليم');
    }

    private function categoryRequests(string $category, string $label): array
    {
        try {
            $requests = $this->context->openRequests()->filter(fn ($r) => ($r->category?->value ?? '') === $category);
            $count = $requests->count();
            $services = $this->context->activeServices()->filter(fn ($s) => ($s->category?->value ?? '') === $category)->count();

            $answer = "طلبات {$label}: {$count} طلب مفتوح.\n";
            $answer .= "الخدمات المتاحة: {$services} خدمة.";

            if ($count > 0) {
                $urgent = $requests->filter(fn ($r) => $r->urgency_level === UrgencyLevel::Critical)->count();
                $list = $requests->take(3)->map(fn ($r) => "- {$r->title}")->implode("\n");
                $answer .= "\n\nأبرز الطلبات:\n{$list}";
                if ($urgent > 0) {
                    $answer .= "\n⚠️ {$urgent} طلب عاجل.";
                }
            }

            return [
                'answer' => $answer,
                'data' => ['category' => $category, 'open_requests' => $count, 'available_services' => $services],
                'explanation' => "الطلبات والخدمات في فئة {$label}.",
                'confidence' => 90,
                'suggestions' => ["ما مزودي الخدمات في {$label}؟", 'ما المخاطر؟'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: categoryRequests failed', ['category' => $category, 'error' => $e->getMessage()]);
            return $this->emptyDataResponse("لم أتمكن من عرض طلبات {$label}.");
        }
    }

    private function handleServiceRelated(): array
    {
        try {
            $counts = $this->context->totalEntityCounts();
            $cats = $this->context->serviceCountByCategory();

            $answer = "الخدمات: {$counts['active_services']} خدمة نشطة.\n\n";
            if (!empty($cats)) {
                $answer .= "التوزيع:\n";
                foreach (collect($cats)->sortDesc()->take(5) as $cat => $c) {
                    $answer .= "- {$cat}: {$c} خدمة\n";
                }
            }

            return [
                'answer' => $answer,
                'data' => $counts,
                'explanation' => 'جميع الخدمات النشطة والموثقة.',
                'confidence' => 90,
                'suggestions' => ['ما أكثر الخدمات طلباً؟', 'اعرض المزودين'],
            ];
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: handleServiceRelated failed', ['error' => $e->getMessage()]);
            return $this->emptyDataResponse('لم أتمكن من عرض الخدمات.');
        }
    }

    private function handleRequestRelated(): array
    {
        return $this->requestCount();
    }

    private function handleEventRelated(): array
    {
        return $this->upcomingEvents();
    }

    private function generalSearch(string $q): array
    {
        try {
            $results = $this->search->search($q);

            if (!empty($results)) {
                $list = collect($results)->take(5)->map(function ($r) {
                    $typeAr = $this->typeLabels[$r['type']] ?? $r['type'];
                    return "• [{$typeAr}] {$r['title']}";
                })->implode("\n");

                return [
                    'answer' => "وجدت " . count($results) . " نتيجة:\n\n{$list}",
                    'data' => $results,
                    'explanation' => 'تم البحث باستخدام تحليل اللغة الطبيعية.',
                    'confidence' => 65,
                    'suggestions' => ['اعرض تفاصيل أكثر', 'اسأل سؤالاً آخر'],
                ];
            }
        } catch (\Throwable $e) {
            report($e);
            Log::warning('AI Chat: generalSearch search failed', ['error' => $e->getMessage()]);
        }

        return $this->clarityPrompt();
    }

    private function clarityPrompt(): array
    {
        return [
            'answer' => 'لم أفهم طلبك بالكامل. هل يمكنك توضيح ما تبحث عنه؟ يمكنك سؤالي عن:
• حالة المجتمع
• الخدمات والطلبات
• الفعاليات والفرص
• المخاطر والتوصيات
• الإحصائيات والتحليلات',
            'data' => null,
            'explanation' => 'لم يتم التعرف على نية محددة.',
            'confidence' => 40,
            'suggestions' => ['ما حالة المجتمع؟', 'اعرض الخدمات', 'كم طلب مفتوح؟', 'ما الفعاليات القادمة؟'],
        ];
    }

    private function emptyDataResponse(string $message): array
    {
        return [
            'answer' => $message,
            'data' => null,
            'explanation' => 'لا توجد بيانات كافية.',
            'confidence' => 60,
            'suggestions' => ['ما حالة المجتمع؟', 'اعرض الخدمات', 'اعرض الطلبات'],
        ];
    }

    private function safeFallback(): string
    {
        return 'عذراً، حدث خطأ غير متوقع. يرجى المحاولة مرة أخرى. يمكنك سؤالي عن حالة المجتمع أو الخدمات أو الطلبات.';
    }
}
