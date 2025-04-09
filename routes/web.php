<?php

// use Illuminate\Support\Facades\Route;
// use App\Http\Middleware\Admin;
// use App\Http\Controllers\HomeController;
// use App\Http\Controllers\JobpostController;
// use App\Http\Controllers\CountryController;
// use App\Http\Controllers\StoryController;
// use App\Http\Controllers\TagController;
// use App\Http\Controllers\TypeController;
// use App\Http\Controllers\AuthorController;
// use App\Http\Controllers\FundingController;

use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Middleware\Admin;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobpostController;
use App\Http\Controllers\OldJobseekerController;
use App\Http\Controllers\SubscribersController;
use App\Http\Controllers\AdminRecuriterController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TypeController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CompleteRegController;
use App\Http\Controllers\FundingController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\JobseekerController;
use App\Http\Controllers\MailingController;
use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\ExportController;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AddMoneyController;
use App\Http\Controllers\RecruiterController;
use App\Http\Controllers\PaymentController;
use App\Jobs\SendDailyMail;
use App\Mail\ccSubstoAdmin;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\CreatexmlController;
use App\Http\Controllers\CrtfndxmlController;
use App\Mail\SendingCredMail;
use App\Mail\SendFundingMail;
use App\Models\Experiance;
use App\Models\Category;
use App\Models\Country;
use App\Models\Work;
use App\Models\User;
// use DB;
// use Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Redirect;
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
////////////////////////// common ///////////////////////
Route::get('clear_cache', function () {
    Artisan::call('config:clear');
    Artisan::call('cache:clear');
    Artisan::call('route:clear');
    //   Artisan::call('route:cache');

    //\Artisan::call('storage:link');


    dd("Cache is cleared");
});

Route::get('/cacheclear', function () {
    // Artisan::call('cache:clear');
    // Artisan::call('view:clear');
    // Artisan::call('route:clear');
    // Artisan::call('clear-compiled');
    // Artisan::call('config:cache');
    //Artisan::call('composer require mews/captcha');
    //Artisan::call('vendor:publish');
    dd('sssss');
});
// Route::get('/mailable', function () {
//     Artisan::call('make:mail JobseekerregalertMail');
// });
// Route::any('/jobseeker/sstest', [JobseekerController::class, 'sstest']);


//make table 
// Route::get('/migrate', function () {
// Artisan::call('migrate');
// });
//make table/model
// Route::get('/controller', function () {
// Artisan::call('make:model JobseekerType -m');
// });





//make table/model
// Route::get('/controller', function () {
// Artisan::call('make:controller AdminRecuriterController -r');
// });
// Route::get('/mailable', function () {
//     Artisan::call('make:mail ccSubstoAdmin');
// });
// Route::get('/migrate', function () {
// Artisan::call('migrate');
// });
// Route::get('/mailable', function () {
// Artisan::call('make:mail RecruiterapproveMail');
// });



// Route::post('paywithpaypal',[AddMoneyController::class, 'payWithPaypal'])->name('addmoney.paywithpaypal');
Route::post('paypalk', [AddMoneyController::class, 'postPaymentWithpaypal'])->name('postPaymentWithpaypal');
Route::post('paypal', [AddMoneyController::class, 'getPaymentStatus'])->name('payment.status');



