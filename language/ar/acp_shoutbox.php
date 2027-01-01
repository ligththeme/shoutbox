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
	'ACP_ISAAC_SB_SETTINGS'              => 'إعدادات صندوق الدردشة',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'      => 'تكوين خيارات العرض ومعدل التحديث والحماية من الإغراق وتفاعلات الرموز التعبيرية وتنظيف الرسائل لصندوق الدردشة.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'       => 'إعدادات العرض والتحديث',
	'ACP_ISAAC_SB_POSITION'              => 'موضع صندوق الدردشة في الصفحة الرئيسية',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'      => 'حدد مكان ظهور صندوق الدردشة في الصفحة الرئيسية للمنتدى.',
	'ACP_ISAAC_SB_POS_TOP'               => 'الأعلى (فوق قائمة المنتديات)',
	'ACP_ISAAC_SB_POS_BOTTOM'            => 'الأسفل (تحت قائمة المنتديات)',
	'ACP_ISAAC_SB_POS_HIDDEN'            => 'مخفي (عدم العرض في الصفحة الرئيسية)',
	'ACP_ISAAC_SB_HEIGHT'                => 'ارتفاع منطقة الرسائل (بالبكسل)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'        => 'ارتفاع نافذة الدردشة القابلة للتمرير بالبكسل (350–850، الافتراضي: 400).',
	'ACP_ISAAC_SB_REFRESH'               => 'الفاصل الزمني للتحديث التلقائي (بالثواني)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'       => 'معدل تحقق المتصفح من الرسائل الجديدة (2–60 ثانية، الافتراضي: 5).',
	'ACP_ISAAC_SB_ONLINE_LIMIT'          => 'الحد الأقصى للمتصلين المعروضين',
	'ACP_ISAAC_SB_ONLINE_LIMIT_EXPLAIN'  => 'الحد الأقصى لعدد المستخدمين المعروضين في الشريط الجانبي للمتصلين (20–500، الافتراضي: 100). سيستمر عداد العنوان في عرض الإجمالي الكامل.',
	'ACP_ISAAC_SB_DATEFORMAT'            => 'تنسيق التاريخ الافتراضي',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'    => 'تنسيق التاريخ والوقت الافتراضي المعروض بجانب رسائل صندوق الدردشة.',
	'ACP_ISAAC_SB_REACTIONS'             => 'تفاعلات الرموز التعبيرية المسموح بها',
	'ACP_ISAAC_SB_REACTIONS_EXPLAIN'     => 'قائمة مفصولة بمسافات من رموز Unicode التعبيرية التي يمكن للمستخدمين النقر عليها للتفاعل أسفل الرسائل ومشاركات المواضيع (حتى 24 رمزاً). اتركه فارغاً لتعطيل التفاعلات.',

	'ACP_ISAAC_SB_SECURITY_SECTION'      => 'مكافحة الإغراق والحدود',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'        => 'فاصل الإغراق الزمني (بالثواني)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN'=> 'الحد الأدنى للتأخير المطلوب بين الرسائل المتتالية من نفس المستخدم (0 للتعطيل).',
	'ACP_ISAAC_SB_MAX_LENGTH'            => 'الحد الأقصى لطول الرسالة',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'    => 'الحد الأقصى لعدد الأحرف المسموح به لكل رسالة (50–5000، الافتراضي: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'         => 'التنظيف التلقائي واليدوي',
	'ACP_ISAAC_SB_PRUNE_ENABLE'          => 'تفعيل التنظيف التلقائي',
	'ACP_ISAAC_SB_PRUNE_DAYS'            => 'حذف الرسائل الأقدم من (أيام)',
	'ACP_ISAAC_SB_PURGE_NOW'             => 'حذف جميع رسائل صندوق الدردشة',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'     => 'إزالة كل رسالة نهائياً من جدول قاعدة بيانات صندوق الدردشة.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'         => 'حذف جميع الرسائل الآن',
	'ACP_ISAAC_SB_PURGE_CONFIRM'         => 'هل أنت متأكد أنك تريد حذف جميع رسائل صندوق الدردشة نهائياً؟',
	'ACP_ISAAC_SB_PURGED_SUCCESS'        => 'تم حذف %d رسالة من صندوق الدردشة بنجاح.',
));
