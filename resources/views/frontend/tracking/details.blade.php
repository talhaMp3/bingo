@extends('frontend.layouts.app')

@section('content')

    @php
        // Map status → step
        function tracking_step($status)
        {
            $steps = [
                'Order Placed' => 1,
                'Shipping' => 2,
                'OnTheWay' => 3,
                'Near By City' => 4,
                'Deliver' => 5,
            ];

            return $steps[$status] ?? 0;
        }

        $currentStep = tracking_step($orderTracking->status);

        // Days diff for expected delivery
        $expectedDays = null;
        if (!empty($orderTracking->expected_delivery)) {
            $expected = \Carbon\Carbon::parse($orderTracking->expected_delivery);
            $today = \Carbon\Carbon::today();
            $expectedDays = $expected->isFuture() ? $today->diffInDays($expected) : 0;
        }

        // Status label mapping
        $statusMap = [
            'Shipping' => 'SHIPPING',
            'OnTheWay' => 'ON THE WAY',
            'Near By City' => 'NEAR BY CITY',
            'Deliver' => 'DELIVER',
        ];

        $statusLabel = $statusMap[$orderTracking->status] ?? strtoupper($orderTracking->status);
    @endphp

    <style>
        * {
            box-sizing: border-box;
        }

        .tracking-wrapper {
            background: #f8f9fa;
            min-height: 100vh;
        }

        .tracking-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
        }

        .tracking-card .card-header {
            padding: 24px 32px;
            border-bottom: 1px solid #e5e7eb;
        }

        .tracking-card .card-header h2 {
            font-size: 20px;
            font-weight: 600;
            color: #eb453b;
            margin: 0;
        }

        .tracking-id {
            font-size: 13px;
            color: #6b7280;
            margin-top: 2px;
        }

        .tracking-card .card-body {
            padding: 32px;
        }

        /* Progress Steps */
        .progress-track {
            display: flex;
            justify-content: space-between;
            position: relative;
            margin: 32px 0 40px;
            padding: 0 10px;
        }

        .progress-track::before {
            content: '';
            position: absolute;
            top: 16px;
            left: 50px;
            right: 50px;
            height: 2px;
            background: #e5e7eb;
            z-index: 0;
        }

        .progress-track::after {
            content: '';
            position: absolute;
            top: 16px;
            left: 50px;
            width:
                {{ $currentStep ? ($currentStep / 4 * 100) : 0 }}
                %;
            height: 2px;
            background: #eb453b;
            z-index: 1;
            transition: width 0.5s ease;
        }

        .track-step {
            display: flex;
            flex-direction: column;
            align-items: center;
            flex: 1;
            position: relative;
            z-index: 2;
        }

        .step-circle {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: white;
            border: 2px solid #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            color: #eb453b;
            transition: all 0.3s ease;
        }

        .track-step.completed .step-circle {
            background: #eb453b;
            border-color: #eb453b;
            color: white;
        }

        .track-step.active .step-circle {
            background: white;
            border-color: #eb453b;
            border-width: 2.5px;
            color: #eb453b;
        }

        .step-label {
            margin-top: 8px;
            font-size: 11px;
            color: #9ca3af;
            text-align: center;
            font-weight: 500;
        }

        .track-step.completed .step-label,
        .track-step.active .step-label {
            color: #eb453b;
            font-weight: 600;
        }

        /* Info Section */
        .info-section {
            margin-top: 32px;
        }

        .info-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            padding: 16px 0;
            border-bottom: 1px solid #f3f4f6;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-field {
            display: flex;
            flex-direction: column;
        }

        .field-label {
            font-size: 11px;
            font-weight: 600;
            color: #6b7280;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            margin-bottom: 6px;
        }

        .field-value {
            font-size: 14px;
            color: #111827;
            font-weight: 500;
        }

        .status-active {
            display: inline-block;
            padding: 4px 12px;
            background: #eb453b;
            color: white;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .amount {
            font-size: 16px;
            font-weight: 600;
            color: #eb453b;
        }

        /* Sidebar */
        .info-sidebar {
            background: #eb453b;
            color: white;
            padding: 28px 24px;
            border-radius: 10px;
            height: 100%;
        }

        .sidebar-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .sidebar-desc {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.85);
            line-height: 1.5;
            margin-bottom: 24px;
        }

        .route-info {
            margin: 20px 0;
        }

        .route-label {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.75);
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .route-value {
            font-size: 14px;
            font-weight: 600;
        }

        .delivery-box {
            background: rgba(255, 255, 255, 0.12);
            padding: 20px;
            border-radius: 6px;
            text-align: center;
            margin-top: 24px;
        }

        .delivery-days {
            font-size: 42px;
            font-weight: 700;
            margin: 12px 0;
        }

        .delivery-label {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.85);
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        @media (max-width: 992px) {
            .tracking-card .card-body {
                padding: 20px;
            }

            .tracking-card .card-header {
                padding: 20px;
            }

            .progress-track {
                flex-wrap: wrap;
                gap: 20px;
                margin: 24px 0 32px;
            }

            .progress-track::before,
            .progress-track::after {
                display: none;
            }

            .track-step {
                flex-direction: row;
                justify-content: flex-start;
                width: 100%;
            }

            .step-label {
                margin-top: 0;
                margin-left: 12px;
                text-align: left;
            }

            .info-row {
                grid-template-columns: 1fr;
                gap: 16px;
            }
        }

        @media (min-width: 993px) and (max-width: 1200px) {
            .info-row {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .tracking-card .card-header h2 {
                font-size: 18px;
            }

            .info-section {
                margin-top: 24px;
            }
        }
    </style>

    <main class="pt-12">
        <!-- hero section start -->
        <section class="inner-hero-section px-xl-20 px-lg-10 px-sm-7"
            style="background-image: url({{ asset('assets/images/inner-page-banner.png') }});">
            <div class="container-fluid">
                <span class="text-animation-word text-h1 text-n100 mb-3">
                    Order Tracking
                </span>
            </div>
        </section>
        <!-- hero section end -->

        <!-- tracking section start -->
        <section class="tracking-wrapper pt-120 pb-120 px-xl-20 px-lg-10 px-sm-7">
            <div class="container-fluid">
                <div class="container" style="margin-top:30px;margin-bottom:30px;">

                    <div class="row g-4">
                        <!-- Sidebar -->
                        <div class="col-lg-3 col-md-12">
                            <div class="info-sidebar">
                                <div class="sidebar-title">Order Status</div>
                                <div class="sidebar-desc">
                                    Track your delivery in real-time. Contact support for assistance.
                                </div>
                                <div class="route-info">
                                    <div class="route-label">From</div>
                                    <div class="route-value">
                                        {{ $orderTracking->from_location ?? 'N/A' }}
                                    </div>
                                </div>
                                <div class="route-info">
                                    <div class="route-label">To</div>
                                    <div class="route-value">
                                        {{ $orderTracking->to_location ?? 'N/A' }}
                                    </div>
                                </div>
                                <div class="route-info">
                                    <div class="sidebar-title">Shipping Charges</div>
                                    <div class="route-value">
                                        {{ $orderTracking->shipping_included === 'Yes' ? 'Included' : 'Not Included' }}
                                    </div>
                                </div>
                                <div class="delivery-box">
                                    <div class="delivery-label">Expected Delivery</div>
                                    <div class="delivery-days">
                                        {{ !is_null($expectedDays) ? $expectedDays : 'N/A' }}
                                    </div>
                                    <div class="delivery-label">Days</div>
                                </div>
                            </div>
                        </div>

                        <!-- Main Content -->
                        <div class="col-lg-9 col-md-12">
                            <div class="tracking-card">
                                <div class="card-header">
                                    <h2>Tracking Details</h2>
                                    <div class="tracking-id">
                                        Order #{{ $orderTracking->tracking_id }}
                                    </div>
                                </div>

                                <div class="card-body">
                                    <!-- Progress Track -->
                                    <div class="progress-track">
                                        @php
                                            $steps = [
                                                1 => ['label' => 'Order Placed', 'status' => 'Order Placed'],
                                                2 => ['label' => 'Shipping', 'status' => 'Shipping'],
                                                3 => ['label' => 'On The Way', 'status' => 'OnTheWay'],
                                                4 => ['label' => 'Near By City', 'status' => 'Near By City'],
                                                5 => ['label' => 'Delivered', 'status' => 'Deliver'],
                                            ];
                                        @endphp

                                        @foreach($steps as $stepNum => $step)
                                            @php
                                                $isCompleted = $currentStep > $stepNum;
                                                $isCurrent = $currentStep == $stepNum;
                                                $showTick = ($stepNum == 5 && $currentStep >= 5);
                                            @endphp

                                            <div class="track-step {{ $isCompleted || $isCurrent ? 'completed' : '' }}">
                                                <div class="step-circle">
                                                    @if($isCompleted || $showTick || $isCurrent)
                                                        ✓
                                                    @else
                                                        ○
                                                    @endif
                                                </div>
                                                <div class="step-label">{{ $step['label'] }}</div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <!-- Info Section -->
                                    <div class="info-section">
                                        <div class="info-row">
                                            <div class="info-field">
                                                <div class="field-label">Customer Name</div>
                                                <div class="field-value">
                                                    {{ $orderTracking->customer_name ?? 'N/A' }}
                                                </div>
                                            </div>
                                            <div class="info-field">
                                                <div class="field-label">Tracking ID</div>
                                                <div class="field-value">
                                                    {{ $orderTracking->tracking_id }}
                                                </div>
                                            </div>
                                            <div class="info-field">
                                                <div class="field-label">Status</div>
                                                <div class="field-value">
                                                    <span class="status-active">
                                                        {{ $statusLabel }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="info-row">
                                            <div class="info-field">
                                                <div class="field-label">Product</div>
                                                <div class="field-value">
                                                    {{ $orderTracking->product_name ?? 'N/A' }}
                                                </div>
                                            </div>
                                            <div class="info-field">
                                                <div class="field-label">Transport Company</div>
                                                <div class="field-value">
                                                    {{ $orderTracking->transport_detail ?? 'N/A' }}
                                                </div>
                                            </div>
                                            <div class="info-field">
                                                <div class="field-label">Total Amount</div>
                                                <div class="field-value amount">
                                                    ₹{{ number_format($orderTracking->total_amount, 2) }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="info-row">
                                            <div class="info-field">
                                                <div class="field-label">Dispatch Date</div>
                                                <div class="field-value">
                                                    {{ $orderTracking->dispatch_date
        ? $orderTracking->dispatch_date->format('d-m-Y')
        : 'N/A' }}
                                                </div>
                                            </div>
                                            <div class="info-field">
                                                <div class="field-label">Expected Delivery</div>
                                                <div class="field-value">
                                                    {{ $orderTracking->expected_delivery
        ? $orderTracking->expected_delivery->format('d-m-Y')
        : 'N/A' }}
                                                </div>
                                            </div>
                                            <div class="info-field">
                                                <div class="field-label">Advance Paid</div>
                                                <div class="field-value amount">
                                                    ₹{{ number_format($orderTracking->advance_amount, 2) }}
                                                </div>
                                            </div>
                                        </div>

                                        <div class="info-row">
                                            <div class="info-field">
                                                <div class="field-label">From Location</div>
                                                <div class="field-value">
                                                    {{ $orderTracking->from_location ?? 'N/A' }}
                                                </div>
                                            </div>
                                            <div class="info-field">
                                                <div class="field-label">To Location</div>
                                                <div class="field-value">
                                                    {{ $orderTracking->to_location ?? 'N/A' }}
                                                </div>
                                            </div>
                                            <div class="info-field">
                                                <div class="field-label">Remaining Payment</div>
                                                <div class="field-value amount">
                                                    ₹{{ number_format($orderTracking->remaining_amount, 2) }}
                                                </div>
                                            </div>
                                        </div>
                                    </div> <!-- /.info-section -->
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
        <!-- tracking section end -->
    </main>

@endsection