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
	'ACP_ISAAC_SB_TITLE'       => 'シャウトボックス',
	'ACP_ISAAC_SB_SETTINGS'    => 'シャウトボックス設定',
	'LOG_ISAAC_SB_SETTINGS_UPDATED'    => '<strong>シャウトボックス設定を更新しました</strong>',
	'LOG_ISAAC_SB_PURGED'      => '<strong>シャウトボックスのすべてのメッセージを削除しました</strong><br />» %d 件のメッセージを削除',
	'LOG_ISAAC_SB_PRUNED'      => '<strong>古いシャウトボックスのメッセージを自動削除しました</strong><br />» %d 件のメッセージを削除',
]);
