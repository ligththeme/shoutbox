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
	$lang = array();
}

$lang = array_merge($lang, array(
	'ACP_ISAAC_SB_SETTINGS'              => '聊天室设置',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'      => '配置聊天室的显示选项、刷新频率、防灌水保护、表情回应以及消息清理规则。',

	'ACP_ISAAC_SB_DISPLAY_SECTION'       => '显示与刷新设置',
	'ACP_ISAAC_SB_POSITION'              => '首页聊天室位置',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'      => '选择聊天室在论坛首页上的显示位置。',
	'ACP_ISAAC_SB_POS_TOP'               => '顶部（版块列表上方）',
	'ACP_ISAAC_SB_POS_BOTTOM'            => '底部（版块列表下方）',
	'ACP_ISAAC_SB_POS_HIDDEN'            => '隐藏（不在首页显示）',
	'ACP_ISAAC_SB_HEIGHT'                => '消息区域高度（像素）',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'        => '可滚动聊天窗口的高度（像素，350–850，默认：400）。',
	'ACP_ISAAC_SB_REFRESH'               => '自动刷新间隔（秒）',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'       => '客户端检查新消息的频率（2–60 秒，默认：5）。',
	'ACP_ISAAC_SB_ONLINE_LIMIT'          => '最大显示在线用户数',
	'ACP_ISAAC_SB_ONLINE_LIMIT_EXPLAIN'  => '在线侧边栏中显示的最大用户数量（20–500，默认：100）。顶部计数器仍会显示完整总数。',
	'ACP_ISAAC_SB_DATEFORMAT'            => '默认日期格式',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'    => '聊天室消息旁显示的默认日期和时间格式。',
	'ACP_ISAAC_SB_REACTIONS'             => '允许的表情回应',
	'ACP_ISAAC_SB_REACTIONS_EXPLAIN'     => '以空格分隔的 Unicode 表情符号列表，用户可在消息和主题帖下方点击回应（最多 24 个表情）。留空则禁用回应功能。',

	'ACP_ISAAC_SB_SECURITY_SECTION'      => '防灌水与限制',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'        => '灌水间隔（秒）',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN'=> '同一用户连续发送消息之间所需的最小延迟时间（设为 0 则禁用）。',
	'ACP_ISAAC_SB_MAX_LENGTH'            => '最大消息长度',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'    => '每条消息允许的最大字符数（50–5000，默认：500）。',

	'ACP_ISAAC_SB_PRUNE_SECTION'         => '自动与手动清理',
	'ACP_ISAAC_SB_PRUNE_ENABLE'          => '启用自动清理',
	'ACP_ISAAC_SB_PRUNE_DAYS'            => '删除早于以下天数的消息',
	'ACP_ISAAC_SB_PURGE_NOW'             => '清空所有聊天室消息',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'     => '从聊天室数据库表中永久删除所有消息。',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'         => '立即清空所有消息',
	'ACP_ISAAC_SB_PURGE_CONFIRM'         => '您确定要永久删除所有聊天室消息吗？',
	'ACP_ISAAC_SB_PURGED_SUCCESS'        => '已成功删除 %d 条聊天室消息。',
));
