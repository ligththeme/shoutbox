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
	'ISAAC_SB_TITLE'                  => 'צ׳אט',
	'ISAAC_SB_PLACEHOLDER'            => 'כתוב הודעה...',
	'ISAAC_SB_GUEST_NOTICE'           => 'ברוך הבא לצ׳אט החי! התחבר או הירשם כדי להצטרף לשיחה בזמן אמת.',
	'ISAAC_SB_NO_PERMISSION'          => 'אין לך הרשאה לבצע פעולה זו.',
	'ISAAC_SB_AJAX_ONLY'              => 'נקודת קצה זו מקבלת בקשות AJAX בלבד.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'אנא הזן הודעה לפני השליחה.',
	'ISAAC_SB_TOO_LONG'               => 'ההודעה שלך ארוכה מדי (מקסימום %d תווים).',
	'ISAAC_SB_FLOOD_ERROR'            => 'אנא המתן %d שניות לפני שליחת הודעה נוספת.',
	'ISAAC_SB_ERROR_TITLE'            => 'שגיאת צ׳אט',
	'ISAAC_SB_CONFIRM_TITLE'          => 'אישור פעולה',
	'ISAAC_SB_MISSING_ID'             => 'מזהה ההודעה חסר.',
	'ISAAC_SB_NOT_FOUND'              => 'ההודעה המבוקשת לא נמצאה.',
	'ISAAC_SB_DELETE_CONFIRM'         => 'האם אתה בטוח שברצונך למחוק הודעה זו?',
	'ISAAC_SB_EDIT'                   => 'ערוך',
	'ISAAC_SB_SAVE'                   => 'שמור',
	'ISAAC_SB_CANCEL'                 => 'ביטול',
	'ISAAC_SB_DELETE'                 => 'מחק',
	'ISAAC_SB_MENTION'                => 'אזכר משתמש',
	'ISAAC_SB_QUOTE'                  => 'צטט הודעה',
	'ISAAC_SB_BBCODE_BOLD'            => 'מודגש',
	'ISAAC_SB_BBCODE_ITALIC'          => 'נטוי',
	'ISAAC_SB_BBCODE_UNDERLINE'       => 'קו תחתון',
	'ISAAC_SB_BBCODE_URL'             => 'קישור',
	'ISAAC_SB_SMILIES'                => 'סמיילים',
	'ISAAC_SB_TOGGLE_ROOMS'           => 'הצג/הסתר רשימת חדרים',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'הצג/הסתר רשימת מחוברים',
	'ISAAC_SB_LOBBY'                  => 'לובי',
	'ISAAC_SB_LOBBY_DESC'             => 'עמוד ראשי · צ׳אט חי מרכזי',
	'ISAAC_SB_SELECT_FORUM'           => 'בחר פורום...',
	'ISAAC_SB_NO_TOPICS'              => 'לא נמצאו נושאים בפורום זה.',
	'ISAAC_SB_TOPIC_NOT_FOUND'        => 'חדר הנושא שנבחר לא נמצא.',
	'ISAAC_SB_SOUND_ON'               => 'התראות קוליות פעילות (לחץ להשתקה)',
	'ISAAC_SB_SOUND_OFF'              => 'התראות קוליות מושתקות (לחץ לביטול השתקה)',
	'ISAAC_SB_FULL_PAGE'              => 'פתח צ׳אט בעמוד מלא',
	'ISAAC_SB_MOBILE_PAGE'            => 'פתח צ׳אט מותאם לנייד',
	'ISAAC_SB_FULLSCREEN_ENTER'       => 'כנס למסך מלא',
	'ISAAC_SB_FULLSCREEN_EXIT'        => 'צא ממסך מלא',
	'ISAAC_SB_FULLSCREEN_ACTIVE'      => 'כבר פועל במצב מסך מלא',
	'ISAAC_SB_IOS_FS_TITLE'           => 'מסך מלא באייפון',
	'ISAAC_SB_IOS_FS_BODY'            => 'דפדפן Safari ב-iOS חוסם מסך מלא. להפעלת מסך מלא:<br />1. הקש על כפתור ה<strong>שיתוף</strong> בתחתית הדפדפן.<br />2. בחר ב<strong>״הוסף למסך הבית״</strong>.<br />3. פתח את האייקון החדש ממסך הבית שלך.',
	'ISAAC_SB_BACK_TO_FORUM'          => 'חזרה לעמוד הראשי של הפורום',
	'ISAAC_SB_ONLINE_LABEL'           => 'מחוברים בצ׳אט',
	'ISAAC_SB_ONLINE_MORE'            => '+%d נוספים...',
	'ISAAC_SB_GROUP_ADMINS'           => 'מנהלים ראשיים',
	'ISAAC_SB_GROUP_MODS'             => 'מנהלים גלובליים',
	'ISAAC_SB_GROUP_BOTS'             => 'בוטים',
	'ISAAC_SB_GROUP_ONLINE'           => 'מחוברים',
	'ISAAC_SB_STATUS_ONLINE'          => 'מחובר',
	'ISAAC_SB_STATUS_IDLE'            => 'לא פעיל',
	'ISAAC_SB_STATUS_DND'             => 'נא לא להפריע',
	'ISAAC_SB_STATUS_DND_DESC'        => 'לא תקבל התראות קוליות',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'בלתי נראה',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => 'לא תופיע כגלוי לאחרים',
	'ISAAC_SB_DURATION_15M'           => 'למשך 15 דקות',
	'ISAAC_SB_DURATION_1H'            => 'למשך שעה',
	'ISAAC_SB_DURATION_8H'            => 'למשך 8 שעות',
	'ISAAC_SB_DURATION_24H'           => 'למשך 24 שעות',
	'ISAAC_SB_DURATION_3D'            => 'למשך 3 ימים',
	'ISAAC_SB_DURATION_FOREVER'       => 'לצמיתות',
	'ISAAC_SB_TYPING_ONE'             => '%s מקליד/ה...',
	'ISAAC_SB_TYPING_TWO'             => '%1$s ו-%2$s מקלידים...',
	'ISAAC_SB_TYPING_MANY'            => 'מספר משתמשים מקלידים...',
	'ISAAC_SB_USER_DATEFORMAT'        => 'תבנית תאריך בצ׳אט',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'בחר תבנית תאריך מותאמת אישית עבור הצ׳אט.',
	'ISAAC_SB_PROFILE_POSTS'          => 'הודעות',
	'ISAAC_SB_PROFILE_JOINED'         => 'הצטרף',
	'ISAAC_SB_PROFILE_VIEW'           => 'צפה בפרופיל',
	'ISAAC_SB_PROFILE_PM'             => 'שלח הודעה פרטית',
	'ISAAC_SB_PROFILE_LIVE_DM'        => 'צ׳אט חי',
	'ISAAC_SB_PROFILE_LOADING'        => 'טוען פרופיל...',
	'ISAAC_SB_ADD_REACTION'           => 'הוסף תגובה',
	'ISAAC_SB_INVALID_REACTION'       => 'אימוג׳י תגובה לא תקין.',
	'ISAAC_SB_DM_HEADER'              => 'הודעות פרטיות',
	'ISAAC_SB_DM_NEW'                 => 'הודעה פרטית חדשה',
	'ISAAC_SB_DM_SEARCH_PLACEHOLDER'  => 'חפש משתמש לשיחה...',
	'ISAAC_SB_DM_ROOM_DESC'           => 'שיחה פרטית · מסונכרנת עם ההודעות הפרטיות בפורום',
	'ISAAC_SB_DM_SUBJECT'             => 'צ׳אט חי (Shoutbox)',
	'ISAAC_SB_DM_EMPTY'               => 'אין עדיין הודעות בשיחה זו. אמור שלום!',
	'ISAAC_SB_NOTIFICATION_MENTION'   => 'מישהו מזכיר אותך בצ׳אט',
	'ISAAC_SB_NOTIFY_MENTION_LOBBY'   => '%s הזכיר אותך בצ׳אט',
	'ISAAC_SB_NOTIFY_MENTION_TOPIC'   => '%1$s הזכיר אותך ב-״%2$s״',
));
