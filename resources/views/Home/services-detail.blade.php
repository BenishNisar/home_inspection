@extends("Layout.layout")
@section("Content")

   <!-- BREADCRUMB -->
    <section class="section breadcrumb flex items-center h-[320px] relative">
        <div class="absolute top-0 left-0 w-full h-full pointer-events-none breadcrumb_bg">
            <img src="./assets/images/breadcrumb/services.jpg" alt="Our Services" class="object-cover h-full">
        </div>
        <div class="container relative text-white">
            <ul class="flex items-center gap-1 breadcrumb_nav animate">
                <li class="flex items-center">
                    <a href="index.html" class="duration-300 breadcrumb_link caption1 hover:underline">Home</a>
                </li>
                <li class="flex items-center">
                    <span class="text-xs ph ph-caret-right"></span>
                    <a href="our-services.html" class="pl-1 duration-300 breadcrumb_link caption1 hover:underline">Services</a>
                </li>
                <li class="flex items-center">
                    <span class="text-xs opacity-50 ph ph-caret-right"></span>
                    <a href="#!" class="pl-1 opacity-50 breadcrumb_link caption1">Plumbing</a>
                </li>
            </ul>
            <h2 class="mt-3 section_tit heading2 animate" style="--i: 2">Our Services</h2>
        </div>
    </section>
    <!-- SERVICES -->
    <section class="section services sm:py-25 py-15">
        <div class="container flex gap-16 max-lg:flex-col-reverse xl:gap-25">
            <div class="flex-shrink-0 w-full services_sidebar xl:w-96 lg:w-80">
                <ul class="flex flex-col gap-7">
                    <li>
                        <a href="services-detail.html" class="duration-300 has_line heading5 text-variant1 hover:text-orange">Renovation Services</a>
                    </li>
                    <li>
                        <a href="services-detail.html" class="duration-300 has_line heading5 text-variant1 hover:text-orange">Electrical Services</a>
                    </li>
                    <li>
                        <a href="services-detail.html" class="duration-300 has_line heading5 text-variant1 hover:text-orange active">Plumbing Services</a>
                    </li>
                    <li>
                        <a href="services-detail.html" class="duration-300 has_line heading5 text-variant1 hover:text-orange">HVAC Services</a>
                    </li>
                    <li>
                        <a href="services-detail.html" class="duration-300 has_line heading5 text-variant1 hover:text-orange">Painting Services</a>
                    </li>
                    <li>
                        <a href="services-detail.html" class="duration-300 has_line heading5 text-variant1 hover:text-orange">Roofing Services</a>
                    </li>
                </ul>
                <div class="mt-10 services_benefit bg-surface">
                    <h5 class="w-full px-10 py-4 text-center text-white services_benefit_heading bg-dark heading5">Why Our Customers Choose Us?</h5>
                    <ul class="grid grid-cols-1 py-5 services_benefit_list xs:max-lg:grid-cols-2">
                        <li class="flex flex-col items-center gap-4 py-5 services_benefit_item">
                            <span class="text-5xl services_benefit_icon icon-pencil duration-400"></span>
                            <h6 class="heading6">Customized Solutions</h6>
                        </li>
                        <li class="flex flex-col items-center gap-4 py-5 services_benefit_item">
                            <span class="text-5xl services_benefit_icon icon-timer duration-400"></span>
                            <h6 class="heading6">Timely Response</h6>
                        </li>
                        <li class="flex flex-col items-center gap-4 py-5 services_benefit_item">
                            <span class="text-5xl services_benefit_icon icon-reward duration-400"></span>
                            <h6 class="heading6">High Quality Products</h6>
                        </li>
                        <li class="flex flex-col items-center gap-4 py-5 services_benefit_item">
                            <span class="text-5xl services_benefit_icon icon-hand-coin duration-400"></span>
                            <h6 class="heading6">Transparent Pricing</h6>
                        </li>
                    </ul>
                </div>
            </div>
            {{-- <div class="w-full services_detail">
                <div class="services_detail_thumb">
                    <img src="./assets/images/services/detail/bg_thumb.jpg" alt="About Our Plumbing Services">
                </div>
                <h4 class="mt-10 section_title heading4">About Our Plumbing Services</h4>
                <p class="mt-4 section_desc body2 text-variant1">At Hadiman, we offer expert plumbing services for maintenance, repairs, and installations. Our licensed plumbers ensure efficient, reliable water systems with minimal disruption. Whether fixing leaks or handling complex installations, we provide long-lasting solutions to keep your plumbing in top shape.</p>
                <ul class="flex flex-col gap-4 mt-4 services_feature_list">
                    <li class="flex gap-3 services_feature_item">
                        <span class="ph ph-check mt-0.5 text-orange text-2xl"></span>
                        <p class="body2"><strong class="font-bold">Routine Maintenance:</strong> Keep your plumbing running smoothly with our scheduled maintenance plans, designed to prevent future problems before they start.</p>
                    </li>
                    <li class="flex gap-3 services_feature_item">
                        <span class="ph ph-check mt-0.5 text-orange text-2xl"></span>
                        <p class="body2"><strong class="font-bold">Emergency Repairs:</strong> When unexpected issues arise, our rapid response team is available 24/7 to fix leaks, blockages, and other urgent plumbing concerns.</p>
                    </li>
                    <li class="flex gap-3 services_feature_item">
                        <span class="ph ph-check mt-0.5 text-orange text-2xl"></span>
                        <p class="body2"><strong class="font-bold">Expert Installations:</strong> Need new pipes, fixtures, or systems? We handle all types of plumbing installations with precision, ensuring optimal performance and longevity.</p>
                    </li>
                    <li class="flex gap-3 services_feature_item">
                        <span class="ph ph-check mt-0.5 text-orange text-2xl"></span>
                        <p class="body2"><strong class="font-bold">Advanced Solutions:</strong> For complex plumbing needs, including sewer line work or water heater services, our specialized expertise ensures effective, long-lasting fixes.</p>
                    </li>
                </ul>
                <ul class="services_detail_img grid xs:grid-cols-2 gap-7.5 mt-10">
                    <li>
                        <img src="./assets/images/services/detail/bg_list1.jpg" alt="bg_list1">
                    </li>
                    <li>
                        <img src="./assets/images/services/detail/bg_list2.jpg" alt="bg_list2">
                    </li>
                </ul>
            </div> --}}
<div class="w-full services_detail">
    <div class="services_detail_thumb">
        <img src="{{ asset($service->image) }}" alt="{{ $service->title }}">
    </div>

    <h4 class="mt-10 section_title heading4">
        {{ $service->title }}
    </h4>

    <div class="mt-4 section_desc body2 text-variant1">
        {!! $service->description !!}
    </div>
</div>


        </div>
    </section>

<!-- SERVICES -->


@endsection
