<?php

/**
 *
 * This file is part of the "lending" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) 2025 C. Gogolin <service@cylancer.net>
 *
 */

return
    [
        'ctrl' => [
            'title' => 'LLL:EXT:cy_lending/Resources/Private/Language/locallang_db.xlf:tx_cylending_domain_model_product_lendingobject.object',
            'label' => 'title',
            'tstamp' => 'tstamp',
            'crdate' => 'crdate',
            'delete' => 'deleted',
            'default_sortby' => 'title',
            'iconfile' => 'EXT:cy_lending/Resources/Public/Icons/LendingObject.svg',
            'searchFields' => 'title',
        ],
        'types' => [
            '1' => [
                'showitem' => 'group_name, title, approver_group, observer_group, high_priority_group, quantity, color'
            ]
        ],
        'columns' => [
            'title' => [
                'label' => 'title',
                'config' => [
                    'type' => 'input',
                    'nullable' => false,
                    'eval' => 'trim',
                    'max' => 255,
                    'min' => 3,
                    'required' => true,
                ]
            ],
            'color' => [
                'label' => 'color',
                'config' => [
                    'type' => 'color',
                    'required' => true,
                ]
            ],
        ]

    ];