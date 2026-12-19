<?php
/**
 *
 * Isaac Shoutbox extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Isaac Mor
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = [];
}

$lang = array_merge($lang, [
	'ACP_ISAAC_SB_TITLE'            => 'תיבת צ׳אט',
	'ACP_ISAAC_SB_SETTINGS'         => 'הגדרות תיבת צ׳אט',

	'LOG_ISAAC_SB_PRUNED'           => '<strong>ניקוי הודעות מתיבת הצ׳אט</strong><br />» נמחקו %d הודעות ישנות',
	'LOG_ISAAC_SB_PURGED'           => '<strong>מחיקת כל הודעות תיבת הצ׳אט</strong><br />» נמחקו %d הודעות',
	'LOG_ISAAC_SB_SETTINGS_UPDATED' => '<strong>עודכנו הגדרות תיבת הצ׳אט</strong>',
]);
