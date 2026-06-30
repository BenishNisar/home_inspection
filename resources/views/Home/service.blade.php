
@extends("Layout.layout")
@section("Content")



<!-- BREADCRUMB -->
    <section class="section breadcrumb flex items-center h-[320px] relative">

        <div class="breadcrumb_bg absolute top-0 left-0 w-full h-full pointer-events-none">
            <img src="./assets/images/breadcrumb/services.jpg" alt="Our Services" class="h-full object-cover">
        </div>
        <div class="container relative text-white">
            <ul class="breadcrumb_nav flex items-center gap-1 animate">
                <li class="flex items-center">
                    <a href="index.html" class="breadcrumb_link caption1 duration-300 hover:underline">Home</a>
                </li>
                <li class="flex items-center">
                    <span class="ph ph-caret-right text-xs opacity-50"></span>
                    <a href="#!" class="breadcrumb_link pl-1 caption1 opacity-50">Services</a>
                </li>
            </ul>
            <h2 class="section_tit mt-3 heading2 animate" style="--i: 2">Our Services</h2>
        </div>
    </section>
    <!-- SERVICES -->
    <section class="section services sm:py-25 py-15">
        <div class="container flex flex-col items-center">
            <span class="section_tag tag animate">What We Do?</span>
            <h3 class="section_title heading3 mt-4 text-center animate">Our Service That We Offer</h3>
            <p class="section_desc lg:mt-5 mt-3 body2 text-variant1 text-center animate">We pride ourselves on delivering consistent,
                high-quality services that you can depend on. Whether it’s a small fix or a large-scale renovation</p>
            {{-- <ul class="services_list grid xl:grid-cols-3 md:grid-cols-2 lg:gap-7.5 gap-6 lg:mt-12 mt-9">
                <li class="services_item animate" style="--i: 1">
                    <a href="services-detail.html" class="services_link flex h-full bg-surface group">
                        <span
                            class="services_icon flex items-center justify-center flex-shrink-0 w-[5.75rem] h-[5.75rem] border-r-[0.75rem] border-b-[0.75rem] border-white bg-surface duration-500 group-hover:bg-black group-hover:text-white">
                            <span class="icon-wrench-house text-5xl"></span>
                        </span>
                        <div class="services_info p-7">
                            <strong class="services_name heading5">Renovation Services</strong>
                            <p class="services_desc mt-4 text-variant1">Transform your home with our professional
                                renovation services. Whether it’s a kitchen remodel, bathroom upgrade, or a complete
                                home makeover, we bring creativity and expertise to every project.</p>
                            <span class="flex items-center gap-2 mt-4 duration-300 group-hover:text-orange">
                                <span class="border-b-2 underline-offset-2 txt-button">Learn More</span>
                                <span class="ph-bold ph-arrow-up-right text-2xl"></span>
                            </span>
                        </div>
                    </a>
                </li>
                <li class="services_item animate" style="--i: 2">
                    <a href="services-detail.html" class="services_link flex h-full bg-surface group">
                        <span
                            class="services_icon flex items-center justify-center flex-shrink-0 w-[5.75rem] h-[5.75rem] border-r-[0.75rem] border-b-[0.75rem] border-white bg-surface duration-500 group-hover:bg-black group-hover:text-white">
                            <span class="icon-electrical text-5xl"></span>
                        </span>
                        <div class="services_info p-7">
                            <strong class="services_name heading5">Electrical Services</strong>
                            <p class="services_desc mt-4 text-variant1">Our licensed electricians provide safe, reliable
                                electrical services, including installations, repairs, upgrades, and full system
                                troubleshooting to ensure your home’s electrical safety.</p>
                            <span class="flex items-center gap-2 mt-4 duration-300 group-hover:text-orange">
                                <span class="border-b-2 underline-offset-2 txt-button">Learn More</span>
                                <span class="ph-bold ph-arrow-up-right text-2xl"></span>
                            </span>
                        </div>
                    </a>
                </li>
                <li class="services_item animate" style="--i: 3">
                    <a href="services-detail.html" class="services_link flex h-full bg-surface group">
                        <span
                            class="services_icon flex items-center justify-center flex-shrink-0 w-[5.75rem] h-[5.75rem] border-r-[0.75rem] border-b-[0.75rem] border-white bg-surface duration-500 group-hover:bg-black group-hover:text-white">
                            <span class="icon-pipe text-5xl"></span>
                        </span>
                        <div class="services_info p-7">
                            <strong class="services_name heading5">Plumbing Services</strong>
                            <p class="services_desc mt-4 text-variant1">From fixing leaks to installing new fixtures,
                                our experienced plumbers handle all types of plumbing repairs and installations. We
                                ensure efficient and long-lasting solutions for your home.</p>
                            <span class="flex items-center gap-2 mt-4 duration-300 group-hover:text-orange">
                                <span class="border-b-2 underline-offset-2 txt-button">Learn More</span>
                                <span class="ph-bold ph-arrow-up-right text-2xl"></span>
                            </span>
                        </div>
                    </a>
                </li>
                <li class="services_item animate" style="--i: 4">
                    <a href="services-detail.html" class="services_link flex h-full bg-surface group">
                        <span
                            class="services_icon flex items-center justify-center flex-shrink-0 w-[5.75rem] h-[5.75rem] border-r-[0.75rem] border-b-[0.75rem] border-white bg-surface duration-500 group-hover:bg-black group-hover:text-white">
                            <span class="icon-air text-5xl"></span>
                        </span>
                        <div class="services_info p-7">
                            <strong class="services_name heading5">HVAC Services</strong>
                            <p class="services_desc mt-4 text-variant1">Stay comfortable year-round with our HVAC
                                installation, repair, and maintenance. We provide energy-efficient solutions to keep
                                your home cool in summer, warm in winter.</p>
                            <span class="flex items-center gap-2 mt-4 duration-300 group-hover:text-orange">
                                <span class="border-b-2 underline-offset-2 txt-button">Learn More</span>
                                <span class="ph-bold ph-arrow-up-right text-2xl"></span>
                            </span>
                        </div>
                    </a>
                </li>
                <li class="services_item animate" style="--i: 5">
                    <a href="services-detail.html" class="services_link flex h-full bg-surface group">
                        <span
                            class="services_icon flex items-center justify-center flex-shrink-0 w-[5.75rem] h-[5.75rem] border-r-[0.75rem] border-b-[0.75rem] border-white bg-surface duration-500 group-hover:bg-black group-hover:text-white">
                            <span class="icon-paint text-5xl"></span>
                        </span>
                        <div class="services_info p-7">
                            <strong class="services_name heading5">Painting and Drywall</strong>
                            <p class="services_desc mt-4 text-variant1">Refresh your home with our professional painting
                                and drywall services, delivering high-quality finishes for both interiors and exteriors,
                                tailored to your design preferences and style.</p>
                            <span class="flex items-center gap-2 mt-4 duration-300 group-hover:text-orange">
                                <span class="border-b-2 underline-offset-2 txt-button">Learn More</span>
                                <span class="ph-bold ph-arrow-up-right text-2xl"></span>
                            </span>
                        </div>
                    </a>
                </li>
                <li class="services_item animate" style="--i: 6">
                    <a href="services-detail.html" class="services_link flex h-full bg-surface group">
                        <span
                            class="services_icon flex items-center justify-center flex-shrink-0 w-[5.75rem] h-[5.75rem] border-r-[0.75rem] border-b-[0.75rem] border-white bg-surface duration-500 group-hover:bg-black group-hover:text-white">
                            <span class="icon-roof text-5xl"></span>
                        </span>
                        <div class="services_info p-7">
                            <strong class="services_name heading5">Roofing Services</strong>
                            <p class="services_desc mt-4 text-variant1">Enhance your home’s protection and curb appeal
                                with our expert roofing services, including new installations, leak repairs,
                                replacements, and inspections to keep your roof in top condition.</p>
                            <span class="flex items-center gap-2 mt-4 duration-300 group-hover:text-orange">
                                <span class="border-b-2 underline-offset-2 txt-button">Learn More</span>
                                <span class="ph-bold ph-arrow-up-right text-2xl"></span>
                            </span>
                        </div>
                    </a>
                </li>
            </ul> --}}
            <ul class="services_list grid xl:grid-cols-3 md:grid-cols-2 lg:gap-7.5 gap-6 lg:mt-12 mt-9">

    @forelse($services as $index => $service)
        <li class="services_item animate" style="--i: {{ $index + 1 }}">
            <a href="{{ route('Home.services.show', $service->slug) }}" class="services_link flex h-full bg-surface group">
                <span
                    class="services_icon flex items-center justify-center flex-shrink-0 w-[5.75rem] h-[5.75rem] border-r-[0.75rem] border-b-[0.75rem] border-white bg-surface duration-500 group-hover:bg-black group-hover:text-white">
                    <span class="icon-wrench-house text-5xl"></span>
                </span>

                <div class="services_info p-7">
                    <strong class="services_name heading5">
                        {{ $service->title }}
                    </strong>

                    <p class="services_desc mt-4 text-variant1">
                        {{ \Illuminate\Support\Str::limit(strip_tags($service->description), 150) }}
                    </p>

                    <span class="flex items-center gap-2 mt-4 duration-300 group-hover:text-orange">
                        <span class="border-b-2 underline-offset-2 txt-button">Learn More</span>
                        <span class="ph-bold ph-arrow-up-right text-2xl"></span>
                    </span>
                </div>
            </a>
        </li>
    @empty
        <li class="col-span-3 text-center">
            No services found.
        </li>
    @endforelse

