<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AccountLoginController;
use App\Http\Controllers\AccountSettingsController;
use App\Http\Controllers\AdministrationController;
use App\Http\Controllers\BackendBlogController;
use App\Http\Controllers\BlogsController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BannerController;
use App\Http\Controllers\BlogsDetailsController;
use App\Http\Controllers\BusinessSectorController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ContactSettingController;
use App\Http\Controllers\ContactUsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NeedHelpController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\SEOController;
use App\Http\Controllers\ServicesController;
use App\Http\Controllers\SoftwareController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\InnerBannerController;
use App\Http\Controllers\ServiceAdminController;
use App\Http\Controllers\PrivacyController;
use App\Http\Controllers\ProjectsController;
use App\Http\Controllers\ContactsController;


use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// frontend pages
Route::get("/",[WelcomeController::class,"index"])->name("Home.welcome");
Route::post("/",[WelcomeController::class,"store"])->name("Home.welcome.store");
Route::get("/contact",[ContactController::class,"index"])->name("Home.contact");
Route::get("/projects",[ProjectsController::class,"index"])->name("Home.projects");

// Route::post("/contact",[ContactController::class,"store"])->name("Home.contact.store");
Route::post('/contact/submit', [ContactController::class,'store'])
    ->name('Home.welcome.store');

    
Route::post('/contact-submit', [ContactsController::class, 'store'])->name('Home.contact.store');
    // blogs
Route::get("/blogs", [BlogsController::class, "index"])->name("Home.blogs");
Route::get('/blog_details/{slug}', [BlogsDetailsController::class, 'show'])->name('Home.blog_details');

// blogs_search
Route::get('/frontend-blog-search', [BlogsController::class, 'search'])->name('frontend.blog.search');
// Route::get("/blogs_details/{id}",[BlogsDetailsController::class,"show"])->name("Home.blogs_details");
Route::get("/service",[ServicesController::class,"index"])->name("Home.service");
Route::get('/services/{service:slug}', [ServicesController::class, 'show'])->name('Home.services.show');
Route::get("/privacy", [PrivacyController::class, "index"])->name("Home.privacy");

Route::get("/about-us",[AboutController::class,"index"])->name("Home.about-us");
Route::get('/business-sectors', [BusinessSectorController::class, 'index'])
     ->name('Home.business-sectors');
     Route::get('/administration', [AdministrationController::class, 'index'])
     ->name('Home.administration');
        Route::get('/softwares', [SoftwareController::class, 'index'])
     ->name('Home.softwares');
//             Route::get('/downloads', [DownloadsController::class, 'index'])
//   ->name('Home.downloads');

// Route::get('/', function () {
//     $seo = SEOSetting::where('id', 1)->first();

//     return view('Home.welcome', compact('seo'));
// });

// Route::get('/about-us', function () {
//     $seo = SEOSetting::where('id', 2)->first();

//     return view('Home.about-us', compact('seo'));
// });

    //       Route::get('/clients', [ClientController::class, 'index'])
    //  ->name('Home.clients');
    Route::get("/need_help", [NeedHelpController::class, "index"])->name("Dashboard.admin.need_help.index");

// frontend pages
// backend pages
Route::get("/dashboard",[DashboardController::class,"index"])->name("Dashboard.admin.dashboard");
Route::get("/accountlogin", [AccountLoginController::class, "index"])->name("login");
Route::post("/accountlogin", [AccountLoginController::class, "store"])->name("auth.accountlogin.store");
Route::post("/logout", [AccountLoginController::class, "logout"])->name("logout");

// Middleware Protected Routes
// Route::middleware(['auth', 'accountlogin'])->group(function () {
//     Route::get("/dashboard", [DashboardController::class, "index"])->name("Dashboard.admin.dashboard");
// });

// Forget Password Routes
Route::get('/forget-password', [AccountLoginController::class, 'showForgetForm'])->name('auth.forget-password');
Route::post('/forget-password', [AccountLoginController::class, 'submitForgetForm'])->name('auth.forget-password');

// Reset Password Routes
Route::get('/reset-password/{token}', [AccountLoginController::class, 'showResetForm'])->name('auth.reset-password');
Route::post('/reset-password', [AccountLoginController::class, 'submitResetForm'])->name('auth.reset-password');

