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
	'ACP_ISAAC_SB_SETTINGS'               => '聊天室设置',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'       => '在此页面中，您可以配置聊天室的显示方式、刷新频率、防灌水保护以及消息自动清理功能。',

	'ACP_ISAAC_SB_DISPLAY_SECTION'        => '显示与刷新设置',
	'ACP_ISAAC_SB_POSITION'               => '首页聊天室位置',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'       => '选择聊天室在论坛首页的显示位置。',
	'ACP_ISAAC_SB_POS_TOP'                => '顶部（版块列表上方）',
	'ACP_ISAAC_SB_POS_BOTTOM'             => '底部（版块列表下方）',
	'ACP_ISAAC_SB_HEIGHT'                 => '消息窗口高度（像素）',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'         => '消息滚动区域的高度，单位为像素（120–800，默认：250）。',
	'ACP_ISAAC_SB_REFRESH'                => '自动刷新间隔（秒）',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'        => '系统每隔多少秒检查一次新消息（2–60 秒，默认：5）。',
	'ACP_ISAAC_SB_DATEFORMAT'             => '默认日期格式',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'     => '显示在每条聊天消息旁边的默认日期和时间格式。',

	'ACP_ISAAC_SB_SECURITY_SECTION'       => '防灌水保护与限制',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'         => '防灌水间隔（秒）',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN' => '同一用户发送两条消息之间的最短等待时间（设为 0 则禁用）。',
	'ACP_ISAAC_SB_MAX_LENGTH'             => '最大消息长度（字符）',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'     => '每条消息允许的最大字符数（50–5000，默认：500）。',

	'ACP_ISAAC_SB_PRUNE_SECTION'          => '自动与手动清理消息',
	'ACP_ISAAC_SB_PRUNE_ENABLE'           => '启用自动清理旧消息',
	'ACP_ISAAC_SB_PRUNE_DAYS'             => '删除早于以下天数的消息',
	'ACP_ISAAC_SB_PURGE_NOW'              => '立即清空所有聊天消息',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'      => '此操作将永久删除聊天室中的所有现有消息。',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'          => '立即删除所有消息',
	'ACP_ISAAC_SB_PURGE_CONFIRM'          => '您确定要永久删除聊天室中的所有消息吗？',
	'ACP_ISAAC_SB_PURGED_SUCCESS'         => '已成功从聊天室中删除 %d 条消息。',
]);
