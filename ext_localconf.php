<?php

use TYPO3\CMS\Extbase\Utility\ExtensionUtility;
use Cylancer\CyContentStatistics\Controller\StatisticsController;

defined('TYPO3') || die();

/**
 *
 * This file is part of the "Content statistics" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) 2025-2026 C. Gogolin <service@cylancer.net>
 *
 */

// The plugin is cacheable: its HTML depends only on the FlexForm, the counting runs in the browser
ExtensionUtility::configurePlugin(
    'CyContentStatistics',
    'Statistics',
    [
        StatisticsController::class => 'show',
    ]
);
