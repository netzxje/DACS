<?php

use App\Http\Controllers\BillController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TourController;
use App\Http\Controllers\UserController;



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

Route::get('/', function () {
    return view('welcome');
});
Route::view('/home', 'html.Home_page')->name('home');
Route::view('/banahills', 'html.banahills')->name('banahills');
Route::view('/bandaosontra', 'html.bandaosontra')->name('bandaosontra');
Route::view('/nguhanhson', 'html.nguhanhson')->name('nguhanhson');
Route::view('/nuithantai', 'html.nuithantai')->name('nuithantai');
Route::view('/hoian', 'html.hoian')->name('hoian');

Route::view('/gioithieu', 'html.gioithieu')->name('gioithieu');
Route::view('/blog', 'html.blog')->name('blog');
Route::view('/lienhe', 'html.lienhe')->name('lienhe');

Route::view('/gio-hang', 'html.gio_hang')->name('gio_hang');
Route::view('/dang-nhap', 'html.login-form')->name('dangnhap');
Route::view('/dang-ky','html.sign_up')->name('dangky');

Route::view('/change_password','html.change_password')->name('change_password');
Route::view('/forgot_password','html.forgot_password')->name('forgot_password');
Route::view('/otp_email','html.otp_email')->name('otp_email');
Route::view('/account_admin','html/Admin.account')->name('account');



//Trang chủ
Route::get('/home',[TourController::class,'getHome'])->name('home');
Route::get('/banahills', [ TourController::class, 'getBanahill'])->name('banahills');
Route::get('/bandaosontra', [ TourController::class, 'getBanDaoSonTra'])->name('bandaosontra');
Route::get('/nguhanhson', [ TourController::class, 'getNguHanhSon'])->name('nguhanhson');
Route::get('/nuithantai', [ TourController::class, 'getNuiThanTai'])->name('nuithantai');
Route::get('/hoian', [ TourController::class, 'getHoiAn'])->name('hoian');
Route::get( '/gioithieu',[TourController::class,'getGioithieu'])->name('gioithieu');
Route::get( '/blog',[TourController::class,'getBlog'])->name('blog');
Route::get('/lienhe',[TourController::class,'getLienhe'])->name('lienhe');
Route::get('/bill',[BillController::class,'getBill'])->name('getbill');
Route::get('/history',[TourController::class,'getHistory'])->name('history');
Route::get('/feedback',[TourController::class,'getFeedback'])->name('feedback');

//Admin
Route::get('/dashboard_admin',[TourController::class,'getDashBoard'])->name('dashboard');
Route::get('/account_admin', [UserController::class, 'getUsers'])->name('account');
Route::get('/tour_admin',[TourController::class,'getTour_Admin'])->name('tour_admin');
Route::get('/category_admin',[TourController::class,'getCategory'])->name('category');
Route::get('/tourist_admin',[TourController::class,'getTourist'])->name('tourist');
Route::get('/feedback_admin',[TourController::class,'getFeedbackAdmin'])->name('feedback_admin');
Route::get('/bill_admin',[BillController::class,'getBill_Admin'])->name('bill');


Route::get('/Insert_account',[UserController::class,'getInsertAccount'])->name('Insert_account');
Route::get("/Insert_tour",[TourController::class,'getInsertTour'])->name('Insert_tour');
Route::get('/Insert_category',[TourController::class,'getInsertCategory'])->name('Insert_category');
Route::get('/Insert_tourist',[TourController::class,'getInsertTourist'])->name('Insert_tourist');

Route::get('/Update_account',[UserController:: class,'getUpdateAccount'])->name('updateaccount');
Route::get('/Update_tour',[TourController::class,'getUpdateTour'])->name('updatetour');
Route::get('/Update_category',[TourController::class,'getUpdateCategory'])->name('updatecategory');
Route::get('/Update_Tourist',[TourController::class,'getUpdateTourist'])->name('updatetourist');

Route::get('/search-category', [TourController::class, 'searchCategory'])->name('search-category');
Route::get('/search-tour', [TourController::class, 'searchTour'])->name('search-tour');
Route::get('/search-user', [UserController::class, 'searchUser'])->name('search-user');
Route::get('/search-tourist',[TourController::class,'searchTourist'])->name('search-tourist');
Route::get('/search-feedback',[TourController::class,'searchFeedback'])->name('search-feedback');
Route::get('/search-bill',[BillController::class,'searchBill'])->name('searchBill');



Route::post('/delete-feedback', [TourController::class, 'deleteFeedback'])->name('deleteFeedback');
Route::post('/delete-user', [UserController::class, 'deleteUser'])->name('deleteUser');
Route::post('/delete-tour', [TourController::class, 'deleteTour'])->name('deleteTour');
Route::post('/delete-category', [TourController::class, 'deleteCategory'])->name('deleteCategory');
Route::post('/delete-bill',[BillController::class,'deleteBill'])->name('deleteBill');
Route::post('/delete-tourist',[TourController::class,'deleteTourist'])->name('deleteTourist');

Route::post('/InsertUser',[UserController::class,'InsertUser'])->name('InsertUser');
Route::post('/InsertTour',[TourController::class,'InsertTour'])->name('InsertTour');
Route::post('/InsertCategory',[TourController::class,'InsertCategory'])->name('InsertCategory');
Route::post('/InsertTourist',[TourController::class,'InsertTourist'])->name('InsertTourist');
Route::post('/InsertBill',[BillController::class,'InsertBill'])->name('InsertBill');
Route::post('/InsertFeedback',[TourController::class,'InsertFeedback'])->name('InsertFeedback');


Route::post('/UpdateAccount',[UserController:: class,'UpdateAccount'])->name('UpdateAccount');
Route::post('/UpdateTour',[TourController::class,'UpdateTour'])->name('UpdateTour');
Route::post('/UpdateCategory',[TourController::class,'UpdateCategory'])->name("UpdateCategory");
Route::post('/UpdateTourist',[TourController::class,'UpdateTourist'])->name('UpdateTourist');
//login
Route::post('/dang-nhap',  [UserController::class,'login'])->name('login');
Route::post('/forgot_password',[UserController::class,'forgotPassword'])->name('forgotPassword');
Route::post('/otp_email',[UserController::class,'check_otp'])->name('check_otp');
Route::post('/change_password',[UserController::class,'change_Password'])->name('change_password');
Route::post('/change_passwordUser',[UserController::class,'change_PasswordUser'])->name('change_passwordUser');



Route::post( '/update_user', [UserController::class,'UpdateUser'])->name('updateuser');
Route::get('/info_user',[UserController::class,'getInfoUser'])->name('infouser');






Route::post('/logout', function () {
    session()->forget('user_id'); 
    return redirect()->route('home'); 
})->name('logout');