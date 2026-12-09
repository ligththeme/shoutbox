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
	'ISAAC_SB_TITLE'                  => '聊天室',
	'ISAAC_SB_PLACEHOLDER'            => '输入消息...',
	'ISAAC_SB_GUEST_NOTICE'           => '欢迎来到实时聊天室！登录或注册即可加入实时对话。',
	'ISAAC_SB_NO_PERMISSION'          => '您没有执行此操作的权限。',
	'ISAAC_SB_AJAX_ONLY'              => '此接口仅接受 AJAX 请求。',
	'ISAAC_SB_EMPTY_MESSAGE'          => '发送前请输入消息内容。',
	'ISAAC_SB_TOO_LONG'               => '您的消息过长（最多 %d 个字符）。',
	'ISAAC_SB_FLOOD_ERROR'            => '请等待 %d 秒后再发送下一条消息。',
	'ISAAC_SB_ERROR_TITLE'            => '聊天室错误',
	'ISAAC_SB_CONFIRM_TITLE'          => '确认操作',
	'ISAAC_SB_MISSING_ID'             => '缺少消息 ID。',
	'ISAAC_SB_NOT_FOUND'              => '找不到请求的消息。',
	'ISAAC_SB_DELETE_CONFIRM'         => '您确定要删除这条消息吗？',
	'ISAAC_SB_EDIT'                   => '编辑',
	'ISAAC_SB_SAVE'                   => '保存',
	'ISAAC_SB_CANCEL'                 => '取消',
	'ISAAC_SB_DELETE'                 => '删除',
	'ISAAC_SB_MENTION'                => '提及用户',
	'ISAAC_SB_SMILIES'                => '表情符号',
	'ISAAC_SB_TOGGLE_ONLINE'          => '显示或隐藏在线用户列表',
	'ISAAC_SB_SOUND_ON'               => '声音提醒已开启（点击静音）',
	'ISAAC_SB_SOUND_OFF'              => '声音提醒已静音（点击开启）',
	'ISAAC_SB_FULL_PAGE'              => '全屏打开聊天室',
	'ISAAC_SB_POPUP'                  => '在弹出窗口中打开',
	'ISAAC_SB_ONLINE_LABEL'           => '当前在线',
	'ISAAC_SB_GROUP_ADMINS'           => '管理员',
	'ISAAC_SB_GROUP_MODS'             => '全局版主',
	'ISAAC_SB_GROUP_ONLINE'           => '在线会员',
	'ISAAC_SB_STATUS_ONLINE'          => '在线',
	'ISAAC_SB_STATUS_IDLE'            => '闲置',
	'ISAAC_SB_STATUS_DND'             => '请勿打扰',
	'ISAAC_SB_STATUS_DND_DESC'        => '您将不会收到声音通知',
	'ISAAC_SB_STATUS_INVISIBLE'       => '隐身',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => '其他用户将不会看到您在线',
	'ISAAC_SB_DURATION_15M'           => '持续 15 分钟',
	'ISAAC_SB_DURATION_1H'            => '持续 1 小时',
	'ISAAC_SB_DURATION_8H'            => '持续 8 小时',
	'ISAAC_SB_DURATION_24H'           => '持续 24 小时',
	'ISAAC_SB_DURATION_3D'            => '持续 3 天',
	'ISAAC_SB_DURATION_FOREVER'       => '永久',
	'ISAAC_SB_USER_DATEFORMAT'        => '聊天室日期格式',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => '为聊天室选择自定义日期和时间格式。',
]);
