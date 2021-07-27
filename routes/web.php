<?php


Route::get('/', 'HomeController@index');
Route::get('home', 'HomeController@index')->name('home');
Route::get('dashboard', 'HomeController@dashboard')->name('dashboard');
Route::get('course-list', 'HomeController@courseList')->name('courseList');
Route::get('course-details', 'HomeController@courseDetails')->name('courseDetails');
Route::get('course-register', 'HomeController@courseRegister')->name('courseRegister');
Route::get('course-added', 'HomeController@courseAdded')->name('courseAdded');
Route::get('course-summery', 'HomeController@courseSummery')->name('courseSummery');
Route::get('payment', 'HomeController@payment')->name('payment');



Route::group(['middleware' => ['guest']], function () {
    Route::match(['get', 'post'], 'login', 'AuthController@login')->name('login');
    Route::match(['get', 'post'], 'student-signup', 'AuthController@register')->name('studentSignup');
    Route::match(['get', 'post'], 'parent-signup', 'AuthController@register')->name('parentSignup');
    Route::match(['get', 'post'], 'create-account', 'AuthController@createAccount')->name('createAccount');
    Route::match(['get', 'post'], 'forgot-password', 'AuthController@forgotPassword')->name('forgotPassword');
});



Route::get('login/{provider}', 'SocialController@redirect');
Route::get('login/{provider}/callback', 'SocialController@Callback');

Route::post('social-role-assignr', 'SocialController@socialRoleAssign')->name('socialRoleAssign');

Route::get('logout', 'AuthController@logout')->name('logout');




Route::get('contact', 'HomeController@contactUs');
Route::post('contact-post', 'HomeController@contactPost')->name('contactPost');

// Route::get('user-interface', 'HomeController@userInterface')->name('userInterface');

// Route::get('user-dashboard', 'HomeController@userDashboard')->name('userDashboard');
// Route::get('user-profile', 'HomeController@userProfile')->name('userProfile');




/***:- Admin section -:***/
Route::group(['prefix' => 'admin', 'as' => 'admin.'], function () {

    Route::group(['middleware' => 'auth:admin'], function () {
        // Route::get('/', 'AdminMasterController@dashboardRediect');

        Route::get('dashboard', 'AdminMasterController@adminDashboard')->name('dashboard');
        Route::match(['get', 'post'], 'profile', 'AdminMasterController@adminProfile')->name('adminProfile');

        Route::resource('content-manager', 'ContentManagerController');

        Route::resource('testimonial', 'TestimonialController');

        Route::resource('parent', 'ParentController');

        Route::resource('course-category', 'CourseCategoryController');
        Route::resource('course-type', 'CourseTypeController');
        Route::resource('course-detail', 'CourseDetailController');

        Route::resource('role', 'RoleController');
        Route::resource('permission', 'PermissionController');

        Route::resource('faq', 'FaqController');

        Route::resource('contact', 'ContactController');
    });

    Route::get('/', 'AdminMasterController@loginRedirect');

    Route::match(['get', 'post'], 'admin-register', 'AdminMasterController@adminRegister');

    Route::match(['get', 'post'], 'login', 'AdminMasterController@adminLogin')
        ->name('adminLogin')
        ->middleware('guest:admin');


    Route::match(['get', 'post'], 'change-password', 'AdminMasterController@adminChangePassword')
        ->name('adminChangePassword');

    Route::match(['get', 'post'], 'password-reset-link', 'AdminMasterController@adminPasswordResetLink')->name('adminPasswordResetLink');

    Route::match(['get', 'post'], 'forget-password', 'AdminMasterController@adminForgetPassword')->name('adminForgetPassword');

    Route::get('admin-logout', 'AdminMasterController@adminLogout')->name('adminLogout');
});



/***:- Parent section -:***/
Route::group(['prefix' => 'parent', 'as' => 'parent.'], function () {
    Route::group(['middleware' => 'role:parent'], function () {
        Route::get('/', 'ParentController@index');

        Route::get('dashboard', 'ParentController@dashboard')->name('dashboard');

        // Route::match(['get', 'post'], 'my-jobs', 'ParentController@myJobs')->name('myJobs');

        Route::match(['get', 'post'], 'profile-setting', 'ParentController@profileSetting')->name('profileSetting');
        Route::match(['get', 'post'], 'account-setting', 'ParentController@accountSetting')->name('accountSetting');

        // Route::get('delete-attachment/{id}', 'ParentController@deleteAttachment')->name('deleteAttachment');

        // Route::get('bookmark-jobs-list', 'BookmarkController@index')->name('bookmarkJobsList');
    });
});

/***:- Student section -:***/
Route::group(['prefix' => 'student', 'as' => 'student.'], function () {
    Route::group(['middleware' => 'role:student'], function () {
        Route::get('/', 'StudentController@index');
        Route::get('dashboard', 'StudentController@dashboard')->name('dashboard');
        Route::get('setting', 'StudentController@setting')->name('setting');
    });
});

/**:- Common section for Parent and Student -:***/
Route::group(['middleware' => ['role:parent|role:student']], function () {

    // Route::get('/', 'StudentController@index');

    // Route::get('dashboard', 'StudentController@dashboard')->name('dashboard');


    /*Route::post('apply-job/{id}', 'HomeController@applyJob')->name('applyJob');

    Route::get('remove-my-job/{id}', 'HomeController@removeMyJob');

    Route::get('bookmark-add-remove/{id}', 'BookmarkController@show');

    Route::get('add-to-cart/{id}', 'CartController@show');
    Route::get('cart-list', 'CartController@index');



    Route::get('payment-confirmation', 'PaymentController@create')->name('paymentConfirmation');

    Route::get('payment-order', 'PaymentController@store');


    Route::post('blog-comment-post/{blog_id}', 'HomeController@blogCommentPost')->name('blogCommentPost');*/
});



Route::get('mail_testing', function () {
    $msg = "First line of text\nSecond line of text";
    $msg = wordwrap($msg, 70);
    //mail("testing55@yopmail.com", "My subject", $msg);
    $mail_testing = \Illuminate\Support\Facades\Mail::raw('This is mail testing', function ($m) {
        $m->from('karmickphp61@gmail.com', 'testing_to');
        $m->to('b100@yopmail.com', 'testing_from');
    });
    pr(111);
});
