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
	'ACP_ISAAC_SB_SETTINGS'              => 'הגדרות תיבת צ׳אט',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'      => 'הגדר אפשרויות תצוגה, קצב רענון, הגנה מפני הצפות ומחיקה אוטומטית של הודעות עבור תיבת הצ׳אט.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'       => 'הגדרות תצוגה ורענון',
	'ACP_ISAAC_SB_POSITION'              => 'מיקום תיבת הצ׳אט בעמוד הראשי',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'      => 'בחר היכן תופיע תיבת הצ׳אט בעמוד הראשי של הפורום.',
	'ACP_ISAAC_SB_POS_TOP'               => 'למעלה (מעל רשימת הפורומים)',
	'ACP_ISAAC_SB_POS_BOTTOM'            => 'למטה (מתחת לרשימת הפורומים)',
	'ACP_ISAAC_SB_HEIGHT'                => 'גובה אזור ההודעות (פיקסלים)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'        => 'גובה חלון הצ׳אט הנגלל בפיקסלים (120–800, ברירת מחדל: 350).',
	'ACP_ISAAC_SB_REFRESH'               => 'מרווח רענון אוטומטי (שניות)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'       => 'כל כמה שניות המערכת תבדוק הודעות חדשות (2–60 שניות, ברירת מחדל: 5).',
	'ACP_ISAAC_SB_DATEFORMAT'            => 'פורמט תאריך ברירת מחדל',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'    => 'פורמט התאריך והשעה ברירת המחדל שיוצג ליד הודעות בתיבת הצ׳אט.',

	'ACP_ISAAC_SB_SECURITY_SECTION'      => 'הגנת הצפה ומגבלות',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'        => 'מרווח הצפה (שניות)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN'=> 'השהיה מינימלית הנדרשת בין הודעות רצופות של אותו משתמש (0 לביטול).',
	'ACP_ISAAC_SB_MAX_LENGTH'            => 'אורך הודעה מרבי',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'    => 'מספר התווים המרבי המותר בכל הודעה (50–5000, ברירת מחדל: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'         => 'ניקוי אוטומטי וידני',
	'ACP_ISAAC_SB_PRUNE_ENABLE'          => 'הפעל ניקוי אוטומטי',
	'ACP_ISAAC_SB_PRUNE_DAYS'            => 'מחק הודעות הישנות מ-(ימים)',
	'ACP_ISAAC_SB_PURGE_NOW'             => 'מחק את כל הודעות הצ׳אט',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'     => 'מסיר לצמיתות את כל ההודעות מטבלת תיבת הצ׳אט במסד הנתונים.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'         => 'מחק את כל ההודעות כעת',
	'ACP_ISAAC_SB_PURGE_CONFIRM'         => 'האם אתה בטוח שברצונך למחוק לצמיתות את כל הודעות תיבת הצ׳אט?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'        => 'נמחקו בהצלחה %d הודעות מתיבת הצ׳אט.',
]);
