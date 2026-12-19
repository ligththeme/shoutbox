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
	'ACL_U_ISAAC_SB_VIEW'   => 'シャウトボックスを閲覧できる',
	'ACL_U_ISAAC_SB_POST'   => 'シャウトボックスにメッセージを投稿できる',
	'ACL_U_ISAAC_SB_QUOTE'  => 'シャウトボックスでクイックメンションボタンを使用できる',
	'ACL_U_ISAAC_SB_BBCODE' => 'シャウトボックスで BBCode を使用できる',
	'ACL_U_ISAAC_SB_EDIT'   => 'シャウトボックス内の自分のメッセージを編集できる',
	'ACL_U_ISAAC_SB_DELETE' => 'シャウトボックス内の自分のメッセージを削除できる',
	'ACL_M_ISAAC_SB_EDIT'   => 'シャウトボックス内のすべてのメッセージを編集できる',
	'ACL_M_ISAAC_SB_DELETE' => 'シャウトボックス内のすべてのメッセージを削除できる',
));
