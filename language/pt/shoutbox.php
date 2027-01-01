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
	'ISAAC_SB_AJAX_ONLY'              => 'Este endpoint aceita apenas pedidos AJAX.',
	'ISAAC_SB_EMPTY_MESSAGE'          => 'Por favor, introduza uma mensagem antes de enviar.',
	'ISAAC_SB_TOO_LONG'               => 'A sua mensagem é demasiado longa (máximo de %d caracteres).',
	'ISAAC_SB_FLOOD_ERROR'            => 'Por favor, aguarde %d segundos antes de enviar outra mensagem.',
	'ISAAC_SB_ERROR_TITLE'            => 'Erro na Shoutbox',
	'ISAAC_SB_CONFIRM_TITLE'          => 'Confirmar ação',
	'ISAAC_SB_MISSING_ID'             => 'O ID da mensagem está em falta.',
	'ISAAC_SB_NOT_FOUND'              => 'A mensagem solicitada não foi encontrada.',
	'ISAAC_SB_DELETE_CONFIRM'         => 'Tem a certeza de que deseja excluir esta mensagem?',
	'ISAAC_SB_EDIT'                   => 'Editar',
	'ISAAC_SB_SAVE'                   => 'Guardar',
	'ISAAC_SB_CANCEL'                 => 'Cancelar',
	'ISAAC_SB_DELETE'                 => 'Excluir',
	'ISAAC_SB_MENTION'                => 'Mencionar utilizador',
	'ISAAC_SB_QUOTE'                  => 'Citar mensagem',
	'ISAAC_SB_BBCODE_BOLD'            => 'Negrito',
	'ISAAC_SB_BBCODE_ITALIC'          => 'Itálico',
	'ISAAC_SB_BBCODE_UNDERLINE'       => 'Sublinhado',
	'ISAAC_SB_BBCODE_URL'             => 'URL',
	'ISAAC_SB_SMILIES'                => 'Emoticons',
	'ISAAC_SB_TOGGLE_ROOMS'           => 'Alternar lista de salas',
	'ISAAC_SB_TOGGLE_ONLINE'          => 'Alternar lista de utilizadores online',
	'ISAAC_SB_LOBBY'                  => 'Lobby',
	'ISAAC_SB_LOBBY_DESC'             => 'Índice do fórum · Chat principal ao vivo',
	'ISAAC_SB_SELECT_FORUM'           => 'Selecione um fórum...',
	'ISAAC_SB_NO_TOPICS'              => 'Nenhum tópico encontrado neste fórum.',
	'ISAAC_SB_TOPIC_NOT_FOUND'        => 'A sala de tópico selecionada não foi encontrada.',
	'ISAAC_SB_SOUND_ON'               => 'Alertas sonoros ativados (clique para silenciar)',
	'ISAAC_SB_SOUND_OFF'              => 'Alertas sonoros silenciados (clique para ativar)',
	'ISAAC_SB_FULL_PAGE'              => 'Abrir shoutbox em página inteira',
	'ISAAC_SB_MOBILE_PAGE'            => 'Abrir shoutbox móvel',
	'ISAAC_SB_FULLSCREEN_ENTER'       => 'Entrar em ecrã inteiro',
	'ISAAC_SB_FULLSCREEN_EXIT'        => 'Sair do ecrã inteiro',
	'ISAAC_SB_FULLSCREEN_ACTIVE'      => 'Já está em execução no modo de ecrã inteiro',
	'ISAAC_SB_IOS_FS_TITLE'           => 'Ecrã inteiro no iPhone',
	'ISAAC_SB_IOS_FS_BODY'            => 'O Safari no iOS bloqueia o ecrã inteiro do navegador. Para ativar o ecrã inteiro:<br />1. Toque no botão <strong>Partilhar</strong> na parte inferior do navegador.<br />2. Selecione <strong>“Adicionar ao ecrã principal”</strong>.<br />3. Abra o novo ícone a partir do ecrã principal.',
	'ISAAC_SB_BACK_TO_FORUM'          => 'Voltar ao índice do fórum',
	'ISAAC_SB_ONLINE_LABEL'           => 'Online no chat',
	'ISAAC_SB_ONLINE_MORE'            => '+%d mais...',
	'ISAAC_SB_GROUP_ADMINS'           => 'Administradores',
	'ISAAC_SB_GROUP_MODS'             => 'Moderadores globais',
	'ISAAC_SB_GROUP_BOTS'             => 'Bots',
	'ISAAC_SB_GROUP_ONLINE'           => 'Online',
	'ISAAC_SB_STATUS_ONLINE'          => 'Online',
	'ISAAC_SB_STATUS_IDLE'            => 'Ausente',
	'ISAAC_SB_STATUS_DND'             => 'Não incomodar',
	'ISAAC_SB_STATUS_DND_DESC'        => 'Não receberá notificações sonoras',
	'ISAAC_SB_STATUS_INVISIBLE'       => 'Invisível',
	'ISAAC_SB_STATUS_INVISIBLE_DESC'  => 'Não aparecerá visível para os outros',
	'ISAAC_SB_DURATION_15M'           => 'Por 15 minutos',
	'ISAAC_SB_DURATION_1H'            => 'Por 1 hora',
	'ISAAC_SB_DURATION_8H'            => 'Por 8 horas',
	'ISAAC_SB_DURATION_24H'           => 'Por 24 horas',
	'ISAAC_SB_DURATION_3D'            => 'Por 3 dias',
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
	'ISAAC_SB_PROFILE_LIVE_DM'        => 'Chat ao vivo',
	'ISAAC_SB_PROFILE_LOADING'        => 'A carregar perfil...',
	'ISAAC_SB_ADD_REACTION'           => 'Adicionar reação',
	'ISAAC_SB_INVALID_REACTION'       => 'Emoji de reação inválido.',
	'ISAAC_SB_DM_HEADER'              => 'Mensagens Diretas',
	'ISAAC_SB_DM_NEW'                 => 'Nova Mensagem Direta',
	'ISAAC_SB_DM_SEARCH_PLACEHOLDER'  => 'Pesquisar utilizador para conversar...',
	'ISAAC_SB_DM_ROOM_DESC'           => 'Conversa privada · Sincronizada com as MPs do phpBB',
	'ISAAC_SB_DM_SUBJECT'             => 'Chat ao Vivo da Shoutbox',
	'ISAAC_SB_DM_EMPTY'               => 'Ainda não há mensagens nesta conversa. Diga olá!',
	'ISAAC_SB_NOTIFICATION_MENTION'   => 'Alguém mencionou-o na Shoutbox',
	'ISAAC_SB_NOTIFY_MENTION_LOBBY'   => '%s mencionou-o na Shoutbox',
	'ISAAC_SB_NOTIFY_MENTION_TOPIC'   => '%1$s mencionou-o em "%2$s"',
));
