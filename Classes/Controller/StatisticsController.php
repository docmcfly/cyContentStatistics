<?php
namespace Cylancer\CyContentStatistics\Controller;

use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;

class StatisticsController extends ActionController
{
    public function showAction(): ResponseInterface
    {
        $categories = [];
        foreach ($this->settings['section']['categories'] as $tmp) {
            $categories[] = $tmp['container']['category']['settings'];

        }
        $this->view->assign('categories', json_encode($categories));
        $this->view->assign('chartType', $this->settings['chartType']);
        $this->view->assign('maxHeight', $this->settings['maxHeight']);
        $this->view->assign('hideZeroValues', $this->settings['hideZeroValues'] ?? 'false');
        $this->view->assign('tooltipDisplaysSummary', $this->settings['tooltipDisplaysSummary'] ?? 'false');

        return $this->htmlResponse();
    }
}
