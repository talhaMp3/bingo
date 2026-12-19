@extends('frontend.layouts.app')
@section('meta_title', ($blog->meta_title ?? $blog->title) . ' | Bingo Cycles Blog')
@section('meta_description', $blog->meta_description ?? \Illuminate\Support\Str::limit(strip_tags($blog->excerpt ?? $blog->content ?? ''), 160))
@section('meta_url', route('blog.show', $blog->slug))
@section('meta_image', $blog->banner_image ? asset('storage/blog/' . $blog->banner_image) : asset('assets/images/logo.png'))
@section('og_type', 'article')
@section('structured_data')
    <script type="application/ld+json">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $blog->title,
            'description' => $blog->meta_description ?? \Illuminate\Support\Str::limit(strip_tags($blog->excerpt ?? ''), 160),
            'image' => $blog->banner_image ? asset('storage/blog/' . $blog->banner_image) : asset('assets/images/logo.png'),
            'datePublished' => $blog->published_at ? \Carbon\Carbon::parse($blog->published_at)->toIso8601String() : null,
            'dateModified' => $blog->updated_at ? \Carbon\Carbon::parse($blog->updated_at)->toIso8601String() : null,
            'author' => ['@type' => 'Organization', 'name' => 'Bingo Cycles'],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Bingo Cycles',
                'logo' => ['@type' => 'ImageObject', 'url' => asset('assets/images/logo.png')],
            ],
            'mainEntityOfPage' => route('blog.show', $blog->slug),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
    </script>
@endsection

