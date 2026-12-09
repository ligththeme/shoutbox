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
	'ACP_ISAAC_SB_SETTINGS'    => 'Configurações da Shoutbox',
	'LOG_ISAAC_SB_SETTINGS_UPDATED'    => '<strong>Configurações da Shoutbox atualizadas</strong>',
	'LOG_ISAAC_SB_PURGED'      => '<strong>Todas as mensagens da Shoutbox eliminadas</strong><br />» %d mensagens eliminadas',
	'LOG_ISAAC_SB_PRUNED'      => '<strong>Mensagens antigas da Shoutbox limpas automaticamente</strong><br />» %d mensagens eliminadas',
]);
