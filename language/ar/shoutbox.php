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
	'ISAAC_SB_TITLE'                  => 'صندوق الدردشة',
	'ISAAC_SB_PLACEHOLDER'            => 'اكتب رسالة...',
	'ISAAC_SB_GUEST_NOTICE'           => 'مرحباً بك في الدردشة المباشرة! سجّل الدخول أو أنشئ حساباً للمشاركة في المحادثة الفورية.',
	'ISAAC_SB_NO_PERMISSION'          => 'ليس لديك الصلاحية لتنفيذ هذا الإجراء.',
	'ISAAC_SB_AJAX_ONLY'              => 'نقطة النهاية هذه تقبل طلبات AJAX فقط.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'يرجى كتابة رسالة قبل الإرسال.',
	'ISAAC_SB_TOO_LONG'               => 'رسالتك طويلة جداً (الحد الأقصى %d حرفاً).',
	'ISAAC_SB_FLOOD_ERROR'            => 'يرجى الانتظار %d ثانية قبل إرسال رسالة أخرى.',
	'ISAAC_SB_ERROR_TITLE'            => 'خطأ في صندوق الدردشة',
	'ISAAC_SB_CONFIRM_TITLE'          => 'تأكيد الإجراء',
	'ISAAC_SB_MISSING_ID'             => 'معرّف الرسالة مفقود.',
	'ISAAC_SB_NOT_FOUND'              => 'تعذّر العثور على الرسالة المطلوبة.',
	'ISAAC_SB_DELETE_CONFIRM'         => 'هل أنت متأكد من أنك تريد حذف هذه الرسالة؟',
	'ISAAC_SB_EDIT'                   => 'تعديل',
	'ISAAC_SB_SAVE'                   => 'حفظ',
	'ISAAC_SB_CANCEL'                 => 'إلغاء',
	'ISAAC_SB_DELETE'                 => 'حذف',
	'ISAAC_SB_MENTION'                => 'إشارة إلى العضو',
	'ISAAC_SB_BBCODE_BOLD'            => 'عريض',
	'ISAAC_SB_BBCODE_ITALIC'          => 'مائل',
	'ISAAC_SB_BBCODE_UNDERLINE'       => 'تسطير',
	'ISAAC_SB_BBCODE_URL'             => 'رابط',
	'ISAAC_SB_SMILIES'                => 'الابتسامات',
	'ISAAC_SB_TOGGLE_ROOMS'           => 'إظهار/إخفاء قائمة الغرف',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'إظهار/إخفاء المتواجدين حالياً',
	'ISAAC_SB_LOBBY'                  => 'الردهة',
	'ISAAC_SB_LOBBY_DESC'             => 'الرئيسية · الدردشة المباشرة العامة',
	'ISAAC_SB_SELECT_FORUM'           => 'اختر منتدى...',
	'ISAAC_SB_NO_TOPICS'              => 'لم يتم العثور على مواضيع في هذا المنتدى.',
	'ISAAC_SB_TOPIC_NOT_FOUND'        => 'تعذّر العثور على غرفة الموضوع المحددة.',
	'ISAAC_SB_SOUND_ON'               => 'التنبيهات الصوتية مفعّلة (انقر للكتم)',
	'ISAAC_SB_SOUND_OFF'              => 'التنبيهات الصوتية مكتومة (انقر للتفعيل)',
	'ISAAC_SB_FULL_PAGE'              => 'فتح صندوق الدردشة في صفحة كاملة',
	'ISAAC_SB_MOBILE_PAGE'            => 'فتح صندوق الدردشة للجوال',
	'ISAAC_SB_FULLSCREEN_ENTER'       => 'ملء الشاشة',
	'ISAAC_SB_FULLSCREEN_EXIT'        => 'إنهاء ملء الشاشة',
	'ISAAC_SB_FULLSCREEN_ACTIVE'      => 'يعمل بالفعل في وضع ملء الشاشة',
	'ISAAC_SB_IOS_FS_TITLE'           => 'ملء الشاشة على آيفون',
	'ISAAC_SB_IOS_FS_BODY'            => 'متصفح Safari على نظام iOS يمنع ملء الشاشة التلقائي. لتفعيل وضع ملء الشاشة:<br />1. اضغط على زر <strong>مشاركة</strong> أسفل المتصفح.<br />2. اختر <strong>«إضافة إلى الشاشة الرئيسية»</strong>.<br />3. افتح الأيقونة الجديدة من شاشتك الرئيسية.',
	'ISAAC_SB_BACK_TO_FORUM'          => 'العودة إلى رئيسية المنتدى',
	'ISAAC_SB_ONLINE_LABEL'           => 'المتواجدون في الدردشة',
	'ISAAC_SB_GROUP_ADMINS'           => 'المديرون العامون',
	'ISAAC_SB_GROUP_MODS'             => 'المشرفون العامون',
	'ISAAC_SB_GROUP_BOTS'             => 'محركات البحث والروبوتات',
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
	'ISAAC_SB_TYPING_ONE'             => '%s يكتب الآن...',
	'ISAAC_SB_TYPING_TWO'             => '%1$s و %2$s يكتبان الآن...',
	'ISAAC_SB_TYPING_MANY'            => 'عدة أعضاء يكتبون الآن...',
	'ISAAC_SB_USER_DATEFORMAT'        => 'تنسيق التاريخ في صندوق الدردشة',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'اختر تنسيق تاريخ مخصص لصندوق الدردشة فقط.',
	'ISAAC_SB_PROFILE_POSTS'          => 'المشاركات',
	'ISAAC_SB_PROFILE_JOINED'         => 'تاريخ التسجيل',
	'ISAAC_SB_PROFILE_VIEW'           => 'عرض الملف الشخصي',
	'ISAAC_SB_PROFILE_PM'             => 'إرسال رسالة خاصة',
	'ISAAC_SB_PROFILE_LOADING'        => 'جارٍ تحميل الملف الشخصي...',
));
