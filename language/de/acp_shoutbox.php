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
	'ACP_ISAAC_SB_SETTINGS'              => 'Shoutbox-Einstellungen',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'      => 'Konfiguriere Anzeigeoptionen, Aktualisierungsintervall, Anti-Flood-Schutz, Emoji-Reaktionen und die automatische Bereinigung von Nachrichten für die Shoutbox.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'       => 'Anzeige- & Aktualisierungseinstellungen',
	'ACP_ISAAC_SB_POSITION'              => 'Position der Shoutbox auf der Foren-Übersicht',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'      => 'Wähle aus, wo die Shoutbox auf der Foren-Übersichtsseite angezeigt wird.',
	'ACP_ISAAC_SB_POS_TOP'               => 'Oben (über der Forenliste)',
	'ACP_ISAAC_SB_POS_BOTTOM'            => 'Unten (unter der Forenliste)',
	'ACP_ISAAC_SB_POS_HIDDEN'            => 'Ausgeblendet (nicht auf der Foren-Übersicht anzeigen)',
	'ACP_ISAAC_SB_HEIGHT'                => 'Höhe des Nachrichtenbereichs (px)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'        => 'Höhe des scrollbaren Chatfensters in Pixeln (350–850, Standard: 400).',
	'ACP_ISAAC_SB_REFRESH'               => 'Intervall für automatische Aktualisierung (Sekunden)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'       => 'Wie oft der Client nach neuen Nachrichten sucht (2–60 Sekunden, Standard: 5).',
	'ACP_ISAAC_SB_ONLINE_LIMIT'          => 'Maximale Anzahl angezeigter Online-Benutzer',
	'ACP_ISAAC_SB_ONLINE_LIMIT_EXPLAIN'  => 'Maximale Anzahl der Benutzer, die in der Online-Seitenleiste angezeigt werden (20–500, Standard: 100). Der Zähler im Header zeigt weiterhin die Gesamtzahl an.',
	'ACP_ISAAC_SB_DATEFORMAT'            => 'Standard-Datumsformat',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'    => 'Standardmäßiges Datums- und Zeitformat, das neben den Shoutbox-Nachrichten angezeigt wird.',
	'ACP_ISAAC_SB_REACTIONS'             => 'Erlaubte Emoji-Reaktionen',
	'ACP_ISAAC_SB_REACTIONS_EXPLAIN'     => 'Durch Leerzeichen getrennte Liste von Unicode-Emojis, auf die Benutzer unter Nachrichten und Themenbeiträgen klicken können (bis zu 24 Emojis). Leer lassen, um Reaktionen zu deaktivieren.',

	'ACP_ISAAC_SB_SECURITY_SECTION'      => 'Anti-Flood & Limits',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'        => 'Flood-Intervall (Sekunden)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN'=> 'Erforderliche Mindestwartezeit zwischen aufeinanderfolgenden Nachrichten desselben Benutzers (0 zum Deaktivieren).',
	'ACP_ISAAC_SB_MAX_LENGTH'            => 'Maximale Nachrichtenlänge',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'    => 'Maximale Anzahl erlaubter Zeichen pro Nachricht (50–5000, Standard: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'         => 'Automatische & manuelle Bereinigung',
	'ACP_ISAAC_SB_PRUNE_ENABLE'          => 'Automatische Bereinigung aktivieren',
	'ACP_ISAAC_SB_PRUNE_DAYS'            => 'Nachrichten löschen, die älter sind als (Tage)',
	'ACP_ISAAC_SB_PURGE_NOW'             => 'Alle Shoutbox-Nachrichten löschen',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'     => 'Entfernt dauerhaft alle Nachrichten aus der Shoutbox-Datenbanktabelle.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'         => 'Alle Nachrichten jetzt löschen',
	'ACP_ISAAC_SB_PURGE_CONFIRM'         => 'Bist du sicher, dass du alle Shoutbox-Nachrichten dauerhaft löschen möchtest?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'        => '%d Shoutbox-Nachrichten wurden erfolgreich gelöscht.',
));
