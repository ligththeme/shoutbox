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
	'ACP_ISAAC_SB_SETTINGS'              => 'Paramètres de la Shoutbox',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'      => 'Configurez les options d’affichage, l’intervalle d’actualisation, la protection anti-flood, les réactions emoji et le délestage des messages de la shoutbox.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'       => 'Paramètres d’affichage et d’actualisation',
	'ACP_ISAAC_SB_POSITION'              => 'Position de la shoutbox sur l’index',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'      => 'Sélectionnez l’emplacement où la shoutbox apparaît sur la page d’index du forum.',
	'ACP_ISAAC_SB_POS_TOP'               => 'En haut (au-dessus de la liste des forums)',
	'ACP_ISAAC_SB_POS_BOTTOM'            => 'En bas (en dessous de la liste des forums)',
	'ACP_ISAAC_SB_POS_HIDDEN'            => 'Masquée (ne pas afficher sur l’index)',
	'ACP_ISAAC_SB_HEIGHT'                => 'Hauteur de la zone des messages (px)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'        => 'Hauteur de la fenêtre de discussion défilante en pixels (350–850, par défaut : 400).',
	'ACP_ISAAC_SB_REFRESH'               => 'Intervalle d’actualisation automatique (secondes)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'       => 'Fréquence à laquelle le client vérifie les nouveaux messages (2–60 secondes, par défaut : 5).',
	'ACP_ISAAC_SB_ONLINE_LIMIT'          => 'Nombre maximum d’utilisateurs en ligne affichés',
	'ACP_ISAAC_SB_ONLINE_LIMIT_EXPLAIN'  => 'Nombre maximum d’utilisateurs affichés dans la barre latérale des connectés (20–500, par défaut : 100). Le compteur de l’en-tête affiche toujours le total complet.',
	'ACP_ISAAC_SB_DATEFORMAT'            => 'Format de date par défaut',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'    => 'Format de date et d’heure par défaut affiché à côté des messages de la shoutbox.',
	'ACP_ISAAC_SB_REACTIONS'             => 'Réactions emoji autorisées',
	'ACP_ISAAC_SB_REACTIONS_EXPLAIN'     => 'Liste d’emojis Unicode séparés par des espaces sur lesquels les utilisateurs peuvent cliquer pour réagir sous les messages et les sujets (jusqu’à 24 emojis). Laissez vide pour désactiver les réactions.',

	'ACP_ISAAC_SB_SECURITY_SECTION'      => 'Anti-flood et limites',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'        => 'Intervalle de flood (secondes)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN'=> 'Délai minimum requis entre deux messages consécutifs d’un même utilisateur (0 pour désactiver).',
	'ACP_ISAAC_SB_MAX_LENGTH'            => 'Longueur maximale des messages',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'    => 'Nombre maximum de caractères autorisés par message (50–5000, par défaut : 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'         => 'Délestage automatique et manuel',
	'ACP_ISAAC_SB_PRUNE_ENABLE'          => 'Activer le délestage automatique',
	'ACP_ISAAC_SB_PRUNE_DAYS'            => 'Supprimer les messages datant de plus de (jours)',
	'ACP_ISAAC_SB_PURGE_NOW'             => 'Purger tous les messages de la shoutbox',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'     => 'Supprime définitivement tous les messages de la table de base de données de la shoutbox.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'         => 'Purger tous les messages maintenant',
	'ACP_ISAAC_SB_PURGE_CONFIRM'         => 'Êtes-vous sûr de vouloir supprimer définitivement tous les messages de la shoutbox ?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'        => '%d messages de la shoutbox ont été supprimés avec succès.',
));
