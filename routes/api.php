<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProjectController;
use App\Http\Controllers\API\TaskController;
use App\Http\Controllers\API\TeamController;
use App\Http\Controllers\API\BudgetController;
use App\Http\Controllers\API\ExpenseController;

// Projects
Route::apiResource('projects', ProjectController::class);

// Nested routes for project resources
Route::prefix('projects/{projectId}')->group(function () {
    Route::apiResource('tasks', TaskController::class);
    Route::apiResource('teams', TeamController::class);
    Route::apiResource('budgets', BudgetController::class);
    Route::apiResource('expenses', ExpenseController::class);
});
