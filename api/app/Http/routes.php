<?php

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It's a breeze. Simply tell Laravel the URIs it should respond to
| and give it the controller to call when that URI is requested.
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Health check
Route::get('/api/ping', function () {
    return response()->json(['ok' => true]);
});

// Authentication routes
Route::post('/api/auth/register', 'AuthController@register');
Route::post('/api/auth/login', 'AuthController@login');

// Protected routes
Route::group(['middleware' => 'api.auth'], function () {
    Route::post('/api/auth/logout', 'AuthController@logout');
    Route::get('/api/auth/user', 'AuthController@user');
    
    // Workflow routes (now protected)
    Route::get('/api/workflows', 'WorkflowController@index');
    Route::post('/api/workflows', 'WorkflowController@store');
    Route::get('/api/workflows/{id}', 'WorkflowController@show');
    Route::put('/api/workflows/{id}', 'WorkflowController@update');
    Route::patch('/api/workflows/{workflowId}/tasks/{taskId}/status', 'WorkflowController@updateTaskStatus');
    Route::patch('/api/workflows/{workflowId}/tasks/{taskId}/steps/{stepId}/status', 'WorkflowController@updateStepStatus');
});

// CORS preflight
Route::options('/api/{any}', 'WorkflowController@options')->where('any', '.*');
