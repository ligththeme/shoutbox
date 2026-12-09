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
	'ACP_ISAAC_SB_TITLE'       => 'Shoutbox',
	'ACP_ISAAC_SB_SETTINGS'    => 'Shoutbox-Einstellungen',
	'LOG_ISAAC_SB_SETTINGS_UPDATED'    => '<strong>Shoutbox-Einstellungen aktualisiert</strong>',
	'LOG_ISAAC_SB_PURGED'      => '<strong>Alle Shoutbox-Nachrichten gelöscht</strong><br />» %d Nachrichten gelöscht',
	'LOG_ISAAC_SB_PRUNED'      => '<strong>Alte Shoutbox-Nachrichten automatisch bereinigt</strong><br />» %d Nachrichten gelöscht',
]);
