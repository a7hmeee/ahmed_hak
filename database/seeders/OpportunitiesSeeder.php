<?php

namespace Database\Seeders;

use App\Enums\OpportunityStatus;
use App\Enums\OpportunityType;
use App\Models\Opportunity;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class OpportunitiesSeeder extends Seeder
{
    public function run(): void
    {
        $admins = User::where('role', 'admin')->pluck('id')->toArray();
        $providers = User::where('role', 'provider')->pluck('id')->toArray();
        $residents = User::where('role', 'resident')->pluck('id')->toArray();
        $now = CarbonImmutable::now();

        $opportunities = [
            // Jobs (6)
            [
                'title' => 'مطلوب سائق شاحنة زراعية',
                'description' => 'مطلوب سائق شاحنة زراعية للعمل في موسم حصاد القمح. العمل لمدة 3 أشهر براتب مجزٍ وسكن متوفر. يفضل من لديه خبرة في قيادة الشاحنات الزراعية.',
                'type' => OpportunityType::Job,
                'requirements' => 'رخصة قيادة سارية، خبرة سنتين على الأقل، القدرة على العمل لساعات طويلة خلال الموسم.',
                'location_text' => 'عزبة الحاجر، مركز نجع حمادي',
            ],
            [
                'title' => 'ممرض أو ممرضة للعيادة المتنقلة',
                'description' => 'عيادة طبية متنقلة تبحث عن ممرض أو ممرضة للعمل أيام الأحد والأربعاء من كل أسبوع. تشمل المهام قياس العلامات الحيوية وتقديم الإسعافات الأولية.',
                'type' => OpportunityType::Job,
                'requirements' => 'شهادة تمريض معتمدة، خبرة في العمل الميداني، القدرة على التعامل مع مختلف الفئات العمرية.',
                'location_text' => 'قرية النجدة، مركز قوص',
            ],
            [
                'title' => 'معلم فصل محو أمية',
                'description' => 'مطلوب معلم أو معلمة للتدريس في فصول محو الأمية للكبار. العمل مسائي 3 أيام في الأسبوع. مؤهل تربوي أو خبرة في التدريس.',
                'type' => OpportunityType::Job,
                'requirements' => 'مؤهل عالي تربوي، صبر وقدرة على التعامل مع كبار السن، التزام بالمواعيد.',
                'location_text' => 'مركز الشباب، قرية السلام',
            ],
            [
                'title' => 'عامل صيانة عامة',
                'description' => 'ورشة صيانة تبحث عن عامل صيانة عامة لديه خبرة في أعمال الكهرباء والسباكة والنجارة البسيطة. دوام كامل.',
                'type' => OpportunityType::Job,
                'requirements' => 'خبرة في أعمال الصيانة المنزلية، القدرة على العمل تحت الضغط، رخصة قيادة دراجة بخارية.',
                'location_text' => 'سوق القرية، قوص',
            ],
            [
                'title' => 'بائع في متجر مواد زراعية',
                'description' => 'متجر لبيع المستلزمات الزراعية يبحث عن بائع لديه معرفة بالمنتجات الزراعية والأسمدة. دوام كامل مع يوم إجازة أسبوعياً.',
                'type' => OpportunityType::Job,
                'requirements' => 'خبرة في مجال المبيعات، معرفة بالمنتجات الزراعية، إجادة الحساب.',
                'location_text' => 'شارع السوق، نجع حمادي',
            ],
            [
                'title' => 'حارس أمن لمدرسة',
                'description' => 'مدرسة القرية الابتدائية تبحث عن حارس أمن للعمل خلال اليوم الدراسي. يفضل من يسكن بالقرب من المدرسة.',
                'type' => OpportunityType::Job,
                'requirements' => 'مؤهل متوسط فأعلى، حسن السيرة والسلوك، القدرة على التعامل مع الطلاب.',
                'location_text' => 'مدرسة قرية النجدة الابتدائية',
            ],
            // Training (6)
            [
                'title' => 'دورة تدريبية في تربية الأغنام',
                'description' => 'دورة تدريبية مجانية للمبتدئين في تربية الأغنام ورعايتها. تشمل التغذية السليمة والتحصينات البيطرية وإدارة القطيع. مدة الدورة أسبوعان.',
                'type' => OpportunityType::Training,
                'requirements' => 'لا توجد متطلبات سابقة. الأولوية لأبناء القرية.',
                'location_text' => 'قاعة جمعية البر الخيرية',
            ],
            [
                'title' => 'ورشة تصنيع منتجات الألبان',
                'description' => 'ورشة تدريبية عملية لمدة 3 أيام في تصنيع الجبن والزبادي والسمن البلدي. تشمل المواد الخام وشهادات حضور.',
                'type' => OpportunityType::Training,
                'requirements' => 'الرغبة في التعلم، التسجيل المسبق، عدد محدود من المقاعد.',
                'location_text' => 'مركز تنمية المرأة، دشنا',
            ],
            [
                'title' => 'تدريب على أساسيات الكمبيوتر',
                'description' => 'دورة تدريبية مجانية للشباب من الجنسين في أساسيات الحاسوب واستخدام الإنترنت والبريد الإلكتروني. مدة الدورة 4 أسابيع.',
                'type' => OpportunityType::Training,
                'requirements' => 'مؤهل متوسط فأعلى، عمر 18-35 سنة، التزام بالحضور.',
                'location_text' => 'مكتبة القرية العامة',
            ],
            [
                'title' => 'دورة في الإسعافات الأولية',
                'description' => 'دورة تدريبية معتمدة من الهلال الأحمر المصري في الإسعافات الأولية والإنعاش القلبي الرئوي. مدة الدورة يومان.',
                'type' => OpportunityType::Training,
                'requirements' => 'العمر 16 سنة فأكثر، الرغبة في العمل التطوعي.',
                'location_text' => 'مركز الشباب، فرشوط',
            ],
            [
                'title' => 'تدريب على الطاقة الشمسية',
                'description' => 'دورة تدريبية في تركيب وصيانة أنظمة الطاقة الشمسية المنزلية. تشمل التدريب العملي على أجهزة حقيقية.',
                'type' => OpportunityType::Training,
                'requirements' => 'خلفية في الكهرباء الأساسية، شهادة إتمام الدورة عند النجاح.',
                'location_text' => 'مركز التدريب المهني، قنا',
            ],
            [
                'title' => 'تعليم الحرف اليدوية التقليدية',
                'description' => 'دورات في الحرف اليدوية التراثية كالخوص والسجاد اليدوي والتطريز. تهدف لدعم الحرفيين الجدد وتسويق منتجاتهم.',
                'type' => OpportunityType::Training,
                'requirements' => 'لا توجد خبرة مسبقة مطلوبة. المواد والأدوات متوفرة.',
                'location_text' => 'جمعية التراث، قوص',
            ],
            // Volunteer (5)
            [
                'title' => 'مبادرة نظافة القرية',
                'description' => 'حملة تطوعية لتنظيف شوارع القرية ودهان الأرصفة وإزالة المخلفات. نرحب بجميع أهالي القرية للمشاركة في يوم البيئة السنوي.',
                'type' => OpportunityType::Volunteer,
                'requirements' => 'لا توجد متطلبات. القفازات وأكياس القمامة متوفرة.',
                'location_text' => 'أمام المسجد الكبير، وسط القرية',
            ],
            [
                'title' => 'زيارة مرضى ومسنين',
                'description' => 'برنامج تطوعي لزيارة المرضى وكبار السن في منازلهم وتقديم الدعم النفسي والمعنوي لهم. زيارة أسبوعية تستغرق ساعة.',
                'type' => OpportunityType::Volunteer,
                'requirements' => 'حسن التعامل مع كبار السن، الالتزام بالزيارة الأسبوعية.',
                'location_text' => 'جميع أنحاء القرية',
            ],
            [
                'title' => 'مدرس متطوع لدعم الطلاب',
                'description' => 'فرصة تطوعية لخريجي الجامعات والمعلمين المتقاعدين لتدريس الطلاب المحتاجين في مواد الرياضيات والعلوم واللغة العربية.',
                'type' => OpportunityType::Volunteer,
                'requirements' => 'خبرة في التدريس، ساعتان أسبوعياً، صبر وحب للعمل التطوعي.',
                'location_text' => 'مدرسة القرية الابتدائية',
            ],
            [
                'title' => 'مساعدة في ترتيب مكتبة القرية',
                'description' => 'مكتبة القرية تحتاج متطوعين لترتيب الكتب وفهرستها وتنظيمها. العمل لمدة أسبوعين، ساعتان يومياً.',
                'type' => OpportunityType::Volunteer,
                'requirements' => 'اجادة القراءة والكتابة، حب النظام والترتيب.',
                'location_text' => 'مكتبة القرية العامة',
            ],
            [
                'title' => 'تنظيم فعاليات للأطفال',
                'description' => 'متطوعون للإشراف على أنشطة الأطفال في العطلة الصيفية. تشمل الألعاب والرسم والأعمال اليدوية.',
                'type' => OpportunityType::Volunteer,
                'requirements' => 'حب الأطفال، الإبداع والابتكار، متاح في العطلة الصيفية.',
                'location_text' => 'حديقة القرية',
            ],
            // Business (4)
            [
                'title' => 'مشروع تسمين عجول صغير',
                'description' => 'فرصة استثمارية صغيرة في مجال تسمين العجول. دراسة جدوى متوفرة. أرباح مجزية خلال 6 أشهر. رأس المال المطلوب 30 ألف جنيه.',
                'type' => OpportunityType::Business,
                'requirements' => 'رأس مال 30,000 جنيه، معرفة أساسية بتربية الماشية، مكان مناسب.',
                'location_text' => 'المنطقة الزراعية، نجع حمادي',
            ],
            [
                'title' => 'محل بقالة صغير للبيع',
                'description' => 'محل بقالة صغير في موقع متميز بوسط القرية للبيع أو الإيجار. المحل قائم ويعمل وله زبائنه. فرصة جيدة لبداية مشروع.',
                'type' => OpportunityType::Business,
                'requirements' => 'رأس مال للتشغيل، الرغبة في إدارة المشروع.',
                'location_text' => 'شارع السوق، قوص',
            ],
            [
                'title' => 'منحل عسل للاستثمار',
                'description' => 'فرصة للاستثمار في منحل عسل صغير يضم 20 خلية نحل. يتضمن الأرض والمعدات والنحل. أرباح موسمية ممتازة.',
                'type' => OpportunityType::Business,
                'requirements' => 'خبرة في تربية النحل أو الرغبة في التعلم، رأس مال 50,000 جنيه.',
                'location_text' => 'الأراضي الزراعية، فرشوط',
            ],
            [
                'title' => 'مشغل خياطة نسائي',
                'description' => 'فرصة لإنشاء مشغل خياطة نسائي صغير. المكان متوفر وماكينات الخياطة موجودة. نبحث عن شريكة تدير المشروع.',
                'type' => OpportunityType::Business,
                'requirements' => 'خبرة في الخياطة والتفصيل، القدرة على إدارة فريق نسائي.',
                'location_text' => 'مركز تنمية المرأة، دشنا',
            ],
        ];

        $allUserIds = array_merge($admins, $providers, $residents);

        foreach ($opportunities as $i => $data) {
            $userId = $i < 10 ? $admins[array_rand($admins)] : $allUserIds[array_rand($allUserIds)];

            $isYear2 = mt_rand(1, 100) <= 70;
            $daysAgo = $isYear2 ? mt_rand(0, 365) : mt_rand(366, 660);
            $createdAt = $now->subDays($daysAgo)->startOfDay()->addHours(mt_rand(7, 20))->addMinutes(mt_rand(0, 59));

            // Expiry date: 30-180 days after creation for most
            $expiryDays = mt_rand(30, 180);
            $expiryDate = $createdAt->addDays($expiryDays);

            // Status based on expiry relative to now
            if ($expiryDate->isPast() && $daysAgo > 90) {
                $status = mt_rand(1, 100) <= 60 ? OpportunityStatus::Expired : OpportunityStatus::Closed;
            } elseif ($expiryDate->isPast()) {
                $status = OpportunityStatus::Expired;
            } else {
                $status = mt_rand(1, 100) <= 80 ? OpportunityStatus::Active : OpportunityStatus::Closed;
            }

            $locations = [
                [26.1502, 32.7510], [26.1610, 32.7390], [26.1710, 32.7610],
                [26.1420, 32.7710], [26.1550, 32.7450], [26.1310, 32.7590],
                [26.1450, 32.7525], [26.1380, 32.7650], [26.1670, 32.7480],
                [26.1750, 32.7550], [26.1330, 32.7630], [26.1580, 32.7510],
                [26.1430, 32.7580], [26.1650, 32.7440], [26.1370, 32.7600],
                [26.1520, 32.7540], [26.1690, 32.7520], [26.1350, 32.7660],
                [26.1600, 32.7470], [26.1400, 32.7620],
            ];

            $loc = $locations[$i % count($locations)];

            $updatedAt = $status === OpportunityStatus::Active
                ? $createdAt
                : $createdAt->addDays(mt_rand($expiryDays - 10, $expiryDays));

            $opportunity = new Opportunity;
            $opportunity->timestamps = false;
            $opportunity->user_id = $userId;
            $opportunity->title = $data['title'];
            $opportunity->description = $data['description'];
            $opportunity->type = $data['type'];
            $opportunity->location_text = $data['location_text'];
            $opportunity->location_lat = $loc[0] + (mt_rand(-30, 30) / 100000);
            $opportunity->location_lng = $loc[1] + (mt_rand(-30, 30) / 100000);
            $opportunity->requirements = $data['requirements'] ?? null;
            $opportunity->expiry_date = $expiryDate->toDateString();
            $opportunity->status = $status;
            $opportunity->created_at = $createdAt;
            $opportunity->updated_at = $updatedAt;
            $opportunity->save();
        }
    }
}
