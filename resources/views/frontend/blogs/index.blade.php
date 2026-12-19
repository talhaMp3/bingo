@extends('frontend.layouts.app')
@section('meta_title', 'Cycling Blog & News | Tips, Guides and Updates | Bingo Cycles')
@section('meta_description', 'Read the Bingo Cycles blog for cycling tips, buying guides, maintenance advice and news on bicycles, dirt bikes, ATVs and kids ride-on toys.')
@section('meta_keywords', 'cycling blog india, bicycle buying guide, cycle maintenance tips, dirt bike news, bingo cycles blog')
@section('meta_url', 'https://www.bingocycles.com/blog')
@section('content')
    <main class="pt-12">
        <!-- hero section start -->
        <section class="inner-hero-section px-xl-20 px-lg-10 px-sm-7"
            style="background-image: url({{ asset('assets/images/inner-page-banner.png') }});">
            <div class="container-fluid">
                <h1 class="text-animation-word text-h1 text-n100 mb-3">Our News & Blogs</h1>
            </div>
        </section>
        <!-- hero section end -->

        <!-- news and articles section start -->
        <section class="news-and-articles-section px-xl-20 px-lg-10 px-sm-7 pt-120 pb-120">
            <div class="container-fluid">
                <div class="row g-6 news-and-articles-wrapper">
                    @forelse($blogs as $blog)
                        <div class="col-lg-4 col-xs-6">
                            <div class="news-and-articles-card position-relative">
                                <div class="card-thumb mb-lg-6 mb-4">
                                    @php
                                        $image = $blog->banner_image ?? $blog->image_one ?? null;
                                    @endphp

                                    <img class="w-100"
                                        src="{{ $image ? asset('storage/blog/' . $image) : asset('assets/images/news-1.png') }}"
                                        alt="{{ Str::limit($blog->title, 60) }}">
                                    <div class="overlay"></div>
                                </div>

                                <div class="card-body">
                                    <div class="post-info d-flex align-items-center mb-lg-4 mb-2 gap-1">
                                        <a href="#"
                                            class="text-n100 text-sm fw-normal hover-text-secondary2">{{ $blog->category ?? 'News' }}</a>
                                        <span class="text-secondary2 text-sm fw-normal"><i class="ph-fill ph-dot"></i></span>
                                        <span class="text-n100 text-sm fw-normal">
                                            {{ $blog->published_at ? \Carbon\Carbon::parse($blog->published_at)->format('M d, Y') : $blog->created_at->format('M d, Y') }}
                                        </span>
                                    </div>

                                    <a href="{{ route('blog.show', $blog->slug) }}">
                                        <h4 class="post-title text-n100 mb-lg-6 mb-4 ch-35 hover-text-primary2">
                                            {{ Str::limit($blog->title, 80) }}
                                        </h4>
                                    </a>

                                    @if($blog->excerpt)
                                        <p class="text-n50 mb-3">{{ Str::limit($blog->excerpt, 120) }}</p>
                                    @endif

                                    <a href="{{ route('blog.show', $blog->slug) }}"
                                        class="read-more-btn text-n100 fw-medium text-decoration-underline hover-text-secondary2">
                                        Read Article
                                    </a>
                                </div>

                                <div class="hit"></div>
                            </div>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="text-center py-5 text-muted">No blogs found.</div>
                        </div>
                    @endforelse
                </div>

                <div class="row mt-6">
                    <div class="col-12 d-flex justify-content-center">
                        {{ $blogs->appends(request()->query())->links() }}
                    </div>
                </div>
            </div>
        </section>
        <!-- news and articles section end -->
    </main>
@endsection