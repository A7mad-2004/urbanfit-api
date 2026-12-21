<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

// عملاء تجريبيين + توزيع الطلبات التجريبية عليهم
// كل مجموعة إلها نمط شراء مختلف، عشان تحليل RFM يطلع فيه شرائح متنوعة
// الإيميلات على example.com (دومين محجوز، ما بيوصله إيميل) وكلمة السر: password
// التشغيل (بعد OrderSeeder): php artisan db:seed --class=CustomerSeeder
//
// انتبه: بيوزع كل الطلبات اللي بآخر 6 شهور كاملة (قبل الشهر الحالي) على العملاء التجريبيين
class CustomerSeeder extends Seeder
{
    private const MONTHS = 6;

    // months = الشهور اللي بيشتري فيها (1 = أقدم شهر، 6 = آخر شهر كامل)
    // weight = قديش بيشتري بالنسبة لغيره
    private const GROUPS = [
        'champions' => ['months' => [1, 2, 3, 4, 5, 6], 'weight' => 4, 'names' => ['محمد العلي', 'سارة حسن', 'يوسف خليل', 'لينا منصور']],
        'loyal'     => ['months' => [1, 2, 3, 4, 5, 6], 'weight' => 2, 'names' => ['أحمد درويش', 'نور الهدى سالم', 'خالد عبد الله', 'ريم أبو شعبان']],
        'new'       => ['months' => [5, 6],             'weight' => 2, 'names' => ['عمر النجار', 'هبة الشوا', 'مالك عياد', 'دانا الأغا']],
        'at_risk'   => ['months' => [1, 2, 3],          'weight' => 3, 'names' => ['إياد صيام', 'رنا الحلو', 'طارق مهنا', 'آية جودة']],
        'lost'      => ['months' => [1, 2],             'weight' => 1, 'names' => ['باسل الفرا', 'منى قديح', 'حسام الكرد', 'جنى بربخ']],
    ];

    public function run(): void
    {
        $firstMonth = now()->startOfMonth()->subMonthsNoOverflow(self::MONTHS);
        $password = Hash::make('password');

        DB::transaction(function () use ($firstMonth, $password) {
            // 1. العملاء: كل واحد بيسجل قبل أول شهر بيشتري فيه
            $customers = collect();
            $number = 1;
            foreach (self::GROUPS as $group => $config) {
                foreach ($config['names'] as $name) {
                    $joinedAt = $firstMonth->copy()
                        ->addMonthsNoOverflow($config['months'][0] - 1)
                        ->subDays(rand(3, 25));

                    $user = User::where('email', "customer{$number}@example.com")->first() ?? new User();
                    $user->forceFill([
                        'name' => $name,
                        'email' => "customer{$number}@example.com",
                        'phone' => '059' . str_pad((string) (1000000 + $number * 7919), 7, '0', STR_PAD_LEFT),
                        'password' => $password,
                        'role' => 'user',
                        'email_verified_at' => $joinedAt,
                        'created_at' => $joinedAt,
                        'updated_at' => $joinedAt,
                    ])->save();

                    $customers->push(['id' => $user->id, 'group' => $group]);
                    $number++;
                }
            }

            // 2. توزيع الطلبات: كل طلب بيروح لعميل بيشتري بشهره، حسب وزن مجموعته
            $orders = Order::query()
                ->where('created_at', '>=', $firstMonth)
                ->where('created_at', '<', now()->startOfMonth())
                ->get(['id', 'created_at'])
                ->shuffle();

            $monthOf = fn($order) => (int) round($firstMonth->diffInMonths($order->created_at->copy()->startOfMonth())) + 1;

            // أول إشي: كل عميل بياخد طلب واحد على الأقل من شهوره
            foreach ($customers as $customer) {
                $months = self::GROUPS[$customer['group']]['months'];
                $key = $orders->search(fn($order) => in_array($monthOf($order), $months));
                if ($key !== false) {
                    Order::whereKey($orders[$key]->id)->toBase()->update(['user_id' => $customer['id']]);
                    $orders->forget($key);
                }
            }

            // الباقي بيتوزع حسب الأوزان
            foreach ($orders as $order) {
                $monthIndex = $monthOf($order);

                $pool = [];
                foreach ($customers as $customer) {
                    $config = self::GROUPS[$customer['group']];
                    if (in_array($monthIndex, $config['months'])) {
                        $pool = array_merge($pool, array_fill(0, $config['weight'], $customer['id']));
                    }
                }

                Order::whereKey($order->id)->toBase()->update(['user_id' => $pool[array_rand($pool)]]);
            }

            $this->command->info("{$customers->count()} عميل، وتوزع عليهم " . ($orders->count() + $customers->count()) . ' طلب');
        });
    }
}
