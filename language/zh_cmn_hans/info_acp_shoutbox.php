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
	'ACP_ISAAC_SB_TITLE'       => '聊天室 (Shoutbox)',
	'ACP_ISAAC_SB_SETTINGS'    => '聊天室设置',
	'LOG_ISAAC_SB_SETTINGS_UPDATED'    => '<strong>已更新聊天室设置</strong>',
	'LOG_ISAAC_SB_PURGED'      => '<strong>已清空所有聊天室消息</strong><br />» 已删除 %d 条消息',
	'LOG_ISAAC_SB_PRUNED'      => '<strong>已自动清理旧聊天室消息</strong><br />» 已删除 %d 条消息',
]);
