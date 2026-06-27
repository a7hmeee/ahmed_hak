<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        $now = CarbonImmutable::now();
        $password = Hash::make('password');

        $names = [
            // Male (24)
            'أحمد الشمري', 'محمد القحطاني', 'علي الحربي', 'عمر العتيبي',
            'خالد الدوسري', 'عبدالله المطيري', 'حسن الزهراني', 'حسين الغامدي',
            'محمود العنزي', 'إبراهيم السبيعي', 'يوسف التميمي', 'سعيد السلمي',
            'مصطفى الشهراني', 'كريم البقمي', 'ناصر الراشد', 'جمال السعد',
            'فهد المبارك', 'ماجد الحسن', 'طارق العبدالله', 'سامي الفهد',
            'وليد الهذلي', 'هاني الشهري', 'بشير المالكي', 'رشيد الناصر',
            // Female (16)
            'فاطمة القحطاني', 'مريم الحربي', 'سارة العتيبي', 'نورة الدوسري',
            'حصة المطيري', 'منيرة الزهراني', 'هدى الشمري', 'ليلى الغامدي',
            'أمل العنزي', 'سعاد السبيعي', 'نوال البقمي', 'مها التميمي',
            'هند السلمي', 'رنا الشهراني', 'دلال الراشد', 'كوثر المبارك',
        ];

        // Emails derived from names with transliteration
        $emails = [
            'ahmed.alshamri', 'mohamed.alqahtani', 'ali.alharbi', 'omar.alotaibi',
            'khaled.aldosari', 'abdullah.almutairi', 'hasan.alzahrani', 'hussain.alghamdi',
            'mahmoud.alanzi', 'ibrahim.alsubaie', 'yousef.altamimi', 'said.alsulami',
            'mustafa.alshahrani', 'kareem.albaqmi', 'naser.alrashed', 'jamal.alsad',
            'fahad.almubarak', 'majed.alhasan', 'tareq.alabdullah', 'sami.alfahad',
            'waleed.alhathli', 'hani.alshehri', 'basher.almalki', 'rashid.alnaser',
            'fatima.alqahtani', 'mariam.alharbi', 'sara.alotaibi', 'noura.aldosari',
            'hissa.almutairi', 'muneera.alzahrani', 'huda.alshamri', 'layla.alghamdi',
            'amal.alanzi', 'suad.alsubaie', 'nawal.albaqmi', 'maha.altamimi',
            'hind.alsulami', 'rana.alshahrani', 'dalal.alrashed', 'kawthar.almubarak',
        ];

        // 40 users: 28 residents, 10 providers, 2 admins
        $roles = array_merge(
            array_fill(0, 28, Role::Resident),
            array_fill(0, 10, Role::Provider),
            array_fill(0, 2, Role::Admin),
        );

        // Geographic spread around a rural village cluster (Upper Egypt region)
        $locations = [
            // Village center cluster
            [26.1502, 32.7510], [26.1487, 32.7532], [26.1521, 32.7495], [26.1479, 32.7541],
            [26.1515, 32.7488], [26.1493, 32.7525], [26.1530, 32.7503], [26.1468, 32.7550],
            // Agricultural outskirts
            [26.1610, 32.7390], [26.1635, 32.7355], [26.1598, 32.7420], [26.1652, 32.7378],
            [26.1585, 32.7405], [26.1620, 32.7365], [26.1605, 32.7410], [26.1640, 32.7385],
            // Nearby hamlets
            [26.1710, 32.7610], [26.1735, 32.7595], [26.1695, 32.7625], [26.1748, 32.7580],
            [26.1702, 32.7630], [26.1725, 32.7600], [26.1688, 32.7640], [26.1755, 32.7575],
            // Riverside area
            [26.1420, 32.7710], [26.1445, 32.7695], [26.1408, 32.7725], [26.1460, 32.7680],
            [26.1415, 32.7730], [26.1438, 32.7700], [26.1395, 32.7740], [26.1472, 32.7675],
            // Market road
            [26.1550, 32.7450], [26.1565, 32.7435], [26.1540, 32.7465], [26.1578, 32.7420],
            [26.1535, 32.7470], [26.1560, 32.7440], [26.1545, 32.7460], [26.1582, 32.7415],
        ];

        $phones = [
            '+20 100 512 3412', '+20 102 784 5623', '+20 106 893 1245', '+20 109 457 8390',
            '+20 100 234 6781', '+20 102 876 5432', '+20 106 345 7890', '+20 109 654 3210',
            '+20 100 567 8901', '+20 102 123 4567', '+20 106 789 0123', '+20 109 345 6789',
            '+20 100 890 1234', '+20 102 456 7890', '+20 106 678 9012', '+20 109 234 5678',
            '+20 100 432 1098', '+20 102 765 4321', '+20 106 901 2345', '+20 109 876 5432',
            '+20 100 321 0987', '+20 102 543 2109', '+20 106 210 9876', '+20 109 987 6543',
            '+20 100 654 3890', '+20 102 198 7654', '+20 106 872 3456', '+20 109 543 2108',
            '+20 100 789 0125', '+20 102 345 6798', '+20 106 456 7832', '+20 109 678 9045',
            '+20 100 901 2387', '+20 102 567 8943', '+20 106 234 5098', '+20 109 890 1267',
            '+20 100 876 5098', '+20 102 432 1067', '+20 106 543 2789', '+20 109 765 4312',
        ];

        foreach ($names as $i => $name) {
            $isYear2 = mt_rand(1, 100) <= 70;
            $daysAgo = $isYear2 ? mt_rand(0, 365) : mt_rand(366, 720);
            $createdAt = $now->subDays($daysAgo)->startOfDay()->addHours(mt_rand(7, 21))->addMinutes(mt_rand(0, 59));
            $updatedAt = $createdAt->addDays(mt_rand(0, 60))->addHours(mt_rand(0, 12));

            $user = new User;
            $user->timestamps = false;
            $user->name = $name;
            $user->email = $emails[$i] . '@example.com';
            $user->password = $password;
            $user->role = $roles[$i];
            $user->phone = $phones[$i];
            $user->location_lat = $locations[$i][0];
            $user->location_lng = $locations[$i][1];
            $user->address_text = $this->randomAddress();
            $user->email_verified_at = $createdAt->addMinutes(mt_rand(5, 1440));
            $user->created_at = $createdAt;
            $user->updated_at = $updatedAt;
            $user->save();
        }
    }

    private function randomAddress(): string
    {
        $villages = [
            'قرية النجدة، مركز قوص، محافظة قنا',
            'عزبة الحاجر، مركز نجع حمادي، محافظة قنا',
            'كرم عمران، مركز دشنا، محافظة قنا',
            'نجع الشيخ، مركز فرشوط، محافظة قنا',
            'الوقف البحري، مركز الوقف، محافظة قنا',
            'شارع السوق، وسط البلد، قوص',
            'حارة المسجد، قرية السلام، نجع حمادي',
            'منطقة المدرسة، الجانب الشرقي، دشنا',
            'جوار المستشفى الريفي، فرشوط',
            'طريق النيل، المنطقة الزراعية، الوقف',
            'عزبة البركة، قنا',
            'قرية المحطة، مركز قوص',
            'نجع العرب، نجع حمادي',
            'الحاجر الغربي، دشنا',
            'عزبة العروس، فرشوط',
        ];

        return $villages[array_rand($villages)];
    }
}
