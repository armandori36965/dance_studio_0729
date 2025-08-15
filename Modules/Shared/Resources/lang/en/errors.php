<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Error Messages
    |--------------------------------------------------------------------------
    |
    | Common error messages for all modules
    |
    */

    'authorization' => [
        'insufficient_permissions' => 'Insufficient permissions to perform this operation',
        'access_denied' => 'Access denied',
        'unauthorized' => 'Unauthorized operation',
        'forbidden' => 'Access to this resource is forbidden',
    ],

    'validation' => [
        'invalid_email' => 'Invalid email format',
        'password_too_short' => 'Password is too short, minimum :min characters required',
        'password_too_weak' => 'Password is too weak, please include uppercase, lowercase, numbers and special characters',
        'required_field' => ':field is required',
        'unique_field' => ':field already exists, please use a different value',
        'invalid_format' => ':field format is incorrect',
    ],

    'database' => [
        'connection_error' => 'Database connection error',
        'query_error' => 'Database query error',
        'transaction_failed' => 'Database transaction failed',
        'record_not_found' => 'Record not found',
        'duplicate_entry' => 'Duplicate data record',
    ],

    'system' => [
        'internal_error' => 'Internal system error',
        'network_error' => 'Network connection error',
        'service_unavailable' => 'Service temporarily unavailable',
        'maintenance_mode' => 'System under maintenance, please try again later',
        'file_not_found' => 'File not found',
        'upload_failed' => 'File upload failed',
    ],

    'security' => [
        'invalid_token' => 'Invalid authentication token',
        'token_expired' => 'Authentication token has expired',
        'session_expired' => 'Session has expired, please login again',
        'too_many_attempts' => 'Too many attempts, please try again later',
        'suspicious_activity' => 'Suspicious activity detected',
    ],

    'business' => [
        'business_rule_violation' => 'Business rule violation',
        'invalid_operation' => 'Invalid operation',
        'state_transition_error' => 'State transition error',
        'constraint_violation' => 'Data constraint violation',
    ],
];
