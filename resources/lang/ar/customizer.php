<?php

return [
    'label' => 'إعدادات النظام',

    'fields' => [
        'locale' => 'اللغة',
        'navigation_position' => 'موضع قائمة التنقل',
        'theme_mode' => 'المظهر',
        'filters_layout' => 'تخطيط الفلاتر',
        'default_pagination' => 'عدد السجلات الإفتراضي',
        'modal_slide_over' => 'نوع النافذة',
        'slide_over_position' => 'موضع النافذة الجانبية',
    ],

    'options' => [
        'navigation_position' => [
            'sidebar' => 'قائمة جانبية',
            'top' => 'قائمة علوية',
        ],

        'theme_mode' => [
            'system' => 'النظام',
            'light' => 'فاتح',
            'dark' => 'داكن',
        ],

        'filters_layout' => [
            'above_content' => 'أعلى المحتوى',
            'above_content_collapsible' => 'أعلى المحتوى (قابل للطي)',
            'below_content' => 'أسفل المحتوى',
            'before_content' => 'قبل المحتوى',
            'after_content' => 'بعد المحتوى',
            'before_content_collapsible' => 'قبل المحتوى (قابل للطي)',
            'after_content_collapsible' => 'بعد المحتوى (قابل للطي)',
            'dropdown' => 'قائمة منسدلة',
            'modal' => 'نافذة منبثقة',
            'hidden' => 'مخفي',
        ],

        'modal_slide_over' => [
            'slide_over' => 'نافذة جانبية',
            'modal' => 'نافذة منبثقة',
        ],

        'slide_over_position' => [
            'start' => 'البداية',
            'end' => 'النهاية',
        ],
    ],

    'response_messages' => [
        'saved' => 'تم حفظ إعدادات النظام بنجاح',
    ],
];
