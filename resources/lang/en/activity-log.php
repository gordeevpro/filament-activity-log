<?php

return [
    'navigation_label' => 'Activity log',
    'model_label' => 'Activity record',
    'empty_heading' => 'No activity recorded yet',
    'empty_description' => 'Model changes and authentication events will appear here automatically.',
    'sections' => [
        'event' => 'Event',
        'changes' => 'Changes (Old → New)',
        'context' => 'Actor & request context',
        'raw' => 'Raw JSON properties',
    ],
    'fields' => [
        'created_at' => 'Time',
        'event' => 'Event',
        'log_name' => 'Channel',
        'description' => 'Description',
        'causer' => 'User',
        'subject' => 'Subject',
        'field' => 'Field',
        'old' => 'Before',
        'new' => 'After',
        'ip' => 'IP address',
        'host' => 'Host',
        'user_agent' => 'User-Agent',
        'referrer' => 'Referrer',
    ],
    'filters' => [
        'from' => 'From date',
        'until' => 'Until date',
    ],
    'events' => [
        'created' => 'Created',
        'updated' => 'Updated',
        'deleted' => 'Deleted',
        'restored' => 'Restored',
        'login' => 'Signed in',
        'logout' => 'Signed out',
        'failed_login' => 'Failed login',
        'lockout' => 'Lockout',
        'custom' => 'Custom',
    ],
];
