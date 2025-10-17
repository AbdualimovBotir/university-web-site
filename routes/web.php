<?php
// routes/web.php

use Carbon\Carbon;
use App\Models\Hall;
use App\Models\User;
use App\Models\Event;
use App\Models\Notice;
use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Http\Middleware\isAdmin;
use App\Http\Middleware\isLoggedIn;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\ProfileController;  // ✓ QOSHING
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\StudentDashboardController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DailyNewsController;
use App\Http\Controllers\Admin\AdminEventController;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| 🌐 Tilni almashtirish
|--------------------------------------------------------------------------
*/
Route::get('/lang/{locale}/', function ($locale) {
    if (!in_array($locale, ['uz', 'en'])) {
        abort(400, 'Invalid language code.');
    }
    Session::put('locale', $locale);
    App::setLocale($locale);
    return redirect()->back();
})->name('lang.switch');

/*
|--------------------------------------------------------------------------
| 🏠 Bosh sahifa va Asosiy Route-lar
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $notices = Notice::latest()->take(6)->get();
    $events = Event::latest()->take(4)->get();
    return view('home', compact('notices', 'events'));
})->name('home');

Route::get('/licenses', function () {
    return view('litsenziya');
})->name('licenses');

Route::get('/library', function () {
    return view('library');
})->name('library');

Route::get('/faqs', function () {
    return view('faqs');
})->name("faqs");

Route::get('/welcome', function () {
    return view('welcome');
})->name("welcome");

Route::get('/vc-message', function () {
    return view('vc-message');
})->name('vc-message');

Route::get('/faculties', function () {
    $eeeDean = Teacher::where('is_dean', 1)->where('dean_faculty', 'eee')->first();
    $ceDean = Teacher::where('is_dean', 1)->where('dean_faculty', 'ce')->first();
    $meDean = Teacher::where('is_dean', 1)->where('dean_faculty', 'me')->first();
    return view('faculties', ['eeeDean' => $eeeDean, 'ceDean'=>$ceDean, 'meDean'=>$meDean]);
})->name('faculties');

Route::get('/notice', function () {
    $notices = Notice::latest()->take(30)->get();
    return view('notice', ["notices"=> $notices]);
})->name('notice');

Route::get('/event', function () {
    $events = Event::orderBy('date', 'desc')->get();
    return view('events', ["events"=> $events]);
})->name('event');

Route::get('/history', function () {
    return view('history');
})->name('history');

Route::get('/loginPage', [UserController::class, "showLoginPage"])->name('loginPage')->middleware("isLoggedIn");
Route::post('/login', [UserController::class, 'userLogin']);
Route::post('/logout', [UserController::class, 'userLogout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Profile, Settings va Logout Routes (YANGI)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Profile routes
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('show');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::post('/update', [ProfileController::class, 'update'])->name('update');
        Route::get('/change-password', [ProfileController::class, 'changePasswordForm'])->name('change-password');
        Route::post('/update-password', [ProfileController::class, 'updatePassword'])->name('update-password');
    });

    // Settings routes
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [ProfileController::class, 'settings'])->name('index');
        Route::post('/update', [ProfileController::class, 'updateSettings'])->name('update');
    });
});

/*
|--------------------------------------------------------------------------
| Student Dashboard
|--------------------------------------------------------------------------
*/
Route::prefix('/student-dashboard')->middleware(['isStudent'])->group(function () {
    Route::get('', [StudentDashboardController::class, 'getStudentDashboard'])->name('student-dashboard');
    Route::get('/update-user-information-page/{user}', [StudentDashboardController::class, 'showuserUpdatePage'])->name('update-user-information-page');
    Route::post('/update-student-user/{user}', [StudentDashboardController::class, 'updateStudentUser'])->name('update-student-user');
    Route::post('/add-user-course', [StudentDashboardController::class, 'addUserCourse'])->name('add-user-course');
    Route::post('/delete-user-course/{regCourse}', [StudentDashboardController::class, 'deleteUserCourse'])->name('delete-user-course');
});

