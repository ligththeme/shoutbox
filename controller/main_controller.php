<?php
/**
 *
 * Isaac Shoutbox extension for the phpBB Forum Software package.
 *
 * @copyright (c) 2026 Isaac Mor
 * @license GNU General Public License, version 2 (GPL-2.0)
 *
 */

namespace isaac\shoutbox\controller;

use isaac\shoutbox\core\shout_manager;
use phpbb\auth\auth;
use phpbb\config\config;
use phpbb\controller\helper;
use phpbb\db\driver\driver_interface;
use phpbb\event\dispatcher_interface;
use phpbb\exception\http_exception;
use phpbb\language\language;
use phpbb\request\request_interface;
use phpbb\template\template;
use phpbb\user;
use Symfony\Component\HttpFoundation\JsonResponse;

class main_controller
{
	/** @var auth */
	protected $auth;

	/** @var config */
	protected $config;

	/** @var helper */
	protected $helper;

	/** @var driver_interface */
	protected $db;

	/** @var dispatcher_interface */
	protected $dispatcher;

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

	public function __construct(
		auth $auth,
		config $config,
		helper $helper,
		driver_interface $db,
		dispatcher_interface $dispatcher,
		language $language,
		request_interface $request,
		template $template,
		user $user,
		shout_manager $manager
	)
	{
		$this->auth = $auth;
		$this->config = $config;
		$this->helper = $helper;
		$this->db = $db;
		$this->dispatcher = $dispatcher;
		$this->language = $language;
		$this->request = $request;
		$this->template = $template;
		$this->user = $user;
		$this->manager = $manager;
	}

	public function display_page()
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();

		add_form_key('isaac_sb_post');

		$now = time();
		$is_registered = ((int) $this->user->data['user_id'] !== ANONYMOUS && empty($this->user->data['is_bot']));
		$eff = $this->manager->get_effective_user_status();
		$remaining_sec = ($eff['status'] !== 'online' && $eff['until'] > $now) ? ($eff['until'] - $now) : 0;
		$status_token = sha1($now . $this->user->data['user_form_salt'] . 'isaac_sb_status');

		$this->template->assign_vars([
			'S_ISAAC_SB_ENABLED'         => true,
			'S_ISAAC_SB_STANDALONE'      => true,
			'S_ISAAC_SB_CAN_POST'        => (bool) $this->auth->acl_get('u_isaac_sb_post'),
			'S_ISAAC_SB_CAN_BBCODE'      => (bool) $this->auth->acl_get('u_isaac_sb_bbcode'),
			'S_ISAAC_SB_CAN_QUOTE'       => (bool) $this->auth->acl_get('u_isaac_sb_quote'),
			'S_ISAAC_SB_REGISTERED'      => $is_registered,
			'ISAAC_SB_USER_STATUS'       => $eff['status'],
			'ISAAC_SB_STATUS_REMAINING'  => $remaining_sec,
			'ISAAC_SB_STATUS_TIME'       => $now,
			'ISAAC_SB_STATUS_TOKEN'      => $status_token,
			'ISAAC_SB_HEIGHT'            => max(300, (int) ($this->config['isaac_sb_height'] ?? 350)),
			'ISAAC_SB_REFRESH'           => max(2, (int) ($this->config['isaac_sb_refresh'] ?? 5)) * 1000,
			'ISAAC_SB_MAX_LENGTH'        => (int) ($this->config['isaac_sb_max_length'] ?? 500),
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

		$this->template->assign_block_vars('navlinks', [
			'FORUM_NAME'   => $this->language->lang('ISAAC_SB_TITLE'),
			'U_VIEW_FORUM' => $this->helper->route('isaac_shoutbox_page'),
		]);

		return $this->helper->render('shoutbox_page.html', $this->language->lang('ISAAC_SB_TITLE'));
	}

	public function fetch_messages()
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();

		$sql_ary = [
			'SELECT'   => 's.*, u.user_id, u.username, u.user_colour, u.user_avatar, u.user_avatar_type, u.user_avatar_width, u.user_avatar_height',
			'FROM'     => [
				$this->manager->get_messages_table() => 's',
				USERS_TABLE                          => 'u',
			],
			'WHERE'    => 'u.user_id = s.user_id',
			'ORDER_BY' => 's.created_at DESC, s.msg_id DESC',
		];
		$sql = $this->db->sql_build_query('SELECT', $sql_ary);
		$result = $this->db->sql_query_limit($sql, 20);
		$rows = $this->db->sql_fetchrowset($result);
		$this->db->sql_freeresult($result);

		$rows = array_reverse($rows);
		$online = $this->manager->get_online_users();
		$eff = $this->manager->get_effective_user_status();
		$now = time();

		return new JsonResponse([
			'messages'         => $this->manager->format_messages($rows),
			'online_count'     => $online['count'],
			'online_users'     => $online['users'],
			'user_status'      => $eff['status'],
			'status_remaining' => ($eff['status'] !== 'online' && $eff['until'] > $now) ? ($eff['until'] - $now) : 0,
		]);
	}