// Admin Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get("/dashboard", [DashboardController::class, "index"])->name("Dashboard.admin.dashboard");

    // Blogs
    Route::get("/blog",[BackendBlogController::class,"index"])->name("Dashboard.admin.blog.index");
    Route::get("blog/add", [BackendBlogController::class, "add"])->name("Dashboard.admin.blog.add");
    Route::post("blog/store", [BackendBlogController::class, "store"])->name("Dashboard.admin.blog.store");
    Route::get("blog/edit/{id}", [BackendBlogController::class, "edit"])->name("Dashboard.admin.blog.edit");
    Route::put("blog/update/{id}", [BackendBlogController::class, "update"])->name("Dashboard.admin.blog.update");
    Route::delete("blog/delete/{id}", [BackendBlogController::class, "delete"])->name("Dashboard.admin.blog.delete");
    Route::get('/blog-search', [BackendBlogController::class, 'search'])->name('blog.search');
    Route::get('/blog/view/{id}', [BackendBlogController::class, 'view'])->name('Dashboard.admin.blog.view');



    // Corporates
    // Route::get("/corporates", [BacCorporateController::class, "index"])->name("Dashboard.admin.corporates.index");
    // Route::get("/corporates/add", [BacCorporateController::class, "add"])->name("Dashboard.admin.corporates.add");
    // Route::post("/corporates/store", [BacCorporateController::class, "store"])->name("Dashboard.admin.corporates.store");
    // Route::get("/corporates/edit/{id}", [BacCorporateController::class, "edit"])->name("Dashboard.admin.corporates.edit");
    // Route::post("/corporates/update/{id}", [BacCorporateController::class, "update"])->name("Dashboard.admin.corporates.update");
    // Route::delete("/corporates/delete/{id}", [BacCorporateController::class, "delete"])->name("Dashboard.admin.corporates.delete");

    // ContactUs
    Route::get("/contactus", [ContactUsController::class, "index"])->name("Dashboard.admin.contactus.index");
    Route::get("/contactus/add", [ContactUsController::class, "add"])->name("Dashboard.admin.contactus.add");
    Route::post("/contactus/store", [ContactUsController::class, "store"])->name("Dashboard.admin.contactus.store");
    Route::get("/contactus/edit/{id}", [ContactUsController::class, "edit"])->name("Dashboard.admin.contactus.edit");
    Route::put("/contactus/update/{id}", [ContactUsController::class, "update"])->name("Dashboard.admin.contactus.update");
    Route::delete("/contactus/delete/{id}", [ContactUsController::class, "destroy"])->name("Dashboard.admin.contactus.delete");
    Route::get('/contactus/view/{id}', [ContactUsController::class, 'view'])->name('Dashboard.admin.contactus.view');

    // Category
    Route::get("/category", [CategoryController::class, "index"])->name("Dashboard.admin.category.index");
    Route::get("/category/add", [CategoryController::class, "add"])->name("Dashboard.admin.category.add");
    Route::post("/category/store", [CategoryController::class, "store"])->name("Dashboard.admin.category.store");
    Route::get("/category/edit/{id}", [CategoryController::class, "edit"])->name("Dashboard.admin.category.edit");
    Route::put("/category/update/{id}", [CategoryController::class, "update"])->name("Dashboard.admin.category.update");
    Route::delete("/category/delete/{id}", [CategoryController::class, "destroy"])->name("Dashboard.admin.category.delete");
    Route::get('/category/view/{id}', [CategoryController::class, 'view'])->name('Dashboard.admin.category.view');

    // Users
    Route::get("/users", [UsersController::class, "index"])->name("Dashboard.admin.users.index");
    Route::get("users/add", [UsersController::class, "add"])->name("Dashboard.admin.users.add");
    Route::post("users/store", [UsersController::class, "store"])->name("Dashboard.admin.users.store");
    Route::get("users/edit/{id}", [UsersController::class, "edit"])->name("Dashboard.admin.users.edit");
    Route::put("users/update/{id}", [UsersController::class, "update"])->name("Dashboard.admin.users.update");
    Route::delete("users/delete/{id}", [UsersController::class, "delete"])->name("Dashboard.admin.users.delete");
    Route::get('users/view/{id}', [UsersController::class, 'view'])->name('Dashboard.admin.users.view');


    // Roles
    Route::get("roles", [RolesController::class, "index"])->name("Dashboard.admin.roles.index");
    Route::get("roles/add", [RolesController::class, "add"])->name("Dashboard.admin.roles.add");
    Route::post("roles/store", [RolesController::class, "store"])->name("Dashboard.admin.roles.store");
    Route::get("roles/edit/{id}", [RolesController::class, "edit"])->name("Dashboard.admin.roles.edit");
    Route::put("roles/update/{id}", [RolesController::class, "update"])->name("Dashboard.admin.roles.update");
    Route::delete("roles/delete/{id}", [RolesController::class, "delete"])->name("Dashboard.admin.roles.delete");
    Route::get('roles/view/{id}', [RolesController::class, 'view'])->name('Dashboard.admin.roles.view');

    // Profile & Need Help
    Route::get("/profile", [ProfileController::class, "index"])->name("Dashboard.admin.profile.index");

    // Account Settings
    Route::get('/account_settings', [AccountSettingsController::class, 'index'])->name('Dashboard.admin.account_settings.index');
    Route::put('/account_settings/{id?}', [AccountSettingsController::class, 'update'])->name('Dashboard.admin.account_settings.update');