Route::post('getCountryStateList', [CountryController::class, 'getCountryStateList'])->name('getCountryStateList');
Route::post('getCountryStatedate', [CountryController::class, 'getCountryStatedate'])->name('getCountryStatedate');
Route::post('getCountryStatedatechecck', [CountryController::class, 'getCountryStatedatechecck'])->name('getCountryStatedatechecck');
Route::post('getCountryStateListarr', [CountryController::class, 'getCountryStateListarr'])->name('getCountryStateListarr');
///////////////////////////////////////////////////////////
Route::get('privacy-policy', [HomeController::class, 'privacyPolicy']);
Route::get('disclaimer', [HomeController::class, 'Disclaimer']);
Route::get('/', [HomeController::class, 'home'])->name('home');
// Route::get('/search', [StoryController::class, 'list'])->name('storylist');
Route::get('/career12', [StoryController::class, 'list'])->name('storylist');
Route::get('/career', [StoryController::class, 'listing12'])->name('career12');
Route::get('/career12/{slug?}', [StoryController::class, 'listofcat12'])->name('listofcat12');
Route::get('/careern12', [StoryController::class, 'listingn12'])->name('careern12');
// Route::get('/career_list/{slug?}', [StoryController::class, 'listofcat12'])->name('listofcat12');
Route::get('/tips-tricks', [StoryController::class, 'tips_tricks'])->name('tips-tricks');
Route::get('/perspective', [StoryController::class, 'perspectives'])->name('perspective');
Route::get('/social-innovations', [StoryController::class, 'socialinnovations'])->name('social-innovations');
Route::get('/videos', [StoryController::class, 'videoslist'])->name('videos');
Route::get('/career_new', [StoryController::class, 'list_new'])->name('storylist');
Route::get('/career_new1', [StoryController::class, 'career_new1'])->name('storylist');
Route::get('/career/{slug?}', [StoryController::class, 'listofcat'])->name('listofcat');
// Route::get('/career/category/{slug?}', [StoryController::class, 'listofcat'])->name('listofcat');
Route::get('/careerold/{cat?}/{slug?}', [StoryController::class, 'storyetails'])->name('storyetails');
Route::get('/career1/{cat?}/{slug?}', [StoryController::class, 'storyetails1'])->name('storyetails1');
Route::get('/career/{cat?}/{slug?}', [StoryController::class, 'storyetails2'])->name('storyetails2');
Route::get('/career12/{cat?}/{slug?}', [StoryController::class, 'storyetails12'])->name('storyetails12');
Route::get('/career123/{cat?}/{slug?}', [StoryController::class, 'storyetails22'])->name('storyetails22');
Route::get('/dashboard', [HomeController::class, 'after_login'])->name('dashboard');
Route::get('/jobs/{slug?}', [HomeController::class, 'jobdetails'])->name('jobdetails');
Route::get('/ngo-funding', [FundingController::class, 'fundinglist'])->name('ngofundinglist');
Route::get('/funding', [FundingController::class, 'fundinglist'])->name('fundinglist');
Route::get('/funding-opportunity/{slug?}', [FundingController::class, 'fundingdetails'])->name('fundingdetails');
Route::get('/fundingdemo/{slug?}', [FundingController::class, 'fundingdemo'])->name('fundingdemo');
Route::get('/fundingdemo1/{slug?}', [FundingController::class, 'fundingdemo1'])->name('fundingdemo1');
//Route::group(['middleware'=>"web"],function(){
Route::get('logout', function (Request $request) {

    auth()->logout();
    return redirect('/');
});
//)};
/////////////////////////////////////
//});
//Route::get('logout',[HomeController::class,'logout']);

Route::get('/signin', function () {
    return view('front.signin');
})->name('signin');

/////////////////////////////////////
Route::get('/add-funding', function () {
    return view('front.add-funding');
})->name('add-funding');

Route::get('/add-free-funding', function () {
    return view('front.add-free-funding');
})->name('add-free-funding');


// Route::get('funding/create1', function () {
//     return view('admin.funding.create1');
// })->name('add-free-funding');

// Route::get('/create-alert', function () {
//     return view('front.create-alert');
// })->name('create-alert');
// Route::get('rocky-test', [AdminController::class, 'rktest']);


Route::get('subscriber-account', [SubscriberController::class, 'account'])->name('subscriberaccount');
Route::get('create-alert', [HomeController::class, 'createalert'])->name('createalert');

