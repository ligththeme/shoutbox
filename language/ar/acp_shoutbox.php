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
	'ACP_ISAAC_SB_SETTINGS'              => 'إعدادات صندوق الدردشة',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'      => 'ضبط خيارات العرض، ومعدل التحديث، والحماية من الإغراق، وتنظيف الرسائل لصندوق الدردشة.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'       => 'إعدادات العرض والتحديث',
	'ACP_ISAAC_SB_POSITION'              => 'موضع صندوق الدردشة في الصفحة الرئيسية',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'      => 'اختر المكان الذي سيظهر فيه صندوق الدردشة في الصفحة الرئيسية للمنتدى.',
	'ACP_ISAAC_SB_POS_TOP'               => 'في الأعلى (فوق قائمة المنتديات)',
	'ACP_ISAAC_SB_POS_BOTTOM'            => 'في الأسفل (أسفل قائمة المنتديات)',
	'ACP_ISAAC_SB_HEIGHT'                => 'ارتفاع منطقة الرسائل (بكسل)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'        => 'ارتفاع نافذة الدردشة القابلة للتمرير بالبكسل (120–800، الافتراضي: 350).',
	'ACP_ISAAC_SB_REFRESH'               => 'فاصل التحديث التلقائي (ثوانٍ)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'       => 'معدل تحقق المتصفح من وجود رسائل جديدة (2–60 ثانية، الافتراضي: 5).',
	'ACP_ISAAC_SB_DATEFORMAT'            => 'تنسيق التاريخ الافتراضي',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'    => 'تنسيق التاريخ والوقت الافتراضي المعروض بجانب رسائل صندوق الدردشة.',

	'ACP_ISAAC_SB_SECURITY_SECTION'      => 'الحماية من الإغراق والحدود',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'        => 'فاصل الإغراق (ثوانٍ)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN'=> 'الحد الأدنى للانتظار المطلوب بين الرسائل المتتالية من نفس العضو (0 للتعطيل).',
	'ACP_ISAAC_SB_MAX_LENGTH'            => 'الحد الأقصى لطول الرسالة',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'    => 'الحد الأقصى لعدد الأحرف المسموح به في كل رسالة (50–5000، الافتراضي: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'         => 'التنظيف التلقائي واليدوي',
	'ACP_ISAAC_SB_PRUNE_ENABLE'          => 'تفعيل التنظيف التلقائي',
	'ACP_ISAAC_SB_PRUNE_DAYS'            => 'حذف الرسائل الأقدم من (أيام)',
	'ACP_ISAAC_SB_PURGE_NOW'             => 'حذف جميع رسائل صندوق الدردشة',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'     => 'يزيل نهائياً جميع الرسائل من جدول صندوق الدردشة في قاعدة البيانات.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'         => 'حذف جميع الرسائل الآن',
	'ACP_ISAAC_SB_PURGE_CONFIRM'         => 'هل أنت متأكد من أنك تريد حذف جميع رسائل صندوق الدردشة نهائياً؟',
	'ACP_ISAAC_SB_PURGED_SUCCESS'        => 'تم حذف %d رسالة من صندوق الدردشة بنجاح.',
]);
