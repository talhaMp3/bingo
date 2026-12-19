@extends('frontend.layouts.app')
{{-- Meta overrides for FAQs --}}
@section('meta_title', 'Frequently Asked Questions | Shipping, Payment & Returns | Bingo Cycles')
@section('meta_description', 'Answers to common questions about Bingo Cycles orders: shipping methods and delivery time across India, Razorpay payments, order cancellation, tracking, replacement and return policy.')
@section('meta_keywords', 'bingo cycles faq, shipping policy, delivery time india, razorpay payment, order tracking, cancellation policy, replacement policy, return policy, bingo cycles bardoli')
@section('meta_url', 'https://www.bingocycles.com/faq')
@section('meta_image', 'https://bingocycles.com/assets/images/logo.png')
@section('meta_author', 'Bingo Cycles')

@php
    $faqSections = [
        'Shipping' => [
            [
                'question' => 'What shipping methods are available?',
                'answer' => 'We ship products either by standard courier service, standard logistics like VRL or TCI, or by India Post. In exceptional cases, we send products by local courier or any other transport of your preference at an additional cost to the customer.',
            ],
            [
                'question' => 'Do you ship internationally?',
                'answer' => 'No, for now we don\'t ship internationally through our website. However, you can get in touch with us at <a href="mailto:bingocycles@gmail.com" class="text-secondary2 fw-medium">bingocycles@gmail.com</a> for bulk purchases.',
            ],
            [
                'question' => 'How long will it take to get my package?',
                'answer' => 'Generally, delivery happens within 5–11 days across India, depending upon the location.',
            ],
        ],
        'Payment' => [
            [
                'question' => 'What payment methods are accepted?',
                'answer' => 'We accept all sorts of payments through the Razorpay payment gateway.',
            ],
            [
                'question' => 'Is buying online safe?',
                'answer' => 'Yes, it\'s absolutely safe. Our site is secured with SSL and uses world-class payment gateways to protect your financial transactions.',
            ],
        ],
        'Order and Returns' => [
            [
                'question' => 'How do I place an order?',
                'answer' => 'Go to <a href="https://www.bingocycles.com" class="text-secondary2 fw-medium">www.bingocycles.com</a>, search for the product you are looking for, add it to the cart, proceed to checkout and pay using any of the payment gateways — that\'s all you need to do. Of course, you need to fill in your detailed address with pin code and phone number.',
            ],
            [
                'question' => 'How can I cancel or change my order?',
                'answer' => 'We accept cancellations of orders before shipment. Once the shipment is done, your order will not be cancelled. We accept replacement requests only for faulty or manufacturing-defective products in exceptional cases, or else we replace the defective part. However, we DO NOT entertain refunds in any case.',
            ],
            [
                'question' => 'Do I need an account to place an order?',
                'answer' => 'Yes, you need to create an account if you are going to buy from us frequently on the website.',
            ],
            [
                'question' => 'How do I track my order?',
                'answer' => 'You can easily track your order status at <a href="https://www.bingocycles.com/order-tracking" class="text-secondary2 fw-medium">www.bingocycles.com/order-tracking</a>. For the actual shipment status, you need to visit the courier site with the tracking number given in the order.',
            ],
            [
                'question' => 'How can I return a product?',
                'answer' => 'We accept replacement requests only for faulty or manufacturing-defective products in exceptional cases, or else we replace that particular defective or faulty part, which will be confirmed by our technical department. We DO NOT entertain refunds in any case.',
            ],
        ],
    ];

    $faqSchema = [
        '@context' => 'https://schema.org',
        '@type' => 'FAQPage',
        'mainEntity' => collect($faqSections)->flatten(1)->map(fn ($faq) => [
            '@type' => 'Question',
            'name' => $faq['question'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => strip_tags($faq['answer']),
            ],
        ])->values()->all(),
    ];
@endphp

@section('structured_data')
    <script type="application/ld+json">
        {!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection

@section('content')

    <!-- main start -->
    <main class="pt-12">
        <!-- hero section start -->
        <section class="inner-hero-section px-xl-20 px-lg-10 px-sm-7"
            style="background-image: url({{ asset('assets/images/inner-page-banner.png') }});">
            <div class="container-fluid">
                <h1 class="text-animation-word text-h1 text-n100 mb-3">Frequently Asked Questions</h1>
            </div>
        </section>
        <!-- hero section end -->

        <!-- faq section start -->
        <section class="pt-120 pb-120 px-xl-20 px-lg-10 px-sm-7">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-xxl-9 col-xl-10 col-12">
                        @foreach ($faqSections as $sectionTitle => $faqs)
                            <div class="{{ $loop->last ? '' : 'mb-lg-14 mb-10' }}">
                                <h2 class="text-animation-word text-h2 text-n100 mb-lg-8 mb-6">{{ $sectionTitle }}</h2>

                                <div class="accordion-area d-grid gap-lg-6 gap-4">
                                    @foreach ($faqs as $faq)
                                        <div class="accordion-item p-lg-6 p-4 bg-n20 {{ $loop->parent->first && $loop->first ? 'show' : '' }}">
                                            <div class="accordion-header d-between gap-2 text-n100 text-base fw-semibold">
                                                <button type="button" class="accordion-button text-n100">
                                                    {{ $faq['question'] }}
                                                </button>
                                                <span class="accordion-icon d-center"></span>
                                            </div>
                                            <div class="accordion-content">
                                                <div class="pt-lg-4 pt-2">
                                                    <p class="text-n50 text-base">{!! $faq['answer'] !!}</p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        <p class="text-n50 text-base mt-lg-14 mt-10">
                            Still have a question? Write to us at
                            <a href="mailto:bingocycles@gmail.com" class="text-secondary2 fw-medium">bingocycles@gmail.com</a>
                            or visit our <a href="{{ route('contact') }}" class="text-secondary2 fw-medium">Contact page</a>.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- faq section end -->
    </main>
    <!-- main end -->

@endsection
