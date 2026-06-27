<?php

namespace Database\Seeders;

use App\Enums\Category;
use App\Enums\ServiceStatus;
use App\Enums\VerificationStatus;
use App\Models\Service;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        $providers = User::where('role', 'provider')->pluck('id')->toArray();
        $residents = User::where('role', 'resident')->pluck('id')->toArray();
        $now = CarbonImmutable::now();

        // Some services are created by providers, some by residents offering informal services
        $services = [
            // Medical (5)
            [
                'title' => 'عيادة طبية متنقلة',
                'description' => 'عيادة طبية متنقلة تقدم خدمات الكشف والعلاج للأهالي في القرى النائية، تشمل قياس الضغط والسكر وعلاج الحالات البسيطة. تعمل العيادة أيام الأحد والأربعاء من كل أسبوع.',
                'category' => Category::Medical,
                'contact_phone' => '+20 100 512 3412',
                'lat' => 26.1502, 'lng' => 32.7510,
            ],
            [
                'title' => 'صيدلية الريف المجتمعية',
                'description' => 'صيدلية تقدم الأدوية الأساسية والمستلزمات الطبية بأسعار مخفضة لأهالي المنطقة. تتوفر خدمة التوصيل للمنازل للحالات الطارئة.',
                'category' => Category::Medical,
                'contact_phone' => '+20 102 784 5623',
                'lat' => 26.1487, 'lng' => 32.7532,
            ],
            [
                'title' => 'خدمات الإسعاف الأولي',
                'description' => 'فريق تطوعي مدرب على الإسعافات الأولية يغطي قريتين مجاورتين. متاحون على مدار الساعة للحوادث والطوارئ الصحية.',
                'category' => Category::Medical,
                'contact_phone' => '+20 106 893 1245',
                'lat' => 26.1521, 'lng' => 32.7495,
            ],
            [
                'title' => 'جلسات علاج طبيعي لكبار السن',
                'description' => 'أخصائي علاج طبيعي يقدم جلسات منزلية لكبار السن والمصابين بأمراض مزمنة. الجلسات مرتان أسبوعياً وتشمل تمارين تقوية وعلاج طبيعي.',
                'category' => Category::Medical,
                'contact_phone' => '+20 109 457 8390',
                'lat' => 26.1479, 'lng' => 32.7541,
            ],
            [
                'title' => 'مركز تطعيم الأطفال',
                'description' => 'مركز صحي يقدم التطعيمات الأساسية للأطفال وفق جدول وزارة الصحة. يشمل توعية للأمهات حول الرعاية الصحية الأولية.',
                'category' => Category::Medical,
                'contact_phone' => '+20 100 234 6781',
                'lat' => 26.1515, 'lng' => 32.7488,
            ],
            // Transport (5)
            [
                'title' => 'نقل طلاب المدارس',
                'description' => 'حافلة مجهزة لنقل طلاب المرحلتين الابتدائية والإعدادية من القرى النائية إلى المدرسة المركزية. تعمل يومياً طوال العام الدراسي.',
                'category' => Category::Transport,
                'contact_phone' => '+20 102 876 5432',
                'lat' => 26.1610, 'lng' => 32.7390,
            ],
            [
                'title' => 'سيارة أجرة للمرضى',
                'description' => 'خدمة نقل مخصصة لنقل المرضى إلى المستشفيات والمراكز الصحية في المدينة. متوفرة على مدار الساعة بأسعار مخفضة للحالات الحرجة.',
                'category' => Category::Transport,
                'contact_phone' => '+20 106 345 7890',
                'lat' => 26.1635, 'lng' => 32.7355,
            ],
            [
                'title' => 'توصيل المنتجات الزراعية',
                'description' => 'شاحنة صغيرة لنقل المحاصيل الزراعية من الحقول إلى الأسواق المركزية. خدمة موثوقة للمزارعين في الموسم.',
                'category' => Category::Transport,
                'contact_phone' => '+20 109 654 3210',
                'lat' => 26.1598, 'lng' => 32.7420,
            ],
            [
                'title' => 'نقل جماعي للنساء',
                'description' => 'خدمة نقل آمنة ومريحة للنساء إلى الأسواق والمستشفيات والمراكز الحكومية. تعمل أيام السبت والثلاثاء والخميس.',
                'category' => Category::Transport,
                'contact_phone' => '+20 100 567 8901',
                'lat' => 26.1652, 'lng' => 32.7378,
            ],
            [
                'title' => 'توصيل طلبات للمنازل',
                'description' => 'خدمة توصيل المشتريات والطلبات من المدينة إلى المنازل في القرى المجاورة. تشمل الأدوية والمواد الغذائية والاحتياجات الأساسية.',
                'category' => Category::Transport,
                'contact_phone' => '+20 102 123 4567',
                'lat' => 26.1585, 'lng' => 32.7405,
            ],
            // Farming (6)
            [
                'title' => 'تأجير معدات زراعية',
                'description' => 'تأجير الجرارات والمحاريث ومعدات الحرث والحصاد للمزارعين بأسعار تنافسية. الصيانة متضمنة في العقد.',
                'category' => Category::Farming,
                'contact_phone' => '+20 106 789 0123',
                'lat' => 26.1710, 'lng' => 32.7610,
            ],
            [
                'title' => 'بيع الأسمدة والمبيدات',
                'description' => 'متخصصون في توفير الأسمدة العضوية والكيميائية والمبيدات الزراعية عالية الجودة. يشمل استشارات زراعية مجانية.',
                'category' => Category::Farming,
                'contact_phone' => '+20 109 345 6789',
                'lat' => 26.1735, 'lng' => 32.7595,
            ],
            [
                'title' => 'إرشاد زراعي وري',
                'description' => 'مهندس زراعي يقدم استشارات مجانية للمزارعين حول تحسين الإنتاج وطرق الري الحديثة واختيار المحاصيل المناسبة للتربة.',
                'category' => Category::Farming,
                'contact_phone' => '+20 100 890 1234',
                'lat' => 26.1695, 'lng' => 32.7625,
            ],
            [
                'title' => 'تشغيل مضخات الري',
                'description' => 'صيانة وتشغيل مضخات الري للفلاحين. خدمة طارئة متوفرة في حالة تعطل المضخات خلال موسم الزراعة.',
                'category' => Category::Farming,
                'contact_phone' => '+20 102 456 7890',
                'lat' => 26.1748, 'lng' => 32.7580,
            ],
            [
                'title' => 'جمع وتخزين المحاصيل',
                'description' => 'خدمة مساعدة في جمع المحاصيل الموسمية وتوفير مخازن مناسبة للحفاظ على المنتجات الزراعية لحين البيع.',
                'category' => Category::Farming,
                'contact_phone' => '+20 106 678 9012',
                'lat' => 26.1702, 'lng' => 32.7630,
            ],
            [
                'title' => 'تقليم أشجار الفاكهة',
                'description' => 'عمالة مدربة على تقليم أشجار الفاكهة بأنواعها لزيادة الإنتاجية. خدمة موسمية متاحة في فصلي الخريف والشتاء.',
                'category' => Category::Farming,
                'contact_phone' => '+20 109 234 5678',
                'lat' => 26.1725, 'lng' => 32.7600,
            ],
            // Education (5)
            [
                'title' => 'دروس تقوية للطلاب',
                'description' => 'معلمون متطوعون يقدمون دروس تقوية مجانية في الرياضيات والعلوم واللغة العربية لطلاب المدارس من الصف الرابع إلى الثالث الإعدادي.',
                'category' => Category::Education,
                'contact_phone' => '+20 100 432 1098',
                'lat' => 26.1420, 'lng' => 32.7710,
            ],
            [
                'title' => 'فصول محو الأمية',
                'description' => 'فصول تعليم القراءة والكتابة للكبار من الرجال والنساء. مقر الفصول في المسجد المحلي أيام السبت والأحد والاثنين مساءً.',
                'category' => Category::Education,
                'contact_phone' => '+20 102 765 4321',
                'lat' => 26.1445, 'lng' => 32.7695,
            ],
            [
                'title' => 'تحفيظ القرآن الكريم',
                'description' => 'حلقات تحفيظ القرآن الكريم للأطفال والكبار بإشراف شيخ مجاز. فصول صباحية ومسائية تناسب جميع الأعمار.',
                'category' => Category::Education,
                'contact_phone' => '+20 106 901 2345',
                'lat' => 26.1408, 'lng' => 32.7725,
            ],
            [
                'title' => 'تدريب حرفي ومهني',
                'description' => 'دورات تدريبية مهنية في مجالات الخياطة والتفصيل والنجارة والكهرباء للشباب من الجنسين بهدف تأهيلهم لسوق العمل.',
                'category' => Category::Education,
                'contact_phone' => '+20 109 876 5432',
                'lat' => 26.1460, 'lng' => 32.7680,
            ],
            [
                'title' => 'دروس خصوصية في اللغة الإنجليزية',
                'description' => 'مدرس لغة إنجليزية يقدم دروساً خصوصية لطلاب المرحلة الثانوية والجامعية بأسعار مناسبة.',
                'category' => Category::Education,
                'contact_phone' => '+20 100 321 0987',
                'lat' => 26.1550, 'lng' => 32.7450,
            ],
            // Infrastructure (5)
            [
                'title' => 'صيانة كهربائية منزلية',
                'description' => 'كهربائي متخصص في أعمال الصيانة الكهربائية المنزلية وتركيب الوصلات وإصلاح الأعطال. خدمة سريعة وتكلفة مناسبة.',
                'category' => Category::Infrastructure,
                'contact_phone' => '+20 102 543 2109',
                'lat' => 26.1565, 'lng' => 32.7435,
            ],
            [
                'title' => 'سباكة وتركيب وصيانة',
                'description' => 'سباك محترف لتركيب وإصلاح وصيانة شبكات المياه والصرف الصحي بالمنازل والمحلات التجارية.',
                'category' => Category::Infrastructure,
                'contact_phone' => '+20 106 210 9876',
                'lat' => 26.1540, 'lng' => 32.7465,
            ],
            [
                'title' => 'تركيب خزانات المياه',
                'description' => 'تركيب وصيانة خزانات المياه البلاستيكية والمعدنية مع ضمان سنتين. شامل التوصيلات والصمامات.',
                'category' => Category::Infrastructure,
                'contact_phone' => '+20 109 987 6543',
                'lat' => 26.1578, 'lng' => 32.7420,
            ],
            [
                'title' => 'أعمال بناء وترميم',
                'description' => 'فريق بناء متكامل لأعمال الترميم والتشييد والتشطيب الداخلي والخارجي للمنازل والمباني السكنية.',
                'category' => Category::Infrastructure,
                'contact_phone' => '+20 100 654 3890',
                'lat' => 26.1550, 'lng' => 32.7450,
            ],
            [
                'title' => 'دهان وتشطيب داخلي',
                'description' => 'خدمات الدهان والتشطيب الداخلي للمنازل بواسطة عمالة مدربة. استخدام مواد عالية الجودة بأسعار تنافسية.',
                'category' => Category::Infrastructure,
                'contact_phone' => '+20 102 198 7654',
                'lat' => 26.1535, 'lng' => 32.7470,
            ],
            // Social (5)
            [
                'title' => 'جمعية البر الخيرية',
                'description' => 'جمعية خيرية تقدم مساعدات عينية ونقدية للأسر المحتاجة في المنطقة. تشمل كفالة الأيتام وتوزيع السلال الغذائية شهرياً.',
                'category' => Category::Social,
                'contact_phone' => '+20 106 872 3456',
                'lat' => 26.1620, 'lng' => 32.7365,
            ],
            [
                'title' => 'رعاية كبار السن',
                'description' => 'برنامج رعاية لكبار السن يشمل زيارات منزلية أسبوعية وتوفير الأدوية والرعاية الصحية الأساسية ومرافقتهم للمواعيد الطبية.',
                'category' => Category::Social,
                'contact_phone' => '+20 109 543 2108',
                'lat' => 26.1605, 'lng' => 32.7410,
            ],
            [
                'title' => 'مركز دعم المرأة',
                'description' => 'مركز يقدم خدمات استشارية ودعم نفسي وقانوني للنساء في المجتمع. يشمل ورش عمل للتوعية بحقوق المرأة والصحة الإنجابية.',
                'category' => Category::Social,
                'contact_phone' => '+20 100 789 0125',
                'lat' => 26.1640, 'lng' => 32.7385,
            ],
            [
                'title' => 'ملاذ آمن للأطفال',
                'description' => 'مساحة آمنة للأطفال بعد المدرسة تشمل أنشطة ترفيهية وتعليمية ودعماً نفسياً بإشراف متخصصين. مفتوح يومياً من الرابعة إلى السابعة مساءً.',
                'category' => Category::Social,
                'contact_phone' => '+20 102 345 6798',
                'lat' => 26.1688, 'lng' => 32.7640,
            ],
            [
                'title' => 'برنامج التكافل المجتمعي',
                'description' => 'مبادرة مجتمعية لدعم الأسر المتعففة من خلال صندوق التكافل المحلي. يقدم قروضاً حسنة ومساعدات للزواج والتعليم والعلاج.',
                'category' => Category::Social,
                'contact_phone' => '+20 106 456 7832',
                'lat' => 26.1755, 'lng' => 32.7575,
            ],
            // General (4)
            [
                'title' => 'إنترنت مجتمعي',
                'description' => 'خدمة إنترنت لاسلكية بأسعار مخفضة للمنطقة. تغطي القرى الرئيسية والمناطق المحيطة بسرعات مناسبة للاستخدام اليومي.',
                'category' => Category::General,
                'contact_phone' => '+20 109 678 9045',
                'lat' => 26.1415, 'lng' => 32.7730,
            ],
            [
                'title' => 'مكتب خدمات حكومية',
                'description' => 'مساعدة الأهالي في إنهاء المعاملات الحكومية إلكترونياً واستخراج الوثائق الرسمية وتعبئة النماذج. خدمة مجانية لكبار السن.',
                'category' => Category::General,
                'contact_phone' => '+20 100 901 2387',
                'lat' => 26.1438, 'lng' => 32.7700,
            ],
            [
                'title' => 'تصليح الهواتف والأجهزة',
                'description' => 'مركز صيانة متخصص في إصلاح الهواتف المحمولة والأجهزة الإلكترونية المنزلية. قطع غيار أصلية وضمان على التصليح.',
                'category' => Category::General,
                'contact_phone' => '+20 102 567 8943',
                'lat' => 26.1395, 'lng' => 32.7740,
            ],
            [
                'title' => 'مقهى إنترنت وطباعة',
                'description' => 'مقهى إنترنت يقدم خدمات الطباعة والتصوير وإدخال البيانات للطلاب وأهالي المنطقة. أسعار رمزية.',
                'category' => Category::General,
                'contact_phone' => '+20 106 234 5098',
                'lat' => 26.1472, 'lng' => 32.7675,
            ],
        ];

        // Assign service to providers (cycle through providers)
        $providerCount = count($providers);
        $statusOptions = [ServiceStatus::Active, ServiceStatus::Active, ServiceStatus::Active, ServiceStatus::Active, ServiceStatus::Active, ServiceStatus::Active, ServiceStatus::Active, ServiceStatus::Inactive, ServiceStatus::Inactive, ServiceStatus::Busy];
        $verificationOptions = [VerificationStatus::Verified, VerificationStatus::Verified, VerificationStatus::Verified, VerificationStatus::Verified, VerificationStatus::Verified, VerificationStatus::Verified, VerificationStatus::Pending, VerificationStatus::Pending, VerificationStatus::Pending, VerificationStatus::Rejected];

        foreach ($services as $i => $data) {
            // Mix of provider and resident-created services
            $userId = $i < 25
                ? $providers[$i % $providerCount]
                : $residents[array_rand($residents)];

            $isYear2 = mt_rand(1, 100) <= 70;
            $daysAgo = $isYear2 ? mt_rand(0, 365) : mt_rand(366, 720);
            $createdAt = $now->subDays($daysAgo)->startOfDay()->addHours(mt_rand(7, 21))->addMinutes(mt_rand(0, 59));
            $updatedAt = $createdAt->addDays(mt_rand(0, 120))->addHours(mt_rand(0, 12));

            $service = new Service;
            $service->timestamps = false;
            $service->user_id = $userId;
            $service->title = $data['title'];
            $service->description = $data['description'];
            $service->category = $data['category'];
            $service->location_lat = $data['lat'];
            $service->location_lng = $data['lng'];
            $service->contact_phone = $data['contact_phone'];
            $service->availability_status = $statusOptions[array_rand($statusOptions)];
            $service->verification_status = $verificationOptions[array_rand($verificationOptions)];
            $service->created_at = $createdAt;
            $service->updated_at = $updatedAt;
            $service->save();
        }
    }
}
