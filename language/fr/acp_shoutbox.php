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
	'ACP_ISAAC_SB_SETTINGS'              => 'Paramètres de la Shoutbox',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'      => 'Configurez les options d’affichage, la fréquence d’actualisation, la protection anti-flood et le nettoyage des messages de la shoutbox.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'       => 'Paramètres d’affichage et d’actualisation',
	'ACP_ISAAC_SB_POSITION'              => 'Position de la shoutbox sur l’index',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'      => 'Sélectionnez l’emplacement de la shoutbox sur la page d’index du forum.',
	'ACP_ISAAC_SB_POS_TOP'               => 'En haut (au-dessus de la liste des forums)',
	'ACP_ISAAC_SB_POS_BOTTOM'            => 'En bas (au-dessous de la liste des forums)',
	'ACP_ISAAC_SB_HEIGHT'                => 'Hauteur de la zone des messages (px)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'        => 'Hauteur de la fenêtre défilante du chat en pixels (120–800, par défaut : 350).',
	'ACP_ISAAC_SB_REFRESH'               => 'Intervalle d’actualisation automatique (secondes)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'       => 'Fréquence à laquelle le client vérifie les nouveaux messages (2–60 secondes, par défaut : 5).',
	'ACP_ISAAC_SB_DATEFORMAT'            => 'Format de date par défaut',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'    => 'Format de date et d’heure par défaut affiché à côté des messages de la shoutbox.',

	'ACP_ISAAC_SB_SECURITY_SECTION'      => 'Anti-flood et limites',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'        => 'Intervalle de flood (secondes)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN'=> 'Délai minimum requis entre deux messages consécutifs du même utilisateur (0 pour désactiver).',
	'ACP_ISAAC_SB_MAX_LENGTH'            => 'Longueur maximale du message',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'    => 'Nombre maximal de caractères autorisés par message (50–5000, par défaut : 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'         => 'Nettoyage automatique et manuel',
	'ACP_ISAAC_SB_PRUNE_ENABLE'          => 'Activer le nettoyage automatique',
	'ACP_ISAAC_SB_PRUNE_DAYS'            => 'Supprimer les messages plus anciens que (jours)',
	'ACP_ISAAC_SB_PURGE_NOW'             => 'Purger tous les messages de la shoutbox',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'     => 'Supprime définitivement tous les messages de la table de la shoutbox dans la base de données.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'         => 'Purger tous les messages maintenant',
	'ACP_ISAAC_SB_PURGE_CONFIRM'         => 'Êtes-vous sûr de vouloir supprimer définitivement tous les messages de la shoutbox ?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'        => '%d messages de la shoutbox ont été supprimés avec succès.',
]);

