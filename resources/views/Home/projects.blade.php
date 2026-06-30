@extends("Layout.layout")
@section("Content")


<!-- BREADCRUMB -->
    <section class="section breadcrumb flex items-center h-[320px] relative">
        <div class="breadcrumb_bg absolute top-0 left-0 w-full h-full pointer-events-none">
            <img src="./assets/images/breadcrumb/projects.jpg" alt="Completed Projects" class="h-full object-cover">
        </div>
        <div class="container relative text-white">
            <ul class="breadcrumb_nav flex items-center gap-1 animate">
                <li class="flex items-center">
                    <a href="index.html" class="breadcrumb_link caption1 duration-300 hover:underline">Home</a>
                </li>
                <li class="flex items-center">
                    <span class="ph ph-caret-right text-xs opacity-50"></span>
                    <a href="#!" class="breadcrumb_link pl-1 caption1 opacity-50">Our Projects</a>
                </li>
            </ul>
            <h2 class="section_tit mt-3 heading2 animate" style="--i: 2">Completed Projects</h2>
        </div>
    </section>
    <!-- PROJECTS -->
    <section class="section projects sm:py-25 py-15">
        <h3 class="blind">Projects</h3>
        <div class="container flex flex-col items-center gap-12">
            <div class="menu_tab w-full">
                <ul class="menu flex gap-10" role="tablist">
                    <li class="indicator absolute bottom-0 h-0.5 bg-orange duration-300"></li>
                    <li class="tab_item" role="presentation">
                        <button class="tab_btn tab_btn_border heading6 hover:text-orange duration-300 active" id="all" role="tab" aria-controls="tab_all" aria-selected="true">All</button>
                    </li>
                    <li class="tab_item" role="presentation">
                        <button class="tab_btn tab_btn_border heading6 hover:text-orange duration-300" id="plumber" role="tab" aria-controls="tab_plumber" aria-selected="false">Plumber</button>
                    </li>
                    <li class="tab_item" role="presentation">
                        <button class="tab_btn tab_btn_border heading6 hover:text-orange duration-300" id="roofing" role="tab" aria-controls="tab_roofing" aria-selected="false">Roofing</button>
                    </li>
                    <li class="tab_item" role="presentation">
                        <button class="tab_btn tab_btn_border heading6 hover:text-orange duration-300" id="air" role="tab" aria-controls="tab_air" aria-selected="false">Air Conditioning</button>
                    </li>
                    <li class="tab_item" role="presentation">
                        <button class="tab_btn tab_btn_border heading6 hover:text-orange duration-300" id="electrical" role="tab" aria-controls="tab_electrical" aria-selected="false">Electrical</button>
                    </li>
                </ul>
            </div>
            <div class="projects_tab">
                <div id="tab_all" class="tab_panel active" role="tabpanel" aria-labelledby="all" aria-hidden="false">
                    <ul class="projects_list grid xl:grid-cols-4 sm:grid-cols-2 gap-7.5">
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects1.jpg" alt="Plumber Office Building Water Supply">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Plumber</span>
                                    <strong class="projects_name heading6 text-center">Office Building Water Supply</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects8.jpg" alt="Roofing Central AC Installation">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Roofing</span>
                                    <strong class="projects_name heading6 text-center">Central AC Installation</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects9.jpg" alt="Electrical Central AC Installation">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Electrical</span>
                                    <strong class="projects_name heading6 text-center">Central AC Installation</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects2.jpg" alt="Roofing Bathroom Plumbing Installation">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Roofing</span>
                                    <strong class="projects_name heading6 text-center">Bathroom Plumbing Installation</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects10.jpg" alt="Electrical Central AC Installation">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Electrical</span>
                                    <strong class="projects_name heading6 text-center">Central AC Installation</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects11.jpg" alt="Air Conditioning Central AC Installation">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Air Conditioning</span>
                                    <strong class="projects_name heading6 text-center">Central AC Installation</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects3.jpg" alt="Air Conditioning Leak Detection and Repair">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Air Conditioning</span>
                                    <strong class="projects_name heading6 text-center">Leak Detection and Repair</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects4.jpg" alt="Electrical AC System Electrical">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Electrical</span>
                                    <strong class="projects_name heading6 text-center">AC System Electrical</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects5.jpg" alt="Plumber Electrical Panel Upgrades">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Plumber</span>
                                    <strong class="projects_name heading6 text-center">Electrical Panel Upgrades</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects6.jpg" alt="Roofing Roof Inspection & Maintenance">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Roofing</span>
                                    <strong class="projects_name heading6 text-center">Roof Inspection & Maintenance</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects7.jpg" alt="Air Conditioning Lighting Installation and Repair">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Air Conditioning</span>
                                    <strong class="projects_name heading6 text-center">Lighting Installation and Repair</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects12.jpg" alt="Air Conditioning Central AC Installation">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Air Conditioning</span>
                                    <strong class="projects_name heading6 text-center">Central AC Installation</strong>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
                <div id="tab_plumber" class="tab_panel" role="tabpanel" aria-labelledby="plumber" aria-hidden="true">
                    <ul class="projects_list grid xl:grid-cols-4 sm:grid-cols-2 gap-7.5">
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects1.jpg" alt="Plumber Office Building Water Supply">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Plumber</span>
                                    <strong class="projects_name heading6 text-center">Office Building Water Supply</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects2.jpg" alt="Plumber Bathroom Plumbing Installation">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Plumber</span>
                                    <strong class="projects_name heading6 text-center">Bathroom Plumbing Installation</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects3.jpg" alt="Plumber Leak Detection and Repair">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Plumber</span>
                                    <strong class="projects_name heading6 text-center">Leak Detection and Repair</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects4.jpg" alt="Plumber AC System Electrical">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Plumber</span>
                                    <strong class="projects_name heading6 text-center">AC System Electrical</strong>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
                <div id="tab_roofing" class="tab_panel" role="tabpanel" aria-labelledby="roofing" aria-hidden="true">
                    <ul class="projects_list grid xl:grid-cols-4 sm:grid-cols-2 gap-7.5">
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects9.jpg" alt="Roofing Office Building Water Supply">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Roofing</span>
                                    <strong class="projects_name heading6 text-center">Office Building Water Supply</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects6.jpg" alt="Roofing Bathroom Plumbing Installation">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Roofing</span>
                                    <strong class="projects_name heading6 text-center">Bathroom Plumbing Installation</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects10.jpg" alt="Roofing Leak Detection and Repair">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Roofing</span>
                                    <strong class="projects_name heading6 text-center">Leak Detection and Repair</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects8.jpg" alt="Roofing AC System Electrical">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Roofing</span>
                                    <strong class="projects_name heading6 text-center">AC System Electrical</strong>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
                <div id="tab_air" class="tab_panel" role="tabpanel" aria-labelledby="air" aria-hidden="true">
                    <ul class="projects_list grid xl:grid-cols-4 sm:grid-cols-2 gap-7.5">
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects2.jpg" alt="Air Conditioning Office Building Water Supply">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Air Conditioning</span>
                                    <strong class="projects_name heading6 text-center">Office Building Water Supply</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects3.jpg" alt="Air Conditioning Bathroom Plumbing Installation">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Air Conditioning</span>
                                    <strong class="projects_name heading6 text-center">Bathroom Plumbing Installation</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects11.jpg" alt="Air Conditioning Leak Detection and Repair">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Air Conditioning</span>
                                    <strong class="projects_name heading6 text-center">Leak Detection and Repair</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects12.jpg" alt="Air Conditioning AC System Electrical">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Air Conditioning</span>
                                    <strong class="projects_name heading6 text-center">AC System Electrical</strong>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
                <div id="tab_electrical" class="tab_panel" role="tabpanel" aria-labelledby="electrical" aria-hidden="true">
                    <ul class="projects_list grid xl:grid-cols-4 sm:grid-cols-2 gap-7.5">
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects5.jpg" alt="Electrical Office Building Water Supply">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Electrical</span>
                                    <strong class="projects_name heading6 text-center">Office Building Water Supply</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects7.jpg" alt="Electrical Bathroom Plumbing Installation">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Electrical</span>
                                    <strong class="projects_name heading6 text-center">Bathroom Plumbing Installation</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects10.jpg" alt="Electrical Leak Detection and Repair">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Electrical</span>
                                    <strong class="projects_name heading6 text-center">Leak Detection and Repair</strong>
                                </div>
                            </a>
                        </li>
                        <li class="projects_item">
                            <a href="projects-detail.html" class="projects_link block relative group">
                                <img src="./assets/images/projects/projects9.jpg" alt="Electrical AC System Electrical">
                                <div class="projects_info flex flex-col items-center justify-center gap-3 absolute top-5 right-5 bottom-5 left-5 px-8 bg-dark bg-opacity-80 text-white lg:opacity-0 opacity-100 lg:scale-0 scale-100 duration-700 group-hover:scale-100 group-hover:opacity-100">
                                    <span class="projects_cate txt-label">Electrical</span>
                                    <strong class="projects_name heading6 text-center">AC System Electrical</strong>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
            <button class="btn btn_outline js_btn_load_more">Load More</button>
        </div>
    </section>
    
@endsection
