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
	'ACP_ISAAC_SB_SETTINGS'               => 'إعدادات صندوق الدردشة',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'       => 'يمكنك هنا ضبط طريقة العرض، ومعدل التحديث، والحماية من الإغراق، والتنظيف التلقائي للرسائل.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'        => 'إعدادات العرض والتحديث',
	'ACP_ISAAC_SB_POSITION'               => 'موقع صندوق الدردشة في الرئيسية',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'       => 'اختر المكان الذي سيظهر فيه صندوق الدردشة في الصفحة الرئيسية للمنتدى.',
	'ACP_ISAAC_SB_POS_TOP'                => 'في الأعلى (فوق قائمة المنتديات)',
	'ACP_ISAAC_SB_POS_BOTTOM'             => 'في الأسفل (تحت قائمة المنتديات)',
	'ACP_ISAAC_SB_HEIGHT'                 => 'ارتفاع نافذة الرسائل (بالبكسل)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'         => 'ارتفاع منطقة تمرير الرسائل بالبكسل (120–800، الافتراضي: 250).',
	'ACP_ISAAC_SB_REFRESH'                => 'معدل التحديث التلقائي (بالثواني)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'        => 'كل كم ثانية يقوم النظام بالتحقق من وجود رسائل جديدة (2–60 ثانية، الافتراضي: 5).',
	'ACP_ISAAC_SB_DATEFORMAT'             => 'تنسيق التاريخ الافتراضي',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'     => 'تنسيق التاريخ والوقت الذي سيظهر بجانب كل رسالة في الدردشة.',

	'ACP_ISAAC_SB_SECURITY_SECTION'       => 'الحماية من الإغراق والحدود',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'         => 'فترة الانتظار لمنع الإغراق (بالثواني)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN' => 'الحد الأدنى لوقت الانتظار بين رسائل نفس العضو (0 للتعطيل).',
	'ACP_ISAAC_SB_MAX_LENGTH'             => 'الحد الأقصى لطول الرسالة (بالأحرف)',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'     => 'أقصى عدد مسموح به من الأحرف في كل رسالة (50–5000، الافتراضي: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'          => 'التنظيف التلقائي واليدوي للرسائل',
	'ACP_ISAAC_SB_PRUNE_ENABLE'           => 'تفعيل التنظيف التلقائي للرسائل',
	'ACP_ISAAC_SB_PRUNE_DAYS'             => 'حذف الرسائل الأقدم من (أيام)',
	'ACP_ISAAC_SB_PURGE_NOW'              => 'حذف جميع رسائل الدردشة الآن',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'      => 'سيؤدي هذا الإجراء إلى حذف جميع الرسائل الموجودة في صندوق الدردشة نهائياً.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'          => 'احذف جميع الرسائل الآن',
	'ACP_ISAAC_SB_PURGE_CONFIRM'          => 'هل أنت متأكد من أنك تريد حذف جميع رسائل صندوق الدردشة نهائياً؟',
	'ACP_ISAAC_SB_PURGED_SUCCESS'         => 'تم حذف %d رسالة من صندوق الدردشة بنجاح.',
]);