	public function fetch_new($last_id)
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();

		$sql_ary = [
			'SELECT'   => 's.*, u.user_id, u.username, u.user_colour, u.user_avatar, u.user_avatar_type, u.user_avatar_width, u.user_avatar_height',
			'FROM'     => [
				$this->manager->get_messages_table() => 's',
				USERS_TABLE                          => 'u',
			],
			'WHERE'    => 'u.user_id = s.user_id AND s.msg_id > ' . (int) $last_id,
			'ORDER_BY' => 's.created_at ASC, s.msg_id ASC',
		];
		$sql = $this->db->sql_build_query('SELECT', $sql_ary);
		$result = $this->db->sql_query($sql);
		$rows = $this->db->sql_fetchrowset($result);
		$this->db->sql_freeresult($result);

		$online = $this->manager->get_online_users();
		$eff = $this->manager->get_effective_user_status();
		$now = time();

		return new JsonResponse([
			'messages'         => $this->manager->format_messages($rows),
			'online_count'     => $online['count'],
			'online_users'     => $online['users'],
			'user_status'      => $eff['status'],
			'status_remaining' => ($eff['status'] !== 'online' && $eff['until'] > $now) ? ($eff['until'] - $now) : 0,
		]);
	}

	public function fetch_old($first_id)
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();

		$sql_ary = [
			'SELECT'   => 's.*, u.user_id, u.username, u.user_colour, u.user_avatar, u.user_avatar_type, u.user_avatar_width, u.user_avatar_height',
			'FROM'     => [
				$this->manager->get_messages_table() => 's',
				USERS_TABLE                          => 'u',
			],
			'WHERE'    => 'u.user_id = s.user_id AND s.msg_id < ' . (int) $first_id,
			'ORDER_BY' => 's.created_at DESC, s.msg_id DESC',
		];
		$sql = $this->db->sql_build_query('SELECT', $sql_ary);
		$result = $this->db->sql_query_limit($sql, 20);
		$rows = $this->db->sql_fetchrowset($result);
		$this->db->sql_freeresult($result);

		return new JsonResponse([
			'messages' => $this->manager->format_messages($rows),
		]);
	}

	public function send_message()
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();
		$this->assert_ajax_request();

		if (!$this->auth->acl_get('u_isaac_sb_post'))
		{
			throw new http_exception(403, 'ISAAC_SB_NO_PERMISSION');
		}

		if (!check_form_key('isaac_sb_post'))
		{
			throw new http_exception(403, 'FORM_INVALID');
		}

		$flood_interval = (int) ($this->config['isaac_sb_flood_interval'] ?? 3);
		if ($flood_interval > 0 && !$this->auth->acl_get('m_isaac_sb_delete'))
		{
			$sql = 'SELECT MAX(created_at) AS last_time
				FROM ' . $this->manager->get_messages_table() . '
				WHERE user_id = ' . (int) $this->user->data['user_id'];
			$result = $this->db->sql_query($sql);
			$last_time = (int) $this->db->sql_fetchfield('last_time', false, $result);
			$this->db->sql_freeresult($result);

			if ($last_time > 0 && (time() - $last_time) < $flood_interval)
			{
				throw new http_exception(429, $this->language->lang('ISAAC_SB_FLOOD_ERROR', $flood_interval));
			}
		}

		$text = trim($this->request->variable('shout_message', '', true));
		if ($text === '')
		{
			throw new http_exception(400, 'ISAAC_SB_EMPTY_MESSAGE');
		}

		$max_length = (int) ($this->config['isaac_sb_max_length'] ?? 500);
		if ($max_length > 0 && mb_strlen($text, 'UTF-8') > $max_length)
		{
			throw new http_exception(400, $this->language->lang('ISAAC_SB_TOO_LONG', $max_length));
		}

		$uid = $bitfield = $flags = '';
		$allow_bbcode = (bool) $this->auth->acl_get('u_isaac_sb_bbcode');
		generate_text_for_storage($text, $uid, $bitfield, $flags, $allow_bbcode, true, true);

		$sql_ary = [
			'user_id'         => (int) $this->user->data['user_id'],
			'created_at'      => time(),
			'message_text'    => $text,
			'bbcode_uid'      => $uid,
			'bbcode_bitfield' => $bitfield,
			'bbcode_options'  => $flags,
		];

		/**
		 * Modify shoutbox message data before inserting into the database.
		 *
		 * @event isaac.shoutbox.send_message_before
		 * @var	array	sql_ary	Array with message data to insert
		 * @since 1.0.0
		 */
		$vars = array('sql_ary');
		extract($this->dispatcher->trigger_event('isaac.shoutbox.send_message_before', compact($vars)));

		$sql = 'INSERT INTO ' . $this->manager->get_messages_table() . ' ' . $this->db->sql_build_array('INSERT', $sql_ary);
		$this->db->sql_query($sql);

		return new JsonResponse(['status' => 'ok']);
	}

	public function edit_message()
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();
		$this->assert_ajax_request();

		if (!check_form_key('isaac_sb_edit'))
		{
			throw new http_exception(403, 'FORM_INVALID');
		}

		$msg_id = $this->request->variable('id', 0);
		$new_text = trim($this->request->variable('message', '', true));

		if ($msg_id <= 0)
		{
			throw new http_exception(400, 'ISAAC_SB_MISSING_ID');
		}

		if ($new_text === '')
		{
			throw new http_exception(400, 'ISAAC_SB_EMPTY_MESSAGE');
		}

		$max_length = (int) ($this->config['isaac_sb_max_length'] ?? 500);
		if ($max_length > 0 && mb_strlen($new_text, 'UTF-8') > $max_length)
		{
			throw new http_exception(400, $this->language->lang('ISAAC_SB_TOO_LONG', $max_length));
		}

		$row = $this->manager->get_message($msg_id);
		if (!$row)
		{
			throw new http_exception(404, 'ISAAC_SB_NOT_FOUND');
		}

		if (!$this->manager->can_edit($row))
		{
			throw new http_exception(403, 'ISAAC_SB_NO_PERMISSION');
		}

		$uid = $bitfield = $flags = '';
		$allow_bbcode = (bool) $this->auth->acl_get('u_isaac_sb_bbcode');
		generate_text_for_storage($new_text, $uid, $bitfield, $flags, $allow_bbcode, true, true);

		$sql_ary = [
			'message_text'    => $new_text,
			'bbcode_uid'      => $uid,
			'bbcode_bitfield' => $bitfield,
			'bbcode_options'  => $flags,
		];

		$sql = 'UPDATE ' . $this->manager->get_messages_table() . '
			SET ' . $this->db->sql_build_array('UPDATE', $sql_ary) . '
			WHERE msg_id = ' . (int) $msg_id;
		$this->db->sql_query($sql);

		$raw_decoded = $new_text;
		decode_message($raw_decoded, $uid);

		return new JsonResponse([
			'status'  => 'ok',
			'id'      => (int) $msg_id,
			'message' => $this->manager->render_single_message($new_text, $uid, $bitfield, $flags),
			'raw'     => $raw_decoded,
		]);
	}

	public function delete_message()
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();
		$this->assert_ajax_request();

		if (!check_form_key('isaac_sb_delete'))
		{
			throw new http_exception(403, 'FORM_INVALID');
		}

		$msg_id = $this->request->variable('id', 0);
		if ($msg_id <= 0)
		{
			throw new http_exception(400, 'ISAAC_SB_MISSING_ID');
		}

		$row = $this->manager->get_message($msg_id);
		if (!$row)
		{
			throw new http_exception(404, 'ISAAC_SB_NOT_FOUND');
		}

		if (!$this->manager->can_delete($row))
		{
			throw new http_exception(403, 'ISAAC_SB_NO_PERMISSION');
		}

		$sql = 'DELETE FROM ' . $this->manager->get_messages_table() . '
			WHERE msg_id = ' . (int) $msg_id;
		$this->db->sql_query($sql);

		return new JsonResponse(['status' => 'ok', 'id' => (int) $msg_id]);
	}

	public function fetch_smilies()
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();

		$sql = 'SELECT code, emotion, smiley_url, smiley_width, smiley_height
			FROM ' . SMILIES_TABLE . '
			WHERE display_on_posting = 1
			ORDER BY smiley_order ASC';
		$result = $this->db->sql_query($sql);

		$smilies = [];
		$seen = [];
		$base_url = generate_board_url() . '/' . $this->config['smilies_path'] . '/';

		while ($row = $this->db->sql_fetchrow($result))
		{
			if (isset($seen[$row['smiley_url']]))
			{
				continue;
			}
			$seen[$row['smiley_url']] = true;

			$smilies[] = [
				'code'    => $row['code'],
				'emotion' => $row['emotion'],
				'url'     => $base_url . $row['smiley_url'],
				'width'   => (int) $row['smiley_width'],
				'height'  => (int) $row['smiley_height'],
			];
		}
		$this->db->sql_freeresult($result);

		return new JsonResponse($smilies);
	}

	public function update_status()
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();
		$this->assert_ajax_request();

		$uid = (int) $this->user->data['user_id'];
		if ($uid === ANONYMOUS || !empty($this->user->data['is_bot']))
		{
			throw new http_exception(403, 'ISAAC_SB_NO_PERMISSION');
		}

		if (!check_form_key('isaac_sb_status'))
		{
			throw new http_exception(403, 'FORM_INVALID');
		}

		$status = $this->request->variable('status', 'online');
		if (!in_array($status, ['online', 'idle', 'dnd', 'invisible'], true))
		{
			$status = 'online';
		}

		$duration = $this->request->variable('duration', 0);
		$allowed_durations = array(0, 900, 3600, 28800, 86400, 259200);
		if (!in_array($duration, $allowed_durations, true))
		{
			$duration = 0;
		}

		$now = time();
		$until = ($status !== 'online' && $duration > 0) ? ($now + $duration) : 0;
		$saved_status = $this->manager->set_user_status($uid, $status, $until);

		$online = $this->manager->get_online_users();

		return new JsonResponse([
			'status'           => 'ok',
			'user_status'      => $saved_status,
			'status_remaining' => ($saved_status !== 'online' && $until > $now) ? ($until - $now) : 0,
			'online_count'     => $online['count'],
			'online_users'     => $online['users'],
		]);
	}

	protected function assert_can_view()
	{
		if (!$this->auth->acl_get('u_isaac_sb_view'))
		{
			throw new http_exception(403, 'ISAAC_SB_NO_PERMISSION');
		}
	}

	protected function assert_ajax_request()
	{
		if (!$this->request->is_ajax())
		{
			throw new http_exception(403, 'ISAAC_SB_AJAX_ONLY');
		}
	}
}
