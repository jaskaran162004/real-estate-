<?php
// KolkataCommercials Route Registry
// Maps HTTP request methods and URI patterns to Controllers and Actions

return [
    'POST' => [
        '/api/auth/register'           => 'AuthController@register',
        '/api/auth/verify-email'       => 'AuthController@verifyEmail',
        '/api/auth/resend-otp'         => 'AuthController@resendOTP',
        '/api/auth/login'              => 'AuthController@login',
        '/api/auth/logout'             => 'AuthController@logout',
        '/api/auth/forgot-password'    => 'AuthController@forgotPassword',
        '/api/auth/reset-password'     => 'AuthController@resetPassword',
        '/api/properties'              => 'PropertyController@create',
        '/api/favorites'               => 'FavoriteController@add',
        '/api/leads'                   => 'LeadController@create',
        '/api/bookings'                => 'BookingController@create',
        '/api/admin/login'             => 'AdminController@login',
    ],
    'GET' => [
        '/api/dashboard/profile'       => 'AuthController@getProfile',
        '/api/dashboard/properties'    => 'PropertyController@getMyProperties',
        '/api/dashboard/leads'         => 'LeadController@getMyLeads',
        '/api/properties/search'       => 'PropertyController@search',
        '/api/properties/(\d+)'        => 'PropertyController@show',
        '/api/favorites'               => 'FavoriteController@get',
        '/api/admin/stats'             => 'AdminController@getStats',
        '/api/admin/users'             => 'AdminController@getUsers',
        '/api/admin/properties'        => 'AdminController@getProperties',
        '/api/admin/leads'             => 'AdminController@getLeads',
        '/api/admin/logs'              => 'AdminController@getLogs',
    ],
    'PUT' => [
        '/api/dashboard/profile'       => 'AuthController@updateProfile',
        '/api/dashboard/change-password' => 'AuthController@changePassword',
        '/api/properties/(\d+)'        => 'PropertyController@update',
        '/api/admin/users/(\d+)/status' => 'AdminController@updateUserStatus',
        '/api/admin/properties/(\d+)/approve' => 'AdminController@approveListing',
        '/api/admin/properties/(\d+)/reject'  => 'AdminController@rejectListing',
    ],
    'DELETE' => [
        '/api/properties/(\d+)'        => 'PropertyController@delete',
        '/api/favorites'               => 'FavoriteController@remove',
        '/api/admin/properties/(\d+)'  => 'AdminController@deleteSpamListing',
    ]
];
