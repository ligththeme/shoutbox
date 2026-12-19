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
	'ISAAC_SB_PLACEHOLDER'            => 'Escreva uma mensagem...',
	'ISAAC_SB_GUEST_NOTICE'           => 'Bem-vindo ao chat ao vivo! Inicie sessão ou registe-se para participar na conversa em tempo real.',
	'ISAAC_SB_NO_PERMISSION'          => 'Não tem permissão para realizar esta ação.',
	'ISAAC_SB_AJAX_ONLY'              => 'Este ponto de acesso aceita apenas pedidos AJAX.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'Por favor, escreva uma mensagem antes de enviar.',
	'ISAAC_SB_TOO_LONG'               => 'A sua mensagem é demasiado longa (máximo de %d caracteres).',
	'ISAAC_SB_FLOOD_ERROR'            => 'Por favor, aguarde %d segundos antes de enviar outra mensagem.',
	'ISAAC_SB_ERROR_TITLE'            => 'Erro da Shoutbox',
	'ISAAC_SB_CONFIRM_TITLE'          => 'Confirmar ação',
	'ISAAC_SB_MISSING_ID'             => 'O ID da mensagem está em falta.',
	'ISAAC_SB_NOT_FOUND'              => 'Não foi possível encontrar a mensagem solicitada.',
	'ISAAC_SB_DELETE_CONFIRM'         => 'Tem a certeza de que pretende eliminar esta mensagem?',
	'ISAAC_SB_EDIT'                   => 'Editar',
	'ISAAC_SB_SAVE'                   => 'Guardar',
	'ISAAC_SB_CANCEL'                 => 'Cancelar',
	'ISAAC_SB_DELETE'                 => 'Eliminar',
	'ISAAC_SB_MENTION'                => 'Mencionar utilizador',
	'ISAAC_SB_BBCODE_BOLD'            => 'Negrito',
	'ISAAC_SB_BBCODE_ITALIC'          => 'Itálico',
	'ISAAC_SB_BBCODE_UNDERLINE'       => 'Sublinhado',
	'ISAAC_SB_BBCODE_URL'             => 'URL',
	'ISAAC_SB_SMILIES'                => 'Sorrisos',
	'ISAAC_SB_TOGGLE_ROOMS'           => 'Mostrar/ocultar lista de salas',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'Mostrar/ocultar utilizadores online',
	'ISAAC_SB_LOBBY'                  => 'Átrio',
	'ISAAC_SB_LOBBY_DESC'             => 'Índice do fórum · Chat principal ao vivo',
	'ISAAC_SB_SELECT_FORUM'           => 'Selecione um fórum...',
	'ISAAC_SB_NO_TOPICS'              => 'Nenhum tópico encontrado neste fórum.',
	'ISAAC_SB_TOPIC_NOT_FOUND'        => 'Não foi possível encontrar a sala do tópico selecionado.',
	'ISAAC_SB_SOUND_ON'               => 'Alertas sonoros ativados (clique para silenciar)',
	'ISAAC_SB_SOUND_OFF'              => 'Alertas sonoros silenciados (clique para ativar)',
	'ISAAC_SB_FULL_PAGE'              => 'Abrir shoutbox em página inteira',
	'ISAAC_SB_MOBILE_PAGE'            => 'Abrir shoutbox móvel',
	'ISAAC_SB_FULLSCREEN_ENTER'       => 'Ecrã inteiro',
	'ISAAC_SB_FULLSCREEN_EXIT'        => 'Sair do ecrã inteiro',
	'ISAAC_SB_FULLSCREEN_ACTIVE'      => 'Já está em execução no modo de ecrã inteiro',
	'ISAAC_SB_IOS_FS_TITLE'           => 'Ecrã inteiro no iPhone',
	'ISAAC_SB_IOS_FS_BODY'            => 'O Safari no iOS bloqueia o ecrã inteiro do navegador. Para ativar o ecrã inteiro:<br />1. Toque no botão <strong>Partilhar</strong> na parte inferior do navegador.<br />2. Selecione <strong>“Adicionar ao ecrã principal”</strong>.<br />3. Abra o novo ícone a partir do seu ecrã principal.',
	'ISAAC_SB_BACK_TO_FORUM'          => 'Voltar ao índice do fórum',
	'ISAAC_SB_ONLINE_LABEL'           => 'Online no chat',
	'ISAAC_SB_GROUP_ADMINS'           => 'Administradores',
	'ISAAC_SB_GROUP_MODS'             => 'Moderadores globais',
	'ISAAC_SB_GROUP_BOTS'             => 'Robôs',
	'ISAAC_SB_GROUP_ONLINE'           => 'Online',
	'ISAAC_SB_STATUS_ONLINE'          => 'Online',
	'ISAAC_SB_STATUS_IDLE'            => 'Ausente',
	'ISAAC_SB_STATUS_DND'             => 'Não incomodar',
	'ISAAC_SB_STATUS_DND_DESC'        => 'Não receberá notificações sonoras',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'Invisível',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => 'Não aparecerá visível para os outros',
	'ISAAC_SB_DURATION_15M'           => 'Durante 15 minutos',
	'ISAAC_SB_DURATION_1H'            => 'Durante 1 hora',
	'ISAAC_SB_DURATION_8H'            => 'Durante 8 horas',
	'ISAAC_SB_DURATION_24H'           => 'Durante 24 horas',
	'ISAAC_SB_DURATION_3D'            => 'Durante 3 dias',
	'ISAAC_SB_DURATION_FOREVER'       => 'Para sempre',
	'ISAAC_SB_TYPING_ONE'             => '%s está a escrever...',
	'ISAAC_SB_TYPING_TWO'             => '%1$s e %2$s estão a escrever...',
	'ISAAC_SB_TYPING_MANY'            => 'Vários utilizadores estão a escrever...',
	'ISAAC_SB_USER_DATEFORMAT'        => 'Formato de data da shoutbox',
	'ISAAC_SB_USER_DATEFORMAT_EXP'    => 'Escolha um formato de data personalizado especificamente para a shoutbox.',
	'ISAAC_SB_PROFILE_POSTS'          => 'Mensagens',
	'ISAAC_SB_PROFILE_JOINED'         => 'Registado em',
	'ISAAC_SB_PROFILE_VIEW'           => 'Ver perfil',
	'ISAAC_SB_PROFILE_PM'             => 'Enviar mensagem privada',
	'ISAAC_SB_PROFILE_LOADING'        => 'A carregar perfil...',
));


