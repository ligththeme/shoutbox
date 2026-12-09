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
	'ISAAC_SB_PLACEHOLDER'            => 'Écrire un message...',
	'ISAAC_SB_GUEST_NOTICE'           => 'Bienvenue sur le chat en direct ! Connectez-vous ou inscrivez-vous pour participer à la discussion en temps réel.',
	'ISAAC_SB_NO_PERMISSION'          => 'Vous n’avez pas la permission d’effectuer cette action.',
	'ISAAC_SB_AJAX_ONLY'              => 'Ce point d’accès n’accepte que les requêtes AJAX.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'Veuillez saisir un message avant de l’envoyer.',
	'ISAAC_SB_TOO_LONG'               => 'Votre message est trop long (maximum %d caractères).',
	'ISAAC_SB_FLOOD_ERROR'            => 'Veuillez patienter %d secondes avant d’envoyer un autre message.',
	'ISAAC_SB_ERROR_TITLE'            => 'Erreur de la Shoutbox',
	'ISAAC_SB_CONFIRM_TITLE'          => 'Confirmer l’action',
	'ISAAC_SB_MISSING_ID'             => 'L’identifiant du message est manquant.',
	'ISAAC_SB_NOT_FOUND'              => 'Le message demandé est introuvable.',
	'ISAAC_SB_DELETE_CONFIRM'         => 'Êtes-vous sûr de vouloir supprimer ce message ?',
	'ISAAC_SB_EDIT'                   => 'Modifier',
	'ISAAC_SB_SAVE'                   => 'Enregistrer',
	'ISAAC_SB_CANCEL'                 => 'Annuler',
	'ISAAC_SB_DELETE'                 => 'Supprimer',
	'ISAAC_SB_MENTION'                => 'Mentionner l’utilisateur',
	'ISAAC_SB_SMILIES'                => 'Smileys',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'Afficher ou masquer la liste des membres connectés',
	'ISAAC_SB_SOUND_ON'               => 'Alertes sonores activées (cliquer pour couper le son)',
	'ISAAC_SB_SOUND_OFF'              => 'Alertes sonores coupées (cliquer pour activer le son)',
	'ISAAC_SB_FULL_PAGE'              => 'Ouvrir la Shoutbox en plein écran',
	'ISAAC_SB_POPUP'                  => 'Ouvrir dans une fenêtre contextuelle',
	'ISAAC_SB_ONLINE_LABEL'           => 'En ligne sur le chat',
	'ISAAC_SB_GROUP_ADMINS'           => 'Administrateurs',
	'ISAAC_SB_GROUP_MODS'             => 'Modérateurs globaux',
	'ISAAC_SB_GROUP_ONLINE'           => 'En ligne',
	'ISAAC_SB_STATUS_ONLINE'          => 'En ligne',
	'ISAAC_SB_STATUS_IDLE'            => 'Inactif',
	'ISAAC_SB_STATUS_DND'             => 'Ne pas déranger',
	'ISAAC_SB_STATUS_DND_DESC'        => 'Vous ne recevrez pas de notifications sonores',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'Invisible',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => 'Vous n’apparaîtrez pas en ligne pour les autres',
	'ISAAC_SB_DURATION_15M'           => 'Pendant 15 minutes',
	'ISAAC_SB_DURATION_1H'            => 'Pendant 1 heure',
	'ISAAC_SB_DURATION_8H'            => 'Pendant 8 heures',
	'ISAAC_SB_DURATION_24H'           => 'Pendant 24 heures',
	'ISAAC_SB_DURATION_3D'            => 'Pendant 3 jours',
	'ISAAC_SB_DURATION_FOREVER'       => 'Indéfiniment',
	'ISAAC_SB_USER_DATEFORMAT'        => 'Format de date de la Shoutbox',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'Choisissez un format de date personnalisé spécifiquement pour la Shoutbox.',
]);
