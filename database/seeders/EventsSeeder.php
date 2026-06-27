<?php

namespace Database\Seeders;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class EventsSeeder extends Seeder
{
    public function run(): void
    {
        $admins = User::where('role', 'admin')->pluck('id')->toArray();
        $providers = User::where('role', 'provider')->pluck('id')->toArray();
        $now = CarbonImmutable::now();

        $events = [
            // Past events (year 1 + year 2)
            [
                'title' => 'يوم البيئة السنوي',
                'description' => 'فعالية تنظيف القرية وتشجير الشوارع بمشاركة أهالي القرية والطلاب. تتضمن مسابقات وجوائز لأفضل المشاركين.',
                'event_date' => $now->subMonths(18)->addDays(5),
                'location_text' => 'ساحة المسجد الكبير',
                'max_attendees' => 200,
            ],
            [
                'title' => 'دورة تدريبية في الحاسوب',
                'description' => 'دورة تدريبية مكثفة لمدة 5 أيام في أساسيات الحاسوب للشباب من الجنسين. شهادات حضور في نهاية الدورة.',
                'event_date' => $now->subMonths(15)->addDays(10),
                'location_text' => 'مكتبة القرية العامة',
                'max_attendees' => 30,
            ],
            [
                'title' => 'ملتقى توظيف الشباب',
                'description' => 'ملتقى توظيف يضم ممثلين عن شركات ومصانع من المنطقة. فرصة للشباب الباحثين عن عمل.',
                'event_date' => $now->subMonths(14)->addDays(3),
                'location_text' => 'مركز شباب القرية',
                'max_attendees' => 150,
            ],
            [
                'title' => 'معرض المنتجات الزراعية',
                'description' => 'معرض سنوي للمنتجات الزراعية المحلية يشمل العسل والتمور والزيتون ومنتجات الألبان. يشارك فيه 30 مزارعاً.',
                'event_date' => $now->subMonths(12)->addDays(15),
                'location_text' => 'الأرض الزراعية المجاورة للقرية',
                'max_attendees' => 500,
            ],
            [
                'title' => 'حفل تكريم أوائل الطلاب',
                'description' => 'حفل سنوي لتكريم الطلاب المتفوقين في المراحل التعليمية المختلفة بحضور أولياء الأمور والمدرسين.',
                'event_date' => $now->subMonths(10)->addDays(8),
                'location_text' => 'مدرسة القرية الابتدائية',
                'max_attendees' => 100,
            ],
            [
                'title' => 'قافلة طبية مجانية',
                'description' => 'قافلة طبية تضم أطباء في مختلف التخصصات لتقديم الكشف والعلاج المجاني لأهالي القرية بالتعاون مع مديرية الصحة.',
                'event_date' => $now->subMonths(8)->addDays(12),
                'location_text' => 'الوحدة الصحية بالقرية',
                'max_attendees' => 300,
            ],
            [
                'title' => 'مهرجان الحصاد السنوي',
                'description' => 'احتفالية بمناسبة موسم الحصاد تشمل عروضاً فنية شعبية ومسابقات ثقافية وأركان طعام للمنتجات المحلية.',
                'event_date' => $now->subMonths(6)->addDays(7),
                'location_text' => 'الساحة الشعبية',
                'max_attendees' => 400,
            ],
            [
                'title' => 'ورشة عمل في الطاقة الشمسية',
                'description' => 'ورشة عمل عملية حول تركيب أنظمة الطاقة الشمسية المنزلية. يقدمها مهندس متخصص من مدينة قنا.',
                'event_date' => $now->subMonths(4)->addDays(10),
                'location_text' => 'مركز التدريب المهني',
                'max_attendees' => 40,
            ],
            [
                'title' => 'حملة التوعية بأمراض الشتاء',
                'description' => 'حملة توعية صحية حول الوقاية من أمراض الشتاء للاطفال وكبار السن. تشمل توزيع مطويات ونشرات توعوية.',
                'event_date' => $now->subMonths(2)->addDays(5),
                'location_text' => 'الوحدة الصحية',
                'max_attendees' => 80,
            ],
            [
                'title' => 'معرض الحرف اليدوية',
                'description' => 'معرض للحرف اليدوية النسائية في القرية. يشمل منتجات الخوص والتطريز والمشغولات اليدوية.',
                'event_date' => $now->subMonths(1)->addDays(3),
                'location_text' => 'جمعية تنمية المجتمع',
                'max_attendees' => 150,
            ],
            // Upcoming events
            [
                'title' => 'دورة تحفيظ القرآن الصيفية',
                'description' => 'دورة صيفية لتحفيظ القرآن الكريم للأطفال من سن 6 إلى 14 سنة. تشمل أنشطة ترفيهية وتعليمية.',
                'event_date' => $now->addDays(14),
                'location_text' => 'المسجد الكبير',
                'max_attendees' => 60,
            ],
            [
                'title' => 'مخيم تدريبي للشباب',
                'description' => 'مخيم تدريبي لمدة 3 أيام للشباب في مهارات القيادة والعمل الجماعي والتخطيط للمشاريع.',
                'event_date' => $now->addDays(30),
                'location_text' => 'مزرعة شباب القرية',
                'max_attendees' => 50,
            ],
            [
                'title' => 'يوم التوعية بسرطان الثدي',
                'description' => 'فعالية توعوية للنساء حول الكشف المبكر عن سرطان الثدي وأهمية الفحص الدوري. تشمل فحوصات مجانية.',
                'event_date' => $now->addDays(21),
                'location_text' => 'مركز صحة المرأة',
                'max_attendees' => 100,
            ],
            [
                'title' => 'سباق الجري السنوي',
                'description' => 'سباق الجري السنوي للشباب والفتيات في شوارع القرية. جوائز قيمة للفائزين.',
                'event_date' => $now->addDays(45),
                'location_text' => 'الطريق الرئيسي - وسط القرية',
                'max_attendees' => 200,
            ],
            [
                'title' => 'معرض الكتاب السنوي',
                'description' => 'معرض الكتاب السنوي بالتعاون مع الهيئة العامة للكتاب. خصومات تصل إلى 50% على الكتب التعليمية والثقافية.',
                'event_date' => $now->addDays(60),
                'location_text' => 'ساحة المكتبة العامة',
                'max_attendees' => 300,
            ],
            [
                'title' => 'مهرجان الأسر المنتجة',
                'description' => 'مهرجان تسويقي للأسر المنتجة في القرية. فرصة لعرض وبيع المنتجات المنزلية والمأكولات التراثية.',
                'event_date' => $now->addDays(75),
                'location_text' => 'السوق الأسبوعي',
                'max_attendees' => 500,
            ],
            [
                'title' => 'ندوة عن الزراعة المستدامة',
                'description' => 'ندوة توعوية للمزارعين حول أساليب الزراعة المستدامة والحفاظ على الموارد المائية. يقدمها خبراء من مركز البحوث الزراعية.',
                'event_date' => $now->addDays(20),
                'location_text' => 'الجمعية الزراعية',
                'max_attendees' => 80,
            ],
        ];

        $locations = [
            [26.1502, 32.7510], [26.1487, 32.7532], [26.1521, 32.7495],
            [26.1610, 32.7390], [26.1635, 32.7355], [26.1598, 32.7420],
            [26.1710, 32.7610], [26.1695, 32.7625], [26.1748, 32.7580],
            [26.1420, 32.7710], [26.1445, 32.7695], [26.1408, 32.7725],
            [26.1550, 32.7450], [26.1565, 32.7435], [26.1540, 32.7465],
            [26.1310, 32.7590], [26.1335, 32.7575],
        ];

        foreach ($events as $i => $data) {
            $userId = $i < 10 ? ($admins[array_rand($admins)] ?? null) : ($providers[array_rand($providers)] ?? null);
            if (!$userId) {
                $userId = $admins[array_rand($admins)];
            }

            $eventDate = $data['event_date'];

            // Determine status based on event date
            if ($eventDate->isPast()) {
                if ($eventDate->isAfter($now->subDays(2))) {
                    $status = mt_rand(1, 100) <= 60 ? EventStatus::Ongoing : EventStatus::Finished;
                } else {
                    $status = mt_rand(1, 100) <= 90 ? EventStatus::Finished : EventStatus::Cancelled;
                }
            } else {
                $status = mt_rand(1, 100) <= 85 ? EventStatus::Scheduled : EventStatus::Cancelled;
            }

            // Creation date: 1-3 months before event date (or at least 1 day ago for past events)
            if ($eventDate->isPast()) {
                $createdAt = $eventDate->subDays(mt_rand(30, 90))->startOfDay()->addHours(mt_rand(8, 18));
            } else {
                $createdAt = $now->subDays(mt_rand(7, 60))->startOfDay()->addHours(mt_rand(8, 18));
            }
            // Ensure creation is not in the future
            if ($createdAt->isFuture()) {
                $createdAt = $now->subDays(mt_rand(1, 30));
            }

            $loc = $locations[$i % count($locations)];
            $updatedAt = $eventDate->isPast() ? $eventDate : $createdAt;

            $event = new Event;
            $event->timestamps = false;
            $event->user_id = $userId;
            $event->title = $data['title'];
            $event->description = $data['description'];
            $event->event_date = $eventDate;
            $event->location_text = $data['location_text'];
            $event->location_lat = $loc[0] + (mt_rand(-20, 20) / 100000);
            $event->location_lng = $loc[1] + (mt_rand(-20, 20) / 100000);
            $event->max_attendees = $data['max_attendees'];
            $event->status = $status;
            $event->created_at = $createdAt;
            $event->updated_at = $updatedAt;
            $event->save();
        }
    }
}
