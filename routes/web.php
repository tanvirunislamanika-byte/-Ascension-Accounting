<?php

use App\Http\Controllers\AdminController; // used
use App\Http\Controllers\ConfigerController; // used
use App\Http\Controllers\ProductController; // used
use App\Http\Controllers\HomePageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Sms\EmailController;
use App\Http\Controllers\Sms\SmsController;
use App\Http\Controllers\UserDashboardController;
use App\Models\Contact;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// _________ this route for linking local storage on liver server
Route::get('/linkstorage', function () {
    Artisan::call('storage:link');
    return 'Storage linked successfully!';
});
// _________ this route for cut link storage on liver server
Route::get('/unlinkstorage', function () {
    $link = public_path('storage');
    if (is_link($link)) {
        // If it's a symlink → remove it
        unlink($link);
        return 'Storage symlink removed successfully!';
    } elseif (is_dir($link)) {
        // If it's a real directory → delete directory
        File::deleteDirectory($link);
        return 'Storage directory removed successfully!';
    }
    return 'No storage link or directory found.';
});

Route::get('otp-verification-email/{email}', [EmailController::class, 'sendEmailUser'])->name('send.emailOTP');
// Route::get('otp-verification/{phone}', [SmsController::class, 'sendSmsUser'])->name('send.otp');
Route::get('otp-verify', [SmsController::class, 'index'])->name('otp.verify');
Route::post('otp-send', [SmsController::class, 'store'])->name('otp.store');

Route::get('otp-resend', [SmsController::class, 'resend'])->name('otp.resend');

// _____________________ for changing language (Page Translation)
// Route::get('language/{locale}', function ($locale) {
//     app()->setLocale($locale);
//     session()->put('locale', $locale);
//     return redirect()->back();
// });
// This is for name route
Route::get('/language/{locale}', [AdminController::class, 'switchLanguage'])->name('language.switch');
// _____________________ for changing language (Page Translation)

Route::get('/', [HomePageController::class, 'index'])->name('home');
Route::get('about', [HomePageController::class, 'about'])->name('about');
Route::get('services', [HomePageController::class, 'services'])->name('services');
Route::get('clients', [HomePageController::class, 'clients'])->name('clients');
Route::get('contact', [HomePageController::class, 'contact'])->name('contact');
Route::post('contact', [HomePageController::class, 'contact_store'])->name('contact.store');
Route::get('consultation-services', [HomePageController::class, 'consultation_Services'])->name('consultation.services');


Route::get('tax', [HomePageController::class, 'tax'])->name('service.tax');
Route::get('bookkeeping', [HomePageController::class, 'bookkeeping'])->name('service.bookkeeping');
Route::get('accounting', [HomePageController::class, 'accounting'])->name('service.accounting');
Route::get('tax-service/{id}', [HomePageController::class, 'tax'])->name('tax.service');
Route::get('bookkeeping-service/{id}', [HomePageController::class, 'bookkeeping'])->name('bookkeeping.service');
Route::get('accounting-service/{id}', [HomePageController::class, 'accounting'])->name('accounting.service');
Route::get('service-detail/{id}', [HomePageController::class, 'tax'])->name('service.details');



