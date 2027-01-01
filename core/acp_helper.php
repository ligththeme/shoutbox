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

			$reactions_table = str_replace('_messages', '_reactions', $this->messages_table);
			$sql = 'DELETE FROM ' . $reactions_table . ' WHERE target_type = 0';
			$this->db->sql_query($sql);

			$this->log->add('admin', $this->user->data['user_id'], $this->user->ip, 'LOG_ISAAC_SB_PURGED', false, array($deleted));
			trigger_error($this->language->lang('ACP_ISAAC_SB_PURGED_SUCCESS', $deleted) . adm_back_link($u_action));
		}

		if ($this->request->is_set_post('submit'))
		{
			if (!check_form_key('isaac_sb_acp'))
			{
				trigger_error($this->language->lang('FORM_INVALID') . adm_back_link($u_action), E_USER_WARNING);
			}

			$position = $this->request->variable('isaac_sb_position', 'bottom');
			if (!in_array($position, array('top', 'bottom', 'hidden'), true))
			{
				$position = 'bottom';
			}

			$height = max(350, min(850, $this->request->variable('isaac_sb_height', 400)));
			$refresh = max(2, min(60, $this->request->variable('isaac_sb_refresh', 5)));
			$online_limit = max(20, min(500, $this->request->variable('isaac_sb_online_limit', 100)));
			$flood = max(0, min(300, $this->request->variable('isaac_sb_flood_interval', 3)));
			$max_length = max(50, min(5000, $this->request->variable('isaac_sb_max_length', 500)));
			$dateformat = trim($this->request->variable('isaac_sb_dateformat', '|M d Y| H:i', true));
			if ($dateformat === '')
			{
				$dateformat = '|M d Y| H:i';
			}

			$reactions_raw = trim($this->request->variable('isaac_sb_reactions', '', true));
			$parts = preg_split('/[\s,]+/u', $reactions_raw, -1, PREG_SPLIT_NO_EMPTY);
			$clean_hex = array();
			foreach ($parts as $item)
			{
				$item = trim((string) $item);
				if ($item === '' || mb_strlen($item, 'UTF-8') > 16)
				{
					continue;
				}
				$hex = $this->encode_emoji_hex($item);
				if ($hex !== '' && strlen($hex) <= 64 && !in_array($hex, $clean_hex, true))
				{
					$clean_hex[] = $hex;
				}
				if (count($clean_hex) >= 24)
				{
					break;
				}
			}
			$reactions_saved = implode(' ', $clean_hex);

			$prune_enable = $this->request->variable('isaac_sb_prune_enable', 0) ? 1 : 0;
			$prune_days = max(1, min(3650, $this->request->variable('isaac_sb_prune_days', 30)));

			$this->config->set('isaac_sb_position', $position);
			$this->config->set('isaac_sb_height', $height);
			$this->config->set('isaac_sb_refresh', $refresh);
			$this->config->set('isaac_sb_online_limit', $online_limit);
			$this->config->set('isaac_sb_flood_interval', $flood);
			$this->config->set('isaac_sb_max_length', $max_length);
			$this->config->set('isaac_sb_dateformat', $dateformat);
			$this->config->set('isaac_sb_reactions', $reactions_saved);
			$this->config->set('isaac_sb_prune_enable', $prune_enable);
			$this->config->set('isaac_sb_prune_days', $prune_days);

			$this->log->add('admin', $this->user->data['user_id'], $this->user->ip, 'LOG_ISAAC_SB_SETTINGS_UPDATED');
			trigger_error($this->language->lang('CONFIG_UPDATED') . adm_back_link($u_action));
		}
		$current_format = (string) ($this->config['isaac_sb_dateformat'] ?? '|M d Y| H:i');
		$dateformats = $this->language->lang_raw('dateformats');
		$dateformats = is_array($dateformats) ? $dateformats : array();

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

		$stored_reactions = (string) ($this->config['isaac_sb_reactions'] ?? '1f44d 2764-fe0f 1f602 1f62e 1f622 1f525 1f44f 1f44e');
		$display_emojis = array();
		if ($stored_reactions !== '')
		{
			foreach (preg_split('/[\s,]+/u', $stored_reactions, -1, PREG_SPLIT_NO_EMPTY) as $token)
			{
				$decoded = $this->decode_emoji_hex($token);
				if ($decoded !== '')
				{
					$display_emojis[] = $decoded;
				}
			}
		}

		$this->template->assign_vars(array(
			'U_ACTION'                      => $u_action,
			'ISAAC_SB_POSITION'             => (string) ($this->config['isaac_sb_position'] ?? 'bottom'),
			'ISAAC_SB_HEIGHT'               => max(350, min(850, (int) ($this->config['isaac_sb_height'] ?? 400))),
			'ISAAC_SB_REFRESH'              => (int) ($this->config['isaac_sb_refresh'] ?? 5),
			'ISAAC_SB_ONLINE_LIMIT'         => (int) ($this->config['isaac_sb_online_limit'] ?? 100),
			'ISAAC_SB_FLOOD_INTERVAL'       => (int) ($this->config['isaac_sb_flood_interval'] ?? 3),
			'ISAAC_SB_MAX_LENGTH'           => (int) ($this->config['isaac_sb_max_length'] ?? 500),
			'ISAAC_SB_DATEFORMAT'           => $current_format,
			'S_ISAAC_SB_DATEFORMAT_OPTIONS' => $options_html,
			'S_ISAAC_SB_CUSTOM_DATEFORMAT'  => $is_custom,
			'ISAAC_SB_REACTIONS'            => implode(' ', $display_emojis),
			'S_ISAAC_SB_PRUNE_ENABLE'       => (bool) ($this->config['isaac_sb_prune_enable'] ?? false),
			'ISAAC_SB_PRUNE_DAYS'           => (int) ($this->config['isaac_sb_prune_days'] ?? 30),
		));
	}

	protected function encode_emoji_hex($str)
	{
		$utf32 = @iconv('UTF-8', 'UTF-32BE', (string) $str);
		if ($utf32 === false || $utf32 === '')
		{
			return '';
		}
		$codes = unpack('N*', $utf32);
		if (empty($codes))
		{
			return '';
		}
		$hex_parts = array();
		foreach ($codes as $cp)
		{
			$hex_parts[] = dechex((int) $cp);
		}
		return implode('-', $hex_parts);
	}

	protected function decode_emoji_hex($hex)
	{
		$hex = trim((string) $hex);
		if ($hex === '')
		{
			return '';
		}
		if (!preg_match('/^[0-9a-fA-F]{1,6}(-[0-9a-fA-F]{1,6})*$/', $hex))
		{
			return $hex;
		}
		$bin = '';
		foreach (explode('-', $hex) as $part)
		{
			$cp = hexdec($part);
			if ($cp <= 0 || $cp > 0x10FFFF)
			{
				return '';
			}
			$bin .= pack('N', $cp);
		}
		$utf8 = @iconv('UTF-32BE', 'UTF-8', $bin);
		return ($utf8 !== false) ? $utf8 : '';
	}
}
