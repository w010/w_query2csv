<?php
defined('TYPO3')  OR  die ('Access denied.');


use TYPO3\CMS\Core\Utility\ExtensionManagementUtility;
use TYPO3\CMS\Extbase\Utility\ExtensionUtility;



$GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['w_query2csv'] = [
    // list of tables, that can't be exported
    'not_allowed_tables' => 'be_users,be_groups,be_sessions,fe_users,fe_groups,fe_sessions,fe_session_data',
];

/*ExtensionManagementUtility::addPItoST43(
	'w_query2csv',
	'',
	'_export',
	'list_type',
	0
);*/

ExtensionUtility::registerPlugin(
    'WQuery2csv',
    'Export',
    'LLL:EXT:w_query2csv/Resources/Private/Language/locallang_db.xlf:tt_content.list_type_export',
    'ext-wquery2csv-plugin'
);


// needed to avoid error 404
$GLOBALS['TYPO3_CONF_VARS']['FE']['cacheHash']['excludedParameters'] = array_merge(
    $GLOBALS['TYPO3_CONF_VARS']['FE']['cacheHash']['excludedParameters'],
    [
        'f', 'debug'
    ]
);


// Register TypoScript
ExtensionManagementUtility::addTypoScript(
    'w_query2csv',
    'setup',
    "@import 'EXT:w_query2csv/Configuration/TypoScript/setup.typoscript'",
    'defaultContentRendering'
);

ExtensionManagementUtility::addTypoScript(
    'w_query2csv',
    'constants',
    "@import 'EXT:w_query2csv/Configuration/TypoScript/constants.typoscript'",
    'defaultContentRendering'
);