Route::get('subscriber-login', [HomeController::class, 'Subloginpage']);
Route::post('login-subscriber', [HomeController::class, 'LoginSunb']);
Route::post('storefreejob', [JobpostController::class, 'storefreejob'])->name('storefreejob');
Route::post('store-premium-job', [JobpostController::class, 'store_premium_job'])->name('store-premium-job');
Route::get('add-free-job', [JobpostController::class, 'createfreejob'])->name('add-free-job');
Route::get('add-premiumjob', [JobpostController::class, 'premiumjob'])->name('add-premiumjob');
Route::get('thank-premiumjob', [JobpostController::class, 'thank_premiumjob'])->name('thank-premium-job');
Route::get('add-premium-job', [JobpostController::class, 'createpremiumjob'])->name('add-premium-job');
Route::POST('pay', [PaymentController::class, 'pay'])->name('payment');
Route::get('job-posting', [JobpostController::class, 'createjobposting'])->name('job-posting');
Route::get('job-thank-you', [JobpostController::class, 'popupmessage'])->name('job-thank-you');
Route::get('sucess-job', [JobpostController::class, 'thanksmessge'])->name('sucess-job');
Route::POST('/addstates', [JobpostController::class, 'AddState']);
///////////////////////////////////
// Route::get('/products/post-a-job', function () {
//     return view('front.one-month-premium-job');
// })->name('post-a-job');


Route::get('/products/post-a-job', function () {
    $title = 'Post a Job';
    return view('front.one-month-premium-job', compact('title'));
})->name('post-a-job');

Route::get('/content/about-us', function () {
    return view('front.about-us');
})->name('about-us');

Route::get('admin-login', [HomeController::class, 'AdminLogin']);
Route::post('login-admin', [HomeController::class, 'LoginAdmin']);
Route::post('recruiter-login', [RecruiterController::class, 'RecruiterLogin']);

Route::middleware(['admin'])->prefix('admin')->group(static function () {
    Route::resource('jobs', JobpostController::class);
    Route::resource('funding', FundingController::class);
    Route::post('statusFundingChange', [FundingController::class, 'statusChange'])->name('statusFundingChange');
    Route::get('create1', [FundingController::class, 'create1'])->name('FundingChange');
    Route::get('funding/delete/{id}', [FundingController::class, 'delete'])->name('funding.delete');
    Route::get('jobs/delete/{id}', [JobpostController::class, 'delete'])->name('jobs.delete');
    Route::post('strog2', [FundingController::class, 'strog2'])->name('Fundiing');
    Route::get('report', [JobpostController::class, 'Report'])->name('report');
    Route::post('statusJobChange', [JobpostController::class, 'statusChange'])->name('statusJobChange');
    Route::post('removestorythumb', [StoryController::class, 'removestorythumb'])->name('removestorythumb');
    Route::post('removestorylogo', [StoryController::class, 'removestorylogo'])->name('removestorylogo');

    Route::resource('story', StoryController::class);
    Route::post('statusStoryChange', [StoryController::class, 'statusChange'])->name('statusStoryChange');
    Route::resource('tag', TagController::class);

    Route::post('statusTagChange', [TagController::class, 'statusChange'])->name('statusTagChange');
    Route::resource('storycat', TypeController::class);
    Route::post('statusCatChange', [TypeController::class, 'statusChange'])->name('statusCatChange');
    Route::resource('author', AuthorController::class);
    Route::post('statusAuthorChange', [AuthorController::class, 'statusChange'])->name('statusAuthorChange');

    Route::resource('jobseeker', OldJobseekerController::class);
    Route::resource('subscribers', SubscribersController::class);
    // Route::resource('edit_subscribers', SubscribersController::class);
    Route::get('edit_subscribers/{id}', [SubscribersController::class, 'edit_subscribers'])->name('edit_subscribers');
    Route::get('subscribers_view/{id}', [SubscribersController::class, 'subscribers_view'])->name('subscribers_view');
    Route::post('sendmail', [OldJobseekerController::class, 'SendMail'])->name('sendmail');
    Route::resource('recuriter', AdminRecuriterController::class);
    Route::post('statusrecuriterChange', [AdminRecuriterController::class, 'statusChange'])->name('statusrecuriterChange');
});

