<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;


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

Route::get('/', function () {
    return view('Dashboard', [
        'title' => "Dashboard",
    ]);
});

// Work-Flow Add Project \\

// (1) Add New Project 
Route::get('newproject', function () {
    return view('monthlyreport.addproject', [
        'title' => "New Project",
    ]);
});
// (1.2) for PM - Budget Plan 
Route::get('newbudgetplan', function () {
    return view('monthlyreport.addbudgetplan', [
        'title' => "New Project",
    ]);
});
// (1.3) for TeamProject 
Route::get('newteamproject', function () {
    return view('monthlyreport.addteamproject', [
        'title' => "New Project",
    ]);
});

Route::get('formteamproject', function () {
    return view('monthlyreport.Fteamproject', [
        'title' => "Mothly Report",
    ]);
});

Route::get('newprojectinitial', function () {
    return view('monthlyreport.addprojectinitial', [
        'title' => "New Project",
    ]);
});

Route::get('detailmonth', function () {
    return view('project.detail', [
        'title' => "Project A",
    ]);
});

// Form Monthly Report

//1 input data monthly report
Route::get('addmonthlyreport', function () {
    return view('monthlyreport.Cmonthreport', [
        'title' => "Mothly Report",
    ]);
});

//2 input forechase Project Initial Information
Route::get('inputFprojectvalue', function () {
    return view('monthlyreport.Fprojectvalue', [
        'title' => "Mothly Report",
    ]);
});

// input forechase month
Route::get('inputFmonthreport', function () {
    return view('monthlyreport.Fmonthlyreport', [
        'title' => "Mothly Report",
    ]);
});



// Detail Monthly Report Project
Route::get('HomeMonthlyReport', function () {
    return view('monthlyreport.index', [
        'title' => "Monthly Report",
        'PIC' => "Pak Leo",
    ]);
});


//Client
Route::get('data-client', function () {
    return view('client.index', [
        'title' => "Client",
    ]);
});

Route::get('detail-client', function () {
    return view('client.detailclient', [
        'title' => "Name Client",
    ]);
});

Route::get('newclient', function () {
    return view('monthlyreport.addclient', [ 
        'title' => "New Project", //form create client
    ]);
});

// profile
//table Project masing - masing User(Project Manager)
Route::get('userprofile', function () {
    return view('profile', [
        'title' => "Profile",
    ]);
});

// Detail Information Project 
Route::get('information-project', function () {
    return view('project.index', [
        'title' => "Project",
    ]);
});

// Main Report Project
Route::get('mainreport', function () {
    return view('monthlyreport.mainreport', [
        'title' => "Monthly Report",
    ]);
});


// Route::get('viewproject', function () {
//     return view('project.viewproject', [
//         'title' => "Project A",
//     ]);
// });

// -- end --


//Fix router

Route::get('project', [ProjectController::class, 'viewproject'])->name('viewproject');
Route::get('viewproject/{project:title_project}', [ProjectController::class, 'detailproject'])->name('detailproject');

