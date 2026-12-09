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
	'ACP_ISAAC_SB_SETTINGS'               => 'Paramètres de la Shoutbox',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'       => 'Vous pouvez configurer ici l’affichage, l’intervalle d’actualisation, la protection anti-flood et le délestage automatique des messages.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'        => 'Paramètres d’affichage et d’actualisation',
	'ACP_ISAAC_SB_POSITION'               => 'Position de la Shoutbox sur l’index',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'       => 'Choisissez où la Shoutbox s’affichera sur la page d’accueil du forum.',
	'ACP_ISAAC_SB_POS_TOP'                => 'En haut (au-dessus de la liste des forums)',
	'ACP_ISAAC_SB_POS_BOTTOM'             => 'En bas (en dessous de la liste des forums)',
	'ACP_ISAAC_SB_HEIGHT'                 => 'Hauteur de la fenêtre des messages (pixels)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'         => 'Hauteur de la zone de défilement des messages en pixels (120–800, par défaut : 250).',
	'ACP_ISAAC_SB_REFRESH'                => 'Intervalle d’actualisation automatique (secondes)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'        => 'Fréquence de vérification des nouveaux messages en secondes (2–60 secondes, par défaut : 5).',
	'ACP_ISAAC_SB_DATEFORMAT'             => 'Format de date par défaut',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'     => 'Le format de date et d’heure affiché à côté de chaque message.',

	'ACP_ISAAC_SB_SECURITY_SECTION'       => 'Protection anti-flood et limites',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'         => 'Intervalle anti-flood (secondes)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN' => 'Temps d’attente minimum entre deux messages d’un même utilisateur (0 pour désactiver).',
	'ACP_ISAAC_SB_MAX_LENGTH'             => 'Longueur maximale du message (caractères)',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'     => 'Nombre maximum de caractères autorisés par message (50–5000, par défaut : 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'          => 'Délestage automatique et manuel',
	'ACP_ISAAC_SB_PRUNE_ENABLE'           => 'Activer le délestage automatique des messages',
	'ACP_ISAAC_SB_PRUNE_DAYS'             => 'Supprimer les messages plus anciens que (jours)',
	'ACP_ISAAC_SB_PURGE_NOW'              => 'Supprimer tous les messages maintenant',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'      => 'Cette action supprimera définitivement tous les messages existants dans la Shoutbox.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'          => 'Supprimer tous les messages maintenant',
	'ACP_ISAAC_SB_PURGE_CONFIRM'          => 'Êtes-vous sûr de vouloir supprimer définitivement tous les messages de la Shoutbox ?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'         => '%d messages ont été supprimés avec succès de la Shoutbox.',
]);
