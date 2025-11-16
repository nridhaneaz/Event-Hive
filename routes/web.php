<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminHomeBannerController;
use App\Http\Controllers\Admin\AdminHomeWelcomeController;
use App\Http\Controllers\Admin\AdminHomeCounterController;
use App\Http\Controllers\Admin\AdminSpeakerController;
use App\Http\Controllers\Admin\AdminScheduleDayController;
use App\Http\Controllers\Admin\AdminScheduleController;
use App\Http\Controllers\Admin\AdminSpeakerScheduleController;
use App\Http\Controllers\Admin\AdminSponsorCategoryController;
use App\Http\Controllers\Admin\AdminSponsorController;
use App\Http\Controllers\Admin\AdminOrganizerController;
use App\Http\Controllers\Admin\AdminAccommodationController;
use App\Http\Controllers\Admin\AdminPhotoController;
use App\Http\Controllers\Admin\AdminVideoController;
use App\Http\Controllers\Admin\AdminFaqController;
use App\Http\Controllers\Admin\AdminTestimonialController;
use App\Http\Controllers\Admin\AdminPostController;
use App\Http\Controllers\Admin\AdminPackageController;
use App\Http\Controllers\Admin\AdminTicketController;
use App\Http\Controllers\Admin\AdminAttendeeController;
use App\Http\Controllers\Admin\AdminMessageController;
use App\Http\Controllers\Admin\AdminHomeSpeakerController;
use App\Http\Controllers\Admin\AdminHomePricingController;
use App\Http\Controllers\Admin\AdminHomeBlogController;
use App\Http\Controllers\Admin\AdminHomeSponsorController;
use App\Http\Controllers\Admin\AdminOtherPageController;
use App\Http\Controllers\Admin\AdminSubscriberController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Front\FrontController;



Route::get('/', [FrontController::class, 'home'])->name('home');
Route::get('/contact', [FrontController::class, 'contact'])->name('contact');
Route::post('/contact', [FrontController::class, 'contact_submit'])->name('contact_submit');
Route::get('/speakers', [FrontController::class, 'speakers'])->name('speakers');
Route::get('/speaker/{slug}', [FrontController::class, 'speaker'])->name('speaker');
Route::get('/schedule', [FrontController::class, 'schedule'])->name('schedule');
Route::get('/sponsors', [FrontController::class, 'sponsors'])->name('sponsors');
Route::get('/sponsor/{slug}', [FrontController::class, 'sponsor'])->name('sponsor');
Route::get('/organizers', [FrontController::class, 'organizers'])->name('organizers');
Route::get('/organizer/{slug}', [FrontController::class, 'organizer'])->name('organizer');
Route::get('/accommodations', [FrontController::class, 'accommodations'])->name('accommodations');
Route::get('/photo_gallery', [FrontController::class, 'photo_gallery'])->name('photo_gallery');
Route::get('/video_gallery', [FrontController::class, 'video_gallery'])->name('video_gallery');
Route::get('/faq', [FrontController::class, 'faq'])->name('faq');
Route::get('/testimonial', [FrontController::class, 'testimonial'])->name('testimonial');
Route::get('/blog', [FrontController::class, 'blog'])->name('blog');
Route::get('/post/{slug}', [FrontController::class, 'post'])->name('post');
Route::get('/package', [FrontController::class, 'package'])->name('package');
Route::get('/pricing', [FrontController::class, 'pricing'])->name('pricing');
Route::get('/terms-of-use',[FrontController::class,'term'])->name('term');
Route::get('/privacy-policy',[FrontController::class,'privacy'])->name('privacy');
Route::post('/subscribe',[FrontController::class,'subscribe_submit'])->name('subscribe_submit');
Route::get('/subscriber-verify/{token}/{email}',[FrontController::class,'subscriber_verify'])->name('subscriber_verify');

