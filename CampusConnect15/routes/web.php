
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'CampusConnect API is running!',
        'version' => '1.0.0',
        'endpoints' => [
            'health' => '/api/v1/health',
            'register' => '/api/v1/auth/register',
            'login' => '/api/v1/auth/login',
            'logout' => '/api/v1/auth/logout',
            'students' => '/api/v1/students',
            'announcements' => '/api/v1/announcements',
            'events' => '/api/v1/events',
            'schedules' => '/api/v1/schedules',
            'notifications' => '/api/v1/notifications',
            'chatbot' => '/api/v1/chatbot',
            'pretty_print' => '/api/v1/pretty-print',
        ],
    ], 200, [], JSON_PRETTY_PRINT);
});
