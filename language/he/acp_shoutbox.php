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
	'ACP_ISAAC_SB_SETTINGS'              => 'הגדרות צ׳אט',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'      => 'בעמוד זה ניתן להגדיר את אופן התצוגה, קצב הרענון, הגנת הצפה וניקוי הודעות אוטומטי.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'       => 'הגדרות תצוגה ורענון',
	'ACP_ISAAC_SB_POSITION'              => 'מיקום הצ׳אט בעמוד הראשי',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'      => 'בחר היכן יופיע הצ׳אט בעמוד הראשי של הפורום.',
	'ACP_ISAAC_SB_POS_TOP'               => 'למעלה (מעל רשימת הפורומים)',
	'ACP_ISAAC_SB_POS_BOTTOM'            => 'למטה (מתחת לרשימת הפורומים)',
	'ACP_ISAAC_SB_HEIGHT'                => 'גובה חלון ההודעות (פיקסלים)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'        => 'גובה אזור הגלילה של ההודעות בפיקסלים (120–800, ברירת מחדל: 250).',
	'ACP_ISAAC_SB_REFRESH'               => 'קצב רענון אוטומטי (שניות)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'       => 'כל כמה שניות המערכת תבדוק הודעות חדשות (2–60 שניות, ברירת מחדל: 5).',
	'ACP_ISAAC_SB_DATEFORMAT'            => 'פורמט תאריך ברירת מחדל',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'    => 'פורמט התאריך והשעה שיוצגו ליד כל הודעה בצ׳אט.',

	'ACP_ISAAC_SB_SECURITY_SECTION'      => 'הגנת הצפה ומגבלות',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'        => 'השהיית הצפה (שניות)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN'=> 'זמן המתנה מינימלי בין הודעות של אותו משתמש (0 לביטול).',
	'ACP_ISAAC_SB_MAX_LENGTH'            => 'אורך הודעה מקסימלי (תווים)',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'    => 'מספר התווים המרבי המותר בכל הודעה (50–5000, ברירת מחדל: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'         => 'ניקוי הודעות אוטומטי וידני',
	'ACP_ISAAC_SB_PRUNE_ENABLE'          => 'הפעל ניקוי הודעות אוטומטי',
	'ACP_ISAAC_SB_PRUNE_DAYS'            => 'מחק הודעות ישנות מ-(ימים)',
	'ACP_ISAAC_SB_PURGE_NOW'             => 'מחיקת כל הודעות הצ׳אט כעת',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'     => 'פעולה זו תמחק לצמיתות את כל ההודעות הקיימות בצ׳אט.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'         => 'מחק את כל ההודעות כעת',
	'ACP_ISAAC_SB_PURGE_CONFIRM'         => 'האם אתה בטוח שברצונך למחוק לצמיתות את כל הודעות הצ׳אט?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'        => 'נמחקו בהצלחה %d הודעות מהצ׳אט.',
]);