// SMS
Route::get('/send-sms-new-user',[SmsController::class,'sendSmsNewCustomer'])->name('sendSmsNewCustomer');
Route::get('/order-confirem-sms',[SmsController::class,'orderConfirmedSms'])->name('orderConfirmedSms');


Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::get('/dashboard', function () {
        $data = [];
    // Fetch Contact data
    $contacts = Contact::select(
        DB::raw('MONTH(created_at) as month'),
        DB::raw('COUNT(*) as count')
    )
        ->where('created_at', '>=', Carbon::now()->subYear())
        ->groupBy('month')
        ->orderBy('month')
        ->get();
    $contactData = array_fill(0, 12, 0); // Array to hold counts for each month
    foreach ($contacts as $contact) {
        $contactData[$contact->month - 1] = $contact->count; // Subtract 1 because months are 1-12, array is 0-indexed
    }


    $data['contact'] = Contact::latest()->get();

    $data['contactData'] = $contactData;
        return view('Backend.Pages.dashboard', $data);
    })->middleware(['auth', 'verified'])->name('dashboard');



   
    Route::get('/admin-services', [AdminController::class, 'services'])->name('services');
    Route::get('/admin-services-create', [AdminController::class, 'services_create'])->name('services.create');
    Route::post('/admin-services-store', [AdminController::class, 'services_store'])->name('services.store');
    Route::get('/admin-services-edit/{service_id}', [AdminController::class, 'services_edit'])->name('services.edit');
    Route::put('/admin-services-update/{service_id}', [AdminController::class, 'services_update'])->name('services.update');
    Route::delete('/admin-services-destroy/{service}', [AdminController::class, 'services_destroy'])->name('services.destroy');
    Route::get('/admin-services-show/{service}', [AdminController::class, 'service_show'])->name('services.show');
    Route::put('services/{service}/details', [AdminController::class, 'service_details_update'])->name('services.details.update');
    Route::get('service-details-index/{service_id}', [AdminController::class, 'service_details_index'])->name('services.details');
    Route::get('service-details-create/{service_id}', [AdminController::class, 'service_details_create'])->name('services.details.create');
    Route::post('service-details/store', [AdminController::class, 'serviceDetailStore'])->name('service-details.store');
    Route::get('service-details-edit/{detail_id}', [AdminController::class, 'serviceDetailEdit'])->name('service-details.edit');
    Route::put('service-details/update/{detail_id}', [AdminController::class, 'serviceDetailUpdate'])->name('service-details.update');
    Route::delete('service-details/destroy/{detail_id}', [AdminController::class, 'serviceDetailDestroy'])->name('service-details.destroy');


   

    Route::get('/admin-clients', [AdminController::class, 'clients'])->name('clients');
    Route::get('/clients/create', [AdminController::class, 'clients_create'])->name('clients.create');
    Route::post('/store-admin-clients', [AdminController::class, 'clientsStore'])->name('storeClient');
    Route::post('/admin-clients/{id}', [AdminController::class, 'clientsUpdate'])->name('clientsUpdate'); 
    Route::get('/admin-configure', [ConfigerController::class, 'index'])->name('configure');
    Route::post('/admin-configure-update/{configer}', [ConfigerController::class, 'update'])->name('configer.update');
    Route::get('/admin-about', [AdminController::class, 'about'])->name('about');
    Route::post('/admin-about-update', [AdminController::class, 'aboutUpdate'])->name('about.update');
    Route::get('/admin-consultation-services', [AdminController::class, 'consultationServices'])->name('consultation.services');
    Route::get('/admin-consultation-services-create', [AdminController::class, 'consultationServicesCreate'])->name('consultation.services.create');
    Route::get('/admin-consultation-services-edit/{id}', [AdminController::class, 'consultationServicesEdit'])->name('consultation.services.edit');
    Route::post('/admin-consultation-services-update/{id}', [AdminController::class, 'consultationServiceUpdate'])->name('consultation.services.update');
    Route::delete('/admin-consultation-services-destroy/{id}', [AdminController::class, 'consultationServicesDestroy'])->name('consultation.services.destroy');
    Route::put('/admin-consultation-services-status/{id}', [AdminController::class, 'consultationServicesStatusUpdate'])->name('consultation.services.status.update');
    Route::post('/admin-consultation-services-store', [AdminController::class, 'consultationServicesStore'])->name('consultation.services.store');
    Route::get('/admin-reviews', [AdminController::class, 'reviews'])->name('reviews');
    Route::post('/admin-reviews-store', [AdminController::class, 'reviewsStore'])->name('reviewsStore');
    Route::put('/testimonials/{testimonial}', [AdminController::class, 'reviewsUpdate'])->name('testimonialsUpdate');
    Route::get('admin/testimonials/{testimonial}', [AdminController::class, 'testimonialsDelete'])->name('testimonialsDelete');
    Route::get('/admin-reasons', [AdminController::class, 'reasons'])->name('reasons.index');
     Route::get('/admin-reasons-create', [AdminController::class, 'reasons_create'])->name('reasons.create');
    Route::post('/admin-reasons-store', [AdminController::class, 'reasonsStore'])->name('reasons.store');
    Route::post('/admin/reason/status-update',[AdminController::class,'reasonStatusUpdate'])
->name('reasons.status.update');
    Route::get('/admin/contact', [AdminController::class, 'contact'])->name('contact.index'); 
    Route::get('/admin-contact-create', [AdminController::class, 'contact_create'])->name('contact.create');
    Route::post('/admin-contact-store', [AdminController::class, 'contact_store'])->name('contact.store');
    Route::post('/admin/contact/status-update', [AdminController::class, 'statusUpdate'])
->name('contact.status.update');
    Route::get('/admin-contact-delete/{id}', [AdminController::class, 'contact_delete'])->name('contact.delete');

   

});

Route::middleware('auth:admin')
    ->get('/admin/admin-services-show/{service}', [AdminController::class, 'service_show'])
    ->name('admin.services.show');


Route::prefix('dashboard')->middleware('auth:web')->group(function () {
    Route::get('/language/{locale}', [AdminController::class, 'switchLanguage'])->name('dashbaord.language.switch');

    // Dashboard
    Route::get('/', [UserDashboardController::class, 'index'])->name('dashboard');

    // Action butttons route
    Route::get('/student/{action}', [UserDashboardController::class, 'dashboardAction'])->name('student.profile.action');
    
    
    // Profile Update
    // Route::get('/profile/edit', [UserDashboardController::class, 'profileEdit'])->name('profile.edit');
    // Route::patch('/profile/update/information', [UserDashboardController::class, 'updateInformation'])->name('profile.update.information');
    // Route::patch('/profile/update/password', [UserDashboardController::class, 'updatePassword'])->name('profile.update.password');
    // Route::patch('/profile/update/image', [UserDashboardController::class, 'updateImage'])->name('profile.update.image');
    // Route::post('/update-profile-image', [UserDashboardController::class, 'updateImage'])->name('update.profile.image');
    // Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    
    
});




require __DIR__.'/auth.php';
