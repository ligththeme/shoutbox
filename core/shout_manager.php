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

use phpbb\auth\auth;
use phpbb\config\config;
use phpbb\db\driver\driver_interface;
use phpbb\language\language;
use phpbb\user;

class shout_manager
{
	/** @var auth */
	protected $auth;

	/** @var config */
	protected $config;

	/** @var driver_interface */
	protected $db;

	/** @var language */
	protected $language;

	/** @var user */
	protected $user;

	/** @var string */
	protected $messages_table;

	public function __construct(
		auth $auth,
		config $config,
		driver_interface $db,
		language $language,
		user $user,
		$messages_table
	)
	{
		$this->auth = $auth;
		$this->config = $config;
		$this->db = $db;
		$this->language = $language;
		$this->user = $user;
		$this->messages_table = $messages_table;
	}

	public function can_edit(array $row)
	{
		if ($this->auth->acl_get('m_isaac_sb_edit'))
		{
			return true;
		}

		return ((int) $row['user_id'] === (int) $this->user->data['user_id'])
			&& (int) $this->user->data['user_id'] !== ANONYMOUS
			&& $this->auth->acl_get('u_isaac_sb_edit');
	}

	public function can_delete(array $row)
	{
		if ($this->auth->acl_get('m_isaac_sb_delete'))
		{
			return true;
		}

		return ((int) $row['user_id'] === (int) $this->user->data['user_id'])
			&& (int) $this->user->data['user_id'] !== ANONYMOUS
			&& $this->auth->acl_get('u_isaac_sb_delete');
	}

	public function get_message($msg_id)
	{
		$sql = 'SELECT *
			FROM ' . $this->messages_table . '
			WHERE msg_id = ' . (int) $msg_id;
		$result = $this->db->sql_query($sql);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		return $row ?: null;
	}

	public function format_messages(array $rows)
	{
		if (empty($rows))
		{
			return [];
		}

		$date_format = !empty($this->user->data['user_isaac_sb_dateformat'])
			? (string) $this->user->data['user_isaac_sb_dateformat']
			: (string) ($this->config['isaac_sb_dateformat'] ?? '|M d Y| H:i');

		$now = time();
		$edit_token = sha1($now . $this->user->data['user_form_salt'] . 'isaac_sb_edit');
		$delete_token = sha1($now . $this->user->data['user_form_salt'] . 'isaac_sb_delete');

		$prepared = [];
		$mention_candidates = [];

		foreach ($rows as $row)
		{
			$raw_text = $row['message_text'];
			decode_message($raw_text, $row['bbcode_uid']);

			$html = generate_text_for_display(
				$row['message_text'],
				$row['bbcode_uid'],
				$row['bbcode_bitfield'],
				$row['bbcode_options'],
				true
			);

			$this->collect_mention_candidates($html, $mention_candidates);

			$prepared[] = [
				'row'  => $row,
				'raw'  => $raw_text,
				'html' => $html,
			];
		}

		$resolved_users = $this->resolve_mentioned_users($mention_candidates);
		$output = [];

		foreach ($prepared as $item)
		{
			$row = $item['row'];
			$html = $this->apply_mentions($item['html'], $resolved_users);

			$avatar = phpbb_get_user_avatar([
				'avatar'        => $row['user_avatar'],
				'avatar_type'   => $row['user_avatar_type'],
				'avatar_width'  => $row['user_avatar_width'],
				'avatar_height' => $row['user_avatar_height'],
			]);

			$output[] = [
				'id'            => (int) $row['msg_id'],
				'user_html'     => get_username_string('full', $row['user_id'], $row['username'], $row['user_colour']),
				'username'      => $row['username'],
				'avatar'        => $avatar,
				'message'       => $html,
				'raw'           => $item['raw'],
				'date'          => $this->user->format_date($row['created_at'], $date_format),
				'can_edit'      => $this->can_edit($row),
				'can_delete'    => $this->can_delete($row),
				'edit_token'    => $edit_token,
				'delete_token'  => $delete_token,
				'creation_time' => $now,
			];
		}

		return $output;
	}

	public function render_single_message($text, $uid, $bitfield, $options)
	{
		$html = generate_text_for_display($text, $uid, $bitfield, $options, true);
		$candidates = [];
		$this->collect_mention_candidates($html, $candidates);
		$resolved = $this->resolve_mentioned_users($candidates);

		return $this->apply_mentions($html, $resolved);
	}

