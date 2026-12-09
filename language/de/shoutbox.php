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
	'ISAAC_SB_TITLE'                  => 'Shoutbox',
	'ISAAC_SB_PLACEHOLDER'            => 'Nachricht schreiben...',
	'ISAAC_SB_GUEST_NOTICE'           => 'Willkommen im Live-Chat! Melde dich an oder registriere dich, um in Echtzeit mitzuschreiben.',
	'ISAAC_SB_NO_PERMISSION'          => 'Du hast keine Berechtigung, diese Aktion auszuführen.',
	'ISAAC_SB_AJAX_ONLY'              => 'Dieser Endpunkt akzeptiert nur AJAX-Anfragen.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'Bitte gib vor dem Senden eine Nachricht ein.',
	'ISAAC_SB_TOO_LONG'               => 'Deine Nachricht ist zu lang (maximal %d Zeichen).',
	'ISAAC_SB_FLOOD_ERROR'            => 'Bitte warte %d Sekunden, bevor du eine weitere Nachricht sendest.',
	'ISAAC_SB_ERROR_TITLE'            => 'Shoutbox-Fehler',
	'ISAAC_SB_CONFIRM_TITLE'          => 'Aktion bestätigen',
	'ISAAC_SB_MISSING_ID'             => 'Die Nachrichten-ID fehlt.',
	'ISAAC_SB_NOT_FOUND'              => 'Die angeforderte Nachricht konnte nicht gefunden werden.',
	'ISAAC_SB_DELETE_CONFIRM'         => 'Bist du sicher, dass du diese Nachricht löschen möchtest?',
	'ISAAC_SB_EDIT'                   => 'Bearbeiten',
	'ISAAC_SB_SAVE'                   => 'Speichern',
	'ISAAC_SB_CANCEL'                 => 'Abbrechen',
	'ISAAC_SB_DELETE'                 => 'Löschen',
	'ISAAC_SB_MENTION'                => 'Benutzer erwähnen',
	'ISAAC_SB_SMILIES'                => 'Smilies',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'Online-Benutzerliste ein- oder ausblenden',
	'ISAAC_SB_SOUND_ON'               => 'Tonbenachrichtigungen aktiviert (klicken zum Stummschalten)',
	'ISAAC_SB_SOUND_OFF'              => 'Tonbenachrichtigungen stummgeschaltet (klicken zum Aktivieren)',
	'ISAAC_SB_FULL_PAGE'              => 'Shoutbox im Vollbild öffnen',
	'ISAAC_SB_POPUP'                  => 'In einem Popup-Fenster öffnen',
	'ISAAC_SB_ONLINE_LABEL'           => 'Im Chat online',
	'ISAAC_SB_GROUP_ADMINS'           => 'Administratoren',
	'ISAAC_SB_GROUP_MODS'             => 'Globale Moderatoren',
	'ISAAC_SB_GROUP_ONLINE'           => 'Online',
	'ISAAC_SB_STATUS_ONLINE'          => 'Online',
	'ISAAC_SB_STATUS_IDLE'            => 'Abwesend',
	'ISAAC_SB_STATUS_DND'             => 'Bitte nicht stören',
	'ISAAC_SB_STATUS_DND_DESC'        => 'Du erhältst keine Tonbenachrichtigungen',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'Unsichtbar',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => 'Du wirst für andere nicht als online angezeigt',
	'ISAAC_SB_DURATION_15M'           => 'Für 15 Minuten',
	'ISAAC_SB_DURATION_1H'            => 'Für 1 Stunde',
	'ISAAC_SB_DURATION_8H'            => 'Für 8 Stunden',
	'ISAAC_SB_DURATION_24H'           => 'Für 24 Stunden',
	'ISAAC_SB_DURATION_3D'            => 'Für 3 Tage',
	'ISAAC_SB_DURATION_FOREVER'       => 'Für immer',
	'ISAAC_SB_USER_DATEFORMAT'        => 'Shoutbox-Datumsformat',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'Wähle ein benutzerdefiniertes Datumsformat speziell für die Shoutbox.',
]);
