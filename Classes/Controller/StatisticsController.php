<?php

declare(strict_types=1);

namespace Cylancer\CyContentStatistics\Controller;

use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;
use TYPO3\CMS\Extbase\Utility\LocalizationUtility;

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
class StatisticsController extends ActionController
{
    private const CHART_TYPES = ['bar', 'doughnut', 'line', 'polar', 'radar'];

    private const DEFAULT_MAX_HEIGHT = 250;

    private const UPPER_MAX_HEIGHT = 2000;

    public function showAction(): ResponseInterface
    {
        $categories = [];
        foreach ($this->settings['section']['categories'] ?? [] as $entry) {
            $category = $entry['container']['category']['settings'] ?? [];
            $rule = (string)($category['categoryRegexRule'] ?? '');
            if ($rule === '') {
                continue;
            }
            $categories[] = [
                'title' => (string)($category['categoryTitle'] ?? ''),
                'rule' => $rule,
                'color' => (string)($category['categoryColor'] ?? ''),
            ];
        }

        $chartType = (string)($this->settings['chartType'] ?? '');
        if (!in_array($chartType, self::CHART_TYPES, true)) {
            $chartType = self::CHART_TYPES[0];
        }

        $maxHeight = $this->settings['maxHeight'] ?? '';
        $maxHeight = is_numeric($maxHeight) ? min(self::UPPER_MAX_HEIGHT, max(0, (int)$maxHeight)) : self::DEFAULT_MAX_HEIGHT;

        $summaryText = '';
        if ((bool)($this->settings['tooltipDisplaysSummary'] ?? false)) {
            $summaryText = LocalizationUtility::translate(
                'tooltipSummaryText',
                'CyContentStatistics',
                null,
                null,
                $this->request
            ) ?? '';
        }

        $config = [
            'chartType' => $chartType,
            'maxHeight' => $maxHeight,
            'hideZeroValues' => (bool)($this->settings['hideZeroValues'] ?? false),
            'summaryText' => $summaryText,
            'categories' => $categories,
        ];

        // Output as data attribute: Fluid escapes the JSON, no inline script needed
        $this->view->assign('config', json_encode($config, JSON_THROW_ON_ERROR));

        return $this->htmlResponse();
    }
}
