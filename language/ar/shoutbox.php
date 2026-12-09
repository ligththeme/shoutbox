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
	'ISAAC_SB_TITLE'                  => 'صندوق الدردشة',
	'ISAAC_SB_PLACEHOLDER'            => 'اكتب رسالة...',
	'ISAAC_SB_GUEST_NOTICE'           => 'مرحباً بك في الدردشة المباشرة! قم بتسجيل الدخول أو التسجيل للمشاركة في المحادثة في الوقت الفعلي.',
	'ISAAC_SB_NO_PERMISSION'          => 'ليس لديك صلاحية للقيام بهذا الإجراء.',
	'ISAAC_SB_AJAX_ONLY'              => 'نقطة الوصول هذه تقبل طلبات AJAX فقط.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'يرجى إدخال نص الرسالة قبل الإرسال.',
	'ISAAC_SB_TOO_LONG'               => 'رسالتك طويلة جداً (الحد الأقصى %d حرفاً).',
	'ISAAC_SB_FLOOD_ERROR'            => 'يرجى الانتظار %d ثانية قبل إرسال رسالة أخرى.',
	'ISAAC_SB_ERROR_TITLE'            => 'خطأ في صندوق الدردشة',
	'ISAAC_SB_CONFIRM_TITLE'          => 'تأكيد الإجراء',
	'ISAAC_SB_MISSING_ID'             => 'معرّف الرسالة مفقود.',
	'ISAAC_SB_NOT_FOUND'              => 'لم يتم العثور على الرسالة المطلوبة.',
	'ISAAC_SB_DELETE_CONFIRM'         => 'هل أنت متأكد من أنك تريد حذف هذه الرسالة؟',
	'ISAAC_SB_EDIT'                   => 'تعديل',
	'ISAAC_SB_SAVE'                   => 'حفظ',
	'ISAAC_SB_CANCEL'                 => 'إلغاء',
	'ISAAC_SB_DELETE'                 => 'حذف',
	'ISAAC_SB_MENTION'                => 'إشارة للعضو',
	'ISAAC_SB_SMILIES'                => 'الابتسامات',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'إظهار أو إخفاء قائمة المتصلين',
	'ISAAC_SB_SOUND_ON'               => 'التنبيهات الصوتية مفعّلة (انقر لكتم الصوت)',
	'ISAAC_SB_SOUND_OFF'              => 'التنبيهات الصوتية مكتومة (انقر للتفعيل)',
	'ISAAC_SB_FULL_PAGE'              => 'فتح صندوق الدردشة بملء الشاشة',
	'ISAAC_SB_POPUP'                  => 'فتح في نافذة منبثقة',
	'ISAAC_SB_ONLINE_LABEL'           => 'المتصلون في الدردشة',
	'ISAAC_SB_GROUP_ADMINS'           => 'المديرون العامون',
	'ISAAC_SB_GROUP_MODS'             => 'المشرفون العامون',
	'ISAAC_SB_GROUP_ONLINE'           => 'المتصلون',
	'ISAAC_SB_STATUS_ONLINE'          => 'متصل',
	'ISAAC_SB_STATUS_IDLE'            => 'خامل',
	'ISAAC_SB_STATUS_DND'             => 'عدم الإزعاج',
	'ISAAC_SB_STATUS_DND_DESC'        => 'لن تتلقى إشعارات صوتية',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'مخفي',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => 'لن تظهر كمتصل للآخرين',
	'ISAAC_SB_DURATION_15M'           => 'لمدة 15 دقيقة',
	'ISAAC_SB_DURATION_1H'            => 'لمدة ساعة واحدة',
	'ISAAC_SB_DURATION_8H'            => 'لمدة 8 ساعات',
	'ISAAC_SB_DURATION_24H'           => 'لمدة 24 ساعة',
	'ISAAC_SB_DURATION_3D'            => 'لمدة 3 أيام',
	'ISAAC_SB_DURATION_FOREVER'       => 'إلى الأبد',
	'ISAAC_SB_USER_DATEFORMAT'        => 'تنسيق التاريخ في الدردشة',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'اختر تنسيق تاريخ ووقت مخصص لصندوق الدردشة.',
]);
