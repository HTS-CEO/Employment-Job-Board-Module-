<?php

return [
    [
        'name' => 'Jobs',
        'flag' => 'plugin.job',
    ],
    [
        'name' => 'Job',
        'flag' => 'admin.job.index',  // Updated to match the route name
        'parent_flag' => 'plugin.job',
    ],

    [
        'name' => 'Application',
        'flag' => 'plugin.application',
    ],
    [
        'name' => 'Application',
        'flag' => 'admin.applicatio.index',  // Updated to match the route name
        'parent_flag' => 'plugin.applicatio',
    ],
];
