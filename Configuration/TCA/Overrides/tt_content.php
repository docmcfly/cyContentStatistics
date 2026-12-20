<?php

defined('TYPO3') or die();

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

// Adds a new content element group...
$GLOBALS['TCA']['tt_content']['columns']['CType']['config']['itemGroups']['cyContentStatistics']
    = 'LLL:EXT:cy_content_statistics/Resources/Private/Language/locallang_be_statistics.xlf:plugin.group';
