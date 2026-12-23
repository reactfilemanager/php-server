<?php
/**
 * @package    JMedia php-server
 * @author     ThemeXpert https://www.themexpert.com
 * @copyright  Copyright (C) 2019 - 2026 ThemeXpert. All rights reserved.
 * @license    MIT License (MIT); see LICENSE
 */

return [
    'root'    => null,
    'cache'   => null,
    'uploads' => [
        'max_upload_size' => 50,
        'mime_check' => false,
        'allowed_types' => ['.*'],
    ],
    'plugins' => [
        'core' => \ThemeXpert\FileManager\Plugins\Core::class,
        // 'pjpeg' => \ThemeXpert\FileManager\Plugins\ProgressiveJPEG::class,
    ]
];
