<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\User;

// ✅ Controller HarmoTalk
use App\Modules\Forum\Controllers\HarmoTalkWebController;
use App\Modules\Forum\Controllers\ForumPostController;
use App\Modules\Forum\Controllers\ForumLikeController;
use App\Modules\Forum\Controllers\ForumCommentController;

/*
|--------------------------------------------------------------------------
| WALI - PUBLIC PAGES
|--------------------------------------------------------------------------
*/

Route::get('/', fn() => view('wali.welcome'))->name('wali.welcome');
Route::get('/wali/login', fn() => view('wali.login'))->name('wali.login');
Route::get('/wali/register', fn() => view('wali.register'))->name('wali.register');

/*
|--------------------------------------------------------------------------
| AUTH ACTIONS (SESSION LARAVEL)
|--------------------------------------------------------------------------
*/
Route::post('/wali/login', function (Request $request) {
    $cred = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($cred)) {
        $request->session()->regenerate();
        return redirect()->route('wali.home');
    }

    return back()->with('error', 'Email atau password salah.');
})->name('wali.login.post');

Route::post('/wali/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('wali.login');
})->name('wali.logout');

Route::post('/wali/register', function (Request $request) {
    $data = $request->validate([
        'name' => 'required|string|max:100',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
    ]);

    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => Hash::make($data['password']),
    ]);

    Auth::login($user);
    $request->session()->regenerate();
    return redirect()->route('wali.home');
})->name('wali.register.post');

/*
|--------------------------------------------------------------------------
| WALI PAGES
|--------------------------------------------------------------------------
*/
Route::get('/wali/home', fn() => view('wali.home'))->name('wali.home');
Route::get('/wali/harmofind', fn() => view('wali.harmofind'))->name('wali.harmofind');
Route::get('/wali/harmoview', fn() => view('wali.harmoview'))->name('wali.harmoview');

/*
|--------------------------------------------------------------------------
| ✅ HARMOTALK (dipindah ke Controller)
|--------------------------------------------------------------------------
*/

// LIST + likedPostIds
Route::get('/wali/harmotalk', [HarmoTalkWebController::class, 'index'])
    ->name('wali.harmotalk');

// FORM CREATE
Route::get('/wali/harmotalk/create', [HarmoTalkWebController::class, 'create'])
    ->name('wali.harmotalk.create');

// STORE POST
Route::post('/wali/harmotalk', [ForumPostController::class, 'store'])
    ->name('wali.harmotalk.store');

// LOAD COMMENTS JSON
Route::get('/wali/harmotalk/{post}/comments', [ForumCommentController::class, 'list'])
    ->name('wali.harmotalk.comments');

// STORE COMMENT (AJAX + non refresh)
Route::post('/wali/harmotalk/{post}/comment', [ForumCommentController::class, 'store'])
    ->name('wali.harmotalk.comment');

// TOGGLE LIKE (AJAX + non refresh)
Route::post('/wali/harmotalk/{post}/like', [ForumLikeController::class, 'toggle'])
    ->name('wali.harmotalk.like');

Route::middleware('auth')->prefix('wali')->group(function () {
    Route::get('/settings', function () {
        return view('wali.settings.index');
    })->name('wali.settings.page');
});
