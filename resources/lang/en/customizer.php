<?php

return [
    'label' => 'System Configuration',

    'fields' => [
        'locale' => 'Language',
        'navigation_position' => 'Navigation Position',
        'theme_mode' => 'Theme',
        'filters_layout' => 'Filters Layout',
        'default_pagination' => 'Default Pagination',
        'modal_slide_over' => 'Modal Type',
        'slide_over_position' => 'Slide-over Position',
    ],

    'options' => [
        'navigation_position' => [
            'sidebar' => 'Sidebar',
            'top' => 'Top Navigation',
        ],

        'theme_mode' => [
            'system' => 'System Default',
            'light' => 'Light',
            'dark' => 'Dark',
        ],

        'filters_layout' => [
            'above_content' => 'Above Content',
            'above_content_collapsible' => 'Above Content (Collapsible)',
            'below_content' => 'Below Content',
            'before_content' => 'Before Content',
            'after_content' => 'After Content',
            'before_content_collapsible' => 'Before Content (Collapsible)',
            'after_content_collapsible' => 'After Content (Collapsible)',
            'dropdown' => 'Dropdown',
            'modal' => 'Modal',
            'hidden' => 'Hidden',
        ],

        'modal_slide_over' => [
            'slide_over' => 'Slide-over',
            'modal' => 'Modal',
        ],

        'slide_over_position' => [
            'start' => 'Start',
            'end' => 'End',
        ],
    ],

    'response_messages' => [
        'saved' => 'System Configuration Was Saved Successfully',
    ],
];
