<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PesertaController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\TestController;

// New test controllers
use App\Http\Controllers\Tests\Cfit\CfitTestController;
use App\Http\Controllers\Tests\Cfit\CfitSettingsController;
use App\Http\Controllers\Tests\Kraepelin\KraepelinTestController;
use App\Http\Controllers\Tests\Kraepelin\KraepelinSettingsController;
use App\Http\Controllers\Tests\Wartegg\WarteggTestController;
use App\Http\Controllers\Tests\Wartegg\WarteggSettingsController;
use App\Http\Controllers\Tests\Pohon\PohonTestController;
use App\Http\Controllers\Tests\Pohon\PohonSettingsController;
use App\Http\Controllers\Tests\Orang\OrangTestController;
use App\Http\Controllers\Tests\Orang\OrangSettingsController;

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

// Public routes
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Super Admin routes
Route::middleware(['auth', 'superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [SuperAdminController::class, 'dashboard'])->name('dashboard');
    
    // Admin management
    Route::get('/admin/create', [SuperAdminController::class, 'createAdmin'])->name('create-admin');
    Route::post('/admin/store', [SuperAdminController::class, 'storeAdmin'])->name('store-admin');
    Route::get('/admin/{user}/edit', [SuperAdminController::class, 'editAdmin'])->name('edit-admin');
    Route::put('/admin/{user}', [SuperAdminController::class, 'updateAdmin'])->name('update-admin');
    Route::delete('/admin/{user}', [SuperAdminController::class, 'deleteAdmin'])->name('delete-admin');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Activity management
    Route::get('/activities', [ActivityController::class, 'index'])->name('activities');
    Route::get('/activities/create', [ActivityController::class, 'create'])->name('activities.create');
    Route::post('/activities', [ActivityController::class, 'store'])->name('activities.store');
    Route::get('/activities/{activity}', [ActivityController::class, 'show'])->name('activities.show');
    Route::get('/activities/{activity}/edit', [ActivityController::class, 'edit'])->name('activities.edit');
    Route::put('/activities/{activity}', [ActivityController::class, 'update'])->name('activities.update');
    Route::delete('/activities/{activity}', [ActivityController::class, 'destroy'])->name('activities.destroy');
    
    // Activity tests
    Route::post('/activities/{activity}/tests', [ActivityController::class, 'addTest'])->name('activities.add-test');
    Route::get('/activities/{activity}/tests/{activityTest}/edit', [ActivityController::class, 'editTest'])->name('activities.edit-test');
    Route::put('/activities/{activity}/tests/{activityTest}', [ActivityController::class, 'updateTest'])->name('activities.update-test');
    Route::delete('/activities/{activity}/tests/{activityTest}', [ActivityController::class, 'removeTest'])->name('activities.remove-test');
    
    // Activity participants
    Route::post('/activities/{activity}/participants', [ActivityController::class, 'addParticipant'])->name('activities.add-participant');
    Route::delete('/activities/{activity}/participants/{user}', [ActivityController::class, 'removeParticipant'])->name('activities.remove-participant');
    
    // Activity results
    Route::get('/activities/{activity}/results', [ActivityController::class, 'results'])->name('activities.results');
    Route::get('/activities/{activity}/results/{user}', [ActivityController::class, 'participantResults'])->name('activities.participant-results');
    
    // Participant management
    Route::get('/peserta', [AdminController::class, 'pesertaIndex'])->name('peserta.index');
    Route::get('/peserta/create', [AdminController::class, 'pesertaCreate'])->name('peserta.create');
    Route::post('/peserta/store', [AdminController::class, 'pesertaStore'])->name('peserta.store');
    Route::get('/peserta/{user}/edit', [AdminController::class, 'pesertaEdit'])->name('peserta.edit');
    Route::put('/peserta/{user}', [AdminController::class, 'pesertaUpdate'])->name('peserta.update');
    Route::delete('/peserta/{user}', [AdminController::class, 'pesertaDelete'])->name('peserta.delete');
    
    // View answers
    Route::get('/answers', [AdminController::class, 'answers'])->name('answers');
    Route::get('/answers-by-peserta', [AdminController::class, 'answersByPeserta'])->name('answers-by-peserta');
    Route::get('/peserta/{user}/answers', [AdminController::class, 'pesertaAnswerDetail'])->name('peserta-answer-detail');
    
    // View file submissions by test type
    Route::get('/submissions/wartegg', [AdminController::class, 'submissionsWartegg'])->name('submissions.wartegg');
    Route::get('/submissions/pohon', [AdminController::class, 'submissionsPohon'])->name('submissions.pohon');
    Route::get('/submissions/orang', [AdminController::class, 'submissionsOrang'])->name('submissions.orang');
    
    // Kraepelin results
    Route::get('/kraepelin/results', [AdminController::class, 'kraepelinResults'])->name('kraepelin.results');
    
    // Test settings
    Route::get('/test-settings/{testType}', [AdminController::class, 'testSettings'])->name('test-settings');
    Route::post('/test-settings/{testType}', [AdminController::class, 'updateTestSettings'])->name('test-settings.update');
    
    // Test Types Management (Tutorial)
    Route::get('/test-types', [AdminController::class, 'testTypes'])->name('test-types');
    Route::get('/test-types/{testType}/edit', [AdminController::class, 'editTestType'])->name('test-types.edit');
    Route::put('/test-types/{testType}', [AdminController::class, 'updateTestType'])->name('test-types.update');
    Route::post('/upload-editor-image', [AdminController::class, 'uploadEditorImage'])->name('upload-editor-image');
    
    // CFIT Test Routes
    Route::prefix('cfit')->name('cfit.')->group(function () {
        // Questions management
        Route::get('/questions', [CfitTestController::class, 'index'])->name('questions.index');
        Route::get('/questions/create', [CfitTestController::class, 'create'])->name('questions.create');
        Route::post('/questions', [CfitTestController::class, 'store'])->name('questions.store');
        Route::get('/questions/upload', [CfitTestController::class, 'uploadForm'])->name('questions.upload');
        Route::post('/questions/import', [CfitTestController::class, 'import'])->name('questions.import');
        Route::get('/questions/{question}/edit', [CfitTestController::class, 'edit'])->name('questions.edit');
        Route::put('/questions/{question}', [CfitTestController::class, 'update'])->name('questions.update');
        Route::delete('/questions/{question}', [CfitTestController::class, 'destroy'])->name('questions.destroy');
        
        // View answers with new structure
        Route::get('/answers', [CfitTestController::class, 'answersActivities'])->name('answers');
        Route::get('/answers/activity/{activity}', [CfitTestController::class, 'answersParticipants'])->name('answers.activity');
        Route::get('/answers/participant/{activity}/{user}', [CfitTestController::class, 'answersDetail'])->name('answers.participant');
        
        // Settings
        Route::get('/settings', [CfitSettingsController::class, 'index'])->name('settings');
        Route::post('/settings', [CfitSettingsController::class, 'update'])->name('settings.update');
    });
    
    // Kraepelin Test Routes
    Route::prefix('kraepelin')->name('kraepelin.')->group(function () {
        // Answers (following CFIT pattern)
        Route::get('/answers', [KraepelinTestController::class, 'answersActivities'])->name('answers');
        Route::get('/answers/activity/{activity}', [KraepelinTestController::class, 'answersParticipants'])->name('answers.activity');
        Route::get('/answers/activity/{activity}/participant/{user}', [KraepelinTestController::class, 'answersDetail'])->name('answers.participant');

        // Settings
        Route::get('/settings', [KraepelinSettingsController::class, 'index'])->name('settings');
        Route::post('/settings', [KraepelinSettingsController::class, 'update'])->name('settings.update');
    });
    
    // Wartegg Test Routes
    Route::prefix('wartegg')->name('wartegg.')->group(function () {
        // Answers (following CFIT pattern)
        Route::get('/answers', [WarteggTestController::class, 'answersActivities'])->name('answers');
        Route::get('/answers/activity/{activity}', [WarteggTestController::class, 'answersParticipants'])->name('answers.activity');
        Route::get('/answers/activity/{activity}/participant/{user}', [WarteggTestController::class, 'answersDetail'])->name('answers.participant');
        Route::post('/answers/activity/{activity}/participant/{user}/notes', [WarteggTestController::class, 'addNotes'])->name('answers.notes');

        // Settings
        Route::get('/settings', [WarteggSettingsController::class, 'index'])->name('settings');
        Route::post('/settings', [WarteggSettingsController::class, 'update'])->name('settings.update');
    });
    
    // Pohon (Tree) Test Routes
    Route::prefix('pohon')->name('pohon.')->group(function () {
        // Answers (following CFIT pattern)
        Route::get('/answers', [PohonTestController::class, 'answersActivities'])->name('answers');
        Route::get('/answers/activity/{activity}', [PohonTestController::class, 'answersParticipants'])->name('answers.activity');
        Route::get('/answers/activity/{activity}/participant/{user}', [PohonTestController::class, 'answersDetail'])->name('answers.participant');
        Route::post('/answers/activity/{activity}/participant/{user}/notes', [PohonTestController::class, 'addNotes'])->name('answers.notes');
        
        // Settings
        Route::get('/settings', [PohonSettingsController::class, 'index'])->name('settings');
        Route::post('/settings', [PohonSettingsController::class, 'update'])->name('settings.update');
    });
    
    // Orang (Person/DAP) Test Routes
    Route::prefix('orang')->name('orang.')->group(function () {
        // Answers (following CFIT pattern)
        Route::get('/answers', [OrangTestController::class, 'answersActivities'])->name('answers');
        Route::get('/answers/activity/{activity}', [OrangTestController::class, 'answersParticipants'])->name('answers.activity');
        Route::get('/answers/activity/{activity}/participant/{user}', [OrangTestController::class, 'answersDetail'])->name('answers.participant');
        Route::post('/answers/activity/{activity}/participant/{user}/notes', [OrangTestController::class, 'addNotes'])->name('answers.notes');
        
        // Settings
        Route::get('/settings', [OrangSettingsController::class, 'index'])->name('settings');
        Route::post('/settings', [OrangSettingsController::class, 'update'])->name('settings.update');
    });
});

