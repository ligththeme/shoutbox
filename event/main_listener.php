<?php
/**
 *
 * Isaac Shoutbox extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Isaac Mor
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace isaac\shoutbox\event;

use phpbb\auth\auth;
use phpbb\config\config;
use phpbb\controller\helper;
use phpbb\language\language;
use phpbb\request\request_interface;
use phpbb\template\template;
use phpbb\user;
use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class main_listener implements EventSubscriberInterface
{
	/** @var auth */
	protected $auth;

	/** @var config */
	protected $config;

	/** @var helper */
	protected $helper;

	/** @var language */
	protected $language;

	/** @var request_interface */
	protected $request;

	/** @var template */
	protected $template;

	/** @var user */
	protected $user;

	/** @var string */
	protected $root_path;

	/** @var string */
	protected $php_ext;

	public function __construct(
		auth $auth,
		config $config,
		helper $helper,
		language $language,
		request_interface $request,
		template $template,
		user $user,
		$root_path,
		$php_ext
	)
	{
		$this->auth = $auth;
		$this->config = $config;
		$this->helper = $helper;
		$this->language = $language;
		$this->request = $request;
		$this->template = $template;
		$this->user = $user;
		$this->root_path = $root_path;
		$this->php_ext = $php_ext;
	}

	public static function getSubscribedEvents()
	{
		return [
			'core.page_header'                    => 'add_nav_link',
			'core.index_modify_page_title'        => 'setup_index_shoutbox',
			'core.permissions'                    => 'register_permissions',
			'core.ucp_prefs_personal_data'        => 'ucp_prefs_data',
			'core.ucp_prefs_personal_update_data' => 'ucp_prefs_save',
		];
	}

	public function add_nav_link()
	{
		if (!$this->auth->acl_get('u_isaac_sb_view'))
		{
			return;
		}

		$this->language->add_lang('shoutbox', 'isaac/shoutbox');

		$this->template->assign_vars([
			'S_ISAAC_SB_NAV_LINK' => true,
			'U_ISAAC_SB_PAGE'     => $this->helper->route('isaac_shoutbox_page'),
		]);
	}

	public function setup_index_shoutbox()
	{
		if (!$this->auth->acl_get('u_isaac_sb_view'))
		{
			return;
		}

		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		add_form_key('isaac_sb_post');

		$position = (string) ($this->config['isaac_sb_position'] ?? 'bottom');
		$height = (int) ($this->config['isaac_sb_height'] ?? 250);
		$refresh = max(2, (int) ($this->config['isaac_sb_refresh'] ?? 5));
		$max_length = (int) ($this->config['isaac_sb_max_length'] ?? 500);

		$now = time();
		$is_registered = ((int) $this->user->data['user_id'] !== ANONYMOUS && empty($this->user->data['is_bot']));
		$user_status = !empty($this->user->data['user_isaac_sb_status']) ? (string) $this->user->data['user_isaac_sb_status'] : 'online';
		$status_until = (int) ($this->user->data['user_isaac_sb_status_until'] ?? 0);

		if (!in_array($user_status, ['online', 'idle', 'dnd', 'invisible'], true))
		{
			$user_status = 'online';
			$status_until = 0;
		}

		if ($user_status !== 'online' && $status_until > 0 && $status_until <= $now)
		{
			$user_status = 'online';
			$status_until = 0;
		}

		$remaining_sec = ($user_status !== 'online' && $status_until > $now) ? ($status_until - $now) : 0;
		$status_token = sha1($now . $this->user->data['user_form_salt'] . 'isaac_sb_status');

		$this->template->assign_vars([
			'S_ISAAC_SB_ENABLED'         => true,
			'S_ISAAC_SB_POS_TOP'         => ($position === 'top'),
			'S_ISAAC_SB_POS_BOTTOM'      => ($position !== 'top'),
			'S_ISAAC_SB_CAN_POST'        => (bool) $this->auth->acl_get('u_isaac_sb_post'),
			'S_ISAAC_SB_CAN_BBCODE'      => (bool) $this->auth->acl_get('u_isaac_sb_bbcode'),
			'S_ISAAC_SB_CAN_QUOTE'       => (bool) $this->auth->acl_get('u_isaac_sb_quote'),
			'S_ISAAC_SB_REGISTERED'      => $is_registered,
			'ISAAC_SB_USER_STATUS'       => $user_status,
			'ISAAC_SB_STATUS_REMAINING'  => $remaining_sec,
			'ISAAC_SB_STATUS_TIME'       => $now,
			'ISAAC_SB_STATUS_TOKEN'      => $status_token,
			'ISAAC_SB_HEIGHT'            => $height,
			'ISAAC_SB_REFRESH'           => $refresh * 1000,
			'ISAAC_SB_MAX_LENGTH'        => $max_length,
			'U_ISAAC_SB_PAGE'            => $this->helper->route('isaac_shoutbox_page'),
			'U_ISAAC_SB_FETCH'           => $this->helper->route('isaac_shoutbox_fetch'),
			'U_ISAAC_SB_FETCH_NEW'       => $this->helper->route('isaac_shoutbox_fetch_new', ['last_id' => 0]),
			'U_ISAAC_SB_FETCH_OLD'       => $this->helper->route('isaac_shoutbox_fetch_old', ['first_id' => 0]),
			'U_ISAAC_SB_SEND'            => $this->helper->route('isaac_shoutbox_send'),
			'U_ISAAC_SB_EDIT'            => $this->helper->route('isaac_shoutbox_edit'),
			'U_ISAAC_SB_DELETE'          => $this->helper->route('isaac_shoutbox_delete'),
			'U_ISAAC_SB_SMILIES'         => $this->helper->route('isaac_shoutbox_smilies'),
			'U_ISAAC_SB_STATUS'          => $this->helper->route('isaac_shoutbox_status'),
		]);
	}

	public function register_permissions($event)
	{
		$permissions = $event['permissions'];
		$permissions['u_isaac_sb_view']   = ['lang' => 'ACL_U_ISAAC_SB_VIEW', 'cat' => 'misc'];
		$permissions['u_isaac_sb_post']   = ['lang' => 'ACL_U_ISAAC_SB_POST', 'cat' => 'misc'];
		$permissions['u_isaac_sb_quote']  = ['lang' => 'ACL_U_ISAAC_SB_QUOTE', 'cat' => 'misc'];
		$permissions['u_isaac_sb_bbcode'] = ['lang' => 'ACL_U_ISAAC_SB_BBCODE', 'cat' => 'misc'];
		$permissions['u_isaac_sb_edit']   = ['lang' => 'ACL_U_ISAAC_SB_EDIT', 'cat' => 'misc'];
		$permissions['u_isaac_sb_delete'] = ['lang' => 'ACL_U_ISAAC_SB_DELETE', 'cat' => 'misc'];
		$permissions['m_isaac_sb_edit']   = ['lang' => 'ACL_M_ISAAC_SB_EDIT', 'cat' => 'misc'];
		$permissions['m_isaac_sb_delete'] = ['lang' => 'ACL_M_ISAAC_SB_DELETE', 'cat' => 'misc'];
		$event['permissions'] = $permissions;
	}

	public function ucp_prefs_data($event)
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');

		$default_format = !empty($this->config['isaac_sb_dateformat'])
			? (string) $this->config['isaac_sb_dateformat']
			: '|M d Y| H:i';

		$current_format = !empty($this->user->data['user_isaac_sb_dateformat'])
			? (string) $this->user->data['user_isaac_sb_dateformat']
			: $default_format;

		$data = $event['data'];
		$data['isaac_sb_dateformat'] = $this->request->variable('isaac_sb_dateformat', $current_format, true);
		$event['data'] = $data;

		$dateformats = $this->language->lang_raw('dateformats');
		$dateformats = is_array($dateformats) ? $dateformats : [];

		$options_html = '';
		foreach ($dateformats as $format => $null)
		{
			$selected = ($format === $data['isaac_sb_dateformat']) ? ' selected="selected"' : '';
			$label = $this->user->format_date(time(), $format, false);
			if (strpos($format, '|') !== false)
			{
				$label .= $this->language->lang('VARIANT_DATE_SEPARATOR') . $this->user->format_date(time(), $format, true);
			}
			$options_html .= '<option value="' . utf8_htmlspecialchars($format) . '"' . $selected . '>' . $label . '</option>';
		}

		$is_custom = !isset($dateformats[$data['isaac_sb_dateformat']]);
		$options_html .= '<option value="custom"' . ($is_custom ? ' selected="selected"' : '') . '>' . $this->language->lang('CUSTOM_DATEFORMAT') . '</option>';

		$this->template->assign_vars([
			'S_ISAAC_SB_DATEFORMAT_OPTIONS' => $options_html,
			'ISAAC_SB_USER_DATEFORMAT'      => $data['isaac_sb_dateformat'],
			'S_ISAAC_SB_CUSTOM_DATEFORMAT'  => $is_custom,
		]);
	}

	public function ucp_prefs_save($event)
	{
		$data = $event['data'];
		$sql_ary = $event['sql_ary'];
		$error = is_array($event['error']) ? $event['error'] : [];

		if (!function_exists('validate_data'))
		{
			include($this->root_path . 'includes/functions_user.' . $this->php_ext);
		}

		$error = array_merge($error, validate_data($data, [
			'isaac_sb_dateformat' => ['string', true, 0, 30],
		]));

		if (isset($data['isaac_sb_dateformat']))
		{
			$sql_ary['user_isaac_sb_dateformat'] = $data['isaac_sb_dateformat'];
		}

		$event['error'] = $error;
		$event['sql_ary'] = $sql_ary;
	}
}
