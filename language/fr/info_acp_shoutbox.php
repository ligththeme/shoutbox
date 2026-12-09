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
	'ACP_ISAAC_SB_SETTINGS'    => 'Paramètres de la Shoutbox',
	'LOG_ISAAC_SB_SETTINGS_UPDATED'    => '<strong>Paramètres de la Shoutbox mis à jour</strong>',
	'LOG_ISAAC_SB_PURGED'      => '<strong>Tous les messages de la Shoutbox supprimés</strong><br />» %d messages supprimés',
	'LOG_ISAAC_SB_PRUNED'      => '<strong>Anciens messages de la Shoutbox délestés automatiquement</strong><br />» %d messages supprimés',
]);
