@extends("Layout.layout")

@php
    use Illuminate\Support\Str;
@endphp

@section("Content")

<section class="section breadcrumb flex items-center h-[320px] relative">
    <div class="breadcrumb_bg absolute top-0 left-0 w-full h-full pointer-events-none">
        <img src="{{ asset('assets/images/breadcrumb/blog.jpg') }}" alt="Blog Grid" class="h-full object-cover">
    </div>

    <div class="container relative text-white">
        <ul class="breadcrumb_nav flex items-center gap-1 animate">
            <li class="flex items-center">
                <a href="{{ url('/') }}" class="breadcrumb_link caption1 duration-300 hover:underline">Home</a>
            </li>
            <li class="flex items-center">
                <span class="ph ph-caret-right text-xs opacity-50"></span>
                <a href="#!" class="breadcrumb_link pl-1 caption1 opacity-50">Blog</a>
            </li>
        </ul>

        <h2 class="section_tit mt-3 heading2 animate" style="--i: 2">Blog Grid</h2>
    </div>
</section>

<section class="section blog sm:py-25 py-15">
    <h3 class="blind">Blog</h3>

    <div class="container flex flex-col items-center gap-10">

        <ul class="blog_list grid xl:grid-cols-3 sm:grid-cols-2 gap-7.5 gap-y-10">

            @forelse($blogs as $blog)
                <li class="blog_item">

                    <a href="{{ route('Home.blog_details', $blog->slug) }}" class="blog_thumb block overflow-hidden group">
                        <img
                            src="{{ !empty($blog->image) ? asset($blog->image) : (!empty($blog->featured_image) ? asset($blog->featured_image) : asset('assets/images/blog/1.jpg')) }}"
                            alt="{{ $blog->title }}"
                            class="blog_img duration-400 group-hover:scale-110"
                        />
                    </a>

                    <div class="blog_info mt-5">

                        <div class="flex flex-wrap items-center gap-3 txt-label text-variant1">
                            <span class="blog_date">
                                @if(!empty($blog->date))
                                    {{ \Carbon\Carbon::parse($blog->date)->format('F d, Y') }}
                                @elseif(!empty($blog->created_at))
                                    {{ $blog->created_at->format('F d, Y') }}
                                @endif
                            </span>

                            <span class="flex-shrink-0 w-px h-3 bg-outline"></span>

                            <a href="#!" class="blog_cate duration-300 hover:underline hover:text-black">
                                {{ $blog->category->name ?? 'Blog' }}
                            </a>
                        </div>

                        <a href="{{ route('Home.blog_details', $blog->slug) }}" class="block">
                            <strong class="blog_title mt-4 heading5 line-clamp-2 hover:underline">
                                {{ $blog->title }}
                            </strong>

                            <p class="blog_desc mt-5 line-clamp-3 text-variant1">
                                {{ Str::limit(strip_tags($blog->description ?? $blog->short_description ?? $blog->content ?? ''), 160) }}
                            </p>
                        </a>

                    </div>
                </li>
            @empty
                <li class="col-span-full text-center">
                    <p class="text-variant1">No blogs found.</p>
                </li>
            @endforelse

        </ul>

        @if($blogs->hasPages())
            <div class="pagination_list menu_tab flex items-center gap-2 w-full md:mt-10 mt-7">
                {{ $blogs->links() }}
            </div>
        @endif

    </div>
</section>

@endsection
