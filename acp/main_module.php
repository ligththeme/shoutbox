<?php
/**
 *
 * Isaac Shoutbox extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Isaac Mor
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace isaac\shoutbox\acp;

class main_module
{
	public $page_title;
	public $tpl_name;
	public $u_action;

	public function main($id, $mode)
	{
		global $phpbb_container;

		/** @var \phpbb\config\config $config */
		$config = $phpbb_container->get('config');
		/** @var \phpbb\db\driver\driver_interface $db */
		$db = $phpbb_container->get('dbal.conn');
		/** @var \phpbb\language\language $language */
		$language = $phpbb_container->get('language');
		/** @var \phpbb\log\log $log */
		$log = $phpbb_container->get('log');
		/** @var \phpbb\request\request $request */
		$request = $phpbb_container->get('request');
		/** @var \phpbb\template\template $template */
		$template = $phpbb_container->get('template');
		/** @var \phpbb\user $user */
		$user = $phpbb_container->get('user');

		$messages_table = $phpbb_container->getParameter('isaac.shoutbox.tables.messages');

		$language->add_lang('acp_shoutbox', 'isaac/shoutbox');
		$this->tpl_name = 'acp_shoutbox_settings';
		$this->page_title = $language->lang('ACP_ISAAC_SB_SETTINGS');

		add_form_key('isaac_sb_acp');

		if ($request->is_set_post('purge_now'))
		{
			if (!check_form_key('isaac_sb_acp'))
			{
				trigger_error($language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			$sql = 'DELETE FROM ' . $messages_table;
			$db->sql_query($sql);
			$deleted = (int) $db->sql_affectedrows();

			$log->add('admin', $user->data['user_id'], $user->ip, 'LOG_ISAAC_SB_PURGED', false, [$deleted]);
			trigger_error($language->lang('ACP_ISAAC_SB_PURGED_SUCCESS', $deleted) . adm_back_link($this->u_action));
		}

		if ($request->is_set_post('submit'))
		{
			if (!check_form_key('isaac_sb_acp'))
			{
				trigger_error($language->lang('FORM_INVALID') . adm_back_link($this->u_action), E_USER_WARNING);
			}

			$position = $request->variable('isaac_sb_position', 'bottom');
			if (!in_array($position, ['top', 'bottom'], true))
			{
				$position = 'bottom';
			}

			$height = max(120, min(800, $request->variable('isaac_sb_height', 250)));
			$refresh = max(2, min(60, $request->variable('isaac_sb_refresh', 5)));
			$flood = max(0, min(300, $request->variable('isaac_sb_flood_interval', 3)));
			$max_length = max(50, min(5000, $request->variable('isaac_sb_max_length', 500)));
			$dateformat = trim($request->variable('isaac_sb_dateformat', '|M d Y| H:i', true));
			if ($dateformat === '')
			{
				$dateformat = '|M d Y| H:i';
			}

			$prune_enable = $request->variable('isaac_sb_prune_enable', 0) ? 1 : 0;
			$prune_days = max(1, min(3650, $request->variable('isaac_sb_prune_days', 30)));

			$config->set('isaac_sb_position', $position);
			$config->set('isaac_sb_height', $height);
			$config->set('isaac_sb_refresh', $refresh);
			$config->set('isaac_sb_flood_interval', $flood);
			$config->set('isaac_sb_max_length', $max_length);
			$config->set('isaac_sb_dateformat', $dateformat);
			$config->set('isaac_sb_prune_enable', $prune_enable);
			$config->set('isaac_sb_prune_days', $prune_days);

			$log->add('admin', $user->data['user_id'], $user->ip, 'LOG_ISAAC_SB_SETTINGS_UPDATED');
			trigger_error($language->lang('CONFIG_UPDATED') . adm_back_link($this->u_action));
		}

		$current_format = (string) ($config['isaac_sb_dateformat'] ?? '|M d Y| H:i');
		$dateformats = $language->lang_raw('dateformats');
		$dateformats = is_array($dateformats) ? $dateformats : [];

		$options_html = '';
		foreach ($dateformats as $format => $null)
		{
			$selected = ($format === $current_format) ? ' selected="selected"' : '';
			$label = $user->format_date(time(), $format, false);
			if (strpos($format, '|') !== false)
			{
				$label .= $language->lang('VARIANT_DATE_SEPARATOR') . $user->format_date(time(), $format, true);
			}
			$options_html .= '<option value="' . utf8_htmlspecialchars($format) . '"' . $selected . '>' . $label . '</option>';
		}

		$is_custom = !isset($dateformats[$current_format]);
		$options_html .= '<option value="custom"' . ($is_custom ? ' selected="selected"' : '') . '>' . $language->lang('CUSTOM_DATEFORMAT') . '</option>';

		$template->assign_vars([
			'U_ACTION'                      => $this->u_action,
			'ISAAC_SB_POSITION'             => (string) ($config['isaac_sb_position'] ?? 'bottom'),
			'ISAAC_SB_HEIGHT'               => (int) ($config['isaac_sb_height'] ?? 250),
			'ISAAC_SB_REFRESH'              => (int) ($config['isaac_sb_refresh'] ?? 5),
			'ISAAC_SB_FLOOD_INTERVAL'       => (int) ($config['isaac_sb_flood_interval'] ?? 3),
			'ISAAC_SB_MAX_LENGTH'           => (int) ($config['isaac_sb_max_length'] ?? 500),
			'ISAAC_SB_DATEFORMAT'           => $current_format,
			'S_ISAAC_SB_DATEFORMAT_OPTIONS' => $options_html,
			'S_ISAAC_SB_CUSTOM_DATEFORMAT'  => $is_custom,
			'ISAAC_SB_PRUNE_ENABLE'         => (bool) ($config['isaac_sb_prune_enable'] ?? false),
			'ISAAC_SB_PRUNE_DAYS'           => (int) ($config['isaac_sb_prune_days'] ?? 30),
		]);
	}
}