/*
|--------------------------------------------------------------------------
| Admin Dashboard (Legacy)
|--------------------------------------------------------------------------
*/
Route::prefix('/admin-dashboard')->middleware(["isAdmin"])->group(function () {
    Route::get('', [AdminDashboardController::class, "getAdminDashBoard"])->name('admin-dashboard');
    Route::get('/add-new-notice-page', [AdminDashboardController::class, 'addNewNoticePage'])->name('add-new-notice-page');
    Route::post('/add-new-notice', [AdminDashboardController::class, 'addNewNotice'])->name('add-new-notice');
    Route::get('/delete-notice/{notice}', [AdminDashboardController::class, 'deleteNotice'])->name('delete-notice');
    Route::get('/add-new-event-page', [AdminDashboardController::class, 'addNewEventePage'])->name('add-new-event-page');
    Route::post('/add-new-event', [AdminDashboardController::class, 'addNewEvent'])->name('add-new-event');
    Route::get('/update-event-page/{event}', [AdminDashboardController::class, 'updateEventPage'])->name('update-event-page');
    Route::post('/update-event/{event}', [AdminDashboardController::class, 'updateEvent'])->name('update-event');
    Route::get('/delete-event/{event}', [AdminDashboardController::class, 'deleteEvent'])->name('delete-event');
    Route::post('/register', [AdminDashboardController::class, 'userRegister'])->name('user-register');
    Route::get('/add-new-teacher-page', [AdminDashboardController::class, "addNewTeacherPage"])->name('add-new-teacher-page');
    Route::post('/add-new-teacher', [AdminDashboardController::class, "addNewTeacher"])->name('add-new-teacher');
    Route::get('/update-teacher-page/{teacher}', [AdminDashboardController::class, "updateTeacherPage"])->name('update-teacher-page');
    Route::post('/update-teacher/{teacher}', [AdminDashboardController::class, "updateTeacher"])->name('update-teacher');
    Route::get('/delete-teacher/{teacher}', [AdminDashboardController::class, "deleteTeacher"])->name('delete-teacher');
    Route::post('/course-register', [AdminDashboardController::class, "courseRegister"])->name('course-register');
    Route::get('/add-new-hall-page', [AdminDashboardController::class, "addNewHallPage"])->name('add-new-hall-page');
    Route::post('/add-new-hall', [AdminDashboardController::class, 'addNewHall'])->name('add-new-hall');
    Route::get('/update-hall-page/{hall}', [AdminDashboardController::class, 'updateHallPage'])->name('update-hall-page');
    Route::post('/update-hall/{hall}', [AdminDashboardController::class, 'updateHall'])->name('update-hall');
});

/*
|--------------------------------------------------------------------------
| About
|--------------------------------------------------------------------------
*/
Route::prefix('/about')->group(function () {
    Route::get('/gallery', function () {
        return view('gallery');
    })->name('gallery');
});

/*
|--------------------------------------------------------------------------
| Facilities
|--------------------------------------------------------------------------
*/
Route::prefix('/facilities')->group(function () {
    Route::get('/student-welfare', function () {
        return view('student-welfare');
    })->name('student-welfare');

    Route::get('/guest-house', function () {
        return view('guest-house');
    })->name('guest-house');

    Route::get('/medical-center', function () {
        return view('medical-center');
    })->name('medical-center');

    Route::get('/library', function () {
        return view('library');
    })->name('library-facilities');
});

/*
|--------------------------------------------------------------------------
| Administration
|--------------------------------------------------------------------------
*/
Route::prefix('/administration')->group(function () {
    Route::prefix('/office-of-provosts')->group(function () {
        Route::get('/fuzlul-hall', function () {
            $hall = Hall::with(['provost', 'assistantProvost1', 'assistantProvost2'])->where("hall_name", "Fazlul Haque Hall")->first();
            return view('fuzlul-hall', ['hall'=>$hall]);
        })->name('fuzlul-hall');

        Route::get('/lalon-hall', function () {
            $hall = Hall::with(['provost', 'assistantProvost1', 'assistantProvost2'])->where("hall_name", "Lalan Shah Hall")->first();
            return view('lalon-hall', ['hall'=>$hall]);
        })->name('lalon-hall');

        Route::get('/rashid-hall', function () {
            $hall = Hall::with(['provost', 'assistantProvost1', 'assistantProvost2'])->where("hall_name", "Fazlul Haque Hall")->first();
            return view('fuzlul-hall', ['hall'=>$hall]);
        })->name('rashid-hall');

        Route::get('/umor-hall', function () {
            $hall = Hall::with(['provost', 'assistantProvost1', 'assistantProvost2'])->where("hall_name", "Fazlul Haque Hall")->first();
            return view('fuzlul-hall', ['hall'=>$hall]);
        })->name('umor-hall');

        Route::get('/kaja-hall', function () {
            $hall = Hall::with(['provost', 'assistantProvost1', 'assistantProvost2'])->where("hall_name", "Fazlul Haque Hall")->first();
            return view('fuzlul-hall', ['hall'=>$hall]);
        })->name('kaja-hall');

        Route::get('/bongo-hall', function () {
            $hall = Hall::with(['provost', 'assistantProvost1', 'assistantProvost2'])->where("hall_name", "Fazlul Haque Hall")->first();
            return view('fuzlul-hall', ['hall'=>$hall]);
        })->name('bongo-hall');

        Route::get('/rokeya-hall', function () {
            $hall = Hall::with(['provost', 'assistantProvost1', 'assistantProvost2'])->where("hall_name", "Fazlul Haque Hall")->first();
            return view('fuzlul-hall', ['hall'=>$hall]);
        })->name('rokeya-hall');
    });
});