	protected function collect_mention_candidates($html, array &$candidates)
	{
		if (strpos($html, '@') === false)
		{
			return;
		}

		if (preg_match_all('/(^|[\s>(])@([\p{L}\p{N}_.-]+(?: [\p{L}\p{N}_.-]+){0,2})(?=$|[\s<).,!?:;"\'])/u', $html, $matches))
		{
			foreach ($matches[2] as $full_candidate)
			{
				$parts = explode(' ', $full_candidate);
				for ($len = count($parts); $len >= 1; $len--)
				{
					$candidate = implode(' ', array_slice($parts, 0, $len));
					$clean = utf8_clean_string($candidate);
					if ($clean !== '')
					{
						$candidates[$clean] = $clean;
					}
				}
			}
		}
	}

	protected function resolve_mentioned_users(array $candidates)
	{
		if (empty($candidates))
		{
			return [];
		}

		$sql = 'SELECT user_id, username, username_clean, user_colour
			FROM ' . USERS_TABLE . '
			WHERE ' . $this->db->sql_in_set('username_clean', array_values($candidates));
		$result = $this->db->sql_query($sql);

		$users = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$user_html = get_username_string(
				'full',
				$row['user_id'],
				$row['username'],
				$row['user_colour']
			);
			$users[$row['username_clean']] = preg_replace('/^(<[^>]+>)/', '$1@', $user_html, 1);
		}
		$this->db->sql_freeresult($result);

