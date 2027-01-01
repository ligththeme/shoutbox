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
	'ISAAC_SB_GUEST_NOTICE'           => 'مرحباً بك في الدردشة المباشرة! قم بتسجيل الدخول أو التسجيل للانضمام إلى المحادثة في الوقت الفعلي.',
	'ISAAC_SB_NO_PERMISSION'          => 'ليس لديك الصلاحية لتنفيذ هذا الإجراء.',
	'ISAAC_SB_AJAX_ONLY'              => 'نقطة النهاية هذه تقبل طلبات AJAX فقط.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'يرجى إدخال رسالة قبل الإرسال.',
	'ISAAC_SB_TOO_LONG'               => 'رسالتك طويلة جداً (الحد الأقصى %d حرف).',
	'ISAAC_SB_FLOOD_ERROR'            => 'يرجى الانتظار %d ثانية قبل إرسال رسالة أخرى.',
	'ISAAC_SB_ERROR_TITLE'            => 'خطأ في صندوق الدردشة',
	'ISAAC_SB_CONFIRM_TITLE'          => 'تأكيد الإجراء',
	'ISAAC_SB_MISSING_ID'             => 'معرف الرسالة مفقود.',
	'ISAAC_SB_NOT_FOUND'              => 'تعذر العثور على الرسالة المطلوبة.',
	'ISAAC_SB_DELETE_CONFIRM'         => 'هل أنت متأكد أنك تريد حذف هذه الرسالة؟',
	'ISAAC_SB_EDIT'                   => 'تعديل',
	'ISAAC_SB_SAVE'                   => 'حفظ',
	'ISAAC_SB_CANCEL'                 => 'إلغاء',
	'ISAAC_SB_DELETE'                 => 'حذف',
	'ISAAC_SB_MENTION'                => 'إشارة إلى المستخدم',
	'ISAAC_SB_QUOTE'                  => 'اقتباس الرسالة',
	'ISAAC_SB_BBCODE_BOLD'            => 'عريض',
	'ISAAC_SB_BBCODE_ITALIC'          => 'مائل',
	'ISAAC_SB_BBCODE_UNDERLINE'       => 'تسطير',
	'ISAAC_SB_BBCODE_URL'             => 'رابط',
	'ISAAC_SB_SMILIES'                => 'الابتسامات',
	'ISAAC_SB_TOGGLE_ROOMS'           => 'إظهار/إخفاء قائمة الغرف',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'إظهار/إخفاء قائمة المتصلين',
	'ISAAC_SB_LOBBY'                  => 'الردهة الرئيسية',
	'ISAAC_SB_LOBBY_DESC'             => 'الصفحة الرئيسية · الدردشة المباشرة العامة',
	'ISAAC_SB_SELECT_FORUM'           => 'اختر منتدى...',
	'ISAAC_SB_NO_TOPICS'              => 'لم يتم العثور على مواضيع في هذا المنتدى.',
	'ISAAC_SB_TOPIC_NOT_FOUND'        => 'تعذر العثور على غرفة الموضوع المحددة.',
	'ISAAC_SB_SOUND_ON'               => 'التنبيهات الصوتية مفعلة (انقر للكتم)',
	'ISAAC_SB_SOUND_OFF'              => 'التنبيهات الصوتية مكتومة (انقر لإلغاء الكتم)',
	'ISAAC_SB_FULL_PAGE'              => 'فتح صندوق الدردشة في صفحة كاملة',
	'ISAAC_SB_MOBILE_PAGE'            => 'فتح صندوق الدردشة للجوال',
	'ISAAC_SB_FULLSCREEN_ENTER'       => 'ملء الشاشة',
	'ISAAC_SB_FULLSCREEN_EXIT'        => 'إنهاء ملء الشاشة',
	'ISAAC_SB_FULLSCREEN_ACTIVE'      => 'يعمل بالفعل في وضع ملء الشاشة',
	'ISAAC_SB_IOS_FS_TITLE'           => 'ملء الشاشة على آيفون',
	'ISAAC_SB_IOS_FS_BODY'            => 'يحظر متصفح سفاري على نظام iOS وضع ملء الشاشة. لتفعيل ملء الشاشة:<br />1. اضغط على زر <strong>المشاركة</strong> في أسفل المتصفح.<br />2. اختر <strong>“إضافة إلى الشاشة الرئيسية”</strong>.<br />3. افتح الأيقونة الجديدة من شاشتك الرئيسية.',
	'ISAAC_SB_BACK_TO_FORUM'          => 'العودة إلى الصفحة الرئيسية للمنتدى',
	'ISAAC_SB_ONLINE_LABEL'           => 'متصلون في الدردشة',
	'ISAAC_SB_ONLINE_MORE'            => '+%d آخرين...',
	'ISAAC_SB_GROUP_ADMINS'           => 'الإدارة العامة',
	'ISAAC_SB_GROUP_MODS'             => 'المشرفون العامون',
	'ISAAC_SB_GROUP_BOTS'             => 'الروبوتات',
	'ISAAC_SB_GROUP_ONLINE'           => 'المتصلون',
	'ISAAC_SB_STATUS_ONLINE'          => 'متصل',
	'ISAAC_SB_STATUS_IDLE'            => 'خامل',
	'ISAAC_SB_STATUS_DND'             => 'ممنوع الإزعاج',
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
	'ISAAC_SB_TYPING_MANY'            => 'عدة مستخدمين يكتبون الآن...',
	'ISAAC_SB_USER_DATEFORMAT'        => 'تنسيق تاريخ صندوق الدردشة',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'اختر تنسيق تاريخ مخصص لصندوق الدردشة تحديداً.',
	'ISAAC_SB_PROFILE_POSTS'          => 'المشاركات',
	'ISAAC_SB_PROFILE_JOINED'         => 'تاريخ التسجيل',
	'ISAAC_SB_PROFILE_VIEW'           => 'عرض الملف الشخصي',
	'ISAAC_SB_PROFILE_PM'             => 'إرسال رسالة خاصة',
	'ISAAC_SB_PROFILE_LIVE_DM'        => 'دردشة مباشرة',
	'ISAAC_SB_PROFILE_LOADING'        => 'جاري تحميل الملف الشخصي...',
	'ISAAC_SB_ADD_REACTION'           => 'إضافة تفاعل',
	'ISAAC_SB_INVALID_REACTION'       => 'رمز تعبيري غير صالح للتفاعل.',
	'ISAAC_SB_DM_HEADER'              => 'الرسائل المباشرة',
	'ISAAC_SB_DM_NEW'                 => 'رسالة مباشرة جديدة',
	'ISAAC_SB_DM_SEARCH_PLACEHOLDER'  => 'ابحث عن مستخدم للدردشة...',
	'ISAAC_SB_DM_ROOM_DESC'           => 'محادثة خاصة · متزامنة مع رسائل phpBB الخاصة',
	'ISAAC_SB_DM_SUBJECT'             => 'الدردشة المباشرة في صندوق الدردشة',
	'ISAAC_SB_DM_EMPTY'               => 'لا توجد رسائل في هذه المحادثة بعد. قل مرحباً!',
	'ISAAC_SB_NOTIFICATION_MENTION'   => 'قام شخص ما بالإشارة إليك في صندوق الدردشة',
	'ISAAC_SB_NOTIFY_MENTION_LOBBY'   => 'أشار إليك %s في صندوق الدردشة',
	'ISAAC_SB_NOTIFY_MENTION_TOPIC'   => 'أشار إليك %1$s في "%2$s"',
));