@section('content')
    <!-- main start -->
    <main class="pt-12">

        <!-- hero section start -->
        <section class="inner-hero-section px-xl-20 px-lg-10 px-sm-7"
            style="background-image: url({{ asset('assets/images/inner-page-banner.png') }});">
            <div class="container-fluid">
                <h1 class="text-animation-word text-h1 text-n100 mb-3">{{ $blog->title }}</h1>

            </div>
        </section>
        <!-- hero section end -->

        <!-- news and articles details section start -->
        <section class="news-and-articles-details-section px-xl-20 px-lg-10 px-sm-7 pt-120 pb-120">
            <div class="container-fluid">
                <div class="row g-0 justify-content-center">
                    <!-- Banner Image -->
                    <div class="col-lg-10 col-md-11 col-12 mb-lg-15 mb-md-10 mb-8">
                        <div class="blog-details-banner reveal-scale">
                            <center>

                                <img class="w-50" src="{{ asset('storage/blog/' . $blog->banner_image) }}"
                                    alt="{{ $blog->title }}">
                            </center>
                        </div>
                    </div>

                    <div class="col-lg-8 col-md-9 col-xs-11">
                        <div class="blog-details-content">
                            <!-- Blog Meta Info -->
                            <div class="mb-lg-10 mb-md-8 mb-6">
                                <div class="d-flex align-items-center gap-2 mb-4">
                                    <ul class="d-flex align-items-center gap-2">
                                        @if($blog->category)
                                            <li>
                                                <a href="{{ route('blog.category', $blog->category) }}"
                                                    class="text-base text-uppercase text-n100 fw-normal">
                                                    {{ $blog->category }}
                                                </a>
                                            </li>
                                        @endif
                                        @if($blog->sub_category)
                                            <li><i class="ph-fill ph-dot-outline"></i></li>
                                            <li>
                                                <span class="text-base text-uppercase text-n100 fw-normal">
                                                    {{ $blog->sub_category }}
                                                </span>
                                            </li>
                                        @endif
                                    </ul>
                                    @if($blog->published_at)
                                        <span class="text-base text-uppercase text-n100 fw-normal">
                                            <i class="ph-fill ph-dot-outline"></i>
                                            {{ \Carbon\Carbon::parse($blog->published_at)->format('F d, Y') }}
                                        </span>
                                    @endif
                                </div>

                                <!-- Blog Title -->
                                <h1 class="text-h3 text-n100 fw-bold mb-6">
                                    {{ $blog->title }}
                                </h1>

                                <!-- Excerpt -->
                                @if($blog->excerpt)
                                    <p class="text-n50 text-base mb-lg-6 mb-4">
                                        {!! nl2br(e($blog->excerpt)) !!}
                                    </p>
                                @endif

                                <!-- Content Top -->
                                @if($blog->content_top)
                                    <div class="blog-content">
                                        {!! $blog->content_top !!}
                                    </div>
                                @endif
                            </div>

                            <!-- Content Middle -->
                            @if($blog->content_middle)
                                <div class="mb-lg-10 mb-md-8 mb-6">
                                    <div class="blog-content">
                                        {!! $blog->content_middle !!}
                                    </div>
                                </div>
                            @endif

                            <!-- Additional Images -->
                            @if($blog->image_one || $blog->image_two)
                                <div class="mb-lg-10 mb-md-8 mb-6">
                                    <div class="d-xs-flex d-grid align-items-center gap-lg-6 gap-xs-4 gap-2">
                                        @if($blog->image_one)
                                            <div class="w-100">
                                                <img class="w-100" src="{{ asset('storage/blog/' . $blog->image_one) }}"
                                                    alt="{{ $blog->title }} - Image 1">
                                            </div>
                                        @endif
                                        @if($blog->image_two)
                                            <div class="w-100">
                                                <img class="w-100" src="{{ asset('storage/blog/' . $blog->image_two) }}"
                                                    alt="{{ $blog->title }} - Image 2">
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endif

                            <!-- Content Bottom -->
                            @if($blog->content_bottom)
                                <div class="mb-lg-10 mb-md-8 mb-6">
                                    <div class="blog-content">
                                        {!! $blog->content_bottom !!}
                                    </div>
                                </div>
                            @endif

                            <!-- Quote Section -->
                            @if($blog->quote_text)
                                <div class="quated-card mb-lg-10 mb-md-8 mb-6 p-xl-12 p-lg-8 p-md-6 p-4 bg-n20">
                                    <span class="d-block text-2xl text-n100 fw-normal mb-lg-5 mb-3">
                                        "{{ $blog->quote_text }}"
                                    </span>
                                    @if($blog->quote_author)
                                        <span class="d-flex align-items-center gap-2 text-secondary2 text-2xl fw-normal">
                                            <span class="w-40px h-1px bg-secondary2"></span>
                                            {{ $blog->quote_author }}
                                        </span>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <!-- Tags and Share -->
                        <div class="tag-and-share d-flex align-items-center gap-4 justify-content-between flex-wrap">
                            <!-- Tags -->
                            @if($blog->tags && $blog->tags->count() > 0)
                                <div class="tags d-flex flex-wrap align-items-center gap-lg-6 gap-4">
                                    <span class="text-2xl text-n100 fw-medium">Tags:</span>
                                    <ul class="d-flex gap-2 flex-wrap">
                                        @foreach($blog->tags as $tag)
                                            <li>
                                                <a href="#"
                                                    class="text-n50 text-base py-sm-2 py-1 px-lg-5 px-sm-3 px-2 radius-pill border border-n100-1 bg-n20 hover-text-n0 box-style box-secondary2 position-relative d-block">
                                                    {{ $tag->name }}
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <!-- Share -->
                            <div class="share d-flex align-items-center gap-4">
                                <span class="text-2xl text-n100 fw-medium">Share:</span>
                                <ul class="d-flex align-items-center gap-4">
                                    <li>
                                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('blog.show', $blog->slug)) }}"
                                            target="_blank"
                                            class="share-item icon-40px text-n100 text-xl bg-n20 hover-text-n0 box-style box-secondary2">
                                            <i class="ph-fill ph-facebook-logo"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('blog.show', $blog->slug)) }}&text={{ urlencode($blog->title) }}"
                                            target="_blank"
                                            class="share-item icon-40px text-n100 text-xl bg-n20 hover-text-n0 box-style box-secondary2">
                                            <i class="ph-fill ph-x-logo"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ urlencode(route('blog.show', $blog->slug)) }}&title={{ urlencode($blog->title) }}"
                                            target="_blank"
                                            class="share-item icon-40px text-n100 text-xl bg-n20 hover-text-n0 box-style box-secondary2">
                                            <i class="ph-fill ph-linkedin-logo"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="whatsapp://send?text={{ urlencode($blog->title . ' - ' . route('blog.show', $blog->slug)) }}"
                                            class="share-item icon-40px text-n100 text-xl bg-n20 hover-text-n0 box-style box-secondary2">
                                            <i class="ph-fill ph-whatsapp-logo"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <span class="d-block border-bottom border-n100-1 my-lg-10 my-md-8 my-6"></span>

                        <!-- Comments Section -->
                        <div class="comment-area mb-lg-10 mb-md-8 mb-6">
                            <h3 class="text-n100 mb-lg-6 mb-4">
                                {{ $blog->approvedComments->count() }}
                                Comment{{ $blog->approvedComments->count() != 1 ? 's' : '' }}
                            </h3>

                            @if(session('comment_success'))
                                <div class="alert alert-success mb-4">
                                    <i class="ph-fill ph-check-circle me-2"></i>
                                    {{ session('comment_success') }}
                                </div>
                            @endif

                            @if(session('comment_error'))
                                <div class="alert alert-danger mb-4">
                                    <i class="ph-fill ph-x-circle me-2"></i>
                                    {{ session('comment_error') }}
                                </div>
                            @endif

                            <div class="comment-wrapper d-grid gap-lg-6 gap-4">
                                @foreach($blog->approvedComments as $comment)
                                    <div class="single-comment d-grid gap-lg-4 gap-2" id="comment-{{ $comment->id }}">
                                        <div class="d-flex align-items-center justify-content-between gap-lg-4 gap-2 flex-wrap">
                                            <div class="d-flex align-items-center gap-lg-4 gap-2">
                                                <div class="commenter icon-100px">
                                                    <div
                                                        class="icon-100px bg-n20 d-flex align-items-center justify-content-center text-n100 fw-bold text-2xl rounded-circle">
                                                        {{ $comment->initials }}
                                                    </div>
                                                </div>
                                                <div class="d-grid gap-1">
                                                    <span class="text-n50 text-base fw-bold">{{ $comment->name }}</span>
                                                    <span class="text-n50 text-base fw-normal">
                                                        {{ $comment->created_at->format('F d, Y, \a\t g:i a') }}
                                                    </span>
                                                </div>
                                            </div>
                                            <button class="comment-replay-btn btn-secondary py-1 px-2 radius-4 fw-normal"
                                                onclick="toggleReplyForm({{ $comment->id }})">
                                                <span><i class="ph-fill ph-share-fat"></i></span> Reply
                                            </button>
                                        </div>

                                        <span class="text-n50 text-base fw-normal">
                                            {{ $comment->comment }}
                                        </span>

                                        <!-- Reply Form -->
                                        <div class="comment-replay-form" id="reply-form-{{ $comment->id }}"
                                            style="display: none;">
                                            <form action="{{ route('blog.comment.store', $blog->id) }}" method="POST"
                                                class="d-flex align-items-center gap-lg-4 gap-2 border border-n100-1 radius-4 overflow-hidden p-3">
                                                @csrf
                                                <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                                <input type="hidden" name="name" value="Guest Reply">
                                                <input type="hidden" name="email" value="guest@reply.com">

                                                <textarea class="comment-textarea w-100 border-0" name="comment"
                                                    placeholder="Write a reply..." required></textarea>

                                                <button class="comment-replay-submit btn-secondary py-1 px-2 radius-4 fw-normal"
                                                    type="submit">
                                                    <i class="ph-fill ph-paper-plane-right"></i>
                                                </button>
                                            </form>
                                        </div>

                                        <!-- Display Replies -->
                                        @if($comment->replies && $comment->replies->count() > 0)
                                            <div class="replies ms-lg-10 ms-5 mt-4 d-grid gap-4">
                                                @foreach($comment->replies as $reply)
                                                    <div class="single-comment d-grid gap-lg-4 gap-2 border-start border-3 ps-4">
                                                        <div class="d-flex align-items-center gap-lg-4 gap-2">
                                                            <div class="commenter icon-60px">
                                                                <div
                                                                    class="icon-60px bg-n20 d-flex align-items-center justify-content-center text-n100 fw-bold text-lg rounded-circle">
                                                                    {{ $reply->initials }}
                                                                </div>
                                                            </div>
                                                            <div class="d-grid gap-1">
                                                                <span class="text-n50 text-sm fw-bold">{{ $reply->name }}</span>
                                                                <span class="text-n50 text-sm fw-normal">
                                                                    {{ $reply->created_at->diffForHumans() }}
                                                                </span>
                                                            </div>
                                                        </div>
                                                        <span class="text-n50 text-sm fw-normal">
                                                            {{ $reply->comment }}
                                                        </span>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- Comment Form -->
                        <div class="comment-form">
                            <h3 class="text-n100 mb-lg-6 mb-4">Leave a comment</h3>
                            <form action="{{ route('blog.comment.store', $blog->id) }}" method="POST"
                                class="d-grid gap-lg-6 gap-4">
                                @csrf

                                <div class="d-lg-flex d-grid align-items-center justify-content-lg-between gap-lg-6 gap-4">
                                    <div class="w-100">
                                        <input type="text" name="name" placeholder="Your Name" value="{{ old('name') }}"
                                            class="px-xl-6 px-lg-4 px-3 py-lg-3 py-2 w-100 border border-n100-1 radius-4 focus-primary bg-n20 @error('name') is-invalid @enderror"
                                            required>
                                        @error('name')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="w-100">
                                        <input type="email" name="email" placeholder="Your Email" value="{{ old('email') }}"
                                            class="px-xl-6 px-lg-4 px-3 py-lg-3 py-2 w-100 border border-n100-1 radius-4 focus-primary bg-n20 @error('email') is-invalid @enderror"
                                            required>
                                        @error('email')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mb-lg-2 mb-1">
                                    <textarea name="comment"
                                        class="px-xl-6 px-lg-4 px-3 py-lg-3 py-2 w-100 border border-n100-1 radius-4 focus-primary bg-n20 @error('comment') is-invalid @enderror"
                                        rows="6" placeholder="Write a comment..." required>{{ old('comment') }}</textarea>
                                    @error('comment')
                                        <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit"
                                    class="py-lg-4 py-2 px-lg-8 px-md-6 px-4 text-n0 bg-n100 box-style box-secondary2">
                                    Post Comment
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- news and articles details section end -->

        <!-- related blogs section start -->
        @if($relatedBlogs && $relatedBlogs->count() > 0)
            <section class="related-news-and-articles-section px-xl-20 px-lg-10 px-sm-7 pb-120">
                <div class="container-fluid">
                    <div class="row g-6 justify-content-between align-items-end mb-lg-15 mb-md-10 mb-8">
                        <div class="col-lg-6 col-md-9">
                            <h2 class="text-animation-word display-four text-n100">
                                RELATED BLOGS
                            </h2>
                        </div>
                        <div class="col-auto">
                            <div class="text-center">
                                <a href="{{ route('blog.index') }}" class="btn-secondary radius-pill fw-medium text-n0">
                                    More Blogs
                                    <span class="icon">
                                        <i class="ph ph-arrow-up-right"></i>
                                        <i class="ph ph-arrow-up-right"></i>
                                    </span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="row g-6 news-and-articles-wrapper">
                        @foreach($relatedBlogs as $relatedBlog)
                            <div class="col-lg-4 col-xs-6">
                                <div class="news-and-articles-card position-relative">
                                    <div class="card-thumb mb-lg-6 mb-4">
                                        <img class="w-100" src="{{ asset('assets/uploads/blogs/' . $relatedBlog->banner_image) }}"
                                            alt="{{ $relatedBlog->title }}">
                                        <div class="overlay"></div>
                                    </div>
                                    <div class="card-body">
                                        <div class="post-info d-flex align-items-center mb-lg-4 mb-2 gap-1">
                                            @if($relatedBlog->category)
                                                <a href="{{ route('blog.category', $relatedBlog->category) }}"
                                                    class="text-n100 text-sm fw-normal hover-text-secondary2">
                                                    {{ $relatedBlog->category }}
                                                </a>
                                                <span class="text-secondary2 text-sm fw-normal">
                                                    <i class="ph-fill ph-dot"></i>
                                                </span>
                                            @endif
                                            <span class="text-n100 text-sm fw-normal">
                                                {{ \Carbon\Carbon::parse($relatedBlog->published_at)->format('M d, Y') }}
                                            </span>
                                        </div>
                                        <a href="{{ route('blog.show', $relatedBlog->slug) }}">
                                            <h4 class="post-title text-n100 mb-lg-6 mb-4 ch-35 hover-text-primary2">
                                                {{ Str::limit($relatedBlog->title, 60) }}
                                            </h4>
                                        </a>
                                        <a href="{{ route('blog.show', $relatedBlog->slug) }}"
                                            class="read-more-btn text-n100 fw-medium text-decoration-underline hover-text-secondary2">
                                            Read Article
                                        </a>
                                    </div>
                                    <div class="hit"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif
        <!-- related blogs section end -->



    </main>
    <!-- main end -->

    <script>
        // Toggle reply form visibility
        function toggleReplyForm(commentId) {
            const replyForm = document.getElementById('reply-form-' + commentId);
            if (replyForm) {
                replyForm.style.display = replyForm.style.display === 'none' ? 'block' : 'none';
            }
        }

        // Auto-hide alerts
        setTimeout(function () {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(() => alert.remove(), 500);
            });
        }, 5000);
    </script>

    <style>
        .blog-content {
            line-height: 1.8;
        }

        .blog-content h3 {
            margin-top: 2rem;
            margin-bottom: 1rem;
            color: var(--n100);
            font-weight: 600;
        }

        .blog-content p {
            margin-bottom: 1rem;
            color: var(--n50);
        }

        .blog-content ul,
        .blog-content ol {
            margin-bottom: 1rem;
            padding-left: 2rem;
        }

        .blog-content li {
            margin-bottom: 0.5rem;
            color: var(--n50);
        }

        .is-invalid {
            border-color: #dc3545 !important;
        }

        .alert {
            padding: 1rem;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
        }

        .alert-success {
            background-color: #d1e7dd;
            border: 1px solid #badbcc;
            color: #0f5132;
        }

        .alert-danger {
            background-color: #f8d7da;
            border: 1px solid #f5c2c7;
            color: #842029;
        }

        .comment-textarea {
            resize: vertical;
            min-height: 60px;
            outline: none;
        }

        .comment-textarea:focus {
            outline: none;
        }

        .replies {
            border-left-color: var(--secondary2);
        }
    </style>
@endsection