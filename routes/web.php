<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\backend\AdminProfileController;
use App\Http\Controllers\RegVolunteer\VolunteerRegistration;
use App\Http\Controllers\backend\VolunteerManage;
use App\Http\Controllers\backend\SkillController;
use App\Http\Controllers\backend\VolunteerTeam;
use App\Http\Controllers\backend\CampgainImageController;
use App\Http\Controllers\backend\CityController;
use App\Http\Controllers\backend\AdminUserController;
use App\Http\Controllers\AdminPasswordResetLink;

// Forntend controller

use App\Http\Controllers\Frontend\PublicVolunteerController;
use App\Http\Controllers\Frontend\ImageController;
use App\Http\Controllers\SelectListAjaxController;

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

Route::get('/clear-cache', function() {
    Artisan::call('cache:clear');
    return "Cache is cleared";
});

Route::get('/', function () {
    return view('frontend.public_volunteer');
})->name('volunteer');

Route::group(['prefix'=> 'admin', 'middleware'=>['admin:admin']], function(){
	Route::get('/login', [AdminController::class, 'loginForm'])->name('adminlogin');
	Route::post('/login',[AdminController::class, 'store'])->name('admin.login');

    Route::post('/verifyEmail',[AdminPasswordResetLink::class,'VerifyEmail'])->name('verfiy.email');
    Route::get('/Password/Change/{user_id}',[AdminPasswordResetLink::class,'passwordChange'])->name('passwordChange');
    Route::post('/NewPassword',[AdminPasswordResetLink::class,'newPassword'])->name('New.password');
});



Route::middleware(['auth:admin'])->group(function (){
    Route::middleware(['auth:sanctum,admin', 'verified'])->get('/admin/dashboard', function () {
        return view('admin.index');
    })->name('dashboard')->middleware(['auth:admin']);


        Route::get('/admin/logout',[AdminController::class,'destroy'])->name('admin.logout');
        Route::get('/admin/profile',[AdminProfileController::class,'AdminProfile'])->name('admin.profile');
        Route::get('/admin/profile/Edit',[AdminProfileController::class,'AdminProfileEdit'])->name('admin.profile.edit');
        Route::post('/admin/profile/store',[AdminProfileController::class,'AdminProfileStore'])->name('admin.profile.store');
        Route::get('/admin/change/password',[AdminProfileController::class,'AdminChangePassword'])->name('admin.change.password');
        Route::post('/update/change/password',[AdminProfileController::class,'AdminUpdateChangePassword'])->name('update.change.password');


    // Volunteer Manage
        Route::get('/allVolunteerlist',[VolunteerManage::class,'index'])->name('all.volunteer_list');
        Route::get('/approvedVolunteerlist',[VolunteerManage::class,'ApprovedVolunteer'])->name('approved.volunteer_list');
        Route::get('/pedningVolunteerlist',[VolunteerManage::class,'PendingVolunteer'])->name('pending.volunteer_list');
        Route::get('/blockedVolunteerlist',[VolunteerManage::class,'BlockedVolunteer'])->name('blocked.volunteer_list');

    //Volunteer Status

        Route::get('pending_status/{id}',[VolunteerManage::class,'PendingStatus'])->name('pending.status');
        Route::get('approved_status/{id}',[VolunteerManage::class,'ApprovedStatus'])->name('approved.status');
        Route::get('blocked_status/{id}',[VolunteerManage::class,'BlockedStatus'])->name('blocked.status');
        Route::get('delete_volunteer/{id}',[VolunteerManage::class,'deleteVolunteer'])->name('delete.volunteer');
        Route::get('detail_volunteer/{id}',[VolunteerManage::class,'detailVolunteer'])->name('detail.volunteer');

        // Export data
        Route::get('export-users-excel',[VolunteerManage::class,'exportUsersExcel'])->name('export-users-excel');
        Route::get('export-users-csv',[VolunteerManage::class,'exportUsersCsv'])->name('export-users-csv');
        // skills crud

        //crud resources controller
        Route::resource('Skill', SkillController::class);
        Route::resource('CampgainImage', CampgainImageController::class);
        // Featured Volunteer Team Lead
        Route::resource('VolunteerTeam', VolunteerTeam::class);



        Route::Get('ActiveImage/{id}',[CampgainImageController::class,'ActiveImage'])->name('ActiveImage');
        Route::Get('In-ActiveImage/{id}',[CampgainImageController::class,'InActiveImage'])->name('In-ActiveImage');

        Route::resource('City',CityController::class);

        Route::get('/all',[AdminUserController::class, 'AllAdminRole'])->name('all.admin.user');
        Route::get('/add/user',[AdminUserController::class, 'AddAdminUser'])->name('add.admin.user');
        Route::post('/store/user',[AdminUserController::class, 'UserRoleStore'])->name('user.role.store');
        Route::get('/edit/{id}',[AdminUserController::class, 'AdminUserEdit'])->name('edit.user.role');
        Route::post('/update/userrole',[AdminUserController::class, 'UserRoleUpdate'])->name('user.role.update');



});

    // Dahboard
/*

Route::middleware(['auth:sanctum,web', 'verified'])->get('/dashboard', function () {
    return view('dashboard');


})->name('Userdashboard');
*/
//Route::get('/',[IndexController::class, 'index'])->name('home');


Route::get('/publicVolunteer',[PublicVolunteerController::class,'index'])->name('public.volunteer');

// Route With Ajax
Route::get('volunteerSearch',[PublicVolunteerController::class,'searchByName'])->name('volunteerSearch');
Route::get('/loadmoredata',[PublicVolunteerController::class,'loadMoreData'])->name('loadmoredata');
Route::get('citi_list/{province}',[SelectListAjaxController::class,'citylist'])->name('city_list');
// Route::get('CountDownloads',[CampgainImageController::class,'CountDownloads'])->name('countDownloads');

// Group Route
Route::group(array('prefix' => 'publicVolunteer'),function(){
    // Register Volunteer Route
    Route::post('/registerVolunteer',[PublicVolunteerController::class,'registration'])->name('volunteer.registration');
    // Merge Image Route

    // Delete Image Route
    Route::post('/deleteImage',[ImageController::class,'deleteImage'])->name('deleteImage');
    Route::get('CountDownloads',[CampgainImageController::class,'CountDownloads'])->name('countDownloads');

});
Route::post('crop-image-upload-ajax', [ImageController::class, 'storeImage']);
Route::get('/Term&Condition',function(){
    return view('terms_and_condition');
})->name('terms_and_conditions');



Route::get('/volunteer_list',function(){
    return view('frontend.common.volunteer_list');
})->name('list_volunteer');
