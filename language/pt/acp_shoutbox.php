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
	'ACP_ISAAC_SB_SETTINGS'              => 'Configurações da Shoutbox',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'      => 'Configure as opções de exibição, taxa de atualização, proteção anti-flood e limpeza de mensagens da shoutbox.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'       => 'Configurações de exibição e atualização',
	'ACP_ISAAC_SB_POSITION'              => 'Posição da shoutbox no índice',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'      => 'Selecione onde a shoutbox aparecerá na página principal do fórum.',
	'ACP_ISAAC_SB_POS_TOP'               => 'Topo (acima da lista de fóruns)',
	'ACP_ISAAC_SB_POS_BOTTOM'            => 'Rodapé (abaixo da lista de fóruns)',
	'ACP_ISAAC_SB_HEIGHT'                => 'Altura da área de mensagens (px)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'        => 'Altura da janela rolável do chat em pixels (120–800, padrão: 350).',
	'ACP_ISAAC_SB_REFRESH'               => 'Intervalo de atualização automática (segundos)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'       => 'Frequência com que o cliente verifica novas mensagens (2–60 segundos, padrão: 5).',
	'ACP_ISAAC_SB_DATEFORMAT'            => 'Formato de data padrão',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'    => 'Formato de data e hora padrão exibido ao lado das mensagens da shoutbox.',

	'ACP_ISAAC_SB_SECURITY_SECTION'      => 'Anti-Flood e limites',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'        => 'Intervalo de flood (segundos)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN'=> 'Tempo mínimo exigido entre mensagens consecutivas do mesmo utilizador (0 para desativar).',
	'ACP_ISAAC_SB_MAX_LENGTH'            => 'Comprimento máximo da mensagem',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'    => 'Número máximo de caracteres permitidos por mensagem (50–5000, padrão: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'         => 'Limpeza automática e manual',
	'ACP_ISAAC_SB_PRUNE_ENABLE'          => 'Ativar limpeza automática',
	'ACP_ISAAC_SB_PRUNE_DAYS'            => 'Eliminar mensagens com mais de (dias)',
	'ACP_ISAAC_SB_PURGE_NOW'             => 'Limpar todas as mensagens da shoutbox',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'     => 'Remove permanentemente todas as mensagens da tabela da shoutbox na base de dados.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'         => 'Limpar todas as mensagens agora',
	'ACP_ISAAC_SB_PURGE_CONFIRM'         => 'Tem a certeza de que pretende eliminar permanentemente todas as mensagens da shoutbox?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'        => '%d mensagens da shoutbox foram eliminadas com sucesso.',
]);


