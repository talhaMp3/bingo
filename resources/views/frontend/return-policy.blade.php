@extends('frontend.layouts.app')
{{-- Meta overrides for Returns & Replacements Policy --}}
@section('meta_title', 'Returns & Replacements Policy | Bingo Cycles')
@section('meta_description', 'Bingo Cycles returns and replacements policy: strict no-refund policy, replacement assistance for transit damage and manufacturing defects, same-day reporting with unboxing video proof, and how to submit a claim.')
@section('meta_keywords', 'bingo cycles return policy, replacement policy, no refund policy, transit damage claim, manufacturing defect, unboxing video, bingo cycles bardoli')
@section('meta_url', 'https://www.bingocycles.com/return-policy')
@section('meta_image', 'https://bingocycles.com/assets/images/logo.png')
@section('meta_author', 'Bingo Cycles')

@section('content')

    <!-- main start -->
    <main class="pt-12">
        <!-- hero section start -->
        <section class="inner-hero-section px-xl-20 px-lg-10 px-sm-7"
            style="background-image: url({{ asset('assets/images/inner-page-banner.png') }});">
            <div class="container-fluid">
                <span class="text-animation-word text-h1 text-n100 mb-3">Returns &amp; Replacements Policy</span>
            </div>
        </section>
        <!-- hero section end -->

        <!-- return policy section start -->
        <section class="pt-120 pb-120 px-xl-20 px-lg-10 px-sm-7">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-xxl-9 col-xl-10 col-12">
                        <p class="text-n50 text-base mb-lg-6 mb-4">
                            At Bingo Cycles, we take great pride in the quality of our bicycles and accessories. Every
                            order undergoes a thorough quality inspection before dispatch to ensure you receive your
                            product in top condition.
                        </p>
                        <p class="text-n50 text-base mb-lg-14 mb-10">
                            Please read our policy carefully regarding transit damage, manufacturing defects, and
                            replacements:
                        </p>

                        <div class="d-grid gap-lg-12 gap-8">
                            <div>
                                <h2 class="text-animation-word text-h3 text-n100 mb-lg-5 mb-3">1. No Refund Policy</h2>
                                <p class="text-n50 text-base">
                                    We follow a strict No-Refund Policy. We do not offer monetary refunds under any
                                    circumstances once an order has been delivered.
                                </p>
                            </div>

                            <div>
                                <h2 class="text-animation-word text-h3 text-n100 mb-lg-5 mb-3">
                                    2. Coverage: Transit Damage &amp; Manufacturing Defects
                                </h2>
                                <p class="text-n50 text-base mb-lg-4 mb-3">
                                    We offer replacement assistance only for:
                                </p>
                                <ul class="d-grid gap-lg-3 gap-2">
                                    <li class="text-n50 text-base">Items damaged during courier or transport shipping.</li>
                                    <li class="text-n50 text-base">
                                        Manufacturing defects or faulty parts confirmed by our technical team.
                                    </li>
                                </ul>
                            </div>

                            <div>
                                <h2 class="text-animation-word text-h3 text-n100 mb-lg-5 mb-3">
                                    3. Same-Day Reporting &amp; Proof Requirements
                                </h2>
                                <p class="text-n50 text-base mb-lg-4 mb-3">
                                    To be eligible for a replacement, you must report the issue on the same day of
                                    parcel delivery:
                                </p>
                                <ul class="d-grid gap-lg-3 gap-2">
                                    <li class="text-n50 text-base">
                                        <span class="text-n100 fw-semibold">Video Proof:</span> Share a clear,
                                        continuous unboxing video showing the shipping label and the defect/damage.
                                        Alternatively, our technical team may request a live video call assessment.
                                    </li>
                                    <li class="text-n50 text-base">
                                        <span class="text-n100 fw-semibold">Technical Verification:</span> Our
                                        technical department will review the proof to confirm whether the issue
                                        requires a part replacement or a full product replacement.
                                    </li>
                                    <li class="text-n50 text-base">
                                        <span class="text-n100 fw-semibold">Resolution:</span> In most cases, the
                                        specific damaged or defective part will be replaced. Full unit replacements
                                        are granted only in exceptional cases at the sole discretion of our technical
                                        team.
                                    </li>
                                </ul>
                            </div>

                            <div>
                                <h2 class="text-animation-word text-h3 text-n100 mb-lg-5 mb-3">4. Return Shipping Charges</h2>
                                <p class="text-n50 text-base">
                                    The customer is responsible for paying all return shipping/courier charges when
                                    sending the defective or damaged part back to our facility for evaluation or
                                    replacement.
                                </p>
                            </div>

                            <div>
                                <h2 class="text-animation-word text-h3 text-n100 mb-lg-5 mb-3">5. How to Submit a Claim</h2>
                                <p class="text-n50 text-base mb-lg-4 mb-3">
                                    If you receive a damaged or defective item, please contact us immediately on the
                                    day of delivery:
                                </p>
                                <ul class="d-grid gap-lg-3 gap-2">
                                    <li class="text-n50 text-base">
                                        <span class="text-n100 fw-semibold">Email:</span>
                                        <a href="mailto:bingocycles@gmail.com"
                                            class="text-secondary2 fw-medium">bingocycles@gmail.com</a>
                                    </li>
                                    <li class="text-n50 text-base">
                                        <span class="text-n100 fw-semibold">WhatsApp / Phone:</span>
                                        <a href="tel:+918866286842" class="text-secondary2 fw-medium">+91-8866286842</a>
                                    </li>
                                    <li class="text-n50 text-base">
                                        <span class="text-n100 fw-semibold">Details Needed:</span> Order ID,
                                        Photos/Unboxing Video, and a brief description of the issue.
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <p class="text-n50 text-base mt-lg-14 mt-10">
                            For related questions, please see our
                            <a href="{{ route('faq') }}" class="text-secondary2 fw-medium">Frequently Asked Questions</a>
                            page.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <!-- return policy section end -->
    </main>
    <!-- main end -->

@endsection