</ul>
        </div>
    </section>
    <!-- TESTIMONIALS -->
    <section class="section testimonials sm:py-25 py-15 bg-surface">
        <div class="container flex max-lg:flex-col xl:gap-20 gap-10 gap-y-8">
            <div class="flex-shrink-0 lg:w-[30%] sm:w-2/3 w-full">
                <span class="section_tag tag bg-orange animate">Testimonials</span>
                <h3 class="section_tit mt-4 heading3 animate">What Our Clients Are Saying?</h3>
                <p class="section_desc lg:mt-5 mt-3 body2 text-variant1 animate">Hear from our satisfied clients who trust us for top-quality service, reliable results, and exceptional customer care on every project.</p>
            </div>
            <div class="testimonials_content overflow-hidden w-full xl:pl-20 lg:pl-10 lg:border-l border-outline animate animate_left" style="--i: 1">
                <div class="testimonials_swiper_three swiper w-full">
                    <ul class="swiper-wrapper">
                        <li class="testimonials_item swiper-slide">
                            <ul class="rating flex">
                                <li class="ph-fill ph-star text-xl"></li>
                                <li class="ph-fill ph-star text-xl"></li>
                                <li class="ph-fill ph-star text-xl"></li>
                                <li class="ph-fill ph-star text-xl"></li>
                                <li class="ph-fill ph-star text-xl"></li>
                            </ul>
                            <p class="testimonials_desc mt-4 text-3xl font-bold line-clamp-4">"I was so impressed with the HVAC installation. The technicians were on time, explained everything clearly, left no mess behind. The new system works flawlessly, and my home is much more comfortable.”</p>
                            <div class="flex items-center gap-4 mt-8">
                                <div class="testimonials_img flex-shrink-0 overflow-hidden w-15 h-15 rounded-full">
                                    <img src="./assets/images/team/team1.jpg" class="h-full object-cover" alt="Guy Hawkins">
                                </div>
                                <div class="testimonials_author">
                                    <strong class="testimonials_name heading6">Guy Hawkins</strong>
                                    <span class="testimonials_address block mt-1 text-variant1">New York, USA</span>
                                </div>
                            </div>
                        </li>
                        <li class="testimonials_item swiper-slide">
                            <ul class="rating flex">
                                <li class="ph-fill ph-star text-xl"></li>
                                <li class="ph-fill ph-star text-xl"></li>
                                <li class="ph-fill ph-star text-xl"></li>
                                <li class="ph-fill ph-star text-xl"></li>
                                <li class="ph-fill ph-star text-xl"></li>
                            </ul>
                            <p class="testimonials_desc mt-4 text-3xl font-bold line-clamp-4">“Outstanding plumbing service! The plumbing has been perfect ever since. The HVAC repair team did an amazing job! Excellent electrical work done and left the place spotless, explained everything clearly.”</p>
                            <div class="flex items-center gap-4 mt-8">
                                <div class="testimonials_img flex-shrink-0 overflow-hidden w-15 h-15 rounded-full">
                                    <img src="./assets/images/team/team3.jpg" class="h-full object-cover" alt="Christina Bella">
                                </div>
                                <div class="testimonials_author">
                                    <strong class="testimonials_name heading6">Christina Bella</strong>
                                    <span class="testimonials_address block mt-1 text-variant1">Madrid, Spain</span>
                                </div>
                            </div>
                        </li>
                        <li class="testimonials_item swiper-slide">
                            <ul class="rating flex">
                                <li class="ph-fill ph-star text-xl"></li>
                                <li class="ph-fill ph-star text-xl"></li>
                                <li class="ph-fill ph-star text-xl"></li>
                                <li class="ph-fill ph-star text-xl"></li>
                                <li class="ph-fill ph-star text-xl text-variant2"></li>
                            </ul>
                            <p class="testimonials_desc mt-4 text-3xl font-bold line-clamp-4">“The HVAC repair team did an amazing job! They were efficient, courteous, and ensured everything was working perfectly before leaving. It’s refreshing to see such dedication to quality and customer satisfaction.”
                            </p>
                            <div class="flex items-center gap-4 mt-8">
                                <div class="testimonials_img flex-shrink-0 overflow-hidden w-15 h-15 rounded-full">
                                    <img src="./assets/images/team/team2.jpg" class="h-full object-cover" alt="Peter Parker">
                                </div>
                                <div class="testimonials_author">
                                    <strong class="testimonials_name heading6">Peter Parker</strong>
                                    <span class="testimonials_address block mt-1 text-variant1">California, USA</span>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
                <div class="swiper-pagination relative mt-8 text-left"></div>
            </div>
        </div>
    </section>
    <!-- FORM REQUEST -->
    <section class="section form_request sm:pb-25 pb-15">
        <div class="form_request_banner cta style-three relative">
            <div class="container flex flex-col items-center relative sm:pt-25 pt-15 pb-[16.25rem] text-white">
                <button class="btn_play js_btn_open_popup inline-flex items-center justify-center w-18 h-18 rounded-full bg-orange duration-400 hover:bg-white hover:text-black" data-popup="popup_video">
                    <span class="ph-fill ph-play text-3xl"></span>
                    <span class="blind">button play video</span>
                </button>
                <strong class="block mt-10 heading6 text-center animate">Not Sure Where to Begin?</strong>
                <h3 class="section_tit sm:w-2/3 mt-3 heading2 text-center animate">Get Quick, Reliable Air Conditioning Solutions Today.</h3>
            </div>
        </div>
        <div class="container -mt-[12.5rem]">
            <div class="relative sm:w-[83%] mx-auto bg-white box_shadow_sm">
                <div class="form_request_form relative xl:w-[52%] sm:p-12 p-8">
                    <h4 class="heading4 animate">Request A Quote</h4>
                    <p class="mt-3 text-variant1 animate">We’ll work with you for a customized cleaning plan that meets your needs and fits your budget.</p>
                    <form class="form grid sm:grid-cols-2 grid-cols-1 gap-5 w-full mt-6">
                        <div class="form_group w-full animate" style="--i: 1">
                            <input type="text" name="name" class="form_input w-full py-3 px-4 border border-outline rounded" placeholder="Your Name" required>
                        </div>
                        <div class="form_group w-full animate" style="--i: 2">
                            <input type="tel" name="phone" pattern="\d*" class="form_input w-full py-3 px-4 border border-outline rounded" placeholder="Phone Number" required>
                        </div>
                        <div class="form_group w-full animate" style="--i: 3">
                            <input type="email" name="email" class="form_input w-full py-3 px-4 border border-outline rounded" placeholder="Email Address" required>
                        </div>
                        <div class="form_group form_select w-full animate" style="--i: 4">
                            <select name="services" class="w-full py-3 px-4 border border-outline rounded" required>
                                <option selected disabled value>Choose Services</option>
                                <option value="HVAC Maintenance">HVAC Maintenance</option>
                                <option value="AC Installation">AC Installation</option>
                                <option value="Heating Repair">Heating Repair</option>
                                <option value="Emergency Repair">Emergency Repair</option>
                            </select>
                            <span class="ph ph-caret-down arrow_down text-xl"></span>
                        </div>
                        <div class="form_group sm:col-span-2 w-full animate" style="--i: 5">
                            <textarea name="message" class="form_input w-full py-3 px-4 border border-outline rounded" rows="3" placeholder="Your Mesage" required></textarea>
                        </div>
                        <div class="form_group sm:col-span-2 mt-1 w-full animate" style="--i: 6">
                            <button type="submit" class="btn w-full bg-orange text-center">Make An Appointment</button>
                        </div>
                    </form>
                </div>
                <div class="form_request_img overflow-hidden absolute top-0 right-0 w-[48%] h-full max-xl:hidden group animate animate_left">
                    <img src="./assets/images/components/form_request_img3.jpg" class="h-full object-cover duration-400 group-hover:scale-110" alt="Request A Quote">
                </div>
            </div>
        </div>
    </section>
    <!-- FAQS -->
    <section class="section faqs sm:pb-25 pb-15">
        <div class="container flex flex-col items-center">
            <span class="section_tag tag animate">FAQs</span>
            <h3 class="section_title heading3 mt-4 text-center animate">Frequently Asked Questions</h3>
            <p class="section_desc lg:mt-5 mt-3 body2 text-variant1 text-center animate">Get Answers to Common Questions About Our Services and How We Work</p>
            <ul class="faqs_list sm:w-5/6 w-full lg:mt-12 mt-9 border border-outline">
                <li class="faqs_item py-5 px-6 border-b border-outline animate">
                    <button class="faqs_btn heading flex items-center justify-between gap-4 w-full">
                        <strong class="title heading5 text-left">What areas do you serve?</strong>
                        <span class="icon_arrow">
                            <span class="icon_arrow_plus ph ph-plus text-2xl duration-400"></span>
                            <span class="icon_arrow_minus ph ph-minus text-2xl duration-400 hidden"></span>
                        </span>
                    </button>
                    <div class="answer mt-4">
                        <p class="text-variant1">We provide services across multiple regions, ensuring that our expert team is readily available to meet your needs. Contact us to see if we cover your specific location.</p>
                    </div>
                </li>
                <li class="faqs_item py-5 px-6 border-b border-outline animate">
                    <button class="faqs_btn heading flex items-center justify-between gap-4 w-full">
                        <strong class="title heading5 text-left">Are your technicians licensed?</strong>
                        <span class="icon_arrow">
                            <span class="icon_arrow_plus ph ph-plus text-2xl duration-400"></span>
                            <span class="icon_arrow_minus ph ph-minus text-2xl duration-400 hidden"></span>
                        </span>
                    </button>
                    <div class="answer mt-4">
                        <p class="text-variant1">Yes, all our technicians are fully licensed and certified in their respective fields. We ensure they undergo regular training to stay updated with industry standards.</p>
                    </div>
                </li>
                <li class="faqs_item py-5 px-6 border-b border-outline animate">
                    <button class="faqs_btn heading flex items-center justify-between gap-4 w-full">
                        <strong class="title heading5 text-left">What should I expect during a service visit?</strong>
                        <span class="icon_arrow">
                            <span class="icon_arrow_plus ph ph-plus text-2xl duration-400"></span>
                            <span class="icon_arrow_minus ph ph-minus text-2xl duration-400 hidden"></span>
                        </span>
                    </button>
                    <div class="answer mt-4">
                        <p class="text-variant1">During a service visit, our friendly technician will assess the problem, explain the necessary work, and provide you with a clear plan of action. We strive to deliver efficient and respectful service.</p>
                    </div>
                </li>
                <li class="faqs_item py-5 px-6 border-b border-outline animate">
                    <button class="faqs_btn heading flex items-center justify-between gap-4 w-full">
                        <strong class="title heading5 text-left">Do you offer free estimates?</strong>
                        <span class="icon_arrow">
                            <span class="icon_arrow_plus ph ph-plus text-2xl duration-400"></span>
                            <span class="icon_arrow_minus ph ph-minus text-2xl duration-400 hidden"></span>
                        </span>
                    </button>
                    <div class="answer mt-4">
                        <p class="text-variant1">Absolutely! We offer complimentary estimates to help you make informed decisions. Our team will evaluate your requirements and provide a transparent, no-obligation quote.</p>
                    </div>
                </li>
                <li class="faqs_item py-5 px-6 border-b border-outline animate">
                    <button class="faqs_btn heading flex items-center justify-between gap-4 w-full">
                        <strong class="title heading5 text-left">How do I know which service I need?</strong>
                        <span class="icon_arrow">
                            <span class="icon_arrow_plus ph ph-plus text-2xl duration-400"></span>
                            <span class="icon_arrow_minus ph ph-minus text-2xl duration-400 hidden"></span>
                        </span>
                    </button>
                    <div class="answer mt-4">
                        <p class="text-variant1">Our knowledgeable staff can guide you through your options based on your situation. Feel free to contact us, and we'll help identify the right service for your needs.</p>
                    </div>
                </li>
            </ul>
        </div>
    </section>

@endsection
