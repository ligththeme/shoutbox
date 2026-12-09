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
	'ACP_ISAAC_SB_TITLE'            => 'Shoutbox',
	'ACP_ISAAC_SB_SETTINGS'         => 'Shoutbox Settings',

	'LOG_ISAAC_SB_PRUNED'           => '<strong>Pruned shoutbox messages</strong><br />» Deleted %d old messages',
	'LOG_ISAAC_SB_PURGED'           => '<strong>Purged all shoutbox messages</strong><br />» Deleted %d messages',
	'LOG_ISAAC_SB_SETTINGS_UPDATED' => '<strong>Updated Shoutbox settings</strong>',
]);
