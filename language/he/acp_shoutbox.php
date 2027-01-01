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
	'ACP_ISAAC_SB_SETTINGS'              => 'הגדרות צ׳אט (Shoutbox)',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'      => 'הגדר אפשרויות תצוגה, קצב רענון, הגנה מפני הצפה, תגובות אימוג׳י וניקוי הודעות עבור הצ׳אט.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'       => 'הגדרות תצוגה ורענון',
	'ACP_ISAAC_SB_POSITION'              => 'מיקום הצ׳אט בעמוד הראשי',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'      => 'בחר היכן הצ׳אט יופיע בעמוד הראשי של הפורום.',
	'ACP_ISAAC_SB_POS_TOP'               => 'למעלה (מעל רשימת הפורומים)',
	'ACP_ISAAC_SB_POS_BOTTOM'            => 'למטה (מתחת לרשימת הפורומים)',
	'ACP_ISAAC_SB_POS_HIDDEN'            => 'מוסתר (אל תציג בעמוד הראשי)',
	'ACP_ISAAC_SB_HEIGHT'                => 'גובה אזור ההודעות (בפיקסלים)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'        => 'גובה חלון הצ׳אט הנגלל בפיקסלים (350–850, ברירת מחדל: 400).',
	'ACP_ISAAC_SB_REFRESH'               => 'מרווח רענון אוטומטי (שניות)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'       => 'באיזו תדירות המערכת תבדוק הודעות חדשות (2–60 שניות, ברירת מחדל: 5).',
	'ACP_ISAAC_SB_ONLINE_LIMIT'          => 'מספר מרבי של משתמשים מחוברים להצגה',
	'ACP_ISAAC_SB_ONLINE_LIMIT_EXPLAIN'  => 'מספר המשתמשים המרבי שיוצג בסרגל המחוברים (20–500, ברירת מחדל: 100). המונה בכותרת עדיין מציג את הסך הכולל המלא.',
	'ACP_ISAAC_SB_DATEFORMAT'            => 'תבנית תאריך ברירת מחדל',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'    => 'תבנית התאריך והשעה ברירת המחדל המוצגת לצד הודעות הצ׳אט.',
	'ACP_ISAAC_SB_REACTIONS'             => 'תגובות אימוג׳י מותרות',
	'ACP_ISAAC_SB_REACTIONS_EXPLAIN'     => 'רשימת אימוג׳י יוניקוד מופרדים ברווח שמשתמשים יכולים ללחוץ עליהם כדי להגיב מתחת להודעות בצ׳אט ובנושאים (עד 24 אימוג׳ים). השאר ריק כדי להשבית תגובות.',

	'ACP_ISAAC_SB_SECURITY_SECTION'      => 'הגנת הצפה ומגבלות',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'        => 'השהיית הצפה (שניות)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN'=> 'ההשהיה המינימלית הנדרשת בין הודעות רצופות של אותו משתמש (0 להשבתה).',
	'ACP_ISAAC_SB_MAX_LENGTH'            => 'אורך הודעה מרבי',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'    => 'מספר התווים המרבי המותר להודעה (50–5000, ברירת מחדל: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'         => 'ניקוי אוטומטי וידני',
	'ACP_ISAAC_SB_PRUNE_ENABLE'          => 'הפעל ניקוי אוטומטי',
	'ACP_ISAAC_SB_PRUNE_DAYS'            => 'מחק הודעות ישנות יותר מ-(ימים)',
	'ACP_ISAAC_SB_PURGE_NOW'             => 'נקה את כל הודעות הצ׳אט',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'     => 'מסיר לצמיתות את כל ההודעות מטבלת הצ׳אט במסד הנתונים.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'         => 'נקה את כל ההודעות כעת',
	'ACP_ISAAC_SB_PURGE_CONFIRM'         => 'האם אתה בטוח שברצונך למחוק לצמיתות את כל הודעות הצ׳אט?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'        => 'נמחקו בהצלחה %d הודעות צ׳אט.',
));
