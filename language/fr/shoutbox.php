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
	'ISAAC_SB_PLACEHOLDER'            => 'Écrire un message...',
	'ISAAC_SB_GUEST_NOTICE'           => 'Bienvenue sur le chat en direct ! Connectez-vous ou inscrivez-vous pour rejoindre la conversation en temps réel.',
	'ISAAC_SB_NO_PERMISSION'          => 'Vous n’avez pas la permission d’effectuer cette action.',
	'ISAAC_SB_AJAX_ONLY'              => 'Ce point de terminaison n’accepte que les requêtes AJAX.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'Veuillez saisir un message avant l’envoi.',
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
	'ISAAC_SB_QUOTE'                  => 'Citer le message',
	'ISAAC_SB_BBCODE_BOLD'            => 'Gras',
	'ISAAC_SB_BBCODE_ITALIC'          => 'Italique',
	'ISAAC_SB_BBCODE_UNDERLINE'       => 'Souligné',
	'ISAAC_SB_BBCODE_URL'             => 'URL',
	'ISAAC_SB_SMILIES'                => 'Smileys',
	'ISAAC_SB_TOGGLE_ROOMS'           => 'Afficher/masquer la liste des salons',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'Afficher/masquer la liste des utilisateurs en ligne',
	'ISAAC_SB_LOBBY'                  => 'Salon principal',
	'ISAAC_SB_LOBBY_DESC'             => 'Index du forum · Discussion principale en direct',
	'ISAAC_SB_SELECT_FORUM'           => 'Sélectionner un forum...',
	'ISAAC_SB_NO_TOPICS'              => 'Aucun sujet trouvé dans ce forum.',
	'ISAAC_SB_TOPIC_NOT_FOUND'        => 'Le salon de sujet sélectionné est introuvable.',
	'ISAAC_SB_SOUND_ON'               => 'Alertes sonores activées (cliquer pour couper le son)',
	'ISAAC_SB_SOUND_OFF'              => 'Alertes sonores coupées (cliquer pour réactiver)',
	'ISAAC_SB_FULL_PAGE'              => 'Ouvrir la shoutbox en pleine page',
	'ISAAC_SB_MOBILE_PAGE'            => 'Ouvrir la shoutbox mobile',
	'ISAAC_SB_FULLSCREEN_ENTER'       => 'Passer en plein écran',
	'ISAAC_SB_FULLSCREEN_EXIT'        => 'Quitter le plein écran',
	'ISAAC_SB_FULLSCREEN_ACTIVE'      => 'Déjà en mode plein écran',
	'ISAAC_SB_IOS_FS_TITLE'           => 'Plein écran sur iPhone',
	'ISAAC_SB_IOS_FS_BODY'            => 'Safari sur iOS bloque le mode plein écran du navigateur. Pour activer le plein écran :<br />1. Appuyez sur le bouton <strong>Partager</strong> en bas de votre navigateur.<br />2. Sélectionnez <strong>« Sur l’écran d’accueil »</strong>.<br />3. Ouvrez la nouvelle icône depuis votre écran d’accueil.',
	'ISAAC_SB_BACK_TO_FORUM'          => 'Retour à l’index du forum',
	'ISAAC_SB_ONLINE_LABEL'           => 'En ligne sur le chat',
	'ISAAC_SB_ONLINE_MORE'            => '+%d de plus...',
	'ISAAC_SB_GROUP_ADMINS'           => 'Administrateurs',
	'ISAAC_SB_GROUP_MODS'             => 'Modérateurs globaux',
	'ISAAC_SB_GROUP_BOTS'             => 'Robots',
	'ISAAC_SB_GROUP_ONLINE'           => 'En ligne',
	'ISAAC_SB_STATUS_ONLINE'          => 'En ligne',
	'ISAAC_SB_STATUS_IDLE'            => 'Inactif',
	'ISAAC_SB_STATUS_DND'             => 'Ne pas déranger',
	'ISAAC_SB_STATUS_DND_DESC'        => 'Vous ne recevrez pas de notifications sonores',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'Invisible',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => 'Vous n’apparaîtrez pas en ligne aux autres membres',
	'ISAAC_SB_DURATION_15M'           => 'Pendant 15 minutes',
	'ISAAC_SB_DURATION_1H'            => 'Pendant 1 heure',
	'ISAAC_SB_DURATION_8H'            => 'Pendant 8 heures',
	'ISAAC_SB_DURATION_24H'           => 'Pendant 24 heures',
	'ISAAC_SB_DURATION_3D'            => 'Pendant 3 jours',
	'ISAAC_SB_DURATION_FOREVER'       => 'Indéfiniment',
	'ISAAC_SB_TYPING_ONE'             => '%s est en train d’écrire...',
	'ISAAC_SB_TYPING_TWO'             => '%1$s et %2$s sont en train d’écrire...',
	'ISAAC_SB_TYPING_MANY'            => 'Plusieurs utilisateurs sont en train d’écrire...',
	'ISAAC_SB_USER_DATEFORMAT'        => 'Format de date de la shoutbox',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'Choisissez un format de date personnalisé spécifiquement pour la shoutbox.',
	'ISAAC_SB_PROFILE_POSTS'          => 'Messages',
	'ISAAC_SB_PROFILE_JOINED'         => 'Inscription',
	'ISAAC_SB_PROFILE_VIEW'           => 'Voir le profil',
	'ISAAC_SB_PROFILE_PM'             => 'Envoyer un message privé',
	'ISAAC_SB_PROFILE_LIVE_DM'        => 'Chat en direct',
	'ISAAC_SB_PROFILE_LOADING'        => 'Chargement du profil...',
	'ISAAC_SB_ADD_REACTION'           => 'Ajouter une réaction',
	'ISAAC_SB_INVALID_REACTION'       => 'Emoji de réaction invalide.',
	'ISAAC_SB_DM_HEADER'              => 'Messages privés',
	'ISAAC_SB_DM_NEW'                 => 'Nouveau message privé',
	'ISAAC_SB_DM_SEARCH_PLACEHOLDER'  => 'Rechercher un utilisateur...',
	'ISAAC_SB_DM_ROOM_DESC'           => 'Conversation privée · Synchronisée avec les MP phpBB',
	'ISAAC_SB_DM_SUBJECT'             => 'Chat en direct Shoutbox',
	'ISAAC_SB_DM_EMPTY'               => 'Aucun message dans cette conversation pour le moment. Dites bonjour !',
	'ISAAC_SB_NOTIFICATION_MENTION'   => 'Quelqu’un vous mentionne dans la Shoutbox',
	'ISAAC_SB_NOTIFY_MENTION_LOBBY'   => '%s vous a mentionné dans la Shoutbox',
	'ISAAC_SB_NOTIFY_MENTION_TOPIC'   => '%1$s vous a mentionné dans « %2$s »',
));
