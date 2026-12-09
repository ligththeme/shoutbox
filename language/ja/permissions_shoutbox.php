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
	'ACL_U_ISAAC_SB_VIEW'   => 'シャウトボックスを閲覧できる',
	'ACL_U_ISAAC_SB_POST'   => 'シャウトボックスにメッセージを送信できる',
	'ACL_U_ISAAC_SB_QUOTE'  => 'シャウトボックスでユーザーをメンションできる',
	'ACL_U_ISAAC_SB_BBCODE' => 'シャウトボックスでBBCodeを使用できる',
	'ACL_U_ISAAC_SB_EDIT'   => 'シャウトボックス内の自分のメッセージを編集できる',
	'ACL_U_ISAAC_SB_DELETE' => 'シャウトボックス内の自分のメッセージを削除できる',
	'ACL_M_ISAAC_SB_EDIT'   => 'シャウトボックス内のすべてのメッセージを編集できる',
	'ACL_M_ISAAC_SB_DELETE' => 'シャウトボックス内のすべてのメッセージを削除できる',
]);
