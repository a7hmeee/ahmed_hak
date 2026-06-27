<?php

namespace App\Services\AI;

class ExplanationService
{
    public function explain(string $topic, array $data): array
    {
        return match($topic) {
            'health' => $this->explainHealth($data),
            'risk' => $this->explainRisk($data),
            'recommendation' => $this->explainRecommendation($data),
            'priority' => $this->explainPriority($data),
            'trend' => $this->explainTrend($data),
            'alert' => $this->explainAlert($data),
            default => $this->explainGeneric($topic, $data),
        };
    }

    private function explainHealth(array $data): array
    {
        $breakdown = $data['breakdown'] ?? [];
        $factors = [];

        foreach ($breakdown as $key => $value) {
            $label = match($key) {
                'resolution_rate' => 'معدل الحل',
                'open_vs_resolved' => 'التوازن بين الطلبات المفتوحة والحلة',
                'service_coverage' => 'تغطية الخدمات',
                'critical_burden' => 'العبء الحرج',
                'activity_level' => 'مستوى النشاط',
                'opportunity_health' => 'صحة الفرص',
                default => $key,
            };
            $status = $value >= 80 ? 'ممتاز' : ($value >= 60 ? 'جيد' : ($value >= 40 ? 'يحتاج تحسين' : 'حرج'));
            $factors[] = "{$label}: {$value}/100 ({$status})";
        }

        return [
            'why' => "تم حساب نتيجة الصحة بناءً على 6 معايير رئيسية. كل معيار يساهم بنسبة في النتيجة النهائية.",
            'data_used' => $factors,
            'methodology' => 'تحليل متعدد العوامل: معدل الحل، التوازن، التغطية، العبء، النشاط، الصحة.',
            'confidence' => min(95, 60 + ($data['score'] ?? 50)),
        ];
    }

    private function explainRisk(array $data): array
    {
        $severity = $data['severity'] ?? 0;
        $reason = $data['description'] ?? '';
        $type = $data['type'] ?? 'غير محدد';

        return [
            'why' => "تم اكتشاف هذا الخطر عبر تحليل {$type}. Severity: {$severity}/100.",
            'data_used' => [$reason],
            'methodology' => 'Rule-based detection with severity scoring.',
            'confidence' => min(90, 50 + $severity),
        ];
    }

    private function explainRecommendation(array $data): array
    {
        return [
            'why' => $data['why'] ?? 'توصية مبنية على تحليل البيانات.',
            'data_used' => [$data['title'] ?? '', $data['description'] ?? ''],
            'methodology' => 'تحليل الفجوات بين الطلبات والخدمات المتاحة.',
            'confidence' => min(90, 50 + ($data['priority'] ?? 50)),
        ];
    }

    private function explainPriority(array $data): array
    {
        $factors = $data['factors'] ?? [];
        $breakdown = $data['breakdown'] ?? [];
        $score = $data['score'] ?? 0;

        return [
            'why' => "تم حساب الأولوية بناءً على {$score}/100. العوامل: " . implode(', ', $factors),
            'data_used' => array_map(fn ($k, $v) => "{$k}: {$v}", array_keys($breakdown), array_values($breakdown)),
            'methodology' => 'weighted scoring: urgency 35%, waiting time 25%, service gap 15%, category overload 15%, repeated issues 10%.',
            'confidence' => min(95, 50 + ($data['score'] ?? 50)),
        ];
    }

    private function explainTrend(array $data): array
    {
        $direction = $data['direction'] ?? 'stable';
        $change = $data['change_percent'] ?? 0;

        $dirLabels = [
            'increasing' => 'متزايد',
            'slightly_increasing' => 'متزايد قليلاً',
            'stable' => 'مستقر',
            'slightly_decreasing' => 'متناقص قليلاً',
            'decreasing' => 'متناقص',
        ];
        $dirAr = $dirLabels[$direction] ?? $direction;

        return [
            'why' => "الاتجاه: {$dirAr} ({$change}%). تم مقارنة الطلب الحالي بالفترة السابقة.",
            'data_used' => [$data['current'] ?? 0, $data['previous'] ?? 0, $data['older'] ?? 0],
            'methodology' => 'مقارنة الطلب على 3 فترات زمنية للكشف عن الاتجاه.',
            'confidence' => 70,
        ];
    }

    private function explainAlert(array $data): array
    {
        return [
            'why' => $data['description'] ?? 'تنبيه مكتشف عبر نظام المراقبة.',
            'data_used' => [$data['type'] ?? '', (string)($data['severity'] ?? 0)],
            'methodology' => 'Automated alert detection based on predefined rules.',
            'confidence' => min(90, 50 + ($data['severity'] ?? 50)),
        ];
    }

    private function explainGeneric(string $topic, array $data): array
    {
        return [
            'why' => "تم تحليل البيانات المتعلقة بـ '{$topic}'.",
            'data_used' => array_values($data),
            'methodology' => 'تحليل عام للبيانات المتاحة.',
            'confidence' => 60,
        ];
    }
}
