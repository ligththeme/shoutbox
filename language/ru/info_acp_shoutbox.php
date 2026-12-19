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
	'ACP_ISAAC_SB_TITLE'            => 'Мини-чат',
	'ACP_ISAAC_SB_SETTINGS'         => 'Настройки мини-чата',

	'LOG_ISAAC_SB_PRUNED'           => '<strong>Очистка устаревших сообщений мини-чата</strong><br />» Удалено старых сообщений: %d',
	'LOG_ISAAC_SB_PURGED'           => '<strong>Полная очистка сообщений мини-чата</strong><br />» Удалено сообщений: %d',
	'LOG_ISAAC_SB_SETTINGS_UPDATED' => '<strong>Обновлены настройки мини-чата</strong>',
]);