// DailyMail for Job Alet and Funding ALert Controller
Route::post('/alert/register', [RegisteredUserController::class, 'store'])->name('alert-register');
Route::get('/ajax/job-alert', function () {

    $experiances = Experiance::where('status', '=', '1')->get();
    $work = Work::where('status', '=', '1')->orderBy('name', 'asc')->get();
    $category = Category::where('status', '=', '1')->orderBy('name', 'asc')->get();
    $country = Country::where('status', '=', '1')->get();

    return view('front.job-alert', compact('experiances', 'work', 'category', 'country'));
})->name('job-alert');

Route::get('/ajax/funding-alert', function () {
    $experiances = Experiance::where('status', '=', '1')->get();
    $work = Work::where('status', '=', '1')->orderBy('name', 'asc')->get();
    $category = Category::where('status', '=', '1')->orderBy('name', 'asc')->get();
    $country = Country::where('status', '=', '1')->get();
    return view('front.funding-alert', compact('experiances', 'work', 'category', 'country'));
})->name('funding-alert');

Route::get('/ajax/job-funding-alert', function () {
    $experiances = Experiance::where('status', '=', '1')->get();
    $work = Work::where('status', '=', '1')->orderBy('name', 'asc')->get();
    $category = Category::where('status', '=', '1')->orderBy('name', 'asc')->get();
    $country = Country::where('status', '=', '1')->get();
    return view('front.job-funding-alert', compact('experiances', 'work', 'category', 'country'));
})->name('job-funding-alert');


Route::get('/thank-you', function () {

    User::where('id', session('user_id'))
        ->update(['email_verified_at' => now()]);

    $users = DB::table('users')
        ->select('name', 'email')
        ->where('id', '=', session('user_id'))->get();

    $data = array(
        "name" => $users[0]->name,
        "email" => $users[0]->email,
        "password" => session('QretResrtdf')
    );
    // dd($data);
    \Mail::to($users[0]->email)->send(new SendingCredMail($data));
    \Mail::to('nibedita.panda@indevconsultancy.in')->send(new ccSubstoAdmin($data));

    return view('front.subscriber-return');
})->name('thankyou');


Route::get('/verification/{id?}', function ($id) {

    $id = Crypt::decrypt($id);

    $alphabet = "abcdefghijklmnopqrstuwxyzABCDEFGHIJKLMNOPQRSTUWXYZ0123456789";
    $pass = array(); //remember to declare $pass as an array
    $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
    for ($i = 0; $i < 8; $i++) {
        $n = rand(0, $alphaLength);
        $pass[] = $alphabet[$n];
    }
    $password = implode($pass);

    User::where('id', $id)
        ->update(['email_verified_at' => now(), 'password' => Hash::make($password)]);

    $users = DB::table('users')
        ->select('name', 'email')
        ->where('id', '=', $id)->get();

    $data = array(
        "name" => $users[0]->name,
        "email" => $users[0]->email,
        "password" => $password
    );
    // dd($data);
    \Mail::to($users[0]->email)->send(new SendingCredMail($data));

    return view('front.subscriber-return');
})->name('resend-verification-email');

///XML
Route::get('/createxml', [CreatexmlController::class, 'index']);
Route::get('/creatfndexml', [CrtfndxmlController::class, 'index']);

// Subscribe/Unsubscribe link of Alerts
Route::get('/unsubscribe-job/{id?}', [SubscriberController::class, 'updateSub']);
Route::get('/subscribe-job/{id?}', [SubscriberController::class, 'updateUnsub']);
Route::get('/unsubscribe-funding/{id?}', [SubscriberController::class, 'fundingUnsub']);
Route::get('/subscribe-funding/{id?}', [SubscriberController::class, 'fundingSub']);
Route::get('/unsubscribe-job-alert/{id?}', [SubscriberController::class, 'unsubJob']);
Route::get('/unsubscribe-funding-alert/{id?}', [SubscriberController::class, 'unsubFunding']);

