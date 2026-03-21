<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\User\UserController;
use App\Http\Controllers\Api\User\AdminUserController;
use App\Http\Controllers\Api\Project\ProjectController;
use App\Http\Controllers\Api\Task\TaskController;
use App\Http\Controllers\Api\Task\TimeTrackingController;
use App\Http\Controllers\Api\Chat\ChatController;
use App\Http\Controllers\Api\Chat\TypingIndicatorController;
use App\Http\Controllers\Api\Notification\NotificationController;
use App\Http\Controllers\Api\Analytics\DashboardController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Authentication
    Route::post('auth/logout', [AuthController::class, 'logout']);
    Route::get('auth/me', [AuthController::class, 'me']);
    Route::put('auth/profile', [AuthController::class, 'updateProfile']);
    Route::post('auth/avatar', [AuthController::class, 'updateAvatar']);

    // User routes
    Route::prefix('user')->group(function () {
        Route::get('profile', [UserController::class, 'profile']);
        Route::put('profile', [UserController::class, 'updateProfile']);
        Route::get('activity-summary', [UserController::class, 'activitySummary']);
    });

    // Admin-only routes
    Route::middleware('role:admin')->group(function () {
        Route::prefix('admin')->group(function () {
            Route::get('users', [AdminUserController::class, 'index']);
            Route::get('users/{id}', [AdminUserController::class, 'show']);
            Route::put('users/{id}', [AdminUserController::class, 'update']);
            Route::delete('users/{id}', [AdminUserController::class, 'destroy']);
            Route::get('workers', [AdminUserController::class, 'workers']);
            Route::get('clients', [AdminUserController::class, 'clients']);
        });
    });

    // Project routes
    Route::prefix('projects')->group(function () {
        Route::get('/', [ProjectController::class, 'index']);
        Route::post('/', [ProjectController::class, 'store']);
        Route::get('/{id}', [ProjectController::class, 'show']);
        Route::put('/{id}', [ProjectController::class, 'update']);
        Route::delete('/{id}', [ProjectController::class, 'destroy']);
        Route::post('/{id}/workers', [ProjectController::class, 'assignWorkers']);
        Route::delete('/{projectId}/workers/{workerId}', [ProjectController::class, 'removeWorker']);
        Route::get('/{id}/statistics', [ProjectController::class, 'statistics']);
    });

    // Task routes
    Route::prefix('tasks')->group(function () {
        Route::get('/', [TaskController::class, 'index']);
        Route::post('/', [TaskController::class, 'store']);
        Route::get('/{id}', [TaskController::class, 'show']);
        Route::put('/{id}', [TaskController::class, 'update']);
        Route::delete('/{id}', [TaskController::class, 'destroy']);
        Route::post('/{id}/assign', [TaskController::class, 'assignToWorker']);
        Route::post('/{id}/progress', [TaskController::class, 'updateProgress']);
        Route::post('/{id}/start-timer', [TimeTrackingController::class, 'start']);
        Route::post('/{id}/stop-timer', [TimeTrackingController::class, 'stop']);
        Route::get('/{id}/time-logs', [TimeTrackingController::class, 'logs']);
        Route::get('/my', [TaskController::class, 'myTasks']);
    });

    // Task Kanban routes
    Route::get('projects/{projectId}/tasks/kanban', [TaskController::class, 'kanban']);
    Route::post('projects/{projectId}/tasks/reorder', [TaskController::class, 'reorder']);

    // Time tracking routes
    Route::prefix('time-tracking')->group(function () {
        Route::get('my-logs', [TimeTrackingController::class, 'myLogs']);
    });

    // Chat routes
    Route::prefix('chat')->group(function () {
        Route::get('conversations', [ChatController::class, 'conversations']);
        Route::get('messages/private/{userId}', [ChatController::class, 'getPrivateMessages']);
        Route::get('messages/project/{projectId}', [ChatController::class, 'getProjectMessages']);
        Route::post('messages/private', [ChatController::class, 'sendPrivateMessage']);
        Route::post('messages/project/{projectId}', [ChatController::class, 'sendProjectMessage']);
        Route::post('messages/{messageId}/read', [ChatController::class, 'markAsRead']);
        Route::post('messages/read-all', [ChatController::class, 'markAllAsRead']);
        Route::get('unread-count', [ChatController::class, 'unreadCount']);
        Route::post('typing', [TypingIndicatorController::class, 'store']);
    });

    // Notification routes
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::post('/{id}/read', [NotificationController::class, 'markAsRead']);
        Route::post('/read-all', [NotificationController::class, 'markAllAsRead']);
        Route::get('/unread-count', [NotificationController::class, 'unreadCount']);
    });

    // Analytics routes
    Route::prefix('analytics')->group(function () {
        Route::get('dashboard', [DashboardController::class, 'index']);
        Route::get('overview', [DashboardController::class, 'overview']);
        Route::get('recent-projects', [DashboardController::class, 'recentProjects']);
        Route::get('active-tasks', [DashboardController::class, 'activeTasks']);
        Route::get('revenue-stats', [DashboardController::class, 'revenueStats']);
        Route::get('worker-productivity', [DashboardController::class, 'workerProductivity']);
    });
});
