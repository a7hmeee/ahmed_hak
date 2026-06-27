<?php

namespace App\Services\AI;

use Illuminate\Support\Str;

class QueryInterpreterService
{
    private array $categoryMap = [
        'medical' => ['medical', 'health', 'doctor', 'clinic', 'hospital', 'medicine', 'صحي', 'طبي', 'مستشفى', 'دكتور', 'علاج'],
        'transport' => ['transport', 'car', 'bus', 'ride', 'pickup', 'delivery', 'مواصلات', 'نقل', 'سيارة', 'توصيل'],
        'farming' => ['farm', 'agriculture', 'crop', 'irrigation', 'livestock', 'زراعة', 'فلاحة', 'محاصيل', 'ري', 'مزرعة'],
        'education' => ['education', 'school', 'learn', 'training', 'course', 'تعليم', 'مدرسة', 'تعلم', 'تدريب', 'دورة'],
        'housing' => ['housing', 'house', 'home', 'shelter', 'rent', 'إسكان', 'منزل', 'سكن', 'إيجار'],
        'emergency' => ['emergency', 'urgent', 'immediate', 'help', 'crisis', 'طوارئ', 'عاجل', 'مساعدة', 'أزمة'],
        'technology' => ['technology', 'tech', 'computer', 'internet', 'phone', 'تقنية', 'حاسوب', 'إنترنت', 'هاتف'],
        'social' => ['social', 'community', 'charity', 'volunteer', 'support', 'اجتماعي', 'مجتمع', 'خيري', 'تطوع', 'دعم'],
        'infrastructure' => ['infrastructure', 'road', 'water', 'electricity', 'building', 'بنية', 'طريق', 'مياه', 'كهرباء', 'بناء'],
        'general' => ['general', 'other', 'misc', 'عام', 'أخرى', 'متنوع'],
    ];

    private array $typeMap = [
        'service' => ['service', 'خدمة', 'خدمات'],
        'request' => ['request', 'help', 'need', 'طلب', 'مساعدة', 'احتياج'],
        'opportunity' => ['opportunity', 'job', 'volunteer', 'training', 'فرصة', 'وظيفة', 'تطوع', 'تدريب'],
        'event' => ['event', 'gathering', 'meeting', 'فعالية', 'حدث', 'لقاء'],
    ];

    private array $intentMap = [
        'find' => ['find', 'search', 'look for', 'need', 'أبحث', 'ابحث', 'أحتاج', 'بحث'],
        'count' => ['count', 'how many', 'number of', 'كم', 'عدد', 'إحصاء'],
        'status' => ['status', 'health', 'how is', 'حالة', 'صحة', 'كيف'],
        'recommend' => ['recommend', 'suggest', 'advice', 'what should', 'يقترح', 'نصيحة', 'اقتراح'],
    ];

    public function interpret(string $query): array
    {
        $query = trim($query);
        $lower = Str::lower($query);

        $intent = $this->detectIntent($lower);
        $entityTypes = $this->detectEntityTypes($lower);
        $categories = $this->detectCategories($lower);
        $filters = $this->detectFilters($lower);

        return [
            'raw' => $query,
            'intent' => $intent,
            'entity_types' => $entityTypes,
            'categories' => $categories,
            'filters' => $filters,
            'is_arabic' => $this->isArabic($query),
        ];
    }

    private function detectIntent(string $lower): string
    {
        foreach ($this->intentMap as $intent => $keywords) {
            foreach ($keywords as $keyword) {
                if (Str::contains($lower, $keyword)) {
                    return $intent;
                }
            }
        }
        return 'find';
    }

    private function detectEntityTypes(string $lower): array
    {
        $types = [];
        foreach ($this->typeMap as $type => $keywords) {
            foreach ($keywords as $keyword) {
                if (Str::contains($lower, $keyword)) {
                    $types[] = $type;
                    break;
                }
            }
        }
        return $types ?: ['service', 'request', 'opportunity', 'event'];
    }

    private function detectCategories(string $lower): array
    {
        $categories = [];
        foreach ($this->categoryMap as $category => $keywords) {
            foreach ($keywords as $keyword) {
                if (Str::contains($lower, $keyword)) {
                    $categories[] = $category;
                    break;
                }
            }
        }
        return $categories;
    }

    private function detectFilters(string $lower): array
    {
        $filters = [];

        if (preg_match('/(\d+)\s*(km|kilometer|كيلو)/i', $lower, $m)) {
            $filters['radius_km'] = (int) $m[1];
        }

        if (preg_match('/critical|urgent|عاجل|حرج/i', $lower)) {
            $filters['urgency'] = ['critical', 'high'];
        }

        if (preg_match('/nearby|near|close|قريب|بالقرب/i', $lower)) {
            $filters['nearby'] = true;
        }

        if (preg_match('/active|متاح|نشط/i', $lower)) {
            $filters['status'] = 'active';
        }

        return $filters;
    }

    private function isArabic(string $text): bool
    {
        return preg_match('/[\x{0600}-\x{06FF}]/u', $text) === 1;
    }
}
