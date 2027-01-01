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
	'ACP_ISAAC_SB_SETTINGS'              => 'Configurações da Shoutbox',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'      => 'Configure opções de exibição, taxa de atualização, proteção anti-flood, reações com emojis e limpeza de mensagens para a shoutbox.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'       => 'Configurações de Exibição e Atualização',
	'ACP_ISAAC_SB_POSITION'              => 'Posição da shoutbox no índice',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'      => 'Selecione onde a shoutbox aparece na página inicial do fórum.',
	'ACP_ISAAC_SB_POS_TOP'               => 'Topo (acima da lista de fóruns)',
	'ACP_ISAAC_SB_POS_BOTTOM'            => 'Base (abaixo da lista de fóruns)',
	'ACP_ISAAC_SB_POS_HIDDEN'            => 'Oculta (não exibir no índice)',
	'ACP_ISAAC_SB_HEIGHT'                => 'Altura da área de mensagens (px)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'        => 'Altura da janela rolável do chat em pixels (350–850, padrão: 400).',
	'ACP_ISAAC_SB_REFRESH'               => 'Intervalo de atualização automática (segundos)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'       => 'Com que frequência o cliente verifica novas mensagens (2–60 segundos, padrão: 5).',
	'ACP_ISAAC_SB_ONLINE_LIMIT'          => 'Máximo de utilizadores online exibidos',
	'ACP_ISAAC_SB_ONLINE_LIMIT_EXPLAIN'  => 'Número máximo de utilizadores exibidos na barra lateral online (20–500, padrão: 100). O contador do cabeçalho ainda exibe o total completo.',
	'ACP_ISAAC_SB_DATEFORMAT'            => 'Formato de data padrão',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'    => 'Formato padrão de data e hora exibido ao lado das mensagens da shoutbox.',
	'ACP_ISAAC_SB_REACTIONS'             => 'Reações com emojis permitidas',
	'ACP_ISAAC_SB_REACTIONS_EXPLAIN'     => 'Lista separada por espaços de emojis Unicode nos quais os utilizadores podem clicar para reagir sob mensagens e publicações de tópicos (até 24 emojis). Deixe em branco para desativar as reações.',

	'ACP_ISAAC_SB_SECURITY_SECTION'      => 'Anti-Flood e Limites',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'        => 'Intervalo de flood (segundos)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN'=> 'Atraso mínimo exigido entre mensagens consecutivas do mesmo utilizador (0 para desativar).',
	'ACP_ISAAC_SB_MAX_LENGTH'            => 'Comprimento máximo da mensagem',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'    => 'Número máximo de caracteres permitidos por mensagem (50–5000, padrão: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'         => 'Limpeza Automática e Manual',
	'ACP_ISAAC_SB_PRUNE_ENABLE'          => 'Ativar limpeza automática',
	'ACP_ISAAC_SB_PRUNE_DAYS'            => 'Excluir mensagens com mais de (dias)',
	'ACP_ISAAC_SB_PURGE_NOW'             => 'Limpar todas as mensagens da shoutbox',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'     => 'Remove permanentemente todas as mensagens da tabela da shoutbox na base de dados.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'         => 'Limpar todas as mensagens agora',
	'ACP_ISAAC_SB_PURGE_CONFIRM'         => 'Tem a certeza de que deseja excluir permanentemente todas as mensagens da shoutbox?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'        => '%d mensagens da shoutbox foram excluídas com sucesso.',
));
