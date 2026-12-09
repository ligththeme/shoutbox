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
	'ACP_ISAAC_SB_TITLE'            => 'צ׳אט קהילתי',
	'ACP_ISAAC_SB_SETTINGS'         => 'הגדרות צ׳אט',

	'LOG_ISAAC_SB_PRUNED'           => '<strong>ניקוי אוטומטי של הודעות צ׳אט</strong><br />» נמחקו %d הודעות ישנות',
	'LOG_ISAAC_SB_PURGED'           => '<strong>מחיקה ידנית של כל הודעות הצ׳אט</strong><br />» נמחקו %d הודעות',
	'LOG_ISAAC_SB_SETTINGS_UPDATED' => '<strong>הגדרות הצ׳אט עודכנו</strong>',
]);
