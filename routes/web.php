    <?php

    use App\Http\Controllers\admin\InfoController;
    use App\Http\Controllers\ProfileController;
    use App\Http\Controllers\backend\AdminFukushuuController;
    use App\Http\Controllers\backend\FukushuuMeetController;
    use App\Http\Controllers\backend\FukushuuMaterialController;
    use App\Http\Controllers\backend\FukushuuTestController;
    use App\Http\Controllers\backend\FukushuuTestQuestionController;
    use Illuminate\Support\Facades\Route;
    use App\Http\Controllers\backend\AdminController;
    use App\Http\Controllers\backend\AdminInstructorController;
    use App\Http\Controllers\backend\AdminUserController;
    use App\Http\Controllers\backend\AdminProfileController;
    use App\Http\Controllers\backend\InstructorFukushuuController;
    use App\Http\Controllers\backend\CategoryController;
    use App\Http\Controllers\backend\CouponController;
    use App\Http\Controllers\backend\CourseController;
    use App\Http\Controllers\backend\CourseSectionController;
    use App\Http\Controllers\backend\InstructorController;
    use App\Http\Controllers\backend\InstructorProfileController;
    use App\Http\Controllers\backend\OrderController;
    use App\Http\Controllers\backend\SettingController;
    use App\Http\Controllers\backend\SliderController;
    use App\Http\Controllers\backend\SubcategoryController;
    use App\Http\Controllers\backend\UserController;
    use App\Http\Controllers\backend\UserProfileController;
    use App\Http\Controllers\backend\UserFukushuuController;
    use App\Http\Controllers\backend\UserTestController;
    use App\Http\Controllers\frontend\CartController;
    use App\Http\Controllers\frontend\CheckoutController;
    use App\Http\Controllers\frontend\FrontendDashboardController;
    use App\Http\Controllers\frontend\WishlistController;
    use App\Http\Controllers\LectureController;
    use App\Helpers\NotificationHelper;
    




    /*
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->middleware(['auth', 'verified'])->name('dashboard'); */



    /* Admin Route   */

    Route::get('/admin/login', [AdminController::class, 'login'])->name('admin.login');


    Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [AdminController::class, 'destroy'])
            ->name('logout');
        // Main Route Fukushuu    
        Route::resource('fukushuu', AdminFukushuuController::class);

        // Route Fitur Meet / Online Meet
        Route::get('fukushuu/{fukushuu}/meet/create', [FukushuuMeetController::class, 'create'])->name('fukushuu.meet.create');
        Route::post('fukushuu/{fukushuu}/meet/store', [FukushuuMeetController::class, 'store'])->name('fukushuu.meet.store');
        Route::delete('fukushuu/meet/{meet}/destroy', [FukushuuMeetController::class, 'destroy'])->name('fukushuu.meet.destroy');
        Route::get('fukushuu/meet/{meet}/edit', [FukushuuMeetController::class, 'edit'])->name('fukushuu.meet.edit');
        Route::put('fukushuu/meet/{meet}/update', [FukushuuMeetController::class, 'update'])->name('fukushuu.meet.update');

        // Route Fitur Upload Materi Pembelajaran
        Route::get('fukushuu/{fukushuu}/material/create', [FukushuuMaterialController::class, 'create'])->name('fukushuu.material.create');
        Route::post('fukushuu/{fukushuu}/material/store', [FukushuuMaterialController::class, 'store'])->name('fukushuu.material.store');
        Route::get('fukushuu/material/{material}/edit', [FukushuuMaterialController::class, 'edit'])->name('fukushuu.material.edit');
        Route::put('fukushuu/material/{material}/update', [FukushuuMaterialController::class, 'update'])->name('fukushuu.material.update');
        Route::delete('fukushuu/material/{material}/delete', [FukushuuMaterialController::class, 'destroy'])->name('fukushuu.material.destroy');

        // Route Fitur Test Fukushuu
        Route::get('fukushuu/{fukushuu}/test/create', [FukushuuTestController::class, 'create'])->name('fukushuu.test.create');
        Route::post('fukushuu/{fukushuu}/test/store', [FukushuuTestController::class, 'store'])->name('fukushuu.test.store');
        Route::get('fukushuu/test/{test}/show', [FukushuuTestController::class, 'show'])->name('fukushuu.test.show');
        Route::get('fukushuu/test/{test}/edit', [FukushuuTestController::class, 'edit'])->name('fukushuu.test.edit');
        Route::put('fukushuu/test/{test}', [FukushuuTestController::class, 'update'])->name('fukushuu.test.update');
        Route::delete('fukushuu/test/{test}', [FukushuuTestController::class, 'destroy'])->name('fukushuu.test.destroy');
        Route::get('fukushuu/test/{test}/results', [FukushuuTestController::class, 'results'])->name('fukushuu.test.results');


        // Route pertanyaan di room test
        Route::get('fukushuu/test/{test}/question/create', [FukushuuTestQuestionController::class, 'create'])->name('fukushuu.test.question.create');
        Route::post('fukushuu/test/{test}/question/store', [FukushuuTestQuestionController::class, 'store'])->name('fukushuu.test.question.store');
        Route::get('fukushuu/test/{test}/question/{question}/edit', [FukushuuTestQuestionController::class, 'edit'])->name('fukushuu.test.question.edit');
        Route::put('fukushuu/test/{test}/question/{question}', [FukushuuTestQuestionController::class, 'update'])->name('fukushuu.test.question.update');
        Route::delete('fukushuu/test/{test}/question/{question}', [FukushuuTestQuestionController::class, 'destroy'])->name('fukushuu.test.question.destroy');


        /*  control Profile */

        Route::get('/profile', [AdminProfileController::class, 'index'])->name('profile');
        Route::post('/profile/store', [AdminProfileController::class, 'store'])->name('profile.store');
        Route::get('/setting', [AdminProfileController::class, 'setting'])->name('setting');
        Route::post('/password/setting', [AdminProfileController::class, 'passwordSetting'])->name('passwordSetting');

        /*  control Category & Subcategory  */

        Route::resource('category', CategoryController::class);
        Route::resource('subcategory', SubcategoryController::class);

        /* Control Slider */
        Route::resource('slider', SliderController::class);

        /* Mange Info */
        Route::resource('info', InfoController::class);

        /* control instructor  */
        Route::resource('instructor', AdminInstructorController::class);
        Route::post('/update-status', [AdminInstructorController::class, 'updateStatus'])->name('instructor.status');
        Route::get('/instructor-active-list', [AdminInstructorController::class, 'instructorActive'])->name('instructor.active');

        /* Control User / Student */
        Route::resource('user', AdminUserController::class);
        Route::get('/user-active-list', [AdminUserController::class, 'userActive'])->name('user.active');
        Route::post('/update-user-status', [AdminUserController::class, 'updateStatus'])->name('user.status');


        /*  Setting Controller */
        Route::get('/mail-setting', [SettingController::class, 'mailSetting'])->name('mailSetting');
        Route::post('/mail-settings/update', [SettingController::class, 'updateMailSettings'])->name('mail.settings.update');

        Route::get('/stripe-setting', [SettingController::class, 'stripeSetting'])->name('stripeSetting');
        Route::post('/stripe-settings/update', [SettingController::class, 'updateStripeSettings'])->name('stripe.settings.update');

        Route::get('/google-setting', [SettingController::class, 'googleSetting'])->name('googleSetting ');
        Route::post('/google-settings/update', [SettingController::class, 'updateGoogleSettings'])->name('google.settings.update');
    });


    /*  Instructor Route  */
    Route::get('/instructor/login', [InstructorController::class, 'login'])->name('instructor.login');
    Route::get('/instructor/register', [InstructorController::class, 'register'])->name('instructor.register');
    Route::middleware(['auth', 'verified', 'role:instructor'])->prefix('instructor')->name('instructor.')->group(function () {
        Route::get('/dashboard', [InstructorController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [InstructorController::class, 'destroy'])
            ->name('logout');

        Route::get('/profile', [InstructorProfileController::class, 'index'])->name('profile');
        Route::post('/profile/store', [InstructorProfileController::class, 'store'])->name('profile.store');
        Route::get('/setting', [InstructorProfileController::class, 'setting'])->name('setting');
        Route::post('/password/setting', [InstructorProfileController::class, 'passwordSetting'])->name('passwordSetting');

        Route::resource('course', CourseController::class);
        Route::get('/get-subcategories/{categoryId}', [CategoryController::class, 'getSubcategories']);

        Route::resource('course-section', CourseSectionController::class);

        Route::resource('lecture', LectureController::class);

        Route::resource('coupon', CouponController::class);

        Route::get('/fukushuu', [InstructorFukushuuController::class, 'index'])->name('fukushuu.index');
        Route::get('/fukushuu/{id}', [InstructorFukushuuController::class, 'show'])->name('fukushuu.show');
    });


    //user Route

    Route::middleware(['auth', 'verified', 'role:user'])->prefix('user')->name('user.')->group(function () {
        Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');
        Route::post('/logout', [UserController::class, 'destroy'])
            ->name('logout');

        //Profile

        Route::get('/profile', [UserProfileController::class, 'index'])->name('profile');
        Route::post('/profile/store', [UserProfileController::class, 'store'])->name('profile.store');
        Route::get('/setting', [UserProfileController::class, 'setting'])->name('setting');
        Route::post('/password/setting', [UserProfileController::class, 'passwordSetting'])->name('passwordSetting');


        // Fukuskuu
        Route::get('/fukushuu', [UserFukushuuController::class, 'index'])->name('fukushuu.index');
        Route::get('/fukushuu/{fukushuu}/show', [UserFukushuuController::class, 'show'])->name('fukushuu.show');

        Route::get('/fukushuu/{slug}', [UserFukushuuController::class, 'show'])->name('fukushuu.show');

        Route::get('fukushuu/test/{test}/show', [UserTestController::class, 'show'])->name('fukushuu.test.show');
        Route::post('/test/{test}/submit', [\App\Http\Controllers\backend\UserTestController::class, 'submit'])->name('fukushuu.test.submit');





    });



    


    //Frontend Route

    Route::get('/', [FrontendDashboardController::class, 'home'])->name('frontend.home');
    Route::get('/course-details/{slug}', [FrontendDashboardController::class, 'view'])->name('course-details');

    /* wishlist controller  */

    Route::get('/wishlist/all', [WishlistController::class, 'allWishlist']);
    Route::post('/wishlist/add', [WishlistController::class, 'addToWishlist']);

    /* Cart Controller */
    Route::get('/cart', [CartController::class, 'index'])->name('cart');
    Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
    Route::get('/cart/all', [CartController::class, 'cartAll']);
    Route::get('/fetch/cart', [CartController::class, 'fetchCart']);
    Route::post('/remove/cart', [CartController::class, 'removeCart']);


    /*  Checkout */
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    /* Coupon Apply    */
    Route::post('/apply-coupon', [CouponController::class, 'applyCoupon']);


    /* Auth Protected Route */

    Route::middleware('auth')->group(function () {

        /* Order  */
        Route::post('/order', [OrderController::class, 'order'])->name('order');
        Route::get('/payment-success', [OrderController::class, 'success'])->name('success');
        Route::get('/payment-cancel', [OrderController::class, 'cancel'])->name('cancel');
        //Route::resource('rating', RatingController::class);
    });








    require __DIR__ . '/auth.php';
