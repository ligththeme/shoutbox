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
	'ISAAC_SB_TITLE'                  => 'Shoutbox',
	'ISAAC_SB_PLACEHOLDER'            => 'Nachricht schreiben...',
	'ISAAC_SB_GUEST_NOTICE'           => 'Willkommen im Live-Chat! Melde dich an oder registriere dich, um in Echtzeit an der Unterhaltung teilzunehmen.',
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
	'ISAAC_SB_QUOTE'                  => 'Nachricht zitieren',
	'ISAAC_SB_BBCODE_BOLD'            => 'Fett',
	'ISAAC_SB_BBCODE_ITALIC'          => 'Kursiv',
	'ISAAC_SB_BBCODE_UNDERLINE'       => 'Unterstrichen',
	'ISAAC_SB_BBCODE_URL'             => 'URL',
	'ISAAC_SB_SMILIES'                => 'Smilies',
	'ISAAC_SB_TOGGLE_ROOMS'           => 'Raumliste ein-/ausblenden',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'Online-Benutzerliste ein-/ausblenden',
	'ISAAC_SB_LOBBY'                  => 'Lobby',
	'ISAAC_SB_LOBBY_DESC'             => 'Foren-Übersicht · Haupt-Live-Chat',
	'ISAAC_SB_SELECT_FORUM'           => 'Forum auswählen...',
	'ISAAC_SB_NO_TOPICS'              => 'In diesem Forum wurden keine Themen gefunden.',
	'ISAAC_SB_TOPIC_NOT_FOUND'        => 'Der ausgewählte Themenraum konnte nicht gefunden werden.',
	'ISAAC_SB_SOUND_ON'               => 'Tonbenachrichtigungen ein (klicken zum Stummschalten)',
	'ISAAC_SB_SOUND_OFF'              => 'Tonbenachrichtigungen stummgeschaltet (klicken zum Aktivieren)',
	'ISAAC_SB_FULL_PAGE'              => 'Shoutbox im Vollbildmodus öffnen',
	'ISAAC_SB_MOBILE_PAGE'            => 'Mobile Shoutbox öffnen',
	'ISAAC_SB_FULLSCREEN_ENTER'       => 'Vollbild aktivieren',
	'ISAAC_SB_FULLSCREEN_EXIT'        => 'Vollbild beenden',
	'ISAAC_SB_FULLSCREEN_ACTIVE'      => 'Läuft bereits im Vollbildmodus',
	'ISAAC_SB_IOS_FS_TITLE'           => 'Vollbild auf dem iPhone',
	'ISAAC_SB_IOS_FS_BODY'            => 'iOS Safari blockiert den Browser-Vollbildmodus. So aktivierst du den Vollbildmodus:<br />1. Tippe unten im Browser auf die Schaltfläche <strong>Teilen</strong>.<br />2. Wähle <strong>„Zum Home-Bildschirm“</strong>.<br />3. Öffne das neue Symbol von deinem Home-Bildschirm aus.',
	'ISAAC_SB_BACK_TO_FORUM'          => 'Zurück zur Foren-Übersicht',
	'ISAAC_SB_ONLINE_LABEL'           => 'Im Chat online',
	'ISAAC_SB_ONLINE_MORE'            => '+%d weitere...',
	'ISAAC_SB_GROUP_ADMINS'           => 'Administratoren',
	'ISAAC_SB_GROUP_MODS'             => 'Globale Moderatoren',
	'ISAAC_SB_GROUP_BOTS'             => 'Bots',
	'ISAAC_SB_GROUP_ONLINE'           => 'Online',
	'ISAAC_SB_STATUS_ONLINE'          => 'Online',
	'ISAAC_SB_STATUS_IDLE'            => 'Abwesend',
	'ISAAC_SB_STATUS_DND'             => 'Bitte nicht stören',
	'ISAAC_SB_STATUS_DND_DESC'        => 'Du erhältst keine Tonbenachrichtigungen',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'Unsichtbar',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => 'Du wirst für andere nicht sichtbar angezeigt',
	'ISAAC_SB_DURATION_15M'           => 'Für 15 Minuten',
	'ISAAC_SB_DURATION_1H'            => 'Für 1 Stunde',
	'ISAAC_SB_DURATION_8H'            => 'Für 8 Stunden',
	'ISAAC_SB_DURATION_24H'           => 'Für 24 Stunden',
	'ISAAC_SB_DURATION_3D'            => 'Für 3 Tage',
	'ISAAC_SB_DURATION_FOREVER'       => 'Dauerhaft',
	'ISAAC_SB_TYPING_ONE'             => '%s schreibt...',
	'ISAAC_SB_TYPING_TWO'             => '%1$s und %2$s schreiben...',
	'ISAAC_SB_TYPING_MANY'            => 'Mehrere Benutzer schreiben...',
	'ISAAC_SB_USER_DATEFORMAT'        => 'Shoutbox-Datumsformat',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'Wähle ein benutzerdefiniertes Datumsformat speziell für die Shoutbox.',
	'ISAAC_SB_PROFILE_POSTS'          => 'Beiträge',
	'ISAAC_SB_PROFILE_JOINED'         => 'Registriert',
	'ISAAC_SB_PROFILE_VIEW'           => 'Profil anzeigen',
	'ISAAC_SB_PROFILE_PM'             => 'Private Nachricht senden',
	'ISAAC_SB_PROFILE_LIVE_DM'        => 'Live-Chat',
	'ISAAC_SB_PROFILE_LOADING'        => 'Profil wird geladen...',
	'ISAAC_SB_ADD_REACTION'           => 'Reaktion hinzufügen',
	'ISAAC_SB_INVALID_REACTION'       => 'Ungültiges Reaktions-Emoji.',
	'ISAAC_SB_DM_HEADER'              => 'Direktnachrichten',
	'ISAAC_SB_DM_NEW'                 => 'Neue Direktnachricht',
	'ISAAC_SB_DM_SEARCH_PLACEHOLDER'  => 'Benutzer zum Chatten suchen...',
	'ISAAC_SB_DM_ROOM_DESC'           => 'Private Unterhaltung · Mit phpBB-PNs synchronisiert',
	'ISAAC_SB_DM_SUBJECT'             => 'Shoutbox Live-Chat',
	'ISAAC_SB_DM_EMPTY'               => 'Noch keine Nachrichten in dieser Unterhaltung. Sag Hallo!',
	'ISAAC_SB_NOTIFICATION_MENTION'   => 'Jemand erwähnt dich in der Shoutbox',
	'ISAAC_SB_NOTIFY_MENTION_LOBBY'   => '%s hat dich in der Shoutbox erwähnt',
	'ISAAC_SB_NOTIFY_MENTION_TOPIC'   => '%1$s hat dich in „%2$s“ erwähnt',
));
