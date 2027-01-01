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
use phpbb\cache\driver\driver_interface as cache_interface;
use phpbb\config\config;
use phpbb\db\driver\driver_interface;
use phpbb\language\language;
use phpbb\user;

class shout_manager
{
	/** @var auth */
	protected $auth;

	/** @var cache_interface */
	protected $cache;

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

	/** @var string */
	protected $reactions_table;

	public function __construct(
		auth $auth,
		cache_interface $cache,
		config $config,
		driver_interface $db,
		language $language,
		user $user,
		$messages_table,
		$reactions_table
	)
	{
		$this->auth = $auth;
		$this->cache = $cache;
		$this->config = $config;
		$this->db = $db;
		$this->language = $language;
		$this->user = $user;
		$this->messages_table = $messages_table;
		$this->reactions_table = $reactions_table;
	}

	public function can_edit(array $row)
	{
		if ($this->auth->acl_get('m_isaac_sb_edit'))
		{
			return true;
		}

		return ((int) $row['user_id'] === (int) $this->user->data['user_id'])
			&& (int) $row['user_id'] !== ANONYMOUS
			&& $this->auth->acl_get('u_isaac_sb_edit');
	}

	public function can_delete(array $row)
	{
		if ($this->auth->acl_get('m_isaac_sb_delete'))
		{
			return true;
		}

		return ((int) $row['user_id'] === (int) $this->user->data['user_id'])
			&& (int) $row['user_id'] !== ANONYMOUS
			&& $this->auth->acl_get('u_isaac_sb_delete');
	}

	public function can_edit_post(array $row)
	{
		$forum_id = (int) $row['forum_id'];
		$uid = (int) $this->user->data['user_id'];
		$is_locked = ((int) ($row['topic_status'] ?? 0) === ITEM_LOCKED) || ((int) ($row['forum_status'] ?? 0) === ITEM_LOCKED);

		if ($this->auth->acl_get('m_edit', $forum_id))
		{
			return true;
		}

		if ($uid === ANONYMOUS || (int) $row['poster_id'] !== $uid || $is_locked || !empty($row['post_edit_locked']))
		{
			return false;
		}

		if (!empty($this->config['edit_time']) && (int) $row['post_time'] <= time() - ((int) $this->config['edit_time'] * 60))
		{
			return false;
		}

		return (bool) $this->auth->acl_get('f_edit', $forum_id);
	}