/*
|--------------------------------------------------------------------------
| Academic
|--------------------------------------------------------------------------
*/
Route::prefix('/academic')->group(function () {
    Route::prefix('/eee')->group(function () {
        Route::get('/cse', function () {
            $Head = Teacher::where('is_head', 1)->where('head_department', 'Department of Computer Science and Engineering')->first();
            return view('cse', ['Head'=>$Head]);
        })->name('cse');

        Route::get('/ce', function () {
            $Head = Teacher::where('is_head', 1)->where('head_department', 'Department of Civil Engineering')->first();
            return view('ce', ['Head'=>$Head]);
        })->name('ce');

        Route::get('/me', function () {
            $Head = Teacher::where('is_head', 1)->where('head_department', 'Department of Mechanical Engineering')->first();
            return view('me', ['Head'=>$Head]);
        })->name('me');
    });
});

/*
|--------------------------------------------------------------------------
| General Pages
|--------------------------------------------------------------------------
*/
Route::get('/rectorate', function () {
    return view('rectorate');
})->name('rectorate');

Route::get('/departments', function () {
    return view('departments');
})->name('departments');

Route::get('/council', function () {
    return view('council');
})->name('council');

Route::get('/it-faculty', function () {
    return view('it-faculty');
})->name('it-faculty');

Route::get('/finance-faculty', function () {
    return view('finance-faculty');
})->name('finance-faculty');

Route::get('/innovation-faculty', function () {
    return view('innovation-faculty');
})->name('innovation-faculty');

Route::get('/admission', function () {
    return view('admission');
})->name('admission');

Route::get('/bachelor', function () {
    return view('bachelor');
})->name('bachelor');

Route::get('/master', function () {
    return view('master');
})->name('master');

Route::get('/student-life', function () {
    return view('student-life');
})->name('student-life');

Route::get('/menu', function () {
    return view('menu');
})->name('menu');

Route::get('/vision-mission', function () {
    return view('vision-mission');
})->name('vision-mission');

Route::get('/about-isft', function () {
    return view('about-isft');
})->name('about-isft');

Route::get('/campus-map', function () {
    return view('campus-map');
})->name('campus-map');

/*
|--------------------------------------------------------------------------
| Image Upload/Delete
|--------------------------------------------------------------------------
*/
Route::post('/upload-image', [ImageController::class, 'uploadImage'])->name('upload-image');
Route::post('/delete-image', [ImageController::class, 'deleteImage'])->name('delete-image');

/*
|--------------------------------------------------------------------------
| Admin Resource Routes (New)
|--------------------------------------------------------------------------
*/
Route::middleware(['isAdmin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Announcements with images and files
        Route::resource('announcements', AnnouncementController::class);
        Route::delete('/announcements/{announcement}/image/{image}', 
            [AnnouncementController::class, 'destroyImage'])->name('announcements.image.destroy');
        Route::delete('/announcements/{announcement}/file/{file}', 
            [AnnouncementController::class, 'destroyFile'])->name('announcements.file.destroy');

        // Daily News
        Route::resource('daily-news', DailyNewsController::class);

        // Admin Events with images
        Route::resource('events', AdminEventController::class);
        Route::delete('/events/{event}/image/{image}', 
            [AdminEventController::class, 'destroyImage'])->name('events.image.destroy');
    });

/*
|--------------------------------------------------------------------------
| Mail & Test Routes
|--------------------------------------------------------------------------
*/
Route::get('/test-mail', function () {
    $user = User::find(1);
    return new \App\Mail\WelcomeMail($user);
});

