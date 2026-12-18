<?php

return [
    'table' => 'activity_logs',
    'model' => \GordeevPro\FilamentActivityLog\Models\ActivityLog::class,
    'retention_days' => 90,
    'log_auth_events' => false,
    'ignored_attributes' => [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'updated_at',
    ],
];
