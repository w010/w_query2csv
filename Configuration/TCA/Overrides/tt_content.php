<?php
defined('TYPO3')  OR  die ('Access denied.');


//use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;


/*
ExtensionManagementUtility::addPlugin([
		'LLL:EXT:w_query2csv/Resources/Private/Language/locallang_db.xlf:tt_content.list_type_export',
		'w_query2csv_export',
		'ext-wquery2csv-plugin',    // icon
	],
	ExtensionUtility::PLUGIN_TYPE_CONTENT_ELEMENT,
	'w_query2csv'
);
*/

// Add plugin to content element wizard
ExtensionUtility::registerPlugin(
    'WQuery2csv',
    'Export',
    'LLL:EXT:w_query2csv/Resources/Private/Language/locallang_db.xlf:tt_content.list_type_export',
    'ext-wquery2csv-plugin'
);
