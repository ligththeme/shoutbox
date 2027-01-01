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

use isaac\shoutbox\core\shout_manager;
use phpbb\auth\auth;
use phpbb\config\config;
use phpbb\controller\helper;
use phpbb\db\driver\driver_interface;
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

	/** @var driver_interface */
	protected $db;

	/** @var language */
	protected $language;

	/** @var request_interface */
	protected $request;

	/** @var template */
	protected $template;

	/** @var user */
	protected $user;

	/** @var shout_manager */
	protected $manager;

	/** @var string */
	protected $messages_table;

	/** @var string */
	protected $reactions_table;

	/** @var string */
	protected $root_path;

	/** @var string */
	protected $php_ext;

	public function __construct(
		auth $auth,
		config $config,
		helper $helper,
		driver_interface $db,
		language $language,
		request_interface $request,
		template $template,
		user $user,
		shout_manager $manager,
		$messages_table,
		$reactions_table,
		$root_path,
		$php_ext
	)
	{
		$this->auth = $auth;
		$this->config = $config;
		$this->helper = $helper;
		$this->db = $db;
		$this->language = $language;
		$this->request = $request;
		$this->template = $template;
		$this->user = $user;
		$this->manager = $manager;
		$this->messages_table = $messages_table;
		$this->reactions_table = $reactions_table;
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
			'core.delete_user_after'              => 'delete_user_messages',
			'core.delete_posts_after'             => 'delete_posts_reactions',
			'core.viewtopic_modify_post_data'     => 'viewtopic_assign_reactions',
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

		$position = (string) ($this->config['isaac_sb_position'] ?? 'bottom');
		if ($position === 'hidden')
		{
			return;
		}

		$this->language->add_lang('shoutbox', 'isaac/shoutbox');

		$forum_options = $this->manager->get_forum_select_options();

		$height = max(350, min(850, (int) ($this->config['isaac_sb_height'] ?? 400)));
		$refresh = max(2, (int) ($this->config['isaac_sb_refresh'] ?? 5));
		$max_length = (int) ($this->config['isaac_sb_max_length'] ?? 500);

		$now = time();
		$is_registered = ((int) $this->user->data['user_id'] !== ANONYMOUS && empty($this->user->data['is_bot']));
		$can_dm = ($is_registered
			&& (bool) $this->config['allow_privmsg']
			&& (bool) $this->auth->acl_get('u_sendpm')
			&& (bool) $this->auth->acl_get('u_readpm'));

		$eff = $this->manager->get_effective_user_status();
		$remaining_sec = ($eff['status'] !== 'online' && $eff['until'] > $now) ? ($eff['until'] - $now) : 0;
		$status_key = $this->manager->build_ajax_token('isaac_sb_status');
		$post_key = $this->manager->build_ajax_token('isaac_sb_post');
		$react_key = $this->manager->build_ajax_token('isaac_sb_react');

		$this->template->assign_vars([
			'S_ISAAC_SB_ENABLED'         => true,
			'S_ISAAC_SB_POS_TOP'         => ($position === 'top'),
			'S_ISAAC_SB_POS_BOTTOM'      => ($position !== 'top'),
			'S_ISAAC_SB_CAN_POST'        => (bool) $this->auth->acl_get('u_isaac_sb_post'),
			'S_ISAAC_SB_CAN_BBCODE'      => (bool) $this->auth->acl_get('u_isaac_sb_bbcode'),
			'S_ISAAC_SB_CAN_QUOTE'       => (bool) $this->auth->acl_get('u_isaac_sb_quote'),
			'S_ISAAC_SB_REGISTERED'      => $is_registered,
			'S_ISAAC_SB_CAN_DM'          => $can_dm,
			'ISAAC_SB_FORUM_OPTIONS'     => $forum_options,
			'ISAAC_SB_REACTIONS_JSON'    => json_encode($this->manager->get_allowed_reactions()),
			'ISAAC_SB_USER_STATUS'       => $eff['status'],
			'ISAAC_SB_STATUS_REMAINING'  => $remaining_sec,
			'ISAAC_SB_STATUS_TIME'       => $status_key['creation_time'],
			'ISAAC_SB_STATUS_TOKEN'      => $status_key['form_token'],
			'ISAAC_SB_POST_TIME'         => $post_key['creation_time'],
			'ISAAC_SB_POST_TOKEN'        => $post_key['form_token'],
			'ISAAC_SB_REACT_TIME'        => $react_key['creation_time'],
			'ISAAC_SB_REACT_TOKEN'       => $react_key['form_token'],
			'ISAAC_SB_HEIGHT'            => $height,
			'ISAAC_SB_REFRESH'           => $refresh * 1000,
			'ISAAC_SB_MAX_LENGTH'        => $max_length,
			'U_ISAAC_SB_PAGE'            => $this->helper->route('isaac_shoutbox_page'),
			'U_ISAAC_SB_MOBILE'          => $this->helper->route('isaac_shoutbox_mobile'),
			'U_ISAAC_SB_FETCH'           => $this->helper->route('isaac_shoutbox_fetch'),
			'U_ISAAC_SB_FETCH_NEW'       => $this->helper->route('isaac_shoutbox_fetch_new', ['last_id' => 0]),
			'U_ISAAC_SB_FETCH_OLD'       => $this->helper->route('isaac_shoutbox_fetch_old', ['first_id' => 0]),
			'U_ISAAC_SB_FETCH_TOPICS'    => $this->helper->route('isaac_shoutbox_fetch_topics', ['forum_id' => 0]),
			'U_ISAAC_SB_PROFILE'         => $this->helper->route('isaac_shoutbox_profile', ['user_id' => 0]),
			'U_ISAAC_SB_SEND'            => $this->helper->route('isaac_shoutbox_send'),
			'U_ISAAC_SB_EDIT'            => $this->helper->route('isaac_shoutbox_edit'),
			'U_ISAAC_SB_DELETE'          => $this->helper->route('isaac_shoutbox_delete'),
			'U_ISAAC_SB_SMILIES'         => $this->helper->route('isaac_shoutbox_smilies'),
			'U_ISAAC_SB_STATUS'          => $this->helper->route('isaac_shoutbox_status'),
			'U_ISAAC_SB_TYPING'          => $this->helper->route('isaac_shoutbox_typing'),
			'U_ISAAC_SB_MENTION_SEARCH'  => $this->helper->route('isaac_shoutbox_mention_search'),
			'U_ISAAC_SB_REACT'           => $this->helper->route('isaac_shoutbox_react'),
			'U_ISAAC_SB_DM_LIST'         => $this->helper->route('isaac_shoutbox_dm_list'),
		]);
	}

	public function viewtopic_assign_reactions($event)
	{
		if (!$this->auth->acl_get('u_isaac_sb_view'))
		{
			return;
		}

		$post_list = (array) $event['post_list'];
		if (empty($post_list))
		{
			return;
		}

		$this->language->add_lang('shoutbox', 'isaac/shoutbox');

		$is_registered = ((int) $this->user->data['user_id'] !== ANONYMOUS && empty($this->user->data['is_bot']));
		$reactions_map = $this->manager->get_reactions_for_targets(1, $post_list);
		$react_key = $this->manager->build_ajax_token('isaac_sb_react');

		$this->template->assign_vars([
			'S_ISAAC_SB_VT_REACTIONS'    => true,
			'S_ISAAC_SB_VT_CAN_REACT'    => $is_registered,
			'ISAAC_SB_VT_REACTIONS_DATA' => json_encode($reactions_map),
			'ISAAC_SB_VT_ALLOWED_EMOJIS' => json_encode($this->manager->get_allowed_reactions()),
			'ISAAC_SB_REACT_TIME'        => $react_key['creation_time'],
			'ISAAC_SB_REACT_TOKEN'       => $react_key['form_token'],
			'U_ISAAC_SB_REACT'           => $this->helper->route('isaac_shoutbox_react'),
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

		if (isset($data['isaac_sb_dateformat']))
		{
			$val = (string) $data['isaac_sb_dateformat'];
			$default_format = !empty($this->config['isaac_sb_dateformat'])
				? (string) $this->config['isaac_sb_dateformat']
				: '|M d Y| H:i';

			if ($val === $default_format)
			{
				$sql_ary['user_isaac_sb_dateformat'] = '';
			}
			else if (utf8_strlen($val) <= 30)
			{
				$sql_ary['user_isaac_sb_dateformat'] = $val;
			}
		}

		$event['sql_ary'] = $sql_ary;
	}

	public function delete_user_messages($event)
	{
		$user_ids = array_map('intval', (array) $event['user_ids']);
		if (empty($user_ids))
		{
			return;
		}

		$where = ' WHERE ' . $this->db->sql_in_set('user_id', $user_ids);

		$sql = 'DELETE FROM ' . $this->reactions_table . $where;
		$this->db->sql_query($sql);

		if ($event['mode'] === 'retain')
		{
			$sql = 'UPDATE ' . $this->messages_table . ' SET user_id = ' . ANONYMOUS . $where;
		}
		else
		{
			$sql = 'DELETE FROM ' . $this->messages_table . $where;
		}
		$this->db->sql_query($sql);
	}

	public function delete_posts_reactions($event)
	{
		$post_ids = array_map('intval', (array) $event['post_ids']);
		if (empty($post_ids))
		{
			return;
		}

		$sql = 'DELETE FROM ' . $this->reactions_table . '
			WHERE target_type = 1
				AND ' . $this->db->sql_in_set('target_id', $post_ids);
		$this->db->sql_query($sql);
	}
}
