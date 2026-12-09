<?php

namespace Modules\Shop\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Modules\Shop\Services\ShopSeo;
use Modules\Shop\Support\Money;
use Modules\Shop\Support\ShopUrls;

/** Renders Dokkana's public trust and policy pages required by shoppers and Google Merchant Center. */
class ShopPolicyController extends Controller
{
    public function __construct(private readonly ShopSeo $seo) {}

    public function returns(): View
    {
        $title = 'سياسة الاستبدال والاسترجاع';
        $canonical = ShopUrls::to('return-policy');

        return view('shop::policy', [
            'seo' => $this->seo->page($title, [
                'description' => 'سياسة الاستبدال والاسترجاع في '.config('shop.name').': يمكنك طلب الاستبدال أو الاسترجاع خلال 14 يوماً من استلام الطلب داخل مصر.',
                'canonical' => $canonical,
                'schemas' => [$this->seo->breadcrumbs([config('shop.name') => ShopUrls::to('home'), $title => $canonical])],
            ]),
            'heading' => $title,
            'lead' => 'حقك في الاستبدال أو الاسترجاع مضمون خلال 14 يوماً من تاريخ الاستلام داخل مصر.',
            'sections' => $this->returnSections(),
        ]);
    }

    public function shipping(): View
    {
        $title = 'سياسة الشحن والتوصيل';
        $canonical = ShopUrls::to('shipping-policy');
        $shippingRate = Money::format((float) config('shop.angazny.shipping', 80));

        return view('shop::policy', [
            'seo' => $this->seo->page($title, [
                'description' => 'الشحن والتوصيل في '.config('shop.name').': الدفع عند الاستلام والتوصيل لمحافظات مصر خلال 2 إلى 5 أيام عمل بتكلفة شحن واضحة ('.$shippingRate.').',
                'canonical' => $canonical,
                'schemas' => [$this->seo->breadcrumbs([config('shop.name') => ShopUrls::to('home'), $title => $canonical])],
            ]),
            'heading' => $title,
            'lead' => 'نوصل طلبك لباب البيت في معظم محافظات مصر مع الدفع عند الاستلام.',
            'sections' => $this->shippingSections($shippingRate),
        ]);
    }

    /** @return list<array{title: string, items: list<string>}> */
    private function returnSections(): array
    {
        return [
            [
                'title' => 'مدة الاستبدال والاسترجاع',
                'items' => [
                    'يمكنك طلب استبدال أو استرجاع المنتج خلال 14 يوماً من تاريخ الاستلام.',
                    'يشترط أن يكون المنتج في حالته الأصلية وغير مستخدم ومعه جميع الملحقات والتغليف الأصلي.',
                ],
            ],
            [
                'title' => 'مصاريف الشحن والاسترداد',
                'items' => [
                    'في حالة وجود عيب صناعة أو منتج غير مطابق للطلب، نتحمل كامل مصاريف الاستبدال أو الاسترجاع.',
                    'في حالة الاسترجاع برغبة العميل دون وجود عيب، يتحمل العميل مصاريف شحن الإرجاع فقط.',
                    'يتم رد المبلغ بعد فحص المنتج المرتجع خلال 3 إلى 7 أيام عمل عبر التحويل البنكي أو المحفظة الإلكترونية (فودافون كاش / إنستاباي).',
                ],
            ],
            [
                'title' => 'كيفية تقديم طلب الاسترجاع',
                'items' => [
                    'تواصل معنا عبر بيانات الطلب المسجلة أو البريد الإلكتروني support@musoftwares.com مع ذكر رقم الطلب وصورة للمنتج.',
                    'يتم التنسيق مع شركة الشحن لاستلام المنتج من عنوانك.',
                ],
            ],
        ];
    }

    /** @return list<array{title: string, items: list<string>}> */
    private function shippingSections(string $shippingRate): array
    {
        return [
            [
                'title' => 'مواعيد التجهيز والتوصيل',
                'items' => [
                    'تجهيز وتأكيد الطلب: من 1 إلى 2 يوم عمل.',
                    'مدة الشحن والتوصيل: من 2 إلى 5 أيام عمل حسب المحافظة.',
                ],
            ],
            [
                'title' => 'تكلفة الشحن وطريقة الدفع',
                'items' => [
                    'تكلفة الشحن الثابتة داخل مصر: '.$shippingRate.' (تظهر بوضوح في سلة المشتريات وصفحة إتمام الطلب قبل التأكيد).',
                    'الدفع عند الاستلام (نقداً للمندوب) بعد استلام الشحنة.',
                ],
            ],
            [
                'title' => 'نطاق التوصيل',
                'items' => [
                    'التوصيل متاح للقاهرة والجيزة والإسكندرية ومعظم محافظات الدلتا والصعيد ومدن القناة.',
                    'في حال وجود أي استفسار بخصوص الشحنة يمكنك مراسلتنا على support@musoftwares.com.',
                ],
            ],
        ];
    }
}
