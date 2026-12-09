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
	'ACL_U_ISAAC_SB_VIEW'   => 'יכול לצפות בצ׳אט החי',
	'ACL_U_ISAAC_SB_POST'   => 'יכול לשלוח הודעות בצ׳אט החי',
	'ACL_U_ISAAC_SB_QUOTE'  => 'יכול לתייג משתמשים בצ׳אט החי',
	'ACL_U_ISAAC_SB_BBCODE' => 'יכול להשתמש ב-BBCode בצ׳אט החי',
	'ACL_U_ISAAC_SB_EDIT'   => 'יכול לערוך הודעות של עצמו בצ׳אט החי',
	'ACL_U_ISAAC_SB_DELETE' => 'יכול למחוק הודעות של עצמו בצ׳אט החי',
	'ACL_M_ISAAC_SB_EDIT'   => 'יכול לערוך הודעות של משתמשים אחרים בצ׳אט החי',
	'ACL_M_ISAAC_SB_DELETE' => 'יכול למחוק הודעות של משתמשים אחרים בצ׳אט החי',
]);
