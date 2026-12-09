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
	'ACL_U_ISAAC_SB_VIEW'   => 'يستطيع مشاهدة صندوق الدردشة',
	'ACL_U_ISAAC_SB_POST'   => 'يستطيع إرسال رسائل في صندوق الدردشة',
	'ACL_U_ISAAC_SB_QUOTE'  => 'يستطيع الإشارة للأعضاء في صندوق الدردشة',
	'ACL_U_ISAAC_SB_BBCODE' => 'يستطيع استخدام أكواد BBCode في صندوق الدردشة',
	'ACL_U_ISAAC_SB_EDIT'   => 'يستطيع تعديل رسائله الخاصة في صندوق الدردشة',
	'ACL_U_ISAAC_SB_DELETE' => 'يستطيع حذف رسائله الخاصة في صندوق الدردشة',
	'ACL_M_ISAAC_SB_EDIT'   => 'يستطيع تعديل أي رسالة في صندوق الدردشة',
	'ACL_M_ISAAC_SB_DELETE' => 'يستطيع حذف أي رسالة في صندوق الدردشة',
]);
