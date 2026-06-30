@extends("Layout.layout")

@php
    use Illuminate\Support\Str;

    $blogImage = !empty($blog->image)
        ? $blog->image
        : (!empty($blog->featured_image) ? $blog->featured_image : 'assets/images/blog/1.jpg');

    $blogDate = !empty($blog->date)
        ? \Carbon\Carbon::parse($blog->date)->format('F d, Y')
        : (!empty($blog->created_at) ? $blog->created_at->format('F d, Y') : '');

    $authorName = !empty($blog->author) ? $blog->author : 'Admin';

    $shareUrl = urlencode(url()->current());
    $shareText = urlencode($blog->title);
@endphp

@section("meta_title", $blog->meta_title ?? $blog->title)
@section("meta_description", $blog->meta_description ?? Str::limit(strip_tags($blog->content ?? ''), 160))

@section("Content")

<section class="blog_detail sm:mt-15 mt-10">
    <div class="container flex max-lg:flex-col gap-y-12">

        <div class="blog_content lg:pr-20">

            <span class="blog_cate txt-label">
                {{ $blog->category->name ?? 'Blog' }}
            </span>

            <h2 class="heading2 title mt-4">
                {{ $blog->title }}
            </h2>

            <div class="flex flex-wrap items-center gap-4 mt-4">
                <div class="date flex items-center gap-2">
                    <span class="ph ph-calendar-blank text-xl"></span>
                    <span class="blog_author caption1">{{ $blogDate }}</span>
                </div>

                <div class="line flex-shrink-0 w-px h-4 bg-outline"></div>

                <div class="date flex items-center gap-2">
                    <span class="ph ph-user text-xl"></span>
                    <span class="blog_date caption1">{{ $authorName }}</span>
                </div>
            </div>

            <div class="w-full aspect-[16/9] md:mt-10 mt-7">
                <img
                    src="{{ asset($blogImage) }}"
                    alt="{{ $blog->title }}"
                    class="blog_img h-full object-cover"
                />
            </div>

            <div class="blog-content-body md:mt-10 mt-7 body2">
                {!! $blog->content !!}
            </div>

            <div class="action flex flex-wrap items-center justify-between gap-5 md:mt-10 mt-7">

                <div class="list_tags flex flex-wrap items-center gap-3">
                    <span>Tag:</span>
                    <ul class="list flex flex-wrap items-center gap-3">
                        <li>
                            <a href="{{ route('Home.blogs') }}" class="block px-4 py-1.5 bg-surface caption1 duration-300 hover:bg-orange hover:text-white">
                                {{ $blog->category->name ?? 'Blog' }}
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="list_social flex items-center gap-3 flex-wrap">
                    <span>Share:</span>
                    <ul class="list flex flex-wrap items-center gap-3">

                        <li>
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" class="flex items-center justify-center w-10 h-10 rounded-full bg-surface duration-300 hover:bg-orange hover:text-white">
                                <span class="ph ph-facebook-logo text-xl"></span>
                            </a>
                        </li>

                        <li>
                            <a href="https://twitter.com/intent/tweet?url={{ $shareUrl }}&text={{ $shareText }}" target="_blank" class="flex items-center justify-center w-10 h-10 rounded-full bg-surface duration-300 hover:bg-orange hover:text-white">
                                <span class="ph ph-x-logo text-xl"></span>
                            </a>
                        </li>

                        <li>
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ $shareUrl }}&title={{ $shareText }}" target="_blank" class="flex items-center justify-center w-10 h-10 rounded-full bg-surface duration-300 hover:bg-orange hover:text-white">
                                <span class="ph ph-linkedin-logo text-xl"></span>
                            </a>
                        </li>

                    </ul>
                </div>

            </div>

        </div>

        <div class="blog_sidebar flex-shrink-0 lg:w-96 w-full h-fit">

            <div class="author">
                <div class="flex items-center gap-5">
                    <img
                        src="{{ asset('assets/images/team/team2.jpg') }}"
                        alt="{{ $authorName }}"
                        class="flex-shrink-0 w-[100px] h-[100px] rounded-full object-cover"
                    />

                    <div>
                        <h6 class="blog_author heading6">{{ $authorName }}</h6>
                        <span class="follower block mt-1 caption1 text-secondary">Author</span>
                        <a href="{{ route('Home.blogs') }}" class="button-main -small -border mt-2 inline-block">
                            View Blogs
                        </a>
                    </div>
                </div>

                <p class="desc text-secondary mt-5">
                    Read latest insights, helpful guides, and updates from our blog section.
                </p>
            </div>

            <div class="recent md:mt-10 mt-7">
                <h5 class="heading5">Recent Posts</h5>

                <ul class="recent_list mt-5">

                    @forelse($recent_posts as $recent)
                        @php
                            $recentImage = !empty($recent->image)
                                ? $recent->image
                                : (!empty($recent->featured_image) ? $recent->featured_image : 'assets/images/blog/1.jpg');

                            $recentDate = !empty($recent->date)
                                ? \Carbon\Carbon::parse($recent->date)->format('F d, Y')
                                : (!empty($recent->created_at) ? $recent->created_at->format('F d, Y') : '');
                        @endphp

                        <li class="blog_item flex items-center gap-6 mt-4 pt-4 border-t border-outline group">
                            <a href="{{ route('Home.blog_details', $recent->slug) }}" class="blog_thumb block flex-shrink-0 w-[90px] h-[90px] overflow-hidden">
                                <img
                                    src="{{ asset($recentImage) }}"
                                    alt="{{ $recent->title }}"
                                    class="blog_img h-full object-cover"
                                />
                            </a>

                            <div class="blog_info">
                                <span class="blog_date caption1 text-variant1">{{ $recentDate }}</span>

                                <a href="{{ route('Home.blog_details', $recent->slug) }}" class="blog_name mt-1 txt-button line-clamp-3 duration-300 group-hover:text-orange">
                                    {{ $recent->title }}
                                </a>
                            </div>
                        </li>

                    @empty
                        <li>
                            <p class="caption1 text-secondary">No recent posts found.</p>
                        </li>
                    @endforelse

                </ul>
            </div>

            <div class="filter_tag md:mt-10 mt-7">
                <h5 class="heading5">Popular Tag</h5>

                <ul class="tag_list menu_tab flex items-center flex-wrap gap-3 mt-5" role="tablist">
                    <li role="presentation">
                        <a href="{{ route('Home.blogs') }}" class="tab_btn tab_btn_fill px-4 py-1.5 caption1 capitalize bg-surface border border-transparent duration-300 hover:border-black">
                            Blog
                        </a>
                    </li>

                    @if(!empty($blog->category))
                        <li role="presentation">
                            <a href="{{ route('Home.blogs') }}" class="tab_btn tab_btn_fill px-4 py-1.5 caption1 capitalize bg-surface border border-transparent duration-300 hover:border-black">
                                {{ $blog->category->name }}
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

        </div>

    </div>
