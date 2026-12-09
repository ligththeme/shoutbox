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
	'ACP_ISAAC_SB_SETTINGS'               => 'Configurações da Shoutbox',
	'ACP_ISAAC_SB_SETTINGS_EXPLAIN'       => 'Aqui pode configurar a exibição, o intervalo de atualização, a proteção anti-flood e a limpeza automática de mensagens.',

	'ACP_ISAAC_SB_DISPLAY_SECTION'        => 'Configurações de exibição e atualização',
	'ACP_ISAAC_SB_POSITION'               => 'Posição da Shoutbox no índice',
	'ACP_ISAAC_SB_POSITION_EXPLAIN'       => 'Escolha onde a Shoutbox será exibida na página inicial do fórum.',
	'ACP_ISAAC_SB_POS_TOP'                => 'No topo (acima da lista de fóruns)',
	'ACP_ISAAC_SB_POS_BOTTOM'             => 'Em baixo (abaixo da lista de fóruns)',
	'ACP_ISAAC_SB_HEIGHT'                 => 'Altura da janela de mensagens (píxeis)',
	'ACP_ISAAC_SB_HEIGHT_EXPLAIN'         => 'Altura da área de deslocamento das mensagens em píxeis (120–800, predefinição: 250).',
	'ACP_ISAAC_SB_REFRESH'                => 'Intervalo de atualização automática (segundos)',
	'ACP_ISAAC_SB_REFRESH_EXPLAIN'        => 'Frequência com que o sistema verifica novas mensagens (2–60 segundos, predefinição: 5).',
	'ACP_ISAAC_SB_DATEFORMAT'             => 'Formato de data predefinido',
	'ACP_ISAAC_SB_DATEFORMAT_EXPLAIN'     => 'O formato de data e hora exibido junto a cada mensagem.',

	'ACP_ISAAC_SB_SECURITY_SECTION'       => 'Proteção anti-flood e limites',
	'ACP_ISAAC_SB_FLOOD_INTERVAL'         => 'Intervalo anti-flood (segundos)',
	'ACP_ISAAC_SB_FLOOD_INTERVAL_EXPLAIN' => 'Tempo mínimo de espera entre mensagens do mesmo utilizador (0 para desativar).',
	'ACP_ISAAC_SB_MAX_LENGTH'             => 'Comprimento máximo da mensagem (caracteres)',
	'ACP_ISAAC_SB_MAX_LENGTH_EXPLAIN'     => 'Número máximo de caracteres permitidos por mensagem (50–5000, predefinição: 500).',

	'ACP_ISAAC_SB_PRUNE_SECTION'          => 'Limpeza automática e manual',
	'ACP_ISAAC_SB_PRUNE_ENABLE'           => 'Ativar limpeza automática de mensagens',
	'ACP_ISAAC_SB_PRUNE_DAYS'             => 'Eliminar mensagens com mais de (dias)',
	'ACP_ISAAC_SB_PURGE_NOW'              => 'Eliminar todas as mensagens agora',
	'ACP_ISAAC_SB_PURGE_NOW_EXPLAIN'      => 'Esta ação eliminará permanentemente todas as mensagens existentes na Shoutbox.',
	'ACP_ISAAC_SB_PURGE_NOW_BTN'          => 'Eliminar todas as mensagens agora',
	'ACP_ISAAC_SB_PURGE_CONFIRM'          => 'Tem a certeza de que pretende eliminar permanentemente todas as mensagens da Shoutbox?',
	'ACP_ISAAC_SB_PURGED_SUCCESS'         => '%d mensagens foram eliminadas com sucesso da Shoutbox.',
]);
