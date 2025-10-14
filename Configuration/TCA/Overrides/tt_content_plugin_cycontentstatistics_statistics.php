<?

defined('TYPO3') or die();


use TYPO3\CMS\Core\Schema\Struct\SelectItem;
use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;

defined('TYPO3') or die();

$extension = 'cyContentStatistics';
$extensionDir = 'cy_content_statistics';
$plugin = 'statistics';

$signatur = strtolower("{$extension}_{$plugin}");
$iconIdentifier = "{$extension}-{$plugin}";

$translationPath = "LLL:EXT:{$extensionDir}/Resources/Private/Language/locallang_be_{$plugin}.xlf:";

ExtensionManagementUtility::addPlugin(
    new SelectItem(
        'select',
        "{$translationPath}plugin.name",
        $signatur,
        "EXT:{$extensionDir}/Resources/Public/Icons/Extension.svg",
        $extension,
        "{$translationPath}plugin.description",
     ),
    'CType',
    $extension
);

ExtensionManagementUtility::addToAllTCAtypes(
    'tt_content',
    "--div--;{$translationPath}flexforms_general.title, pi_flexform, pages",
    $signatur,
    'after:palette:headers'
);

ExtensionManagementUtility::addPiFlexFormValue(
    '*',
    "FILE:EXT:{$extensionDir}/Configuration/Flexforms/{$plugin}.xml",
    $signatur,
);
