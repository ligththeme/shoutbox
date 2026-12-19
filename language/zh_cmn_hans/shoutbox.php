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
	'ISAAC_SB_TITLE'                  => '聊天室',
	'ISAAC_SB_PLACEHOLDER'            => '输入消息...',
	'ISAAC_SB_GUEST_NOTICE'           => '欢迎来到实时聊天室！登录或注册即可加入实时对话。',
	'ISAAC_SB_NO_PERMISSION'          => '您没有权限执行此操作。',
	'ISAAC_SB_AJAX_ONLY'              => '此接口仅接受 AJAX 请求。',
	'ISAAC_SB_EMPTY_MESSAGE'          => '发送前请输入消息内容。',
	'ISAAC_SB_TOO_LONG'               => '您的消息过长（最多 %d 个字符）。',
	'ISAAC_SB_FLOOD_ERROR'            => '请等待 %d 秒后再发送下一条消息。',
	'ISAAC_SB_ERROR_TITLE'            => '聊天室错误',
	'ISAAC_SB_CONFIRM_TITLE'          => '确认操作',
	'ISAAC_SB_MISSING_ID'             => '缺少消息 ID。',
	'ISAAC_SB_NOT_FOUND'              => '找不到请求的消息。',
	'ISAAC_SB_DELETE_CONFIRM'         => '您确定要删除此消息吗？',
	'ISAAC_SB_EDIT'                   => '编辑',
	'ISAAC_SB_SAVE'                   => '保存',
	'ISAAC_SB_CANCEL'                 => '取消',
	'ISAAC_SB_DELETE'                 => '删除',
	'ISAAC_SB_MENTION'                => '提及用户',
	'ISAAC_SB_BBCODE_BOLD'            => '粗体',
	'ISAAC_SB_BBCODE_ITALIC'          => '斜体',
	'ISAAC_SB_BBCODE_UNDERLINE'       => '下划线',
	'ISAAC_SB_BBCODE_URL'             => '链接',
	'ISAAC_SB_SMILIES'                => '表情符号',
	'ISAAC_SB_TOGGLE_ROOMS'           => '显示/隐藏房间列表',
	'ISAAC_SB_TOGGLE_ONLINE'          => '显示/隐藏在线用户列表',
	'ISAAC_SB_LOBBY'                  => '大厅',
	'ISAAC_SB_LOBBY_DESC'             => '论坛首页 · 主实时聊天室',
	'ISAAC_SB_SELECT_FORUM'           => '选择版块...',
	'ISAAC_SB_NO_TOPICS'              => '此版块中未找到主题。',
	'ISAAC_SB_TOPIC_NOT_FOUND'        => '找不到所选的主题房间。',
	'ISAAC_SB_SOUND_ON'               => '声音提醒已开启（点击静音）',
	'ISAAC_SB_SOUND_OFF'              => '声音提醒已静音（点击取消静音）',
	'ISAAC_SB_FULL_PAGE'              => '打开全屏页面聊天室',
	'ISAAC_SB_MOBILE_PAGE'            => '打开移动版聊天室',
	'ISAAC_SB_FULLSCREEN_ENTER'       => '进入全屏',
	'ISAAC_SB_FULLSCREEN_EXIT'        => '退出全屏',
	'ISAAC_SB_FULLSCREEN_ACTIVE'      => '已在全屏模式下运行',
	'ISAAC_SB_IOS_FS_TITLE'           => '在 iPhone 上全屏显示',
	'ISAAC_SB_IOS_FS_BODY'            => 'iOS Safari 限制了浏览器全屏功能。要启用全屏：<br />1. 点击浏览器底部的<strong>分享</strong>按钮。<br />2. 选择<strong>“添加到主屏幕”</strong>。<br />3. 从主屏幕打开新图标。',
	'ISAAC_SB_BACK_TO_FORUM'          => '返回论坛首页',
	'ISAAC_SB_ONLINE_LABEL'           => '聊天室在线',
	'ISAAC_SB_GROUP_ADMINS'           => '管理员',
	'ISAAC_SB_GROUP_MODS'             => '全局版主',
	'ISAAC_SB_GROUP_BOTS'             => '机器人',
	'ISAAC_SB_GROUP_ONLINE'           => '在线用户',
	'ISAAC_SB_STATUS_ONLINE'          => '在线',
	'ISAAC_SB_STATUS_IDLE'            => '离开',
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
	'ISAAC_SB_TYPING_ONE'             => '%s 正在输入...',
	'ISAAC_SB_TYPING_TWO'             => '%1$s 和 %2$s 正在输入...',
	'ISAAC_SB_TYPING_MANY'            => '多位用户正在输入...',
	'ISAAC_SB_USER_DATEFORMAT'        => '聊天室日期格式',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => '专为聊天室选择自定义日期格式。',
	'ISAAC_SB_PROFILE_POSTS'          => '帖子',
	'ISAAC_SB_PROFILE_JOINED'         => '注册时间',
	'ISAAC_SB_PROFILE_VIEW'           => '查看个人资料',
	'ISAAC_SB_PROFILE_PM'             => '发送私信',
	'ISAAC_SB_PROFILE_LOADING'        => '正在加载个人资料...',
));
