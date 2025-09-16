<?php

use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use Mcamara\LaravelLocalization\Middleware\LaravelLocalizationRedirectFilter;
use Mcamara\LaravelLocalization\Middleware\LocaleSessionRedirect;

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


// if(!empty(Request::segment(1)) && (Request::segment(1)=="en" || Request::segment(1)=="ar" ) ){
//    $locale = Request::segment(1); }else{ $locale="ar";}



// Route::redirect('/','/'.$locale.'/');
// Route::redirect('/PrivacyPolicy','/'.$locale.'/PrivacyPolicy');
// Route::group(['prefix'=>$locale.'/','middleware' => ['Lang']] , function() {

// });
// ,'verified'

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath']
    ],
    function () {
        Route::get('projects_by_user', function () {
            $users = App\User::with('projects')->get()->sortByDesc(function ($user) { 
                return $user->projects->count();
            });
            return view('users_projects',compact('users'));
        })->name('all.users.projects');

        ######################################## Viewing Data Views ########################################
        // Route::prefix('{projectLand}')->group(function () {
        //     //Project Info
        //     Route::get('/project_info/view', 'ViewingDataController@viewProject')->name('project_info.view');
        //     //Project Result
        //     Route::get('/project_results/view', 'DashboardController@form')->name('project_results.view');

        //     //Saleable Area
        //     Route::get('/{type}/saleableArea/view', 'ViewingDataController@viewSaleableAreas')->name('saleableArea.view');
        //     //Expenses Plan
        //     Route::get('/expenses_plan/view', 'ViewingDataController@viewExpensesPlan')->name('expenses_plan.view');
        //     //Construction & Land Scape Plans
        //     Route::get('/{type}/view', 'ViewingDataController@viewConstructionLandScape')->name('constructionLandScape.view');

        //     ######################################## Contact Project Owner ###############################################

        //     //ContactUs
        //     Route::get('/ContactProjectOwner', 'ContactUsController@getViewContactProjectOwner')->name('ContactProjectOwner');
        //     Route::post('/Send_ContactProjectOwner', 'ContactUsController@sendMessageContactProjectOwner')->name('Send_ContactProjectOwner');
        // });
        Route::prefix('{projectLand}')->group(function () {
            //Project Info
            Route::get('/project_info/view', 'ViewingDataController@viewProject')->name('project_info.view');
            //Project Result
            Route::get('/project_results/view', 'DashboardController@form')->name('project_results.view');

            //Saleable Area
            Route::get('/{type}/saleableArea/view', 'ViewingDataController@viewSaleableAreas')->name('saleableArea.view');
            //Expenses Plan
            Route::get('/expenses_plan/view', 'ViewingDataController@viewExpensesPlan')->name('expenses_plan.view');
            //Construction & Land Scape Plans
            Route::get('/{type}/view', 'ViewingDataController@viewConstructionLandScape')->name('constructionLandScape.view');

            ######################################## Contact Project Owner ###############################################

            //ContactUs
            Route::get('/ContactProjectOwner', 'ContactUsController@getViewContactProjectOwner')->name('ContactProjectOwner');
            Route::post('/Send_ContactProjectOwner', 'ContactUsController@sendMessageContactProjectOwner')->name('Send_ContactProjectOwner');
        });
        Auth::routes(['verify' => true]);
        Route::group(['middleware' => ['auth']], function () {
            //Privacy Policy
            Route::get('PrivacyPolicy', 'MainController@privacyPolicy')->name('policy');
            Route::post('PrivacyPolicy/submit', 'MainController@privacyPolicySubmit')->name('policy.submit');
            Route::get('delete_account', 'UsersController@deleteAccount')->name('delete_account');

            Route::group(['middleware' => ['PrivacyPolicy', 'user_projects']], function () {
                //Ajax
                Route::get('/get_cities', 'AjaxRequestsController@getCities')->name('get.cities');
                Route::get('/get_date', 'AjaxRequestsController@getdate')->name('get.date');
                # Countries - Status - Cities
                Route::Post('/get_status', 'AjaxRequestsController@getStatus')->name('location.get.status');
                Route::Post('/get_cities', 'AjaxRequestsController@getCities')->name('location.get.cities');



                Route::get('/', 'MainController@index')->name('home');
                Route::get('/sharingPage/{projectLand}', 'SharingController@index')->name('sharing.page');
                Route::post('/sharingLink/{projectLand}', 'SharingController@newLink')->name('sharingLink.store');
                Route::get('/sharingLinkStatus/{projectLand}/{sharing}', 'SharingController@changeStatus')->name('sharingLink.status');

                Route::get('ContactUs', 'ContactUsController@getView')->name('ContactUs');
                Route::post('Send_ContactUs', 'ContactUsController@sendMessage')->name('Send_ContactUs');

                Route::resource('user', 'UserController');
                Route::resource('projectLand', 'ProjectLandController');
                Route::get('{projectLand}/mainProjectPage', 'MainController@mainProjectPage')->name('main.project.page');

                //Sensitivity
                Route::get('{projectLand}/sensitivity', 'SensitivityController@form')->name('sensitivity.form');
                Route::post('{projectLand}/sensitivity', 'SensitivityController@formStore')->name('sensitivity.store.form');

                //Expenses Plans
                Route::get('{projectLand}/ExpensesPlan', 'ExpensesPlanController@form')->name('ExpensesPlan.form');
                Route::post('{projectLand}/ExpensesPlan', 'ExpensesPlanController@formStore')->name('ExpensesPlan.store.form');

                //DashBoard
                Route::get('{projectLand}/Dashboard', 'DashboardController@form')->name('dashboard.form');

                //Project Saleable Area
                Route::get('{projectLand}/projectSaleableArea/{type}', 'ProjectSaleableAreaController@form')->name('projectSaleableArea.form');
                Route::post('{projectLand}/projectSaleableArea/store/{type}', 'ProjectSaleableAreaController@formStore')->name('projectSaleableArea.store.form');

                //Construction & Land Scape Plans
                Route::get('{projectLand}/{type}', 'ConstructionLandScapePlanController@form')->name('ConstructionLandScapePlan.form');
                Route::post('{projectLand}/{type}', 'ConstructionLandScapePlanController@formStore')->name('ConstructionLandScapePlan.store.form');
            });
        });
    }
);
