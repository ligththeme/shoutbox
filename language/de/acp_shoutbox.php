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
	'ACP_ISAAC_SB_SETTINGS'               => 'Shoutbox-Einstellungen',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'       => 'Hier kannst du die Anzeige, das Aktualisierungsintervall, den Flood-Schutz und das automatische Löschen von Nachrichten konfigurieren.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'        => 'Anzeige- und Aktualisierungseinstellungen',
	'ACP_ISAAC_SB_POSITION'               => 'Position der Shoutbox auf der Foren-Übersicht',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'       => 'Wähle aus, wo die Shoutbox auf der Startseite des Forums angezeigt werden soll.',
	'ACP_ISAAC_SB_POS_TOP'                => 'Oben (über der Forenliste)',
	'ACP_ISAAC_SB_POS_BOTTOM'             => 'Unten (unter der Forenliste)',
	'ACP_ISAAC_SB_HEIGHT'                 => 'Höhe des Nachrichtenfensters (Pixel)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'         => 'Höhe des Scrollbereichs für Nachrichten in Pixeln (120–800, Standard: 250).',
	'ACP_ISAAC_SB_REFRESH'                => 'Automatisches Aktualisierungsintervall (Sekunden)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'        => 'Wie oft nach neuen Nachrichten gesucht werden soll (2–60 Sekunden, Standard: 5).',
	'ACP_ISAAC_SB_DATEFORMAT'             => 'Standard-Datumsformat',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'     => 'Das Datums- und Zeitformat, das neben jeder Nachricht angezeigt wird.',

	'ACP_ISAAC_SB_SECURITY_SECTION'       => 'Flood-Schutz und Begrenzungen',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'         => 'Flood-Wartezeit (Sekunden)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN' => 'Mindestwartezeit zwischen zwei Nachrichten desselben Benutzers (0 zum Deaktivieren).',
	'ACP_ISAAC_SB_MAX_LENGTH'             => 'Maximale Nachrichtenlänge (Zeichen)',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'     => 'Maximal zulässige Anzahl an Zeichen pro Nachricht (50–5000, Standard: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'          => 'Automatisches und manuelles Löschen',
	'ACP_ISAAC_SB_PRUNE_ENABLE'           => 'Automatisches Löschen alter Nachrichten aktivieren',
	'ACP_ISAAC_SB_PRUNE_DAYS'             => 'Nachrichten löschen, die älter sind als (Tage)',
	'ACP_ISAAC_SB_PURGE_NOW'              => 'Alle Nachrichten jetzt löschen',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'      => 'Diese Aktion löscht unwiderruflich alle vorhandenen Nachrichten in der Shoutbox.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'          => 'Alle Nachrichten jetzt löschen',
	'ACP_ISAAC_SB_PURGE_CONFIRM'          => 'Bist du sicher, dass du alle Nachrichten in der Shoutbox unwiderruflich löschen möchtest?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'         => '%d Nachrichten wurden erfolgreich aus der Shoutbox gelöscht.',
]);