// Shoot daily mail via cron
Route::get('/checking-both-mail', [MailingController::class, 'sendDailyEmail']);

//scholership
Route::get('/add-international-scholarship', [ScholarshipController::class, 'index']);
Route::get('/international-scholarship', [ScholarshipController::class, 'home']);
Route::post('/scholarship/registration', [ScholarshipController::class, 'store'])->name('seeker-scholarship');
Route::post('/countryajax', [MasterController::class, 'index']);
Route::get('/scholarship/{scholarship_id?}', [ScholarshipController::class, 'show']);
Route::get('/international-scholarship/{country?}/{course?}/{scholarship?}/', [ScholarshipController::class, 'home']);



Route::get('/save-your-tulsi-plant-from-peak-winter', function () {
    return view('blank');
});

Route::post('/checking-both-mail', [MailingController::class, 'sendDailyEmail']);
// Route::post('/send-email',[MailingController::class,'ClickHereToSendMail'])->name('sendmail');

Route::get('/decrypt/{id?}', function ($id) {
    $id = Crypt::encrypt($id);
    $new_url = "https://indevjobs.org/verification/" . $id;
    dd($new_url);
});

/*JOBSEEKER Start */
// madhav new design login page ////////////////////////////////////////

Route::get('/jobseeker/loginnew', [JobseekerController::class, 'Newjobseekeerlogin']);

Route::get('/jobseeker/login', [JobseekerController::class, 'Newjobseekeer']);
Route::get('/jobseekering/login1', [JobseekerController::class, 'Newjobseekeering']);
Route::get('/jobseeker/register', [JobseekerController::class, 'index']);
Route::post('/jobseeker/initial_reg', [JobseekerController::class, 'store'])->name('seeker-store');
Route::get('/edit-profile/{id?}', [CompleteRegController::class, 'edit'])->middleware('admin')->middleware('noback');
Route::post('/update-profile/{id}', [CompleteRegController::class, 'update']);
Route::get('/jobseeker/complete/{id?}', [CompleteRegController::class, 'index']);
Route::post('/registration-complete', [CompleteRegController::class, 'store'])->name('seeker-complete');
Route::get('/getviewlist/{id?}', [JobseekerController::class, 'viewcount']);
Route::get('/reload-captcha', [JobseekerController::class, 'reloadCaptcha']);
Route::get('/jobseeker/profile', [JobseekerController::class, 'show'])->name('seeker-profile')->middleware('noback');
Route::get('/forget-thank-you', [JobseekerController::class, 'forget_thankyou']);
Route::get('/change-password{id?}', [HomeController::class, 'changePassword'])->name('change-password')->middleware('signedurl');
Route::POST('/update-password/{id}', [HomeController::class, 'update']);
Route::get('/change-password/{id?}', [HomeController::class, 'changePass']);
Route::any('/captchaImage', [JobseekerController::class, 'captchaImage']);
Route::post('/forget-password', [JobseekerController::class, 'resetPassword'])->name('js_reset_password');
Route::post('/imagesave/{id?}', [JobseekerController::class, 'ImageSave']);
/*JOBSEEKER end */
Route::get('/old-jobseeker-list', [AdminController::class, 'JobseekerList']);
Route::get('/old-jobseeker-edit/{id?}', [AdminController::class, 'Editjobseeker']);
Route::post('/update-old-jobseeker/{id}', [AdminController::class, 'update']);
/*Recruiter start */
//Route::get('/admin-jobseeker-list', [AdminController::class, 'index']);