Route::get('/registration', [FrontController::class, 'registration'])->name('registration');
Route::post('/registration', [FrontController::class, 'registration_submit'])->name('registration_submit');
Route::get('/register_verify/{token}/{email}', [FrontController::class, 'register_verify'])->name('register_verify');
Route::get('/login', [FrontController::class, 'login'])->name('login');
Route::post('/login', [FrontController::class, 'login_submit'])->name('login_submit');
Route::get('/logout', [FrontController::class, 'logout'])->name('logout');
Route::get('/forget-password', [FrontController::class, 'forget_password'])->name('forget_password');
Route::post('/forget-password', [FrontController::class, 'forget_password_submit'])->name('forget_password_submit');
Route::get('/reset-password/{token}/{email}', [FrontController::class, 'reset_password'])->name('reset_password');
Route::post('/reset-password/{token}/{email}', [FrontController::class, 'reset_password_submit'])->name('reset_password_submit');


//user or attendee
Route::middleware('auth')->prefix('attendee')->group(function () {
    Route::get('/dashboard', [FrontController::class, 'dashboard'])->name('attendee_dashboard');
    Route::get('/profile', [FrontController::class, 'profile'])->name('attendee_profile');
    Route::post('/profile', [FrontController::class, 'profile_submit'])->name('attendee_profile_submit');
    Route::get('/buy/ticket/{id}', [FrontController::class, 'buy_ticket'])->name('buy_ticket');

    Route::post('/payment', [FrontController::class, 'payment'])->name('payment');
    Route::get('/stripe/success', [FrontController::class, 'stripe_success'])->name('stripe_success');
    Route::get('/stripe/cancel', [FrontController::class, 'stripe_cancel'])->name('stripe_cancel');
    Route::get('/ticket', [FrontController::class, 'ticket'])->name('attendee_ticket');
    Route::get('invoice/{id}', [FrontController::class, 'invoice'])->name('attendee_invoice');
    Route::get('/message', [FrontController::class, 'message'])->name('attendee_message');
    Route::post('/message-submit', [FrontController::class, 'message_submit'])->name('attendee_message_submit');
    
});

//admin
Route::middleware('admin')->prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])->name('admin_dashboard');
    Route::get('/profile', [AdminAuthController::class, 'profile'])->name('admin_profile');
    Route::post('/profile', [AdminAuthController::class, 'profile_submit'])->name('admin_profile_submit');
    // routes/web.php file e add korun