</section>

<section class="section blog sm:py-25 py-15">
    <div class="container">
        <h3 class="section_tit mt-4 heading3">Related Articles</h3>
        <p class="section_desc mt-3 body2 text-variant1">
            Explore more useful articles and latest updates from our blog.
        </p>

        <ul class="blog_list grid lg:grid-cols-3 gap-7.5 w-full lg:mt-12 mt-9">

            @forelse($recent_posts->take(3) as $related)
                @php
                    $relatedImage = !empty($related->image)
                        ? $related->image
                        : (!empty($related->featured_image) ? $related->featured_image : 'assets/images/blog/1.jpg');

                    $relatedDate = !empty($related->date)
                        ? \Carbon\Carbon::parse($related->date)->format('F d, Y')
                        : (!empty($related->created_at) ? $related->created_at->format('F d, Y') : '');
                @endphp

                <li class="blog_item flex flex-col gap-6">
                    <a href="{{ route('Home.blog_details', $related->slug) }}" class="blog_thumb block overflow-hidden group">
                        <img
                            src="{{ asset($relatedImage) }}"
                            class="duration-400 group-hover:scale-110"
                            alt="{{ $related->title }}"
                        >
                    </a>

                    <div class="blog_info">
                        <div class="flex items-center gap-3 txt-label text-variant1">
                            <span class="blog_date">{{ $relatedDate }}</span>
                            <span class="flex-shrink-0 w-px h-3 bg-outline"></span>
                            <a href="{{ route('Home.blogs') }}" class="blog_cate duration-300 hover:underline hover:text-black">
                                {{ $related->category->name ?? 'Blog' }}
                            </a>
                        </div>

                        <a href="{{ route('Home.blog_details', $related->slug) }}" class="blog_tit mt-3 line-clamp-3 heading5 duration-300 hover:text-orange">
                            {{ $related->title }}
                        </a>
                    </div>
                </li>

            @empty
                <li>
                    <p class="body2 text-variant1">No related articles found.</p>
                </li>
            @endforelse

        </ul>
    </div>
</section>

<style>
    .blog-content-body {
        color: #444;
        line-height: 1.8;
    }

    .blog-content-body p {
        margin-top: 12px;
    }

    .blog-content-body h1,
    .blog-content-body h2,
    .blog-content-body h3,
    .blog-content-body h4,
    .blog-content-body h5,
    .blog-content-body h6 {
        margin-top: 28px;
        margin-bottom: 14px;
        font-weight: 700;
        color: #111;
    }

    .blog-content-body img {
        max-width: 100%;
        height: auto;
        margin: 25px 0;
        object-fit: cover;
    }

    .blog-content-body ul,
    .blog-content-body ol {
        margin-top: 16px;
        padding-left: 24px;
    }

    .blog-content-body li {
        margin-bottom: 8px;
    }
    .blog-content-body hr {
    display: none !important;
}
</style>

@endsection
