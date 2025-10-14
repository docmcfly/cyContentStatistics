<?php

use TYPO3\CMS\Extbase\Utility\ExtensionUtility;
use Cylancer\CyContentStatistics\Controller\StatisticsController;

defined('TYPO3') || die();

// Register your plugin
ExtensionUtility::configurePlugin(
    'CyContentStatistics',
    'Statistics',
    [
        StatisticsController::class => 'show',
    ],
    // non-cacheable actions
    [
        StatisticsController::class => 'show',
    ],
    ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT
);