/*
|--------------------------------------------------------------------------
| Artisan Command Routes (Cache, Migrate, etc.)
|--------------------------------------------------------------------------
*/
Route::get('/clear-cache', function() {
    Artisan::call('cache:clear');
    return 'Cache cleared successfully';
});

Route::get('/config-cache', function() {
    Artisan::call('config:cache');
    return 'Config cached successfully';
});

Route::get('/route-cache', function() {
    Artisan::call('route:cache');
    return 'Route cached successfully';
});

Route::get('/view-clear', function() {
    Artisan::call('view:clear');
    return 'Views cleared successfully';
});

Route::get('/migrate', function() {
    Artisan::call('migrate');
    return 'Migration completed';
});

Route::get('/seed', function() {
    Artisan::call('db:seed');
    return 'Database seeded';
});

Route::get('/migrate-fresh', function() {
    Artisan::call('migrate:fresh --seed');
    return 'Database reset and seeded';
});

Route::get('/storage-link', function() {
    Artisan::call('storage:link');
    return 'Storage link created';
});

Route::get('/queue-work', function() {
    Artisan::call('queue:work');
    return 'Queue work started';
});

Route::get('/queue-restart', function() {
    Artisan::call('queue:restart');
    return 'Queue restarted';
});

Route::get('/optimize', function() {
    Artisan::call('optimize');
    return 'Application optimized';
});

Route::get('/schedule-run', function() {
    Artisan::call('schedule:run');
    return 'Schedule executed';
});

/*
|--------------------------------------------------------------------------
| Carbon & Date Test Routes
|--------------------------------------------------------------------------
*/
Route::get('/test-date', function() {
    $date = Carbon::now()->locale('uz')->isoFormat('LLLL');
    return $date;
});

Route::get('/test-time', function() {
    $time = Carbon::now()->locale('uz')->isoFormat('LT');
    return $time;
});

Route::get('/test-diff', function() {
    $date1 = Carbon::now();
    $date2 = Carbon::create(2023, 12, 31, 0);
    return $date1->diffForHumans($date2);
});

Route::get('/test-timezone', function() {
    $date = Carbon::now('Asia/Tashkent')->locale('uz')->isoFormat('LLLL');
    return $date;
});

Route::get('/test-add-time', function() {
    $date = Carbon::now()->addDays(10)->locale('uz')->isoFormat('LLLL');
    return $date;
});

Route::get('/test-sub-time', function() {
    $date = Carbon::now()->subDays(10)->locale('uz')->isoFormat('LLLL');
    return $date;
});

Route::get('/test-carbon', function() {
    $date = Carbon::now()->locale('uz')->isoFormat('LLLL');
    return $date;
});

/*
|--------------------------------------------------------------------------
| Advanced Test Routes
|--------------------------------------------------------------------------
*/
Route::get('/test-queue', function() {
    dispatch(function () {
        sleep(10);
        \Log::info('Queue job executed successfully!');
    })->onQueue('default');
    return 'Job has been pushed to the queue!';
});

Route::get('/test-session', function (Request $request) {
    $request->session()->put('key', 'value');
    $value = $request->session()->get('key');
    return $value;
});

Route::get('/test-cache', function () {
    \Cache::put('key', 'value', now()->addMinutes(10));
    $value = \Cache::get('key');
    return $value;
});

Route::get('/test-eloquent', function () {
    $users = User::all();
    return $users;
});

Route::get('/test-relationship', function () {
    $teachers = Teacher::with('courses')->get();
    return $teachers;
});

Route::get('/test-collection', function () {
    $users = User::all();
    $filtered = $users->filter(function ($user) {
        return $user->id > 1;
    });
    return $filtered;
});

Route::get('/test-middleware', function () {
    return "You are an admin!";
})->middleware('isAdmin');

Route::get('/test-mail-send', function () {
    $user = User::find(1);
    \Mail::to($user->email)->send(new \App\Mail\WelcomeMail($user));
    return "Mail sent!";
});

Route::get('/test-job', function () {
    \App\Jobs\SendWelcomeEmail::dispatch(1);
    return "Job dispatched!";
});

Route::get('/test-event', function () {
    $user = User::find(1);
    event(new \App\Events\UserRegistered($user));
    return "Event fired!";
});

use App\Http\Controllers\HomeController;
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('news')->name('news.')->group(function () {
    Route::get('/', [NewsController::class, 'index'])->name('index');
    Route::get('/{dailyNews}', [NewsController::class, 'show'])->name('show');
});

Route::get('/test', function () {
    return view('test');
});