// contact settings
Route::get('/contact-settings',                    [ContactSettingController::class, 'index'])->name('Dashboard.admin.contact-settings.index');
Route::get('/contact-settings/add',                [ContactSettingController::class, 'add'])->name('Dashboard.admin.contact-settings.add');
Route::post('/contact-settings/store',             [ContactSettingController::class, 'store'])->name('Dashboard.admin.contact-settings.store');
Route::get('/contact-settings/edit/{contact_setting}',       [ContactSettingController::class, 'edit'])->name('Dashboard.admin.contact-settings.edit');
Route::put('/contact-settings/update/{contact_setting}',     [ContactSettingController::class, 'update'])->name('Dashboard.admin.contact-settings.update');
Route::delete('/contact-settings/destroy/{contact_setting}', [ContactSettingController::class, 'destroy'])->name('Dashboard.admin.contact-settings.destroy');

Route::get('/seo-settings', [SEOController::class, 'index'])->name('Dashboard.admin.seo-settings.index');
Route::get('/seo-settings/create', [SEOController::class, 'create'])->name('Dashboard.admin.seo-settings.create');
Route::post('/seo-settings/store', [SEOController::class, 'store'])->name('Dashboard.admin.seo-settings.store');
Route::get('/seo-settings/edit/{seo_setting}', [SEOController::class, 'edit'])->name('Dashboard.admin.seo-settings.edit');
Route::put('/seo-settings/update/{seo_setting}', [SEOController::class, 'update'])->name('Dashboard.admin.seo-settings.update');
Route::post('/seo-settings/bulk-update', [SEOController::class, 'bulkUpdate'])->name('Dashboard.admin.seo-settings.bulk-update');




    // Banners
Route::get("/banner",                [BannerController::class, "index"])->name("Dashboard.admin.banner.index");
Route::get("/banner/add",            [BannerController::class, "add"])->name("Dashboard.admin.banner.add");
Route::post("/banner/store",         [BannerController::class, "store"])->name("Dashboard.admin.banner.store");
Route::get("/banner/edit/{banner}",  [BannerController::class, "edit"])->name("Dashboard.admin.banner.edit");     // {banner} = implicit model binding
Route::put("/banner/update/{banner}",[BannerController::class, "update"])->name("Dashboard.admin.banner.update");
Route::delete("/banner/delete/{banner}", [BannerController::class, "destroy"])->name("Dashboard.admin.banner.destroy");



// inner banner

Route::get('/inner_banner',                    [InnerBannerController::class, 'index'])->name('Dashboard.admin.inner_banner.index');
Route::get('/inner_banner/add',                [InnerBannerController::class, 'add'])->name('Dashboard.admin.inner_banner.add');
Route::post('/inner_banner/store',             [InnerBannerController::class, 'store'])->name('Dashboard.admin.inner_banner.store');
Route::get('/inner_banner/edit/{inner}',       [InnerBannerController::class, 'edit'])->name('Dashboard.admin.inner_banner.edit');
Route::put('/inner_banner/update/{inner}',     [InnerBannerController::class, 'update'])->name('Dashboard.admin.inner_banner.update');
Route::delete('/inner_banner/destroy/{inner}', [InnerBannerController::class, 'destroy'])->name('Dashboard.admin.inner_banner.destroy');


Route::get('/settings', [SettingController::class, 'index'])->name('Dashboard.admin.settings.index');
Route::get('/settings/edit', [SettingController::class, 'edit'])->name('settings.footer.edit');
Route::post('/settings/update', [SettingController::class, 'update'])->name('settings.footer.update');



// services management
Route::get('/services-mgmt',                 [ServiceAdminController::class, 'index'])->name('Dashboard.admin.services-mgmt.index');
Route::get('/services-mgmt/add',             [ServiceAdminController::class, 'add'])->name('Dashboard.admin.services-mgmt.add');
Route::post('/services-mgmt/store',          [ServiceAdminController::class, 'store'])->name('Dashboard.admin.services-mgmt.store');
Route::get('/services-mgmt/edit/{service}',    [ServiceAdminController::class, 'edit'])->name('Dashboard.admin.services-mgmt.edit');   // <-- {service}
Route::put('/services-mgmt/update/{service}',  [ServiceAdminController::class, 'update'])->name('Dashboard.admin.services-mgmt.update'); // <-- {service}
Route::delete('/services-mgmt/delete/{service}',[ServiceAdminController::class,'destroy'])->name('Dashboard.admin.services-mgmt.delete');

});
