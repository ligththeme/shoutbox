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
	$lang = array();
}

$lang = array_merge($lang, array(
	'ACL_U_ISAAC_SB_VIEW'   => 'יכול לצפות בתיבת הצ׳אט',
	'ACL_U_ISAAC_SB_POST'   => 'יכול לשלוח הודעות בתיבת הצ׳אט',
	'ACL_U_ISAAC_SB_QUOTE'  => 'יכול להשתמש בכפתורי אזכור מהיר בתיבת הצ׳אט',
	'ACL_U_ISAAC_SB_BBCODE' => 'יכול להשתמש ב-BBCode בתיבת הצ׳אט',
	'ACL_U_ISAAC_SB_EDIT'   => 'יכול לערוך הודעות של עצמו בתיבת הצ׳אט',
	'ACL_U_ISAAC_SB_DELETE' => 'יכול למחוק הודעות של עצמו בתיבת הצ׳אט',
	'ACL_M_ISAAC_SB_EDIT'   => 'יכול לערוך כל הודעה בתיבת הצ׳אט',
	'ACL_M_ISAAC_SB_DELETE' => 'יכול למחוק כל הודעה בתיבת הצ׳אט',
));
