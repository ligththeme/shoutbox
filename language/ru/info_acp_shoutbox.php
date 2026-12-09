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
	'ACP_ISAAC_SB_TITLE'       => 'Мини-чат (Shoutbox)',
	'ACP_ISAAC_SB_SETTINGS'    => 'Настройки мини-чата',
	'LOG_ISAAC_SB_SETTINGS_UPDATED'    => '<strong>Настройки мини-чата обновлены</strong>',
	'LOG_ISAAC_SB_PURGED'      => '<strong>Все сообщения мини-чата удалены</strong><br />» Удалено сообщений: %d',
	'LOG_ISAAC_SB_PRUNED'      => '<strong>Старые сообщения мини-чата автоматически очищены</strong><br />» Удалено сообщений: %d',
]);
