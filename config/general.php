<?php

return [
    'schema_supported' => [
        Plugins\JobBoard\Models\JobBoard::class,
        Plugins\JobBoard\Models\Application::class,
    ],
    'jobs_page_slug' => 'jobs',
    'form_fields' => [
        'name' => ['type' => 'text', 'label' => 'Name', 'required' => true],
        'email' => ['type' => 'email', 'label' => 'Email', 'required' => true],
        'phone' => ['type' => 'text', 'label' => 'Phone', 'required' => true],
        'photo' => ['type' => 'file', 'label' => 'Photo', 'required' => false],
        'availability' => ['type' => 'textarea', 'label' => 'Availability', 'required' => false],
    ],
];