		return $users;
	}

	protected function apply_mentions($html, array $resolved_users)
	{
		if (empty($resolved_users) || strpos($html, '@') === false)
		{
			return $html;
		}

		return preg_replace_callback(
			'/(^|[\s>(])@([\p{L}\p{N}_.-]+(?: [\p{L}\p{N}_.-]+){0,2})(?=$|[\s<).,!?:;"\'])/u',
			function ($matches) use ($resolved_users)
			{
				$prefix = $matches[1];
				$full_candidate = $matches[2];
				$parts = explode(' ', $full_candidate);

				for ($len = count($parts); $len >= 1; $len--)
				{
					$candidate = implode(' ', array_slice($parts, 0, $len));
					$clean = utf8_clean_string($candidate);
					if (isset($resolved_users[$clean]))
					{
						$remainder = ($len < count($parts)) ? ' ' . implode(' ', array_slice($parts, $len)) : '';
						return $prefix . '<span class="isaac-sb-mention">' . $resolved_users[$clean] . '</span>' . $remainder;
					}
				}

				return $matches[0];
			},
			$html
		);
	}

	public function set_user_status($uid, $status, $until)
	{
		switch ($status)
		{
			case 'idle':
				$safe_status = 'idle';
			break;

			case 'dnd':
				$safe_status = 'dnd';
			break;

			case 'invisible':
				$safe_status = 'invisible';
			break;

			default:
				$safe_status = 'online';
			break;
		}

		$sql_ary = [
			'user_isaac_sb_status'       => $safe_status,
			'user_isaac_sb_status_until' => ($safe_status === 'online') ? 0 : (int) $until,
		];

		$sql = 'UPDATE ' . USERS_TABLE . '
			SET ' . $this->db->sql_build_array('UPDATE', $sql_ary) . '
			WHERE user_id = ' . (int) $uid;
		$this->db->sql_query($sql);

		return $safe_status;
	}

	public function get_effective_user_status()
	{
		$uid = (int) $this->user->data['user_id'];
		if ($uid === ANONYMOUS || !empty($this->user->data['is_bot']))
		{
			return ['status' => 'online', 'until' => 0];
		}

		$status = !empty($this->user->data['user_isaac_sb_status']) ? (string) $this->user->data['user_isaac_sb_status'] : 'online';
		$until = (int) ($this->user->data['user_isaac_sb_status_until'] ?? 0);

		if (!in_array($status, ['online', 'idle', 'dnd', 'invisible'], true))
		{
			$status = 'online';
			$until = 0;
		}

		if ($status !== 'online' && $until > 0 && $until <= time())
		{
			$this->set_user_status($uid, 'online', 0);

			$this->user->data['user_isaac_sb_status'] = 'online';
			$this->user->data['user_isaac_sb_status_until'] = 0;

			return ['status' => 'online', 'until' => 0];
		}

		return [
			'status' => $status,
			'until'  => ($status === 'online') ? 0 : $until,
		];
	}

	protected function expire_outdated_statuses($now)
	{
		$sql = 'SELECT user_id
			FROM ' . USERS_TABLE . '
			WHERE ' . $this->db->sql_in_set('user_isaac_sb_status', ['idle', 'dnd', 'invisible']) . '
				AND user_isaac_sb_status_until > 0
				AND user_isaac_sb_status_until <= ' . (int) $now;
		$result = $this->db->sql_query($sql);

		$expired_ids = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$expired_ids[] = (int) $row['user_id'];
		}
		$this->db->sql_freeresult($result);

		if (!empty($expired_ids))
		{
			$sql_ary = [
				'user_isaac_sb_status'       => 'online',
				'user_isaac_sb_status_until' => 0,
			];
			$sql = 'UPDATE ' . USERS_TABLE . '
				SET ' . $this->db->sql_build_array('UPDATE', $sql_ary) . '
				WHERE ' . $this->db->sql_in_set('user_id', $expired_ids);
			$this->db->sql_query($sql);
		}
	}

	public function get_online_users()
	{
		$now = time();
		$cutoff_idle = $now - 1800;
		$cutoff_active = $now - 300;
		$current_uid = (int) $this->user->data['user_id'];

		$this->expire_outdated_statuses($now);

		$sql_ary = [
			'SELECT'   => 'u.user_id, u.username, u.username_clean, u.user_colour, u.user_avatar, u.user_avatar_type, u.user_avatar_width, u.user_avatar_height, u.user_isaac_sb_status, u.user_isaac_sb_status_until, MAX(s.session_time) AS last_seen',
			'FROM'     => [
				SESSIONS_TABLE => 's',
				USERS_TABLE    => 'u',
			],
			'WHERE'    => 's.session_user_id = u.user_id
				AND s.session_time >= ' . (int) $cutoff_idle . '
				AND s.session_user_id <> ' . (int) ANONYMOUS . '
				AND (s.session_viewonline = 1 OR u.user_id = ' . (int) $current_uid . ')',
			'GROUP_BY' => 'u.user_id, u.username, u.username_clean, u.user_colour, u.user_avatar, u.user_avatar_type, u.user_avatar_width, u.user_avatar_height, u.user_isaac_sb_status, u.user_isaac_sb_status_until',
			'ORDER_BY' => 'u.username_clean ASC',
		];

		$sql = $this->db->sql_build_query('SELECT', $sql_ary);
		$result = $this->db->sql_query_limit($sql, 50);

		$raw_users = [];
		$user_ids = [];
		while ($row = $this->db->sql_fetchrow($result))
		{
			$uid = (int) $row['user_id'];
			$pref_status = !empty($row['user_isaac_sb_status']) ? (string) $row['user_isaac_sb_status'] : 'online';
			$until = (int) ($row['user_isaac_sb_status_until'] ?? 0);

			if ($pref_status !== 'online' && $until > 0 && $until <= $now)
			{
				$pref_status = 'online';
			}

			if ($pref_status === 'invisible' && $uid !== $current_uid)
			{
				continue;
			}

			$row['_resolved_status'] = $pref_status;
			$raw_users[] = $row;
			$user_ids[] = $uid;
		}
		$this->db->sql_freeresult($result);

		$admins = [];
		$mods = [];
		if (!empty($user_ids))
		{
			$admin_acl = $this->auth->acl_get_list($user_ids, 'a_');
			if (!empty($admin_acl))
			{
				foreach ($admin_acl as $forum_id => $perms)
				{
					if (!empty($perms['a_']))
					{
						foreach ($perms['a_'] as $uid)
						{
							$admins[(int) $uid] = true;
						}
					}
				}
			}

			$mod_acl = $this->auth->acl_get_list($user_ids, 'm_');
			if (!empty($mod_acl))
			{
				foreach ($mod_acl as $forum_id => $perms)
				{
					if (!empty($perms['m_']))
					{
						foreach ($perms['m_'] as $uid)
						{
							$mods[(int) $uid] = true;
						}
					}
				}
			}
		}

		$users = [];
		foreach ($raw_users as $row)
		{
			$uid = (int) $row['user_id'];
			$role = 'user';
			if (isset($admins[$uid]))
			{
				$role = 'admin';
			}
			elseif (isset($mods[$uid]))
			{
				$role = 'mod';
			}

			$pref_status = $row['_resolved_status'];
			if (!in_array($pref_status, ['online', 'idle', 'dnd', 'invisible'], true))
			{
				$pref_status = 'online';
			}

			$display_status = $pref_status;
			if ($pref_status === 'online' && (int) $row['last_seen'] < $cutoff_active)
			{
				$display_status = 'idle';
			}

			$avatar = phpbb_get_user_avatar([
				'avatar'        => $row['user_avatar'],
				'avatar_type'   => $row['user_avatar_type'],
				'avatar_width'  => $row['user_avatar_width'],
				'avatar_height' => $row['user_avatar_height'],
			]);

			$users[] = [
				'id'        => $uid,
				'username'  => $row['username'],
				'user_html' => get_username_string('full', $uid, $row['username'], $row['user_colour']),
				'avatar'    => $avatar,
				'status'    => $display_status,
				'role'      => $role,
			];
		}

		return [
			'count' => count($users),
			'users' => $users,
		];
	}

	public function get_messages_table()
	{
		return $this->messages_table;
	}
}
