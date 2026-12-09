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
	'ACP_ISAAC_SB_SETTINGS'    => 'Configuración del Shoutbox',
	'LOG_ISAAC_SB_SETTINGS_UPDATED'    => '<strong>Configuración del Shoutbox actualizada</strong>',
	'LOG_ISAAC_SB_PURGED'      => '<strong>Todos los mensajes del Shoutbox eliminados</strong><br />» %d mensajes eliminados',
	'LOG_ISAAC_SB_PRUNED'      => '<strong>Mensajes antiguos del Shoutbox purgados automáticamente</strong><br />» %d mensajes eliminados',
]);
