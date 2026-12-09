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
	'ISAAC_SB_TITLE'                  => 'צ׳אט קהילתי',
	'ISAAC_SB_PLACEHOLDER'            => 'כתוב הודעה...',
	'ISAAC_SB_GUEST_NOTICE'           => 'ברוכים הבאים לצ׳אט הקהילתי! התחברו או הירשמו כדי להשתתף בשיחה בזמן אמת.',
	'ISAAC_SB_NO_PERMISSION'          => 'אין לך הרשאה לבצע פעולה זו.',
	'ISAAC_SB_AJAX_ONLY'              => 'גישה מותרת באמצעות בקשות AJAX בלבד.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'יש להזין תוכן להודעה לפני השליחה.',
	'ISAAC_SB_TOO_LONG'               => 'ההודעה ארוכה מדי (מקסימום %d תווים).',
	'ISAAC_SB_FLOOD_ERROR'            => 'יש להמתין %d שניות בין שליחת הודעה להודעה.',
	'ISAAC_SB_ERROR_TITLE'            => 'שגיאה בצ׳אט',
	'ISAAC_SB_CONFIRM_TITLE'          => 'אישור פעולה',
	'ISAAC_SB_MISSING_ID'             => 'מזהה ההודעה חסר.',
	'ISAAC_SB_NOT_FOUND'              => 'ההודעה המבוקשת לא נמצאה.',
	'ISAAC_SB_DELETE_CONFIRM'         => 'האם אתה בטוח שברצונך למחוק הודעה זו?',
	'ISAAC_SB_EDIT'                   => 'עריכה',
	'ISAAC_SB_SAVE'                   => 'שמור',
	'ISAAC_SB_CANCEL'                 => 'ביטול',
	'ISAAC_SB_DELETE'                 => 'מחיקה',
	'ISAAC_SB_MENTION'                => 'תייג משתמש',
	'ISAAC_SB_SMILIES'                => 'סמיילים',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'הצג או הסתר רשימת מחוברים',
	'ISAAC_SB_SOUND_ON'               => 'התראות קוליות פעילות (לחץ להשתקה)',
	'ISAAC_SB_SOUND_OFF'              => 'התראות קוליות מושתקות (לחץ להפעלה)',
	'ISAAC_SB_FULL_PAGE'              => 'פתח צ׳אט במסך מלא',
	'ISAAC_SB_POPUP'                  => 'פתח בחלון קופץ',
	'ISAAC_SB_ONLINE_LABEL'           => 'מחוברים בצ׳אט',
	'ISAAC_SB_GROUP_ADMINS'           => 'מנהלים ראשיים',
	'ISAAC_SB_GROUP_MODS'             => 'מנהלים גלובליים',
	'ISAAC_SB_GROUP_ONLINE'           => 'מחוברים',
	'ISAAC_SB_STATUS_ONLINE'          => 'מחובר',
	'ISAAC_SB_STATUS_IDLE'            => 'לא פעיל',
	'ISAAC_SB_STATUS_DND'             => 'נא לא להפריע',
	'ISAAC_SB_STATUS_DND_DESC'        => 'לא תקבל התראות קוליות',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'בלתי נראה',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => 'לא תופיע כמחובר למשתמשים אחרים',
	'ISAAC_SB_DURATION_15M'           => 'ל-15 דקות',
	'ISAAC_SB_DURATION_1H'            => 'לשעה אחת',
	'ISAAC_SB_DURATION_8H'            => 'ל-8 שעות',
	'ISAAC_SB_DURATION_24H'           => 'ל-24 שעות',
	'ISAAC_SB_DURATION_3D'            => 'ל-3 ימים',
	'ISAAC_SB_DURATION_FOREVER'       => 'לתמיד',
	'ISAAC_SB_USER_DATEFORMAT'        => 'פורמט תאריך בצ׳אט',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'בחר פורמט תאריך ושעה מותאם אישית עבור הצ׳אט.',
]);
