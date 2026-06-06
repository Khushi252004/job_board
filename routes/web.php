<?php

use App\Http\Controllers\CandidateController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployerController;

Route::get('/', function () {
    return view('welcome');
});

//  Route::get('/login',[CandidateController::class,'login'])->name('auth.login');
 Route::get('/login', function () { return view('auth.login'); })->name('login');
 Route::post('/authenticate',[CandidateController::class,'authenticate'])->name('auth.authenticate');

 Route::get('/candidate-register',[CandidateController::class,'Candidateregister'])->name('candidate.register');
 Route::post('/candidate-process-register',[CandidateController::class,'processRegisterCandidate'])->name('candidate.processRegister');
 
 Route::get('/employer-register',[CandidateController::class,'showEmployerRegister'])->name('employee.register');
 Route::post('/employer-process-register',[CandidateController::class,'registerEmployer'])->name('employer.processRegister');

 Route::get('/dashboard',[CandidateController::class,'index'])->name('auth.dashboard');
 Route::get('/logout',[CandidateController::class,'logout'])->name('logout');

 Route::get('/forgot-password',[CandidateController::class,'forgotpassword'])->name('forgotpassword');
 Route::post('/forgot-process',[CandidateController::class,'forgotprocess'])->name('forgotprocess');

 Route::get('/new-password/{email}',[CandidateController::class,'newpasswordcreate'])->name('newpasswordcreate');
 Route::post('newpassword-process',[CandidateController::class,'newpasswordprocess'])->name('newpasswordprocess');

Route::get('/dashboard', [EmployerController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard'); // for dashboard page display

Route::get('/candidate/profile', [EmployerController::class, 'profile'])->name('candidate.profile');
Route::post('/candidate/profile/update', [EmployerController::class, 'updateProfile'])->name('candidate.updateProfile');
Route::get('/candidate/dashboard', [EmployerController::class, 'index'])->name('candidate.dashboard');
Route::post('/candidate/apply/{jobId}', [EmployerController::class, 'apply'])->name('candidate.apply');
Route::get('/candidate/jobs', [EmployerController::class, 'showJobs'])->name('candidate.jobs');
//Route::get('/candidate/dashboard', [CandidateController::class, 'dashboard'])->name('candidate.dashboard');


//Route::middleware(['auth', 'role:employer'])->group(function () {
    //Route::get('/employer/dashboard', [EmployerController::class, 'index'])->name('employer.dashboard');
    Route::get('/employer/application/{id}', [EmployerController::class, 'viewApplication'])->name('employer.viewApplication');
    Route::get('/employer/jobs/create', [EmployerController::class, 'createJob'])->name('employer.create_job');
    Route::post('/employer/jobs/store', [EmployerController::class, 'storeJob'])->name('employer.store');
    Route::get('/employer/jobs/{job_id}/applicants', [EmployerController::class, 'viewApplicants'])->name('employer.applicants');
    Route::post('/employer/applications/{id}/update-status', [EmployerController::class, 'updateStatus'])->name('employer.updateStatus');
    Route::get('/employer/jobs/{id}/edit', [EmployerController::class, 'edit'])->name('employer.edit');
    Route::post('/employer/jobs/{id}/update', [EmployerController::class, 'update'])->name('employer.update');
    Route::delete('/employer/jobs/{id}', [EmployerController::class, 'destroy'])->name('employer.destroy');
    Route::get('/employer/jobs/{id}', [EmployerController::class, 'show'])->name('employer.show');
//});