	public function can_delete_post(array $row)
	{
		$forum_id = (int) $row['forum_id'];
		$uid = (int) $this->user->data['user_id'];
		$is_locked = ((int) ($row['topic_status'] ?? 0) === ITEM_LOCKED) || ((int) ($row['forum_status'] ?? 0) === ITEM_LOCKED);

		if ($this->auth->acl_get('m_delete', $forum_id) || $this->auth->acl_get('m_softdelete', $forum_id))
		{
			return true;
		}

		if ($uid === ANONYMOUS || (int) $row['poster_id'] !== $uid || $is_locked || !empty($row['post_edit_locked']))
		{
			return false;
		}

		if ((int) $row['post_id'] !== (int) $row['topic_last_post_id'])
		{
			return false;
		}

		if (!empty($this->config['delete_time']) && (int) $row['post_time'] <= time() - ((int) $this->config['delete_time'] * 60))
		{
			return false;
		}

		return (bool) ($this->auth->acl_get('f_delete', $forum_id) || $this->auth->acl_get('f_softdelete', $forum_id));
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

	public function build_ajax_token($form_name)
	{
		$now = time();
		$token_sid = ($this->user->data['user_id'] == ANONYMOUS && !empty($this->config['form_token_sid_guests'])) ? $this->user->session_id : '';
		$token = sha1($now . $this->user->data['user_form_salt'] . $form_name . $token_sid);

		return array(
			'creation_time' => $now,
			'form_token'    => $token,
		);
	}

	public function format_messages(array $rows)
	{
		if (empty($rows))
		{
			return array();
		}

		$date_format = !empty($this->user->data['user_isaac_sb_dateformat'])
			? (string) $this->user->data['user_isaac_sb_dateformat']
			: (string) ($this->config['isaac_sb_dateformat'] ?? '|M d Y| H:i');

		$edit_key = $this->build_ajax_token('isaac_sb_edit');
		$delete_key = $this->build_ajax_token('isaac_sb_delete');

		$prepared = array();
		$mention_candidates = array();
		$msg_ids = array();

		foreach ($rows as $row)
		{
			$msg_ids[] = (int) $row['msg_id'];
			$raw_text = $row['message_text'];
			decode_message($raw_text, $row['bbcode_uid']);
			$raw_text = htmlspecialchars_decode($raw_text, ENT_COMPAT);

			$html = generate_text_for_display(
				$row['message_text'],
				$row['bbcode_uid'],
				$row['bbcode_bitfield'],
				$row['bbcode_options'],
				true
			);

			$this->collect_mention_candidates($html, $mention_candidates);

			$prepared[] = array(
				'row'  => $row,
				'raw'  => $raw_text,
				'html' => $html,
			);
		}

		$resolved_users = $this->resolve_mentioned_users($mention_candidates);
		$reactions_map = $this->get_reactions_for_targets(0, $msg_ids);
		$output = array();

		foreach ($prepared as $item)
		{
			$row = $item['row'];
			$html = $this->apply_mentions($item['html'], $resolved_users);

			$avatar = phpbb_get_user_avatar(array(
				'avatar'        => $row['user_avatar'],
				'avatar_type'   => $row['user_avatar_type'],
				'avatar_width'  => $row['user_avatar_width'],
				'avatar_height' => $row['user_avatar_height'],
			));

			$created_at = (int) $row['created_at'];
			$user_id = (int) $row['user_id'];
			$mid = (int) $row['msg_id'];

			$output[] = array(
				'id'                   => $mid,
				'user_id'              => $user_id,
				'topic_id'             => 0,
				'dm_user_id'           => 0,
				'user_html'            => get_username_string('full', $user_id, $row['username'], $row['user_colour']),
				'username'             => ($user_id !== ANONYMOUS) ? htmlspecialchars_decode((string) $row['username'], ENT_COMPAT) : '',
				'avatar'               => $avatar,
				'message'              => $html,
				'raw'                  => $item['raw'],
				'date'                 => $this->user->format_date($created_at, $date_format, true),
				'day_key'              => $this->user->format_date($created_at, 'Y-m-d', true),
				'day_label'            => $this->user->format_date($created_at, '|F j, Y|'),
				'reactions'            => $reactions_map[$mid] ?? array(),
				'can_edit'             => $this->can_edit($row),
				'can_delete'           => $this->can_delete($row),
				'edit_token'           => $edit_key['form_token'],
				'edit_creation_time'   => $edit_key['creation_time'],
				'delete_token'         => $delete_key['form_token'],
				'delete_creation_time' => $delete_key['creation_time'],
			);
		}

		return $output;
	}

	public function format_topic_posts(array $rows)
	{
		if (empty($rows))
		{
			return array();
		}

		$date_format = !empty($this->user->data['user_isaac_sb_dateformat'])
			? (string) $this->user->data['user_isaac_sb_dateformat']
			: (string) ($this->config['isaac_sb_dateformat'] ?? '|M d Y| H:i');

		$edit_key = $this->build_ajax_token('isaac_sb_edit');
		$delete_key = $this->build_ajax_token('isaac_sb_delete');

		$prepared = array();
		$mention_candidates = array();
		$post_ids = array();

		foreach ($rows as $row)
		{
			$post_ids[] = (int) $row['post_id'];
			$raw_text = (string) $row['post_text'];
			decode_message($raw_text, (string) $row['bbcode_uid']);
			$raw_text = htmlspecialchars_decode($raw_text, ENT_COMPAT);

			$flags = (($row['enable_bbcode']) ? OPTION_FLAG_BBCODE : 0)
				+ (($row['enable_smilies']) ? OPTION_FLAG_SMILIES : 0)
				+ (($row['enable_magic_url']) ? OPTION_FLAG_LINKS : 0);

			$html = generate_text_for_display(
				(string) $row['post_text'],
				(string) $row['bbcode_uid'],
				(string) $row['bbcode_bitfield'],
				$flags,
				true
			);

			$this->collect_mention_candidates($html, $mention_candidates);

			$prepared[] = array(
				'row'  => $row,
				'raw'  => $raw_text,
				'html' => $html,
			);
		}

		$resolved_users = $this->resolve_mentioned_users($mention_candidates);
		$reactions_map = $this->get_reactions_for_targets(1, $post_ids);
		$output = array();

		foreach ($prepared as $item)
		{
			$row = $item['row'];
			$html = $this->apply_mentions($item['html'], $resolved_users);

			$poster_id = (int) $row['poster_id'];
			$username = ($poster_id === ANONYMOUS && !empty($row['post_username']))
				? (string) $row['post_username']
				: (string) $row['username'];

			$avatar = phpbb_get_user_avatar(array(
				'avatar'        => $row['user_avatar'],
				'avatar_type'   => $row['user_avatar_type'],
				'avatar_width'  => $row['user_avatar_width'],
				'avatar_height' => $row['user_avatar_height'],
			));

			$created_at = (int) $row['post_time'];
			$pid = (int) $row['post_id'];

			$output[] = array(
				'id'                   => $pid,
				'user_id'              => $poster_id,
				'topic_id'             => (int) $row['topic_id'],
				'dm_user_id'           => 0,
				'user_html'            => get_username_string('full', $poster_id, $username, (string) $row['user_colour'], $username),
				'username'             => ($poster_id !== ANONYMOUS) ? htmlspecialchars_decode($username, ENT_COMPAT) : '',
				'avatar'               => $avatar,
				'message'              => $html,
				'raw'                  => $item['raw'],
				'date'                 => $this->user->format_date($created_at, $date_format, true),
				'day_key'              => $this->user->format_date($created_at, 'Y-m-d', true),
				'day_label'            => $this->user->format_date($created_at, '|F j, Y|'),
				'reactions'            => $reactions_map[$pid] ?? array(),
				'can_edit'             => $this->can_edit_post($row),
				'can_delete'           => $this->can_delete_post($row),
				'edit_token'           => $edit_key['form_token'],
				'edit_creation_time'   => $edit_key['creation_time'],
				'delete_token'         => $delete_key['form_token'],
				'delete_creation_time' => $delete_key['creation_time'],
			);
		}

		return $output;
	}

	public function format_private_messages(array $rows, $partner_id)
	{
		if (empty($rows))
		{
			return array();
		}

		$date_format = !empty($this->user->data['user_isaac_sb_dateformat'])
			? (string) $this->user->data['user_isaac_sb_dateformat']
			: (string) ($this->config['isaac_sb_dateformat'] ?? '|M d Y| H:i');

		$prepared = array();
		$mention_candidates = array();

		foreach ($rows as $row)
		{
			$raw_text = (string) $row['message_text'];
			decode_message($raw_text, (string) $row['bbcode_uid']);
			$raw_text = htmlspecialchars_decode($raw_text, ENT_COMPAT);

			$flags = (($row['enable_bbcode']) ? OPTION_FLAG_BBCODE : 0)
				+ (($row['enable_smilies']) ? OPTION_FLAG_SMILIES : 0)
				+ (($row['enable_magic_url']) ? OPTION_FLAG_LINKS : 0);

			$html = generate_text_for_display(
				(string) $row['message_text'],
				(string) $row['bbcode_uid'],
				(string) $row['bbcode_bitfield'],
				$flags,
				true
			);

			$this->collect_mention_candidates($html, $mention_candidates);

			$prepared[] = array(
				'row'  => $row,
				'raw'  => $raw_text,
				'html' => $html,
			);
		}

		$resolved_users = $this->resolve_mentioned_users($mention_candidates);
		$output = array();

		foreach ($prepared as $item)
		{
			$row = $item['row'];
			$html = $this->apply_mentions($item['html'], $resolved_users);

			$author_id = (int) $row['author_id'];
			$avatar = phpbb_get_user_avatar(array(
				'avatar'        => $row['user_avatar'],
				'avatar_type'   => $row['user_avatar_type'],
				'avatar_width'  => $row['user_avatar_width'],
				'avatar_height' => $row['user_avatar_height'],
			));

			$created_at = (int) $row['message_time'];

			$output[] = array(
				'id'                   => (int) $row['msg_id'],
				'user_id'              => $author_id,
				'topic_id'             => 0,
				'dm_user_id'           => (int) $partner_id,
				'user_html'            => get_username_string('full', $author_id, (string) $row['username'], (string) $row['user_colour']),
				'username'             => ($author_id !== ANONYMOUS) ? htmlspecialchars_decode((string) $row['username'], ENT_COMPAT) : '',
				'avatar'               => $avatar,
				'message'              => $html,
				'raw'                  => $item['raw'],
				'date'                 => $this->user->format_date($created_at, $date_format, true),
				'day_key'              => $this->user->format_date($created_at, 'Y-m-d', true),
				'day_label'            => $this->user->format_date($created_at, '|F j, Y|'),
				'reactions'            => array(),
				'can_edit'             => false,
				'can_delete'           => false,
				'edit_token'           => '',
				'edit_creation_time'   => 0,
				'delete_token'         => '',
				'delete_creation_time' => 0,
			);
		}

		return $output;
	}

	public function render_single_message($text, $uid, $bitfield, $options)
	{
		$html = generate_text_for_display($text, $uid, $bitfield, $options, true);
		$candidates = array();
		$this->collect_mention_candidates($html, $candidates);
		$resolved = $this->resolve_mentioned_users($candidates);

		return $this->apply_mentions($html, $resolved);
	}

	public function extract_mentioned_user_ids($html)
	{
		$candidates = array();
		$this->collect_mention_candidates($html, $candidates);
		if (empty($candidates))
		{
			return array();
		}

		$sql = 'SELECT user_id, username_clean
			FROM ' . USERS_TABLE . '
			WHERE ' . $this->db->sql_in_set('username_clean', array_values($candidates)) . '
				AND user_type <> ' . USER_IGNORE;
		$result = $this->db->sql_query($sql);

		$found = array();
		while ($row = $this->db->sql_fetchrow($result))
		{
			$found[$row['username_clean']] = (int) $row['user_id'];
		}
		$this->db->sql_freeresult($result);

		if (empty($found))
		{
			return array();
		}

		$user_ids = array();
		if (preg_match_all('/(^|[\s>(])@([\p{L}\p{N}_.-]+(?: [\p{L}\p{N}_.-]+){0,2})(?=$|[\s<).,!?:;"\'])/u', $html, $matches))
		{
			foreach ($matches[2] as $full_candidate)
			{
				$parts = explode(' ', $full_candidate);
				for ($len = count($parts); $len >= 1; $len--)
				{
					$candidate = implode(' ', array_slice($parts, 0, $len));
					$clean = utf8_clean_string($candidate);
					if (isset($found[$clean]))
					{
						$uid = $found[$clean];
						$user_ids[$uid] = $uid;
						break;
					}
				}
			}
		}

		return array_values($user_ids);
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
			return array();
		}

		$sql = 'SELECT user_id, username, username_clean, user_colour
			FROM ' . USERS_TABLE . '
			WHERE ' . $this->db->sql_in_set('username_clean', array_values($candidates));
		$result = $this->db->sql_query($sql);

		$users = array();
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

	public function encode_emoji($str)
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

	public function decode_emoji($hex)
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

	public function get_allowed_reactions()
	{
		$raw = trim((string) ($this->config['isaac_sb_reactions'] ?? '1f44d 2764-fe0f 1f602 1f62e 1f622 1f525 1f44f 1f44e'));
		if ($raw === '')
		{
			return array();
		}

		$parts = preg_split('/[\s,]+/u', $raw, -1, PREG_SPLIT_NO_EMPTY);
		$clean = array();
		foreach ($parts as $item)
		{
			$decoded = $this->decode_emoji($item);
			if ($decoded !== '' && mb_strlen($decoded, 'UTF-8') <= 16 && !in_array($decoded, $clean, true))
			{
				$clean[] = $decoded;
			}
			if (count($clean) >= 24)
			{
				break;
			}
		}

		return $clean;
	}

	public function get_reactions_for_targets($target_type, array $target_ids)
	{
		$target_type = (int) $target_type;
		$target_ids = array_values(array_unique(array_filter(array_map('intval', $target_ids))));
		if (empty($target_ids))
		{
			return array();
		}

		$current_uid = (int) $this->user->data['user_id'];
		$sql = 'SELECT reaction_id, target_id, user_id, emoji
			FROM ' . $this->reactions_table . '
			WHERE target_type = ' . (int) $target_type . '
				AND ' . $this->db->sql_in_set('target_id', $target_ids) . '
			ORDER BY reaction_id ASC';
		$result = $this->db->sql_query($sql);

		$grouped = array();
		while ($row = $this->db->sql_fetchrow($result))
		{
			$tid = (int) $row['target_id'];
			$emoji = $this->decode_emoji((string) $row['emoji']);
			if ($emoji === '')
			{
				continue;
			}
			if (!isset($grouped[$tid][$emoji]))
			{
				$grouped[$tid][$emoji] = array(
					'emoji' => $emoji,
					'count' => 0,
					'me'    => false,
				);
			}
			$grouped[$tid][$emoji]['count']++;
			if ($current_uid !== ANONYMOUS && (int) $row['user_id'] === $current_uid)
			{
				$grouped[$tid][$emoji]['me'] = true;
			}
		}
		$this->db->sql_freeresult($result);

		$output = array();
		foreach ($grouped as $tid => $emojis)
		{
			$output[$tid] = array_values($emojis);
		}

		return $output;
	}

	public function get_user_profile_card($user_id, $root_path, $php_ext)
	{
		$user_id = (int) $user_id;
		if ($user_id <= 0 || $user_id === ANONYMOUS || !$this->auth->acl_get('u_viewprofile'))
		{
			return null;
		}

		$sql = 'SELECT u.user_id, u.username, u.user_colour, u.user_avatar, u.user_avatar_type, u.user_avatar_width, u.user_avatar_height, u.user_posts, u.user_regdate, u.user_rank, u.user_type, u.user_allow_pm, b.bot_id
			FROM ' . USERS_TABLE . ' u
			LEFT JOIN ' . BOTS_TABLE . ' b ON b.user_id = u.user_id AND b.bot_active = 1
			WHERE u.user_id = ' . (int) $user_id;
		$result = $this->db->sql_query($sql);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		if (!$row)
		{
			return null;
		}

		if ((int) $row['user_type'] === USER_INACTIVE && !$this->auth->acl_get('a_user'))
		{
			return null;
		}

		if (!function_exists('phpbb_get_user_rank'))
		{
			include($root_path . 'includes/functions_display.' . $php_ext);
		}

		$rank_data = phpbb_get_user_rank($row, (int) $row['user_posts']);

		$is_bot = !empty($row['bot_id']) || ((int) $row['user_type'] === USER_IGNORE);
		$avatar = phpbb_get_user_avatar(array(
			'avatar'        => $row['user_avatar'],
			'avatar_type'   => $row['user_avatar_type'],
			'avatar_width'  => $row['user_avatar_width'],
			'avatar_height' => $row['user_avatar_height'],
		));

		if ($is_bot && empty($avatar))
		{
			$bot_avatar_url = generate_board_url() . '/ext/isaac/shoutbox/styles/prosilver/theme/images/Bot.png';
			$avatar = '<img class="avatar" src="' . utf8_htmlspecialchars($bot_avatar_url) . '" width="100" height="100" alt="' . utf8_htmlspecialchars($row['username']) . '" />';
		}

		$current_uid = (int) $this->user->data['user_id'];
		$can_pm = (!$is_bot
			&& $current_uid !== ANONYMOUS
			&& empty($this->user->data['is_bot'])
			&& $current_uid !== $user_id
			&& !empty($row['user_allow_pm'])
			&& (bool) $this->config['allow_privmsg']
			&& (bool) $this->auth->acl_get('u_sendpm'));

		return array(
			'id'          => $user_id,
			'username'    => htmlspecialchars_decode((string) $row['username'], ENT_COMPAT),
			'user_html'   => get_username_string('full', $user_id, $row['username'], $row['user_colour']),
			'avatar'      => $avatar,
			'is_bot'      => $is_bot,
			'rank_title'  => (string) ($rank_data['title'] ?? ''),
			'rank_img'    => (string) ($rank_data['img'] ?? ''),
			'posts'       => (int) $row['user_posts'],
			'joined'      => $this->user->format_date((int) $row['user_regdate'], '|M d, Y|'),
			'profile_url' => append_sid("{$root_path}memberlist.{$php_ext}", 'mode=viewprofile&u=' . $user_id, false),
			'pm_url'      => $can_pm ? append_sid("{$root_path}ucp.{$php_ext}", 'i=pm&mode=compose&u=' . $user_id, false) : '',
			'can_live_dm' => ($can_pm && (bool) $this->auth->acl_get('u_readpm')),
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

		$sql_ary = array(
			'user_isaac_sb_status'       => $safe_status,
			'user_isaac_sb_status_until' => ($safe_status === 'online') ? 0 : (int) $until,
		);

		$sql = 'UPDATE ' . USERS_TABLE . '
			SET ' . $this->db->sql_build_array('UPDATE', $sql_ary) . '
			WHERE user_id = ' . (int) $uid;
		$this->db->sql_query($sql);

		$this->cache->destroy('_isaac_sb_online_users');

		return $safe_status;
	}

	public function get_effective_user_status()
	{
		$uid = (int) $this->user->data['user_id'];
		if ($uid === ANONYMOUS || !empty($this->user->data['is_bot']))
		{
			return array('status' => 'online', 'until' => 0);
		}

		$status = !empty($this->user->data['user_isaac_sb_status']) ? (string) $this->user->data['user_isaac_sb_status'] : 'online';
		$until = (int) ($this->user->data['user_isaac_sb_status_until'] ?? 0);

		if (!in_array($status, array('online', 'idle', 'dnd', 'invisible'), true))
		{
			$status = 'online';
			$until = 0;
		}

		if ($status !== 'online' && $until > 0 && $until <= time())
		{
			$this->set_user_status($uid, 'online', 0);

			$this->user->data['user_isaac_sb_status'] = 'online';
			$this->user->data['user_isaac_sb_status_until'] = 0;

			return array('status' => 'online', 'until' => 0);
		}

		return array(
			'status' => $status,
			'until'  => ($status === 'online') ? 0 : $until,
		);
	}

	protected function expire_outdated_statuses($now)
	{
		$sql = 'SELECT user_id
			FROM ' . USERS_TABLE . '
			WHERE ' . $this->db->sql_in_set('user_isaac_sb_status', array('idle', 'dnd', 'invisible')) . '
				AND user_isaac_sb_status_until > 0
				AND user_isaac_sb_status_until <= ' . (int) $now;
		$result = $this->db->sql_query($sql);

		$expired_ids = array();
		while ($row = $this->db->sql_fetchrow($result))
		{
			$expired_ids[] = (int) $row['user_id'];
		}
		$this->db->sql_freeresult($result);

		if (!empty($expired_ids))
		{
			$sql_ary = array(
				'user_isaac_sb_status'       => 'online',
				'user_isaac_sb_status_until' => 0,
			);
			$sql = 'UPDATE ' . USERS_TABLE . '
				SET ' . $this->db->sql_build_array('UPDATE', $sql_ary) . '
				WHERE ' . $this->db->sql_in_set('user_id', $expired_ids);
			$this->db->sql_query($sql);
		}
	}

	protected function is_mobile_browser($user_agent)
	{
		if ($user_agent === '')
		{
			return false;
		}

		return (bool) preg_match('/Mobile|Android|iPhone|iPad|iPod|Windows Phone|webOS|BlackBerry|Opera Mini|IEMobile/i', $user_agent);
	}

	public function get_online_users()
	{
		$now = time();
		$cutoff_idle = $now - 1800;
		$cutoff_active = $now - 300;
		$current_uid = (int) $this->user->data['user_id'];
		$limit = max(20, min(500, (int) ($this->config['isaac_sb_online_limit'] ?? 100)));

		$cached = $this->cache->get('_isaac_sb_online_users');
		if (!is_array($cached) || empty($cached['expires']) || (int) $cached['expires'] <= $now || !isset($cached['users']))
		{
			$this->expire_outdated_statuses($now);

			$sql_ary = array(
				'SELECT'   => 'u.user_id, u.username, u.username_clean, u.user_colour, u.user_avatar, u.user_avatar_type, u.user_avatar_width, u.user_avatar_height, u.user_allow_pm, u.user_isaac_sb_status, u.user_isaac_sb_status_until, s.session_time, s.session_browser, s.session_viewonline, b.bot_id',
				'FROM'     => array(
					SESSIONS_TABLE => 's',
					USERS_TABLE    => 'u',
				),
				'LEFT_JOIN' => array(
					array(
						'FROM' => array(BOTS_TABLE => 'b'),
						'ON'   => 'b.user_id = u.user_id AND b.bot_active = 1',
					),
				),
				'WHERE'    => 's.session_user_id = u.user_id
					AND s.session_time >= ' . (int) $cutoff_idle . '
					AND s.session_user_id <> ' . (int) ANONYMOUS,
				'ORDER_BY' => 'u.username_clean ASC, s.session_time DESC',
			);

			$sql = $this->db->sql_build_query('SELECT', $sql_ary);
			$result = $this->db->sql_query_limit($sql, 1000);

			$grouped_users = array();
			while ($row = $this->db->sql_fetchrow($result))
			{
				$uid = (int) $row['user_id'];
				$is_bot = !empty($row['bot_id']);
				$pref_status = $is_bot ? 'online' : (!empty($row['user_isaac_sb_status']) ? (string) $row['user_isaac_sb_status'] : 'online');
				$until = (int) ($row['user_isaac_sb_status_until'] ?? 0);

				if (!$is_bot && $pref_status !== 'online' && $until > 0 && $until <= $now)
				{
					$pref_status = 'online';
				}

				$sess_time = (int) $row['session_time'];
				$sess_mobile = !$is_bot && $this->is_mobile_browser((string) ($row['session_browser'] ?? ''));
				$is_viewonline = !empty($row['session_viewonline']) || $is_bot;

				if (!isset($grouped_users[$uid]))
				{
					$row['_is_bot'] = $is_bot;
					$row['_resolved_status'] = $pref_status;
					$row['last_seen'] = $sess_time;
					$row['_is_mobile'] = $sess_mobile;
					$row['_viewonline'] = $is_viewonline;
					$grouped_users[$uid] = $row;
				}
				else
				{
					if ($sess_time > (int) $grouped_users[$uid]['last_seen'])
					{
						$grouped_users[$uid]['last_seen'] = $sess_time;
					}
					if ($sess_mobile)
					{
						$grouped_users[$uid]['_is_mobile'] = true;
					}
					if ($is_viewonline)
					{
						$grouped_users[$uid]['_viewonline'] = true;
					}
				}
			}
			$this->db->sql_freeresult($result);

			$all_grouped = array_values($grouped_users);
			$all_ids = array_column($all_grouped, 'user_id');

			$group_bots = array();
			if (!empty($all_ids))
			{
				$sql_bots = 'SELECT ug.user_id
					FROM ' . USER_GROUP_TABLE . ' ug
					INNER JOIN ' . GROUPS_TABLE . " g ON g.group_id = ug.group_id
					WHERE g.group_name = 'BOTS'
						AND ug.user_pending = 0
						AND " . $this->db->sql_in_set('ug.user_id', $all_ids);
				$res_bots = $this->db->sql_query($sql_bots);
				while ($b_row = $this->db->sql_fetchrow($res_bots))
				{
					$group_bots[(int) $b_row['user_id']] = true;
				}
				$this->db->sql_freeresult($res_bots);
			}
			$human_ids = array();
			foreach ($all_grouped as $r)
			{
				$uid = (int) $r['user_id'];
				if (empty($r['_is_bot']) && !isset($group_bots[$uid]))
				{
					$human_ids[] = $uid;
				}
			}

			$admins = array();
			$mods = array();
			if (!empty($human_ids))
			{
				$admin_acl = $this->auth->acl_get_list($human_ids, 'a_');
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

				$mod_acl = $this->auth->acl_get_list($human_ids, 'm_');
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

			$board_base = generate_board_url() . '/';
			$bot_avatar_url = $board_base . 'ext/isaac/shoutbox/styles/prosilver/theme/images/Bot.png';
			$built_users = array();
			foreach ($all_grouped as $row)
			{
				$uid = (int) $row['user_id'];
				$is_bot = (!empty($row['_is_bot']) || isset($group_bots[$uid]));

				$role = 'user';
				if ($is_bot)
				{
					$role = 'bot';
				}
				else if (isset($admins[$uid]))
				{
					$role = 'admin';
				}
				else if (isset($mods[$uid]))
				{
					$role = 'mod';
				}

				$pref_status = $is_bot ? 'online' : $row['_resolved_status'];
				if (!in_array($pref_status, array('online', 'idle', 'dnd', 'invisible'), true))
				{
					$pref_status = 'online';
				}

				$display_status = $pref_status;
				if (!$is_bot && $pref_status === 'online' && (int) $row['last_seen'] < $cutoff_active)
				{
					$display_status = 'idle';
				}

				$avatar = phpbb_get_user_avatar(array(
					'avatar'        => $row['user_avatar'],
					'avatar_type'   => $row['user_avatar_type'],
					'avatar_width'  => $row['user_avatar_width'],
					'avatar_height' => $row['user_avatar_height'],
				));

				if (!empty($avatar))
				{
					$avatar = preg_replace('/\bsrc="(?:\.\/|\.\.\/)+/i', 'src="' . utf8_htmlspecialchars($board_base), $avatar);
				}

				if ($is_bot && empty($avatar))
				{
					$avatar = '<img class="avatar" src="' . utf8_htmlspecialchars($bot_avatar_url) . '" width="28" height="28" alt="' . utf8_htmlspecialchars($row['username']) . '" />';
				}

				$built_users[] = array(
					'id'          => $uid,
					'username'    => htmlspecialchars_decode((string) $row['username'], ENT_COMPAT),
					'user_html'   => get_username_string('full', $uid, $row['username'], $row['user_colour']),
					'avatar'      => $avatar,
					'status'      => $display_status,
					'is_mobile'   => (!$is_bot && $display_status === 'online' && !empty($row['_is_mobile'])),
					'role'        => $role,
					'is_bot'      => $is_bot,
					'allow_pm'    => !empty($row['user_allow_pm']),
					'viewonline'  => !empty($row['_viewonline']),
				);
			}

			$cached = array(
				'expires' => $now + 15,
				'users'   => $built_users,
			);
			$this->cache->put('_isaac_sb_online_users', $cached, 15);
		}

		$can_use_dm_base = ($current_uid !== ANONYMOUS
			&& empty($this->user->data['is_bot'])
			&& (bool) $this->config['allow_privmsg']
			&& (bool) $this->auth->acl_get('u_sendpm')
			&& (bool) $this->auth->acl_get('u_readpm'));

		$visible_users = array();
		foreach ($cached['users'] as $u)
		{
			$uid = (int) $u['id'];
			if (!$u['is_bot'] && $u['status'] === 'invisible' && $uid !== $current_uid)
			{
				continue;
			}
			if (!$u['viewonline'] && $uid !== $current_uid && !$this->auth->acl_get('u_viewonline'))
			{
				continue;
			}

			$visible_users[] = array(
				'id'        => $uid,
				'username'  => $u['username'],
				'user_html' => $u['user_html'],
				'avatar'    => $u['avatar'],
				'status'    => $u['status'],
				'is_mobile' => $u['is_mobile'],
				'role'      => $u['role'],
				'can_dm'    => ($can_use_dm_base && !$u['is_bot'] && $uid !== $current_uid && !empty($u['allow_pm'])),
			);
		}

		$role_priority = array(
			'admin' => 1,
			'mod'   => 2,
			'bot'   => 3,
			'user'  => 4,
		);

		usort($visible_users, function ($a, $b) use ($role_priority)
		{
			$pa = $role_priority[$a['role']] ?? 4;
			$pb = $role_priority[$b['role']] ?? 4;
			if ($pa !== $pb)
			{
				return $pa <=> $pb;
			}
			return strcasecmp((string) $a['username'], (string) $b['username']);
		});

		$total_count = count($visible_users);
		$sliced_users = array_slice($visible_users, 0, $limit);

		return array(
			'count' => $total_count,
			'users' => $sliced_users,
		);
	}

	public function set_user_typing($uid, $username, $is_typing = true, $topic_id = 0, $dm_user_id = 0)
	{
		$uid = (int) $uid;
		$topic_id = max(0, (int) $topic_id);
		$dm_user_id = max(0, (int) $dm_user_id);
		if ($uid === ANONYMOUS || !empty($this->user->data['is_bot']))
		{
			return;
		}

		$now = time();
		$data = $this->cache->get('_isaac_sb_typing');
		$data = is_array($data) ? $data : array();

		foreach ($data as $k => $entry)
		{
			if (!is_array($entry) || empty($entry['expires']) || (int) $entry['expires'] <= $now)
			{
				unset($data[$k]);
			}
		}

		$eff = $this->get_effective_user_status();
		if (!$is_typing || $eff['status'] === 'invisible')
		{
			unset($data[$uid]);
		}
		else
		{
			$data[$uid] = array(
				'username'   => htmlspecialchars_decode((string) $username, ENT_COMPAT),
				'topic_id'   => $topic_id,
				'dm_user_id' => $dm_user_id,
				'expires'    => $now + 5,
			);
		}

		$this->cache->put('_isaac_sb_typing', $data, 15);
	}

	public function get_typing_users($topic_id = 0, $dm_user_id = 0)
	{
		$now = time();
		$topic_id = max(0, (int) $topic_id);
		$dm_user_id = max(0, (int) $dm_user_id);
		$current_uid = (int) $this->user->data['user_id'];
		$data = $this->cache->get('_isaac_sb_typing');
		if (!is_array($data) || empty($data))
		{
			return array();
		}

		$typing = array();
		$changed = false;
		foreach ($data as $uid => $entry)
		{
			if (!is_array($entry) || empty($entry['expires']) || (int) $entry['expires'] <= $now)
			{
				unset($data[$uid]);
				$changed = true;
				continue;
			}
			$entry_topic = isset($entry['topic_id']) ? (int) $entry['topic_id'] : 0;
			$entry_dm = isset($entry['dm_user_id']) ? (int) $entry['dm_user_id'] : 0;

			if ((int) $uid === $current_uid || empty($entry['username']))
			{
				continue;
			}

			if ($dm_user_id > 0)
			{
				if ((int) $uid === $dm_user_id && $entry_dm === $current_uid)
				{
					$typing[] = (string) $entry['username'];
				}
			}
			else if ($entry_dm === 0 && $entry_topic === $topic_id)
			{
				$typing[] = (string) $entry['username'];
			}
		}

		if ($changed)
		{
			$this->cache->put('_isaac_sb_typing', $data, 15);
		}

		return $typing;
	}

	public function get_forum_select_options()
	{
		$sql = 'SELECT forum_id, forum_name, parent_id, forum_type, left_id, right_id
			FROM ' . FORUMS_TABLE . '
			ORDER BY left_id ASC';
		$result = $this->db->sql_query($sql);

		$forums = array();
		while ($row = $this->db->sql_fetchrow($result))
		{
			$forums[(int) $row['forum_id']] = $row;
		}
		$this->db->sql_freeresult($result);

		if (empty($forums))
		{
			return '';
		}

		$right = 0;
		$padding_store = array('0' => '');
		$padding = '';
		$visible_items = array();

		foreach ($forums as $row)
		{
			$fid = (int) $row['forum_id'];
			$parent_id = (int) $row['parent_id'];
			$left_id = (int) $row['left_id'];
			$right_id = (int) $row['right_id'];
			$forum_type = (int) $row['forum_type'];

			if ($left_id < $right)
			{
				$padding .= '&nbsp; &nbsp;';
				$padding_store[$parent_id] = $padding;
			}
			else if ($left_id > $right + 1)
			{
				$padding = isset($padding_store[$parent_id]) ? $padding_store[$parent_id] : '';
			}
			$right = $right_id;

			if ($forum_type === FORUM_LINK)
			{
				continue;
			}

			if (!$this->auth->acl_get('f_list', $fid))
			{
				continue;
			}

			$anc_hidden = false;
			$check_pid = $parent_id;
			while ($check_pid > 0 && isset($forums[$check_pid]))
			{
				if ((int) $forums[$check_pid]['forum_type'] === FORUM_CAT && !$this->auth->acl_get('f_list', $check_pid))
				{
					$anc_hidden = true;
					break;
				}
				$check_pid = (int) $forums[$check_pid]['parent_id'];
			}
			if ($anc_hidden)
			{
				continue;
			}

			$is_cat = ($forum_type === FORUM_CAT);
			$can_read = !$is_cat && (bool) $this->auth->acl_get('f_read', $fid);

			$visible_items[] = array(
				'forum_id' => $fid,
				'left_id'  => $left_id,
				'right_id' => $right_id,
				'is_cat'   => $is_cat,
				'disabled' => ($is_cat || !$can_read),
				'label'    => $padding . (string) $row['forum_name'],
			);
		}

		$html = '';
		$total = count($visible_items);

		for ($i = 0; $i < $total; $i++)
		{
			$item = $visible_items[$i];

			if ($item['is_cat'])
			{
				$has_visible_child = false;
				for ($j = $i + 1; $j < $total; $j++)
				{
					if ($visible_items[$j]['left_id'] > $item['right_id'])
					{
						break;
					}
					if (!$visible_items[$j]['is_cat'])
					{
						$has_visible_child = true;
						break;
					}
				}
				if (!$has_visible_child)
				{
					continue;
				}
			}

			$disabled_attr = $item['disabled'] ? ' disabled="disabled" class="disabled-option"' : '';
			$html .= '<option value="' . $item['forum_id'] . '"' . $disabled_attr . '>' . $item['label'] . '</option>';
		}

		return $html;
	}

	public function get_messages_table()
	{
		return $this->messages_table;
	}

	public function get_reactions_table()
	{
		return $this->reactions_table;
	}
}

