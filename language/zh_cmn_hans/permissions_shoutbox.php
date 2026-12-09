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
	'ACL_U_ISAAC_SB_VIEW'   => '可以查看聊天室',
	'ACL_U_ISAAC_SB_POST'   => '可以在聊天室发送消息',
	'ACL_U_ISAAC_SB_QUOTE'  => '可以在聊天室提及用户',
	'ACL_U_ISAAC_SB_BBCODE' => '可以在聊天室使用 BBCode',
	'ACL_U_ISAAC_SB_EDIT'   => '可以编辑自己在聊天室的消息',
	'ACL_U_ISAAC_SB_DELETE' => '可以删除自己在聊天室的消息',
	'ACL_M_ISAAC_SB_EDIT'   => '可以编辑聊天室中的任何消息',
	'ACL_M_ISAAC_SB_DELETE' => '可以删除聊天室中的任何消息',
]);
