<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

// طلبات تجريبية موزعة على آخر 6 شهور كاملة (عشان توقع المبيعات و RFM)
// بيكمل عدد الطلبات لحد 200 بس، فلو انشغل مرة ثانية ما بيزيد
// التشغيل: php artisan db:seed --class=OrderSeeder
class OrderSeeder extends Seeder
{
    private const TARGET = 200;
    private const MONTHS = 6;

    public function run(): void
    {
        $missing = self::TARGET - Order::count();
        if ($missing <= 0) {
            $this->command->info('في ' . Order::count() . ' طلب، ما في داعي نضيف');
            return;
        }

        $users = User::where('role', 'user')->pluck('id');
        $products = Product::all();
        if ($users->isEmpty() || $products->isEmpty()) {
            $this->command->error('لازم يكون في عملاء ومنتجات بالداتابيز أول');
            return;
        }

        // آخر 6 شهور كاملة، من الأقدم للأحدث
        $months = collect(range(self::MONTHS, 1))->map(fn($i) => now()->startOfMonth()->subMonthsNoOverflow($i));

        // كل شهر أكثر من اللي قبله، عشان يبين نمو بالمبيعات
        $perMonth = $this->splitByGrowth($missing, self::MONTHS);

        $statuses = array_merge(
            array_fill(0, 16, 'مقبول'),
            ['مرفوض', 'مرفوض', 'ملغي', 'ملغي', 'مرجع']
        );
        $addresses = ['غزة - الرمال', 'غزة - النصر', 'خانيونس', 'دير البلح', 'رفح', 'النصيرات'];
        $sizes = ['S', 'M', 'L', 'XL'];

        DB::transaction(function () use ($months, $perMonth, $users, $products, $statuses, $addresses, $sizes) {
            foreach ($months as $index => $month) {
                for ($n = 0; $n < $perMonth[$index]; $n++) {
                    $date = Carbon::instance($month)
                        ->addDays(rand(0, $month->daysInMonth - 1))
                        ->setTime(rand(9, 22), rand(0, 59));

                    // من 1 لـ 3 منتجات بكل طلب
                    $items = collect(range(1, rand(1, 3)))->map(fn() => [
                        'product' => $products->random(),
                        'quantity' => rand(1, 3),
                        'size' => $sizes[array_rand($sizes)],
                    ]);

                    $order = new Order([
                        'user_id' => $users->random(),
                        'total_amount' => $items->sum(fn($item) => $item['quantity'] * $item['product']->price),
                        'status' => $statuses[array_rand($statuses)],
                        'payment_method' => 'الدفع عند الاستلام',
                        'address' => $addresses[array_rand($addresses)],
                    ]);
                    $order->created_at = $date;
                    $order->updated_at = $date;
                    $order->save();

                    foreach ($items as $item) {
                        $orderItem = new OrderItem([
                            'order_id' => $order->id,
                            'product_id' => $item['product']->id,
                            'quantity' => $item['quantity'],
                            'size' => $item['size'],
                        ]);
                        $orderItem->created_at = $date;
                        $orderItem->updated_at = $date;
                        $orderItem->save();
                    }
                }
            }
        });

        $this->command->info("تمت إضافة {$missing} طلب: " . implode(' / ', $perMonth));
    }

    // بيقسم العدد على الشهور بأوزان متزايدة (4، 5، 6...)، والباقي بيروح لآخر شهر
    private function splitByGrowth(int $total, int $months): array
    {
        $weights = range(4, $months + 3);
        $parts = array_map(fn($weight) => (int) floor($total * $weight / array_sum($weights)), $weights);
        $parts[count($parts) - 1] += $total - array_sum($parts);
        return $parts;
    }
}
