<?php
/**
 *
 * Isaac Shoutbox extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Isaac Mor
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace isaac\shoutbox\core;

use phpbb\config\config;
use phpbb\db\driver\driver_interface;
use phpbb\language\language;
use phpbb\log\log;
use phpbb\request\request_interface;
use phpbb\template\template;
use phpbb\user;

class acp_helper
{
	/** @var config */
	protected $config;

	/** @var driver_interface */
	protected $db;

	/** @var language */
	protected $language;

	/** @var log */
	protected $log;

	/** @var request_interface */
	protected $request;

	/** @var template */
	protected $template;

	/** @var user */
	protected $user;

	/** @var string */
	protected $messages_table;

	public function __construct(
		config $config,
		driver_interface $db,
		language $language,
		log $log,
		request_interface $request,
		template $template,
		user $user,
		$messages_table
	)
	{
		$this->config = $config;
		$this->db = $db;
		$this->language = $language;
		$this->log = $log;
		$this->request = $request;
		$this->template = $template;
		$this->user = $user;
		$this->messages_table = $messages_table;
	}

	public function get_page_title()
	{
		$this->language->add_lang('acp_shoutbox', 'isaac/shoutbox');
		return $this->language->lang('ACP_ISAAC_SB_SETTINGS');
	}

	public function handle_settings($u_action)
	{
		$this->language->add_lang('acp/board');
		$this->language->add_lang('acp_shoutbox', 'isaac/shoutbox');

		add_form_key('isaac_sb_acp');

		if ($this->request->is_set_post('purge_now'))
		{
			if (!check_form_key('isaac_sb_acp'))
			{
				trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($u_action), E_USER_WARNING);
			}

			$sql = 'DELETE FROM ' . $this->messages_table;
			$this->db->sql_query($sql);
			$deleted = (int) $this->db->sql_affectedrows();

			$this->log->add('admin', $this->user->data['user_id'], $this->user->ip, 'LOG_ISAAC_SB_PURGED', false, [$deleted]);
			trigger_error($this->language->lang('ACP_ISAAC_SB_PURGED_SUCCESS', $deleted) . adm_back_link($u_action));
		}

		if ($this->request->is_set_post('submit'))
		{
			if (!check_form_key('isaac_sb_acp'))
			{
				trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($u_action), E_USER_WARNING);
			}

			$position = $this->request->variable('isaac_sb_position', 'bottom');
			if (!in_array($position, ['top', 'bottom'], true))
			{
				$position = 'bottom';
			}

			$height = max(120, min(800, $this->request->variable('isaac_sb_height', 350)));
			$refresh = max(2, min(60, $this->request->variable('isaac_sb_refresh', 5)));
			$flood = max(0, min(300, $this->request->variable('isaac_sb_flood_interval', 3)));
			$max_length = max(50, min(5000, $this->request->variable('isaac_sb_max_length', 500)));
			$dateformat = trim($this->request->variable('isaac_sb_dateformat', '|M d Y| H:i', true));
			if ($dateformat === '')
			{
				$dateformat = '|M d Y| H:i';
			}

			$prune_enable = $this->request->variable('isaac_sb_prune_enable', 0) ? 1 : 0;
			$prune_days = max(1, min(3650, $this->request->variable('isaac_sb_prune_days', 30)));

			$this->config->set('isaac_sb_position', $position);
			$this->config->set('isaac_sb_height', $height);
			$this->config->set('isaac_sb_refresh', $refresh);
			$this->config->set('isaac_sb_flood_interval', $flood);
			$this->config->set('isaac_sb_max_length', $max_length);
			$this->config->set('isaac_sb_dateformat', $dateformat);
			$this->config->set('isaac_sb_prune_enable', $prune_enable);
			$this->config->set('isaac_sb_prune_days', $prune_days);

			$this->log->add('admin', $this->user->data['user_id'], $this->user->ip, 'LOG_ISAAC_SB_SETTINGS_UPDATED');
			trigger_error($this->language->lang('CONFIG_UPDATED') . adm_back_link($u_action));
		}

		$current_format = (string) ($this->config['isaac_sb_dateformat'] ?? '|M d Y| H:i');
		$dateformats = $this->language->lang_raw('dateformats');
		$dateformats = is_array($dateformats) ? $dateformats : [];

		$options_html = '';
		foreach ($dateformats as $format => $null)
		{
			$selected = ($format === $current_format) ? ' selected="selected"' : '';
			$label = $this->user->format_date(time(), $format, false);
			if (strpos($format, '|') !== false)
			{
				$label .= $this->language->lang('VARIANT_DATE_SEPARATOR') . $this->user->format_date(time(), $format, true);
			}
			$options_html .= '<option value="' . utf8_htmlspecialchars($format) . '"' . $selected . '>' . $label . '</option>';
		}

		$is_custom = !isset($dateformats[$current_format]);
		$options_html .= '<option value="custom"' . ($is_custom ? ' selected="selected"' : '') . '>' . $this->language->lang('CUSTOM_DATEFORMAT') . '</option>';

		$this->template->assign_vars([
			'U_ACTION'                      => $u_action,
			'ISAAC_SB_POSITION'             => (string) ($this->config['isaac_sb_position'] ?? 'bottom'),
			'ISAAC_SB_HEIGHT'               => (int) ($this->config['isaac_sb_height'] ?? 350),
			'ISAAC_SB_REFRESH'              => (int) ($this->config['isaac_sb_refresh'] ?? 5),
			'ISAAC_SB_FLOOD_INTERVAL'       => (int) ($this->config['isaac_sb_flood_interval'] ?? 3),
			'ISAAC_SB_MAX_LENGTH'           => (int) ($this->config['isaac_sb_max_length'] ?? 500),
			'ISAAC_SB_DATEFORMAT'           => $current_format,
			'S_ISAAC_SB_DATEFORMAT_OPTIONS' => $options_html,
			'S_ISAAC_SB_CUSTOM_DATEFORMAT'  => $is_custom,
			'S_ISAAC_SB_PRUNE_ENABLE'       => (bool) ($this->config['isaac_sb_prune_enable'] ?? false),
			'ISAAC_SB_PRUNE_DAYS'           => (int) ($this->config['isaac_sb_prune_days'] ?? 30),
		]);
	}
}
