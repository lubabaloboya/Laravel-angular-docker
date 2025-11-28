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

Route::get('/api/workflows', function () {
    return response()->json([
        ['id' => '1', 'name' => 'Onboarding Process', 'description' => 'New employee onboarding workflow', 'tasks' => []],
        ['id' => '2', 'name' => 'Onboarding Process 2', 'description' => 'New employee onboarding workflow 2', 'tasks' => []],
    ]);
});

Route::get('/', function () {
    return view('welcome');
});

// Health check
Route::get('/api/ping', function () {
    return response()->json(['ok' => true]);
});

// Simple JSON API endpoints for Angular app
Route::options('/api/{any}', 'WorkflowController@options')->where('any', '.*');
Route::get('/api/workflows', 'WorkflowController@index');
Route::get('/api/workflows/{id}', 'WorkflowController@show');
Route::post('/api/workflows', 'WorkflowController@store');
Route::put('/api/workflows/{id}', 'WorkflowController@update');
Route::patch('/api/workflows/{workflowId}/tasks/{taskId}/status', 'WorkflowController@updateTaskStatus');
Route::patch('/api/workflows/{workflowId}/tasks/{taskId}/steps/{stepId}/status', 'WorkflowController@updateStepStatus');