Route::get('/recruiter/one-month-premium-job', function () {
    return view('front.recruiter.one-month-premium-job');
})->name('one-month-premium-job');
Route::get('post-free-job', [RecruiterController::class, 'createfreejob'])->name('post-free-job');
Route::get('post-premium-job', [RecruiterController::class, 'createpremiumjob'])->name('post-premium-job');
Route::post('/storerecruiterjob', [RecruiterController::class, 'storefreejob'])->name('storefrejob');

Route::get('/scholarship_tbl', [ExportController::class, 'index']);
Route::get('/recruiter', [RecruiterController::class, 'RecruiterPages']);
Route::get('/registration_recruiter', [RecruiterController::class, 'RegistrationRecruiter']);
Route::post('/Save_recruiter', [RecruiterController::class, 'SaveRecruiter'])->name('SaveRecruiter');
Route::get('/recruiter-change-password/{id?}', [RecruiterController::class, 'changePass'])->name('recruiter-change-password')->middleware('signedurl');
Route::POST('/save-password/{id}', [RecruiterController::class, 'update']);
Route::post('getSkill', [RecruiterController::class, 'Getskill']);
Route::post('/skillsave', [RecruiterController::class, 'skillsave']);
Route::post('getCustom', [RecruiterController::class, 'Getcustom']);
Route::get('/bookmarklist', [RecruiterController::class, 'Bookmarklist'])->middleware('noback');

Route::get('/bookmarklistbyrecruiter/{lastDate?}/{recruiter?}/{skill_id?}', [RecruiterController::class, 'Bookmarklistbyrecruiter'])->middleware('noback');

Route::get('/bookmark-jobseeker-details/{jobseeker?}', [RecruiterController::class, 'show']);
Route::POST('/editrec', [AdminController::class, 'editrec']);
Route::POST('/addstate', [RecruiterController::class, 'Addstate']);

Route::get('/recruiter_jobseeker_list', [AdminController::class, 'index'])->middleware('noback');
//Route::get('/recuriter_jobseeker_list', function () {
//  ob_clean();  
//});

Route::get('/recruiter-jobseeker-details/{jobseeker?}', [RecruiterController::class, 'show'])->middleware('noback');
Route::post('getjobtitle', [RecruiterController::class, 'GetTitle']);

Route::get('recruiter-profile', [RecruiterController::class, 'ProfileView']);
// Route::get('career/uncategorized/how-you-can-find-and-hire-the-best-employees-for-your-business',function(){
//     return Redirect::to('career/tips-tricks/how-you-can-find-and-hire-the-best-employees-for-your-business',301);
// });

Route::redirect('/career/uncategorized/how-you-can-find-and-hire-the-best-employees-for-your-business', '/career/tips-tricks/how-you-can-find-and-hire-the-best-employees-for-your-business', 301);

// Route::redirect('career/uncategorized/how-you-can-find-and-hire-the-best-employees-for-your-business','career/tips-tricks/how-you-can-find-and-hire-the-best-employees-for-your-business',301);


////////////////////////////////////////try to Sand in mail/////////////////////////////////////////////////////////////////

Route::get('subscribe_funding', [JobseekerController::class, 'sandmails']);
Route::get('edit_subscribe_funding/{email_id}', [JobseekerController::class, 'edit_subscribe_funding']);
Route::get('subscribe_fundingg/{email_id}', [JobseekerController::class, 'subscribe_fundingg']);
Route::get('send_alert', [JobseekerController::class, 'send_alert']);
// Route::get('subscribers_view/{id}', [SubscribersController::class, 'subscribers_view']);
Route::get('delete/{id}', [SubscribersController::class, 'delete'])->name('delete');;
Route::get('success', [JobseekerController::class, 'success']);

Route::post('/process-form', [JobseekerController::class, 'processForm'])->name('process.form');
// Route::post('/alert', [JobseekerController::class, 'send_alert'])->name('alert');
Route::post('/edit-form', [JobseekerController::class, 'editForm'])->name('edit-form');
Route::post('/edit-formg', [SubscribersController::class, 'editForm'])->name('edit-formg');
require __DIR__ . '/auth.php';
