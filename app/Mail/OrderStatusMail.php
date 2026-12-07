<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

// إيميل بينبعت للزبون لما الأدمن يغيّر حالة طلبه (adminOrderController@updateStatus)
class OrderStatusMail extends Mailable
{
    use Queueable, SerializesModels;

    // نصوص كل حالة — نفس الأسماء اللي بيعرضها الفرونت (قيد المراجعة / مقبول / ملغي)
    public const STATUSES = [
        'قيد_المراجعة' => [
            'label'   => 'قيد المراجعة',
            'icon'    => 'clock',
            'title'   => 'طلبك قيد المراجعة',
            'message' => 'استلمنا طلبك وفريقنا بيراجعه هلق. رح نبعتلك إيميل أول ما تتغير حالته.',
        ],
        'مقبول' => [
            'label'   => 'مقبول',
            'icon'    => 'circle-check',
            'title'   => 'تم قبول طلبك',
            'message' => 'وافقنا على طلبك وصار بمرحلة التجهيز للتوصيل. الدفع بيكون عند الاستلام.',
        ],
        'مرفوض' => [
            'label'   => 'مرفوض',
            'icon'    => 'circle-x',
            'title'   => 'تم رفض طلبك',
            'message' => 'للأسف ما قدرنا نقبل طلبك هالمرة، وما رح ينخصم منك أي مبلغ. إذا عندك أي سؤال، رد على هالإيميل.',
        ],
        'مرجع' => [
            'label'   => 'مرجع',
            'icon'    => 'package',
            'title'   => 'تم إرجاع طلبك',
            'message' => 'سجّلنا إرجاع طلبك. إذا عندك أي سؤال عن الإرجاع، رد على هالإيميل.',
        ],
        'ملغي' => [
            'label'   => 'ملغي',
            'icon'    => 'circle-x',
            'title'   => 'تم إلغاء طلبك',
            'message' => 'تم إلغاء طلبك، وما رح ينخصم منك أي مبلغ. إذا عندك أي سؤال، رد على هالإيميل.',
        ],
    ];

    public function __construct(public Order $order)
    {
    }

    public function envelope(): Envelope
    {
        $status = $this->status();

        return new Envelope(
            subject: "طلبك رقم #{$this->order->id}: {$status['label']}",
        );
    }

    public function content(): Content
    {
        // المنتجات والكوبونات فيها soft delete، فبنجيبهم حتى لو انحذفوا عشان يضل الملخص كامل
        $this->order->loadMissing([
            'user',
            'items.product' => fn ($query) => $query->withTrashed(),
            'coupon' => fn ($query) => $query->withTrashed(),
        ]);

        // نفس حساب صفحة تفاصيل الطلب بالفرونت (orderController@formatOrder)
        $items = $this->order->items->map(fn ($item) => [
            'name'     => $item->product->name ?? 'منتج غير متوفر',
            'size'     => $item->size,
            'quantity' => (int) $item->quantity,
            'total'    => (float) $item->quantity * (float) ($item->product->price ?? 0),
        ]);

        $subtotal = (float) $items->sum('total');
        $total    = (float) $this->order->total_amount;
        $discount = $this->order->coupon ? max(0, $subtotal - $total) : 0;

        $frontendUrl = config('app.frontend_url');

        return new Content(
            view: 'emails.order-status',
            with: [
                'name'        => $this->order->user->name ?? '',
                'order'       => $this->order,
                'status'      => $this->status(),
                'statusKey'   => $this->order->status,
                'items'       => $items,
                'subtotal'    => $subtotal,
                'discount'    => $discount,
                'total'       => $total,
                'couponCode'  => $this->order->coupon->code ?? null,
                'frontendUrl' => $frontendUrl,
                'orderUrl'    => $frontendUrl . '/User/orders/' . $this->order->id,
            ],
        );
    }

    private function status(): array
    {
        return self::STATUSES[$this->order->status] ?? [
            'label'   => $this->order->status,
            'icon'    => 'package',
            'title'   => 'تحديث على طلبك',
            'message' => 'في تحديث جديد على حالة طلبك.',
        ];
    }
}