// Admin Routes
Route::get('/admin/home-banner', [AdminHomeBannerController::class, 'index'])->name('admin_home_banner_index');
Route::get('/admin/home-banner/create', [AdminHomeBannerController::class, 'create'])->name('admin_home_banner_create');
Route::post('/admin/home-banner/store', [AdminHomeBannerController::class, 'store'])->name('admin_home_banner_store');
Route::get('/admin/home-banner/edit/{id}', [AdminHomeBannerController::class, 'edit'])->name('admin_home_banner_edit');
Route::post('/admin/home-banner/update/{id}', [AdminHomeBannerController::class, 'update'])->name('admin_home_banner_update');
Route::get('/admin/home-banner/delete/{id}', [AdminHomeBannerController::class, 'delete'])->name('admin_home_banner_delete');
    Route::get('/home-welcome', [AdminHomeWelcomeController::class, 'index'])->name('admin_home_welcome');
    Route::post('/home-welcome', [AdminHomeWelcomeController::class, 'update'])->name('admin_home_welcome_update');
    Route::get('/home-counter', [AdminHomeCounterController::class, 'index'])->name('admin_home_counter');
    Route::post('/home-counter', [AdminHomeCounterController::class, 'update'])->name('admin_home_counter_update');
    Route::get('/home-speaker', [AdminHomeSpeakerController::class, 'index'])->name('admin_home_speaker');
    Route::post('/home-speaker', [AdminHomeSpeakerController::class, 'update'])->name('admin_home_speaker_update'); 
    Route::get('/home-pricing', [AdminHomePricingController::class, 'index'])->name('admin_home_pricing');
    Route::post('/home-pricing', [AdminHomePricingController::class, 'update'])->name('admin_home_pricing_update');
    Route::get('/home-blog', [AdminHomeBlogController::class, 'index'])->name('admin_home_blog');
    Route::post('/home-blog', [AdminHomeBlogController::class, 'update'])->name('admin_home_blog_update');
    Route::get('/home-sponsor', [AdminHomeSponsorController::class, 'index'])->name('admin_home_sponsor');
    Route::post('/home-sponsor', [AdminHomeSponsorController::class, 'update'])->name('admin_home_sponsor_update'); 
    

    Route::get('/speaker/index', [AdminSpeakerController::class, 'index'])->name('admin_speaker_index');
    Route::get('/speaker/create', [AdminSpeakerController::class, 'create'])->name('admin_speaker_create');
    Route::post('/speaker/store', [AdminSpeakerController::class, 'store'])->name('admin_speaker_store');
    Route::get('/speaker/edit/{id}', [AdminSpeakerController::class, 'edit'])->name('admin_speaker_edit');
    Route::post('/speaker/update/{id}', [AdminSpeakerController::class, 'update'])->name('admin_speaker_update');
    Route::get('/speaker/delete/{id}', [AdminSpeakerController::class, 'delete'])->name('admin_speaker_delete');

    Route::get('/schedule_day/index', [AdminScheduleDayController::class, 'index'])->name('admin_schedule_day_index');
    Route::get('/schedule_day/create', [AdminScheduleDayController::class, 'create'])->name('admin_schedule_day_create');
    Route::post('/schedule_day/store', [AdminScheduleDayController::class, 'store'])->name('admin_schedule_day_store');
    Route::get('/schedule_day/edit/{id}', [AdminScheduleDayController::class, 'edit'])->name('admin_schedule_day_edit');
    Route::post('/schedule_day/update/{id}', [AdminScheduleDayController::class, 'update'])->name('admin_schedule_day_update');
    Route::get('/schedule_day/delete/{id}', [AdminScheduleDayController::class, 'delete'])->name('admin_schedule_day_delete');

    Route::get('/schedule/index', [AdminScheduleController::class, 'index'])->name('admin_schedule_index');
    Route::get('/schedule/create', [AdminScheduleController::class, 'create'])->name('admin_schedule_create');
    Route::post('/schedule/store', [AdminScheduleController::class, 'store'])->name('admin_schedule_store');
    Route::get('/schedule/edit/{id}', [AdminScheduleController::class, 'edit'])->name('admin_schedule_edit');
    Route::post('/schedule/update/{id}', [AdminScheduleController::class, 'update'])->name('admin_schedule_update');
    Route::get('/schedule/delete/{id}', [AdminScheduleController::class, 'delete'])->name('admin_schedule_delete');

    Route::get('/speaker-schedule/index', [AdminSpeakerScheduleController::class, 'index'])->name('admin_speaker_schedule_index');
    Route::post('/speaker-schedule/store', [AdminSpeakerScheduleController::class, 'store'])->name('admin_speaker_schedule_store');
    Route::get('/speaker-schedule/delete/{id}', [AdminSpeakerScheduleController::class, 'delete'])->name('admin_speaker_schedule_delete');

    Route::get('/sponsor_category/index', [AdminSponsorCategoryController::class, 'index'])->name('admin_sponsor_category_index');
    Route::get('/sponsor_category/create', [AdminSponsorCategoryController::class, 'create'])->name('admin_sponsor_category_create');
    Route::post('/sponsor_category/store', [AdminSponsorCategoryController::class, 'store'])->name('admin_sponsor_category_store');
    Route::get('/sponsor_category/edit/{id}', [AdminSponsorCategoryController::class, 'edit'])->name('admin_sponsor_category_edit');
    Route::post('/sponsor_category/update/{id}', [AdminSponsorCategoryController::class, 'update'])->name('admin_sponsor_category_update');
    Route::get('/sponsor_category/delete/{id}', [AdminSponsorCategoryController::class, 'delete'])->name('admin_sponsor_category_delete');


    Route::get('/sponsor/index', [AdminSponsorController::class, 'index'])->name('admin_sponsor_index');
    Route::get('/sponsor/create', [AdminSponsorController::class, 'create'])->name('admin_sponsor_create');
    Route::post('/sponsor/store', [AdminSponsorController::class, 'store'])->name('admin_sponsor_store');
    Route::get('/sponsor/edit/{id}', [AdminSponsorController::class, 'edit'])->name('admin_sponsor_edit');
    Route::post('/sponsor/update/{id}', [AdminSponsorController::class, 'update'])->name('admin_sponsor_update');
    Route::get('/sponsor/delete/{id}', [AdminSponsorController::class, 'delete'])->name('admin_sponsor_delete');


    Route::get('/organizer/index', [AdminOrganizerController::class, 'index'])->name('admin_organizer_index');
    Route::get('/organizer/create', [AdminOrganizerController::class, 'create'])->name('admin_organizer_create');
    Route::post('/organizer/store', [AdminOrganizerController::class, 'store'])->name('admin_organizer_store');
    Route::get('/organizer/edit/{id}', [AdminOrganizerController::class, 'edit'])->name('admin_organizer_edit');
    Route::post('/organizer/update/{id}', [AdminOrganizerController::class, 'update'])->name('admin_organizer_update');
    Route::get('/organizer/delete/{id}', [AdminOrganizerController::class, 'delete'])->name('admin_organizer_delete');


    Route::get('/accommodation/index', [AdminAccommodationController::class, 'index'])->name('admin_accommodation_index');
    Route::get('/accommodation/create', [AdminAccommodationController::class, 'create'])->name('admin_accommodation_create');
    Route::post('/accommodation/store', [AdminAccommodationController::class, 'store'])->name('admin_accommodation_store');
    Route::get('/accommodation/edit/{id}', [AdminAccommodationController::class, 'edit'])->name('admin_accommodation_edit');
    Route::post('/accommodation/update/{id}', [AdminAccommodationController::class, 'update'])->name('admin_accommodation_update');
    Route::get('/accommodation/delete/{id}', [AdminAccommodationController::class, 'delete'])->name('admin_accommodation_delete');


    Route::get('/photo/index', [AdminPhotoController::class, 'index'])->name('admin_photo_index');
    Route::get('/photo/create', [AdminPhotoController::class, 'create'])->name('admin_photo_create');
    Route::post('/photo/store', [AdminPhotoController::class, 'store'])->name('admin_photo_store');
    Route::get('/photo/edit/{id}', [AdminPhotoController::class, 'edit'])->name('admin_photo_edit');
    Route::post('/photo/update/{id}', [AdminPhotoController::class, 'update'])->name('admin_photo_update');
    Route::get('/photo/delete/{id}', [AdminPhotoController::class, 'delete'])->name('admin_photo_delete');


    Route::get('/video/index', [AdminVideoController::class, 'index'])->name('admin_video_index');
    Route::get('/video/create', [AdminVideoController::class, 'create'])->name('admin_video_create');
    Route::post('/video/store', [AdminVideoController::class, 'store'])->name('admin_video_store');
    Route::get('/video/edit/{id}', [AdminVideoController::class, 'edit'])->name('admin_video_edit');
    Route::post('/video/update/{id}', [AdminVideoController::class, 'update'])->name('admin_video_update');
    Route::get('/video/delete/{id}', [AdminVideoController::class, 'delete'])->name('admin_video_delete');


    Route::get('/faq/index', [AdminFaqController::class, 'index'])->name('admin_faq_index');
    Route::get('/faq/create', [AdminFaqController::class, 'create'])->name('admin_faq_create');
    Route::post('/faq/store', [AdminFaqController::class, 'store'])->name('admin_faq_store');
    Route::get('/faq/edit/{id}', [AdminFaqController::class, 'edit'])->name('admin_faq_edit');
    Route::post('/faq/update/{id}', [AdminFaqController::class, 'update'])->name('admin_faq_update');
    Route::get('/faq/delete/{id}', [AdminFaqController::class, 'delete'])->name('admin_faq_delete');


    Route::get('/testimonial/index', [AdminTestimonialController::class, 'index'])->name('admin_testimonial_index');
    Route::get('/testimonial/create', [AdminTestimonialController::class, 'create'])->name('admin_testimonial_create');
    Route::post('/testimonial/store', [AdminTestimonialController::class, 'store'])->name('admin_testimonial_store');
    Route::get('/testimonial/edit/{id}', [AdminTestimonialController::class, 'edit'])->name('admin_testimonial_edit');
    Route::post('/testimonial/update/{id}', [AdminTestimonialController::class, 'update'])->name('admin_testimonial_update');
    Route::get('/testimonial/delete/{id}', [AdminTestimonialController::class, 'delete'])->name('admin_testimonial_delete');

    Route::get('/post/index', [AdminPostController::class, 'index'])->name('admin_post_index');
    Route::get('/post/create', [AdminPostController::class, 'create'])->name('admin_post_create');
    Route::post('/post/store', [AdminPostController::class, 'store'])->name('admin_post_store');
    Route::get('/post/edit/{id}', [AdminPostController::class, 'edit'])->name('admin_post_edit');
    Route::post('/post/update/{id}', [AdminPostController::class, 'update'])->name('admin_post_update');
    Route::get('/post/delete/{id}', [AdminPostController::class, 'delete'])->name('admin_post_delete');


    Route::get('/package/index', [AdminPackageController::class, 'index'])->name('admin_package_index');
    Route::get('/package/create', [AdminPackageController::class, 'create'])->name('admin_package_create');
    Route::post('/package/store', [AdminPackageController::class, 'store'])->name('admin_package_store');
    Route::get('/package/edit/{id}', [AdminPackageController::class, 'edit'])->name('admin_package_edit');
    Route::post('/package/update/{id}', [AdminPackageController::class, 'update'])->name('admin_package_update');
    Route::get('/package/delete/{id}', [AdminPackageController::class, 'delete'])->name('admin_package_delete');

    Route::get('/package/facility/delete/{id}', [AdminPackageController::class, 'facility_delete'])->name('admin_package_facility_delete');
    Route::get('/package/facility/edit/{id}', [AdminPackageController::class, 'facility_edit'])->name('admin_package_facility_edit');
    Route::post('/package/facility/update/{id}', [AdminPackageController::class, 'facility_update'])->name('admin_package_facility_update');


    Route::get('/ticket/index', [AdminTicketController::class, 'index'])->name('admin_ticket_index');
    Route::get('/ticket/change-status/{id}/{status}', [AdminTicketController::class, 'change_status'])->name('admin_ticket_change_status');
    Route::get('/ticket/delete/{id}', [AdminTicketController::class, 'delete'])->name('admin_ticket_delete');
    Route::get('/ticket/invoice/{id}', [AdminTicketController::class, 'invoice'])->name('admin_ticket_invoice');

    Route::get('/attendee/index', [AdminAttendeeController::class, 'index'])->name('admin_attendee_index');
    Route::get('/attendee/create', [AdminAttendeeController::class, 'create'])->name('admin_attendee_create');
    Route::post('/attendee/store', [AdminAttendeeController::class, 'store'])->name('admin_attendee_store');
    Route::get('/attendee/edit/{id}', [AdminAttendeeController::class, 'edit'])->name('admin_attendee_edit');
    Route::post('/attendee/update/{id}', [AdminAttendeeController::class, 'update'])->name('admin_attendee_update');
    Route::get('/attendee/delete/{id}', [AdminAttendeeController::class, 'delete'])->name('admin_attendee_delete');
   
   
    Route::get('/message/index', [AdminMessageController::class, 'index'])->name('admin_message_index');
    Route::get('/message/detail/{id}', [AdminMessageController::class, 'detail'])->name('admin_message_detail');
    Route::post('/message/detail/{id}', [AdminMessageController::class, 'detail_submit'])->name('admin_message_detail_submit'); 

    Route::get('/contact-page',[AdminOtherPageController::class,'contact_page'])->name('admin_contact_page');
    Route::post('/contact-page',[AdminOtherPageController::class,'contact_page_update'])->name('admin_contact_page_update');

    Route::get('/term-page',[AdminOtherPageController::class,'term_page'])->name('admin_term_page');
    Route::post('/term-page',[AdminOtherPageController::class,'term_page_update'])->name('admin_term_page_update');

    Route::get('/privacy-page',[AdminOtherPageController::class,'privacy_page'])->name('admin_privacy_page');
    Route::post('/privacy-page',[AdminOtherPageController::class,'privacy_page_update'])->name('admin_privacy_page_update');
    

    Route::get('/subscriber/index',[AdminSubscriberController::class,'index'])->name('admin_subscriber_index');
    Route::get('/subscriber/delete/{id}',[AdminSubscriberController::class,'delete'])->name('admin_subscriber_delete');
    Route::get('/subscriber/message/all',[AdminSubscriberController::class,'message_all'])->name('admin_subscriber_message_all');
    Route::post('/subscriber/message/all/submit',[AdminSubscriberController::class,'message_all_submit'])->name('admin_subscriber_message_all_submit');
    
   Route::get('/setting/logo',[AdminSettingController::class,'logo'])->name('admin_setting_logo');
    Route::post('/setting/logo',[AdminSettingController::class,'logo_submit'])->name('admin_setting_logo_submit');

    Route::get('/setting/favicon',[AdminSettingController::class,'favicon'])->name('admin_setting_favicon');
    Route::post('/setting/favicon',[AdminSettingController::class,'favicon_submit'])->name('admin_setting_favicon_submit');

    Route::get('/setting/banner',[AdminSettingController::class,'banner'])->name('admin_setting_banner');
    Route::post('/setting/banner',[AdminSettingController::class,'banner_submit'])->name('admin_setting_banner_submit');

    Route::get('/setting/footer',[AdminSettingController::class,'footer'])->name('admin_setting_footer');
    Route::post('/setting/footer',[AdminSettingController::class,'footer_submit'])->name('admin_setting_footer_submit');

    Route::get('/setting/ticket',[AdminSettingController::class,'ticket'])->name('admin_setting_ticket');
    Route::post('/setting/ticket',[AdminSettingController::class,'ticket_submit'])->name('admin_setting_ticket_submit');

    Route::get('/setting/theme-color',[AdminSettingController::class,'theme_color'])->name('admin_setting_theme_color');
    Route::post('/setting/theme-color',[AdminSettingController::class,'theme_color_submit'])->name('admin_setting_theme_color_submit');
    
});





Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'login'])->name('admin_login');
    Route::post('/login', [AdminAuthController::class, 'login_submit'])->name('admin_login_submit');
    Route::get('/logout', [AdminAuthController::class, 'logout'])->name('admin_logout');
    Route::get('/forget-password', [AdminAuthController::class, 'forget_password'])->name('admin_forget_password');
    Route::post('/forget-password', [AdminAuthController::class, 'forget_password_submit'])->name('admin_forget_password_submit');
    Route::get('/reset-password/{token}/{email}', [AdminAuthController::class, 'reset_Password'])->name('admin_reset_password_submit');
    Route::post('/reset-password/{token}/{email}', [AdminAuthController::class, 'reset_password_submit'])->name('admin_reset_password');
});