// Peserta routes
Route::middleware(['auth', 'peserta'])->prefix('peserta')->name('peserta.')->group(function () {
    Route::get('/dashboard', [PesertaController::class, 'dashboard'])->name('dashboard');
    
    // Activities
    Route::get('/activities', [PesertaController::class, 'activities'])->name('activities');
    Route::get('/activities/{activity}', [PesertaController::class, 'showActivity'])->name('activity.show');
    
    // Tests
    Route::get('/activities/{activity}/test/{testTypeSlug}', [TestController::class, 'show'])->name('test.show');
    Route::get('/activities/{activity}/test/{testTypeSlug}/start', [TestController::class, 'start'])->name('test.start');
    Route::post('/activities/{activity}/test/multiple-choice/{testTypeId}', [TestController::class, 'submitMultipleChoice'])->name('test.submit-multiple-choice');
    Route::post('/activities/{activity}/test/kraepelin', [TestController::class, 'submitKraepelin'])->name('test.submit-kraepelin');
    Route::post('/activities/{activity}/test/drawing/{testTypeId}', [TestController::class, 'submitDrawing'])->name('test.submit-drawing');
    
    // Old test routes (for standalone tests)
    Route::get('/test', [PesertaController::class, 'test'])->name('test');
    Route::post('/test/submit', [PesertaController::class, 'submitTest'])->name('submit-test');
    Route::get('/results', [PesertaController::class, 'results'])->name('results');
});
