<?php

return [
    'navigation_group' => 'Administration',

    'resources' => [
        'user' => [
            'label' => 'User',
            'plural_label' => 'Users',
        ],
        'activity' => [
            'label' => 'Activity',
            'plural_label' => 'Activity Log',
        ],
    ],

    'widgets' => [
        'overview' => [
            'users' => 'Users',
            'roles' => 'Roles',
            'recent_activity' => 'Activity (last 24h)',
        ],
    ],
];
