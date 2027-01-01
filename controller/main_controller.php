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
use phpbb\cache\driver\driver_interface as cache_interface;
use phpbb\config\config;
use phpbb\content_visibility;
use phpbb\controller\helper;
use phpbb\db\driver\driver_interface;
use phpbb\event\dispatcher_interface;
use phpbb\exception\http_exception;
use phpbb\language\language;
use phpbb\notification\manager as notification_manager;
use phpbb\request\request_interface;
use phpbb\template\template;
use phpbb\user;
use Symfony\Component\HttpFoundation\JsonResponse;

class main_controller
{
	/** @var auth */
	protected $auth;

	/** @var cache_interface */
	protected $cache;

	/** @var config */
	protected $config;

	/** @var content_visibility */
	protected $content_visibility;

	/** @var helper */
	protected $helper;

	/** @var driver_interface */
	protected $db;

	/** @var dispatcher_interface */
	protected $dispatcher;

	/** @var language */
	protected $language;

	/** @var notification_manager */
	protected $notification_manager;

	/** @var request_interface */
	protected $request;

	/** @var template */
	protected $template;

	/** @var user */
	protected $user;

	/** @var shout_manager */
	protected $manager;

	/** @var string */
	protected $root_path;

	/** @var string */
	protected $php_ext;

	public function __construct(
		auth $auth,
		cache_interface $cache,
		config $config,
		content_visibility $content_visibility,
		helper $helper,
		driver_interface $db,
		dispatcher_interface $dispatcher,
		language $language,
		notification_manager $notification_manager,
		request_interface $request,
		template $template,
		user $user,
		shout_manager $manager,
		$root_path,
		$php_ext
	)
	{
		$this->auth = $auth;
		$this->cache = $cache;
		$this->config = $config;
		$this->content_visibility = $content_visibility;
		$this->helper = $helper;
		$this->db = $db;
		$this->dispatcher = $dispatcher;
		$this->language = $language;
		$this->notification_manager = $notification_manager;
		$this->request = $request;
		$this->template = $template;
		$this->user = $user;
		$this->manager = $manager;
		$this->root_path = $root_path;
		$this->php_ext = $php_ext;
	}

	public function display_page()
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();

		$this->assign_common_template_vars(true, false);

		$this->template->assign_block_vars('navlinks', array(
			'FORUM_NAME'   => $this->language->lang('ISAAC_SB_TITLE'),
			'U_VIEW_FORUM' => $this->helper->route('isaac_shoutbox_page'),
		));

		return $this->helper->render('shoutbox_page.html', $this->language->lang('ISAAC_SB_TITLE'));
	}

	public function display_mobile()
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();

		page_header($this->language->lang('ISAAC_SB_TITLE'));

		$this->assign_common_template_vars(true, true);
		$this->template->assign_vars(array(
			'U_INDEX' => append_sid("{$this->root_path}index.{$this->php_ext}"),
		));

		return $this->helper->render('shoutbox_mobile.html', $this->language->lang('ISAAC_SB_TITLE'));
	}

	protected function assign_common_template_vars($standalone, $mobile)
	{
		$forum_options = $this->manager->get_forum_select_options();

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

		$this->template->assign_vars(array(
			'S_ISAAC_SB_ENABLED'         => true,
			'S_ISAAC_SB_STANDALONE'      => (bool) $standalone,
			'S_ISAAC_SB_MOBILE'          => (bool) $mobile,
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
			'ISAAC_SB_HEIGHT'            => max(350, min(850, (int) ($this->config['isaac_sb_height'] ?? 400))),
			'ISAAC_SB_REFRESH'           => max(2, (int) ($this->config['isaac_sb_refresh'] ?? 5)) * 1000,
			'ISAAC_SB_MAX_LENGTH'        => (int) ($this->config['isaac_sb_max_length'] ?? 500),
			'U_ISAAC_SB_PAGE'            => $this->helper->route('isaac_shoutbox_page'),
			'U_ISAAC_SB_MOBILE'          => $this->helper->route('isaac_shoutbox_mobile'),
			'U_ISAAC_SB_FETCH'           => $this->helper->route('isaac_shoutbox_fetch'),
			'U_ISAAC_SB_FETCH_NEW'       => $this->helper->route('isaac_shoutbox_fetch_new', array('last_id' => 0)),
			'U_ISAAC_SB_FETCH_OLD'       => $this->helper->route('isaac_shoutbox_fetch_old', array('first_id' => 0)),
			'U_ISAAC_SB_FETCH_TOPICS'    => $this->helper->route('isaac_shoutbox_fetch_topics', array('forum_id' => 0)),
			'U_ISAAC_SB_PROFILE'         => $this->helper->route('isaac_shoutbox_profile', array('user_id' => 0)),
			'U_ISAAC_SB_SEND'            => $this->helper->route('isaac_shoutbox_send'),
			'U_ISAAC_SB_EDIT'            => $this->helper->route('isaac_shoutbox_edit'),
			'U_ISAAC_SB_DELETE'          => $this->helper->route('isaac_shoutbox_delete'),
			'U_ISAAC_SB_SMILIES'         => $this->helper->route('isaac_shoutbox_smilies'),
			'U_ISAAC_SB_STATUS'          => $this->helper->route('isaac_shoutbox_status'),
			'U_ISAAC_SB_TYPING'          => $this->helper->route('isaac_shoutbox_typing'),
			'U_ISAAC_SB_MENTION_SEARCH'  => $this->helper->route('isaac_shoutbox_mention_search'),
			'U_ISAAC_SB_REACT'           => $this->helper->route('isaac_shoutbox_react'),
			'U_ISAAC_SB_DM_LIST'         => $this->helper->route('isaac_shoutbox_dm_list'),
		));
	}

	public function fetch_messages()
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();

		$dm_user_id = $this->request->variable('dm_user_id', 0);
		$topic_id = 0;

		if ($dm_user_id > 0)
		{
			$partner = $this->resolve_dm_partner($dm_user_id);
			$dm_user_id = (int) $partner['user_id'];
			$rows = $this->query_dm_rows($dm_user_id, 0, 0, 20, 'DESC');
			$rows = array_reverse($rows);
			$this->mark_dm_as_read($dm_user_id);
			$messages = $this->manager->format_private_messages($rows, $dm_user_id);
		}
		else
		{
			$topic_row = $this->resolve_topic_room($this->request->variable('topic_id', 0));
			$topic_id = $topic_row ? (int) $topic_row['topic_id'] : 0;

			if ($topic_id > 0)
			{
				$sql_ary = array(
					'SELECT'   => 'p.post_id, p.topic_id, p.forum_id, p.poster_id, p.post_time, p.post_username, p.post_text, p.bbcode_uid, p.bbcode_bitfield, p.enable_bbcode, p.enable_smilies, p.enable_magic_url, p.post_edit_locked, t.topic_status, t.topic_last_post_id, f.forum_status, u.username, u.user_colour, u.user_avatar, u.user_avatar_type, u.user_avatar_width, u.user_avatar_height',
					'FROM'     => array(
						POSTS_TABLE  => 'p',
						TOPICS_TABLE => 't',
						FORUMS_TABLE => 'f',
						USERS_TABLE  => 'u',
					),
					'WHERE'    => 'p.topic_id = ' . (int) $topic_id . '
						AND p.post_visibility = ' . ITEM_APPROVED . '
						AND t.topic_id = p.topic_id
						AND f.forum_id = p.forum_id
						AND u.user_id = p.poster_id',
					'ORDER_BY' => 'p.post_time DESC, p.post_id DESC',
				);
				$sql = $this->db->sql_build_query('SELECT', $sql_ary);
				$result = $this->db->sql_query_limit($sql, 20);
				$rows = $this->db->sql_fetchrowset($result);
				$this->db->sql_freeresult($result);

				$rows = array_reverse($rows);
				$messages = $this->manager->format_topic_posts($rows);
			}
			else
			{
				$sql_ary = array(
					'SELECT'   => 's.*, u.user_id, u.username, u.user_colour, u.user_avatar, u.user_avatar_type, u.user_avatar_width, u.user_avatar_height',
					'FROM'     => array(
						$this->manager->get_messages_table() => 's',
						USERS_TABLE                          => 'u',
					),
					'WHERE'    => 'u.user_id = s.user_id',
					'ORDER_BY' => 's.created_at DESC, s.msg_id DESC',
				);
				$sql = $this->db->sql_build_query('SELECT', $sql_ary);
				$result = $this->db->sql_query_limit($sql, 20);
				$rows = $this->db->sql_fetchrowset($result);
				$this->db->sql_freeresult($result);

				$rows = array_reverse($rows);
				$messages = $this->manager->format_messages($rows);
			}
		}

		$online = $this->manager->get_online_users();
		$eff = $this->manager->get_effective_user_status();
		$now = time();

		return new JsonResponse(array(
			'topic_id'         => $topic_id,
			'dm_user_id'       => $dm_user_id,
			'messages'         => $messages,
			'online_count'     => $online['count'],
			'online_users'     => $online['users'],
			'typing_users'     => $this->manager->get_typing_users($topic_id, $dm_user_id),
			'user_status'      => $eff['status'],
			'status_remaining' => ($eff['status'] !== 'online' && $eff['until'] > $now) ? ($eff['until'] - $now) : 0,
			'tokens'           => array(
				'post'   => $this->manager->build_ajax_token('isaac_sb_post'),
				'edit'   => $this->manager->build_ajax_token('isaac_sb_edit'),
				'delete' => $this->manager->build_ajax_token('isaac_sb_delete'),
				'status' => $this->manager->build_ajax_token('isaac_sb_status'),
				'react'  => $this->manager->build_ajax_token('isaac_sb_react'),
			),
		));
	}

	public function fetch_new($last_id)
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();

		$dm_user_id = $this->request->variable('dm_user_id', 0);
		$topic_id = 0;

		if ($dm_user_id > 0)
		{
			$partner = $this->resolve_dm_partner($dm_user_id);
			$dm_user_id = (int) $partner['user_id'];
			$rows = $this->query_dm_rows($dm_user_id, (int) $last_id, 0, 50, 'ASC');
			if (!empty($rows))
			{
				$this->mark_dm_as_read($dm_user_id);
			}
			$messages = $this->manager->format_private_messages($rows, $dm_user_id);
		}
		else
		{
			$topic_row = $this->resolve_topic_room($this->request->variable('topic_id', 0));
			$topic_id = $topic_row ? (int) $topic_row['topic_id'] : 0;

			if ($topic_id > 0)
			{
				$sql_ary = array(
					'SELECT'   => 'p.post_id, p.topic_id, p.forum_id, p.poster_id, p.post_time, p.post_username, p.post_text, p.bbcode_uid, p.bbcode_bitfield, p.enable_bbcode, p.enable_smilies, p.enable_magic_url, p.post_edit_locked, t.topic_status, t.topic_last_post_id, f.forum_status, u.username, u.user_colour, u.user_avatar, u.user_avatar_type, u.user_avatar_width, u.user_avatar_height',
					'FROM'     => array(
						POSTS_TABLE  => 'p',
						TOPICS_TABLE => 't',
						FORUMS_TABLE => 'f',
						USERS_TABLE  => 'u',
					),
					'WHERE'    => 'p.topic_id = ' . (int) $topic_id . '
						AND p.post_visibility = ' . ITEM_APPROVED . '
						AND p.post_id > ' . (int) $last_id . '
						AND t.topic_id = p.topic_id
						AND f.forum_id = p.forum_id
						AND u.user_id = p.poster_id',
					'ORDER_BY' => 'p.post_time ASC, p.post_id ASC',
				);
				$sql = $this->db->sql_build_query('SELECT', $sql_ary);
				$result = $this->db->sql_query_limit($sql, 50);
				$rows = $this->db->sql_fetchrowset($result);
				$this->db->sql_freeresult($result);

				$messages = $this->manager->format_topic_posts($rows);
			}
			else
			{
				$sql_ary = array(
					'SELECT'   => 's.*, u.user_id, u.username, u.user_colour, u.user_avatar, u.user_avatar_type, u.user_avatar_width, u.user_avatar_height',
					'FROM'     => array(
						$this->manager->get_messages_table() => 's',
						USERS_TABLE                          => 'u',
					),
					'WHERE'    => 'u.user_id = s.user_id AND s.msg_id > ' . (int) $last_id,
					'ORDER_BY' => 's.created_at ASC, s.msg_id ASC',
				);
				$sql = $this->db->sql_build_query('SELECT', $sql_ary);
				$result = $this->db->sql_query_limit($sql, 50);
				$rows = $this->db->sql_fetchrowset($result);
				$this->db->sql_freeresult($result);

				$messages = $this->manager->format_messages($rows);
			}
		}

		$online = $this->manager->get_online_users();
		$eff = $this->manager->get_effective_user_status();
		$now = time();
		$sync_events = $this->get_recent_sync_events($topic_id, $dm_user_id);

		$visible_ids = array_values(array_unique(array_filter(array_map('intval', explode(',', $this->request->variable('visible_ids', ''))))));
		$visible_reactions = array();
		if (!empty($visible_ids))
		{
			$visible_ids = array_slice($visible_ids, 0, 100);
			if ($dm_user_id > 0)
			{
				$current_uid = (int) $this->user->data['user_id'];
				$sql_exist = 'SELECT DISTINCT p.msg_id
					FROM ' . PRIVMSGS_TABLE . ' p
					INNER JOIN ' . PRIVMSGS_TO_TABLE . ' pt ON pt.msg_id = p.msg_id
					WHERE ' . $this->db->sql_in_set('p.msg_id', $visible_ids) . '
						AND ((p.author_id = ' . (int) $current_uid . ' AND pt.user_id = ' . (int) $dm_user_id . ' AND pt.author_id = ' . (int) $current_uid . ')
							OR (p.author_id = ' . (int) $dm_user_id . ' AND pt.user_id = ' . (int) $current_uid . ' AND pt.author_id = ' . (int) $dm_user_id . ' AND pt.pm_deleted = 0))';
				$res_exist = $this->db->sql_query($sql_exist);
				$existing_dm_ids = array();
				while ($ex_row = $this->db->sql_fetchrow($res_exist))
				{
					$existing_dm_ids[(int) $ex_row['msg_id']] = true;
				}
				$this->db->sql_freeresult($res_exist);

				$deleted_dm = array();
				foreach ($visible_ids as $vid)
				{
					if (!isset($existing_dm_ids[$vid]))
					{
						$deleted_dm[] = $vid;
					}
				}
				$sync_events['deleted'] = $deleted_dm;
			}
			else
			{
				$target_type = ($topic_id > 0) ? 1 : 0;
				$visible_reactions = $this->manager->get_reactions_for_targets($target_type, $visible_ids);
			}
		}

		return new JsonResponse(array(
			'topic_id'          => $topic_id,
			'dm_user_id'        => $dm_user_id,
			'messages'          => $messages,
			'edited_messages'   => $sync_events['edited'],
			'deleted_ids'       => $sync_events['deleted'],
			'visible_reactions' => $visible_reactions,
			'online_count'      => $online['count'],
			'online_users'      => $online['users'],
			'typing_users'      => $this->manager->get_typing_users($topic_id, $dm_user_id),
			'user_status'       => $eff['status'],
			'status_remaining'  => ($eff['status'] !== 'online' && $eff['until'] > $now) ? ($eff['until'] - $now) : 0,
			'tokens'            => array(
				'post'   => $this->manager->build_ajax_token('isaac_sb_post'),
				'edit'   => $this->manager->build_ajax_token('isaac_sb_edit'),
				'delete' => $this->manager->build_ajax_token('isaac_sb_delete'),
				'status' => $this->manager->build_ajax_token('isaac_sb_status'),
				'react'  => $this->manager->build_ajax_token('isaac_sb_react'),
			),
		));
	}

	public function fetch_old($first_id)
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();

		$dm_user_id = $this->request->variable('dm_user_id', 0);
		$topic_id = 0;

		if ($dm_user_id > 0)
		{
			$partner = $this->resolve_dm_partner($dm_user_id);
			$dm_user_id = (int) $partner['user_id'];
			$rows = $this->query_dm_rows($dm_user_id, 0, (int) $first_id, 20, 'DESC');
			$messages = $this->manager->format_private_messages($rows, $dm_user_id);
		}
		else
		{
			$topic_row = $this->resolve_topic_room($this->request->variable('topic_id', 0));
			$topic_id = $topic_row ? (int) $topic_row['topic_id'] : 0;

			if ($topic_id > 0)
			{
				$sql_ary = array(
					'SELECT'   => 'p.post_id, p.topic_id, p.forum_id, p.poster_id, p.post_time, p.post_username, p.post_text, p.bbcode_uid, p.bbcode_bitfield, p.enable_bbcode, p.enable_smilies, p.enable_magic_url, p.post_edit_locked, t.topic_status, t.topic_last_post_id, f.forum_status, u.username, u.user_colour, u.user_avatar, u.user_avatar_type, u.user_avatar_width, u.user_avatar_height',
					'FROM'     => array(
						POSTS_TABLE  => 'p',
						TOPICS_TABLE => 't',
						FORUMS_TABLE => 'f',
						USERS_TABLE  => 'u',
					),
					'WHERE'    => 'p.topic_id = ' . (int) $topic_id . '
						AND p.post_visibility = ' . ITEM_APPROVED . '
						AND p.post_id < ' . (int) $first_id . '
						AND t.topic_id = p.topic_id
						AND f.forum_id = p.forum_id
						AND u.user_id = p.poster_id',
					'ORDER_BY' => 'p.post_time DESC, p.post_id DESC',
				);
				$sql = $this->db->sql_build_query('SELECT', $sql_ary);
				$result = $this->db->sql_query_limit($sql, 20);
				$rows = $this->db->sql_fetchrowset($result);
				$this->db->sql_freeresult($result);

				$messages = $this->manager->format_topic_posts($rows);
			}
			else
			{
				$sql_ary = array(
					'SELECT'   => 's.*, u.user_id, u.username, u.user_colour, u.user_avatar, u.user_avatar_type, u.user_avatar_width, u.user_avatar_height',
					'FROM'     => array(
						$this->manager->get_messages_table() => 's',
						USERS_TABLE                          => 'u',
					),
					'WHERE'    => 'u.user_id = s.user_id AND s.msg_id < ' . (int) $first_id,
					'ORDER_BY' => 's.created_at DESC, s.msg_id DESC',
				);
				$sql = $this->db->sql_build_query('SELECT', $sql_ary);
				$result = $this->db->sql_query_limit($sql, 20);
				$rows = $this->db->sql_fetchrowset($result);
				$this->db->sql_freeresult($result);

				$messages = $this->manager->format_messages($rows);
			}
		}

		return new JsonResponse(array(
			'topic_id'   => $topic_id,
			'dm_user_id' => $dm_user_id,
			'messages'   => $messages,
		));
	}

	public function fetch_topics($forum_id)
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();

		$forum_id = (int) $forum_id;
		if ($forum_id <= 0 || !$this->auth->acl_get('f_read', $forum_id) || !$this->forum_password_ok($forum_id))
		{
			return new JsonResponse(array(
				'forum_id' => $forum_id,
				'topics'   => array(),
			));
		}

		$icons = array();
		$sql_icons = 'SELECT icons_id, icons_url
			FROM ' . ICONS_TABLE;
		$res_icons = $this->db->sql_query($sql_icons);
		while ($i_row = $this->db->sql_fetchrow($res_icons))
		{
			$icons[(int) $i_row['icons_id']] = (string) $i_row['icons_url'];
		}
		$this->db->sql_freeresult($res_icons);

		$icons_base_url = generate_board_url() . '/' . $this->config['icons_path'] . '/';

		$sql = 'SELECT topic_id, topic_title, icon_id, topic_time, topic_poster, topic_first_poster_name, topic_first_poster_colour, topic_last_post_time
			FROM ' . TOPICS_TABLE . '
			WHERE forum_id = ' . (int) $forum_id . '
				AND topic_visibility = ' . ITEM_APPROVED . '
				AND topic_moved_id = 0
			ORDER BY topic_type DESC, topic_last_post_time DESC';
		$result = $this->db->sql_query_limit($sql, 50);

		$topics = array();
		while ($row = $this->db->sql_fetchrow($result))
		{
			$icon_id = (int) $row['icon_id'];
			$icon_url = ($icon_id > 0 && isset($icons[$icon_id]))
				? ($icons_base_url . $icons[$icon_id])
				: '';

			$author_html = get_username_string(
				'full',
				(int) $row['topic_poster'],
				(string) $row['topic_first_poster_name'],
				(string) $row['topic_first_poster_colour'],
				(string) $row['topic_first_poster_name']
			);

			$date_str = $this->user->format_date((int) $row['topic_time'], 'l d.m.Y H:i');
			$meta_html = $this->language->lang('POST_BY_AUTHOR') . ' ' . $author_html . ' &raquo; ' . $date_str;

			$topics[] = array(
				'id'        => (int) $row['topic_id'],
				'title'     => htmlspecialchars_decode(censor_text($row['topic_title']), ENT_COMPAT),
				'icon_url'  => $icon_url,
				'meta_html' => $meta_html,
			);
		}
		$this->db->sql_freeresult($result);

		return new JsonResponse(array(
			'forum_id' => $forum_id,
			'topics'   => $topics,
		));
	}

	public function fetch_profile($user_id)
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();

		$profile = $this->manager->get_user_profile_card((int) $user_id, $this->root_path, $this->php_ext);
		if (!$profile)
		{
			throw new http_exception(404, 'NO_USER');
		}

		return new JsonResponse(array(
			'status'  => 'ok',
			'profile' => $profile,
		));
	}

	public function mention_search()
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();

		$q = trim($this->request->variable('q', '', true));
		$dm_only = (bool) $this->request->variable('dm', 0);
		$current_uid = (int) $this->user->data['user_id'];

		if ($q === '' || mb_strlen($q, 'UTF-8') > 40)
		{
			return new JsonResponse(array('users' => array()));
		}

		$clean_q = utf8_clean_string($q);
		if ($clean_q === '')
		{
			return new JsonResponse(array('users' => array()));
		}

		$where_extra = $dm_only
			? ' AND user_allow_pm = 1 AND user_type IN (' . USER_NORMAL . ', ' . USER_FOUNDER . ')'
			: ' AND user_type <> ' . USER_IGNORE;

		$sql = 'SELECT user_id, username, user_colour, user_avatar, user_avatar_type, user_avatar_width, user_avatar_height
			FROM ' . USERS_TABLE . '
			WHERE username_clean ' . $this->db->sql_like_expression($clean_q . $this->db->get_any_char()) . '
				AND user_id <> ' . (int) ANONYMOUS . '
				AND user_id <> ' . (int) $current_uid . $where_extra . '
			ORDER BY username_clean ASC';
		$result = $this->db->sql_query_limit($sql, 10);

		$users = array();
		while ($row = $this->db->sql_fetchrow($result))
		{
			$uid = (int) $row['user_id'];
			$avatar = phpbb_get_user_avatar(array(
				'avatar'        => $row['user_avatar'],
				'avatar_type'   => $row['user_avatar_type'],
				'avatar_width'  => $row['user_avatar_width'],
				'avatar_height' => $row['user_avatar_height'],
			));

			$users[] = array(
				'id'        => $uid,
				'username'  => htmlspecialchars_decode((string) $row['username'], ENT_COMPAT),
				'user_html' => get_username_string('no_profile', $uid, (string) $row['username'], (string) $row['user_colour']),
				'avatar'    => $avatar,
			);
		}
		$this->db->sql_freeresult($result);

		return new JsonResponse(array('users' => $users));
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

		$this->assert_valid_ajax_token('isaac_sb_post');

		$dm_user_id = $this->request->variable('dm_user_id', 0);
		$dm_partner = ($dm_user_id > 0) ? $this->resolve_dm_partner($dm_user_id) : null;
		$dm_user_id = $dm_partner ? (int) $dm_partner['user_id'] : 0;

		$topic_row = ($dm_user_id === 0) ? $this->resolve_topic_room($this->request->variable('topic_id', 0)) : null;
		$topic_id = $topic_row ? (int) $topic_row['topic_id'] : 0;

		$flood_interval = (int) ($this->config['isaac_sb_flood_interval'] ?? 3);
		if ($topic_row && !$this->auth->acl_get('f_ignoreflood', (int) $topic_row['forum_id']))
		{
			$flood_interval = max($flood_interval, (int) ($this->config['flood_interval'] ?? 0));
		}
		else if ($dm_user_id > 0 && !$this->auth->acl_get('u_ignoreflood'))
		{
			$flood_interval = max($flood_interval, (int) ($this->config['flood_interval'] ?? 0));
		}

		if ($flood_interval > 0 && !$this->auth->acl_get('m_isaac_sb_delete'))
		{
			$sql = 'SELECT MAX(created_at) AS last_time
				FROM ' . $this->manager->get_messages_table() . '
				WHERE user_id = ' . (int) $this->user->data['user_id'];
			$result = $this->db->sql_query($sql);
			$last_lobby_time = (int) $this->db->sql_fetchfield('last_time', false, $result);
			$this->db->sql_freeresult($result);

			$sql = 'SELECT MAX(post_time) AS last_post_time
				FROM ' . POSTS_TABLE . '
				WHERE poster_id = ' . (int) $this->user->data['user_id'];
			$result = $this->db->sql_query($sql);
			$last_post_time = (int) $this->db->sql_fetchfield('last_post_time', false, $result);
			$this->db->sql_freeresult($result);

			$last_time = max($last_lobby_time, $last_post_time);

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
		$decoded_len = mb_strlen(htmlspecialchars_decode($text, ENT_COMPAT), 'UTF-8');
		if ($max_length > 0 && $decoded_len > $max_length)
		{
			throw new http_exception(400, $this->language->lang('ISAAC_SB_TOO_LONG', $max_length));
		}

		$needs_approval = false;

		if ($dm_partner)
		{
			if (!function_exists('submit_pm'))
			{
				include($this->root_path . 'includes/functions_privmsgs.' . $this->php_ext);
			}
			if (!class_exists('parse_message'))
			{
				include($this->root_path . 'includes/message_parser.' . $this->php_ext);
			}

			$allow_bbcode = (bool) $this->auth->acl_get('u_isaac_sb_bbcode') && (bool) $this->auth->acl_get('u_pm_bbcode');
			$allow_smilies = (bool) $this->auth->acl_get('u_pm_smilies');
			$allow_urls = true;

			$message_parser = new \parse_message();
			$message_parser->message = $text;
			$message_parser->parse($allow_bbcode, $allow_urls, $allow_smilies, false, false, false, true, true, 'isaac_shoutbox');

			$subject = $this->language->lang('ISAAC_SB_DM_SUBJECT');
			$pm_data = array(
				'reply_from_root_level' => 0,
				'reply_from_msg_id'     => 0,
				'from_user_id'          => (int) $this->user->data['user_id'],
				'from_user_ip'          => (string) $this->user->ip,
				'from_username'         => (string) $this->user->data['username'],
				'enable_sig'            => (bool) $this->user->optionget('attachsig'),
				'enable_bbcode'         => $allow_bbcode,
				'enable_smilies'        => $allow_smilies,
				'enable_urls'           => $allow_urls,
				'enable_magic_url'      => $allow_urls,
				'icon_id'               => 0,
				'bbcode_bitfield'       => $message_parser->bbcode_bitfield,
				'bbcode_uid'            => $message_parser->bbcode_uid,
				'message'               => $message_parser->message,
				'attachment_data'       => array(),
				'filename_data'         => array(),
				'address_list'          => array('u' => array($dm_user_id => 'to')),
				'to_address'            => 'u_' . (int) $dm_user_id,
				'bcc_address'           => '',
			);

			$pm_msg_id = (int) submit_pm('post', $subject, $pm_data, false);
			if ($pm_msg_id > 0)
			{
				$sql_chk = 'SELECT msg_id
					FROM ' . PRIVMSGS_TO_TABLE . '
					WHERE msg_id = ' . $pm_msg_id . '
						AND user_id = ' . (int) $this->user->data['user_id'];
				$res_chk = $this->db->sql_query($sql_chk);
				$has_sender_row = (bool) $this->db->sql_fetchfield('msg_id');
				$this->db->sql_freeresult($res_chk);

				if (!$has_sender_row)
				{
					$sql_to = 'INSERT INTO ' . PRIVMSGS_TO_TABLE . ' ' . $this->db->sql_build_array('INSERT', array(
						'msg_id'       => $pm_msg_id,
						'user_id'      => (int) $this->user->data['user_id'],
						'author_id'    => (int) $this->user->data['user_id'],
						'pm_deleted'   => 0,
						'pm_new'       => 0,
						'pm_unread'    => 0,
						'pm_replied'   => 0,
						'pm_marked'    => 0,
						'pm_forwarded' => 0,
						'folder_id'    => PRIVMSGS_OUTBOX,
					));
					$this->db->sql_query($sql_to);
				}
			}
		}
		else if ($topic_row)
		{
			$forum_id = (int) $topic_row['forum_id'];
			$is_locked = ((int) $topic_row['topic_status'] === ITEM_LOCKED) || ((int) $topic_row['forum_status'] === ITEM_LOCKED);

			if (!$this->auth->acl_get('f_reply', $forum_id) || ($is_locked && !$this->auth->acl_get('m_lock', $forum_id)))
			{
				throw new http_exception(403, 'ISAAC_SB_NO_PERMISSION');
			}

			if (!function_exists('submit_post'))
			{
				include($this->root_path . 'includes/functions_posting.' . $this->php_ext);
			}
			if (!class_exists('parse_message'))
			{
				include($this->root_path . 'includes/message_parser.' . $this->php_ext);
			}

			$allow_bbcode = (bool) $this->auth->acl_get('u_isaac_sb_bbcode') && (bool) $this->auth->acl_get('f_bbcode', $forum_id);
			$allow_smilies = (bool) $this->auth->acl_get('f_smilies', $forum_id);
			$allow_urls = true;

			$message_parser = new \parse_message();
			$message_parser->message = $text;
			$message_parser->parse($allow_bbcode, $allow_urls, $allow_smilies, false, false, false, true, true, 'isaac_shoutbox');

			$subject = 'Re: ' . (string) $topic_row['topic_title'];
			$data = array(
				'topic_title'         => (string) $topic_row['topic_title'],
				'topic_first_post_id' => (int) $topic_row['topic_first_post_id'],
				'topic_last_post_id'  => (int) $topic_row['topic_last_post_id'],
				'topic_time_limit'    => (int) $topic_row['topic_time_limit'],
				'topic_attachment'    => (int) $topic_row['topic_attachment'],
				'post_id'             => 0,
				'topic_id'            => $topic_id,
				'forum_id'            => $forum_id,
				'icon_id'             => 0,
				'poster_id'           => (int) $this->user->data['user_id'],
				'enable_sig'          => (bool) $this->user->optionget('attachsig'),
				'enable_bbcode'       => $allow_bbcode,
				'enable_smilies'      => $allow_smilies,
				'enable_urls'         => $allow_urls,
				'enable_indexing'     => true,
				'message_md5'         => md5($message_parser->message),
				'post_time'           => time(),
				'post_edit_locked'    => 0,
				'post_subject'        => $subject,
				'message'             => $message_parser->message,
				'bbcode_bitfield'     => $message_parser->bbcode_bitfield,
				'bbcode_uid'          => $message_parser->bbcode_uid,
				'post_edit_reason'    => '',
				'topic_status'        => (int) $topic_row['topic_status'],
				'topic_type'          => (int) $topic_row['topic_type'],
				'topic_posters'       => '',
				'forum_parents'       => (string) $topic_row['forum_parents'],
				'forum_name'          => (string) $topic_row['forum_name'],
				'notify'              => false,
				'notify_set'          => false,
				'poster_ip'           => (string) $this->user->ip,
			);

			$poll = array();
			submit_post('reply', $subject, (string) $this->user->data['username'], (int) $topic_row['topic_type'], $poll, $data);

			if (!$this->auth->acl_get('f_noapprove', $forum_id) && !$this->auth->acl_get('m_approve', $forum_id))
			{
				$this->language->add_lang('posting');
				$needs_approval = true;
			}
			else
			{
				$rendered = $this->manager->render_single_message(
					$message_parser->message,
					$message_parser->bbcode_uid,
					$message_parser->bbcode_bitfield,
					(($allow_bbcode ? OPTION_FLAG_BBCODE : 0) + ($allow_smilies ? OPTION_FLAG_SMILIES : 0) + OPTION_FLAG_LINKS)
				);
				$mentioned_ids = $this->manager->extract_mentioned_user_ids($rendered);
				if (!empty($mentioned_ids))
				{
					$this->send_mention_notifications($mentioned_ids, (int) ($data['post_id'] ?? 0), $topic_id, (int) ($data['post_id'] ?? 0), (string) $topic_row['topic_title']);
				}
			}
		}
		else
		{
			$uid = $bitfield = $flags = '';
			$allow_bbcode = (bool) $this->auth->acl_get('u_isaac_sb_bbcode');
			generate_text_for_storage($text, $uid, $bitfield, $flags, $allow_bbcode, true, true, true, true, true, true, 'isaac_shoutbox');

			$sql_ary = array(
				'user_id'         => (int) $this->user->data['user_id'],
				'created_at'      => time(),
				'message_text'    => $text,
				'bbcode_uid'      => $uid,
				'bbcode_bitfield' => $bitfield,
				'bbcode_options'  => $flags,
			);

			$vars = array('sql_ary');
			extract($this->dispatcher->trigger_event('isaac.shoutbox.send_message_before', compact($vars)));

			$sql = 'INSERT INTO ' . $this->manager->get_messages_table() . ' ' . $this->db->sql_build_array('INSERT', $sql_ary);
			$this->db->sql_query($sql);
			$new_msg_id = (int) $this->db->sql_nextid();

			$rendered = $this->manager->render_single_message($text, $uid, $bitfield, $flags);
			$mentioned_ids = $this->manager->extract_mentioned_user_ids($rendered);
			if (!empty($mentioned_ids) && $new_msg_id > 0)
			{
				$this->send_mention_notifications($mentioned_ids, $new_msg_id, 0, 0, '');
			}
		}

		$this->manager->set_user_typing(
			(int) $this->user->data['user_id'],
			(string) $this->user->data['username'],
			false,
			$topic_id,
			$dm_user_id
		);

		$response = array(
			'status'         => 'ok',
			'topic_id'       => $topic_id,
			'dm_user_id'     => $dm_user_id,
			'needs_approval' => $needs_approval,
			'post_token'     => $this->manager->build_ajax_token('isaac_sb_post'),
		);

		if ($needs_approval)
		{
			$response['approval_message'] = $this->language->lang('POST_STORED_MOD');
		}

		return new JsonResponse($response);
	}

	public function edit_message()
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();
		$this->assert_ajax_request();
		$this->assert_valid_ajax_token('isaac_sb_edit');

		$msg_id = $this->request->variable('id', 0);
		$topic_id = $this->request->variable('topic_id', 0);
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
		$decoded_len = mb_strlen(htmlspecialchars_decode($new_text, ENT_COMPAT), 'UTF-8');
		if ($max_length > 0 && $decoded_len > $max_length)
		{
			throw new http_exception(400, $this->language->lang('ISAAC_SB_TOO_LONG', $max_length));
		}

		if ($topic_id > 0)
		{
			$post_row = $this->get_topic_post_row($msg_id, $topic_id);
			if (!$post_row)
			{
				throw new http_exception(404, 'ISAAC_SB_NOT_FOUND');
			}

			if (!$this->manager->can_edit_post($post_row))
			{
				throw new http_exception(403, 'ISAAC_SB_NO_PERMISSION');
			}

			$uid = $bitfield = $flags = '';
			$allow_bbcode = (bool) $post_row['enable_bbcode'];
			$allow_urls = (bool) $post_row['enable_magic_url'];
			$allow_smilies = (bool) $post_row['enable_smilies'];
			generate_text_for_storage($new_text, $uid, $bitfield, $flags, $allow_bbcode, $allow_urls, $allow_smilies, true, true, true, true, 'isaac_shoutbox');

			$sql_ary = array(
				'post_text'       => $new_text,
				'post_checksum'   => md5($new_text),
				'bbcode_uid'      => $uid,
				'bbcode_bitfield' => $bitfield,
				'post_edit_time'  => time(),
				'post_edit_user'  => (int) $this->user->data['user_id'],
				'post_edit_count' => (int) $post_row['post_edit_count'] + 1,
			);

			$sql = 'UPDATE ' . POSTS_TABLE . '
				SET ' . $this->db->sql_build_array('UPDATE', $sql_ary) . '
				WHERE post_id = ' . (int) $msg_id;
			$this->db->sql_query($sql);

			$this->update_search_index((int) $msg_id, (int) $post_row['forum_id'], (int) $post_row['poster_id'], (string) $post_row['post_subject'], $new_text);

			$raw_decoded = $new_text;
			decode_message($raw_decoded, $uid);
			$raw_decoded = htmlspecialchars_decode($raw_decoded, ENT_COMPAT);

			$rendered_html = $this->manager->render_single_message($new_text, $uid, $bitfield, $flags);
			$this->record_sync_event('edit', (int) $topic_id, (int) $msg_id, $rendered_html);

			return new JsonResponse(array(
				'status'  => 'ok',
				'id'      => (int) $msg_id,
				'message' => $rendered_html,
				'raw'     => $raw_decoded,
			));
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
		generate_text_for_storage($new_text, $uid, $bitfield, $flags, $allow_bbcode, true, true, true, true, true, true, 'isaac_shoutbox');

		$sql_ary = array(
			'message_text'    => $new_text,
			'bbcode_uid'      => $uid,
			'bbcode_bitfield' => $bitfield,
			'bbcode_options'  => $flags,
		);

		$sql = 'UPDATE ' . $this->manager->get_messages_table() . '
			SET ' . $this->db->sql_build_array('UPDATE', $sql_ary) . '
			WHERE msg_id = ' . (int) $msg_id;
		$this->db->sql_query($sql);

		$raw_decoded = $new_text;
		decode_message($raw_decoded, $uid);
		$raw_decoded = htmlspecialchars_decode($raw_decoded, ENT_COMPAT);

		$rendered_html = $this->manager->render_single_message($new_text, $uid, $bitfield, $flags);
		$this->record_sync_event('edit', 0, (int) $msg_id, $rendered_html);

		return new JsonResponse(array(
			'status'  => 'ok',
			'id'      => (int) $msg_id,
			'message' => $rendered_html,
			'raw'     => $raw_decoded,
		));
	}

	public function delete_message()
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();
		$this->assert_ajax_request();
		$this->assert_valid_ajax_token('isaac_sb_delete');

		$msg_id = $this->request->variable('id', 0);
		$topic_id = $this->request->variable('topic_id', 0);
		if ($msg_id <= 0)
		{
			throw new http_exception(400, 'ISAAC_SB_MISSING_ID');
		}

		if ($topic_id > 0)
		{
			$post_row = $this->get_topic_post_row($msg_id, $topic_id);
			if (!$post_row)
			{
				throw new http_exception(404, 'ISAAC_SB_NOT_FOUND');
			}

			if (!$this->manager->can_delete_post($post_row))
			{
				throw new http_exception(403, 'ISAAC_SB_NO_PERMISSION');
			}

			$forum_id = (int) $post_row['forum_id'];
			$can_hard_delete = $this->auth->acl_get('m_delete', $forum_id)
				|| ($this->auth->acl_get('f_delete', $forum_id) && (int) $post_row['poster_id'] === (int) $this->user->data['user_id']);

			if ($can_hard_delete)
			{
				if (!function_exists('delete_posts'))
				{
					include($this->root_path . 'includes/functions_admin.' . $this->php_ext);
				}
				delete_posts('post_id', array((int) $msg_id));
			}
			else
			{
				$this->content_visibility->set_post_visibility(
					ITEM_DELETED,
					(int) $msg_id,
					(int) $topic_id,
					$forum_id,
					(int) $this->user->data['user_id'],
					time(),
					'',
					((int) $post_row['topic_first_post_id'] === (int) $msg_id),
					((int) $post_row['topic_last_post_id'] === (int) $msg_id)
				);
			}

			$sql = 'DELETE FROM ' . $this->manager->get_reactions_table() . '
				WHERE target_type = 1
					AND target_id = ' . (int) $msg_id;
			$this->db->sql_query($sql);

			$this->record_sync_event('delete', (int) $topic_id, (int) $msg_id);

			return new JsonResponse(array('status' => 'ok', 'id' => (int) $msg_id));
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

		$sql = 'DELETE FROM ' . $this->manager->get_reactions_table() . '
			WHERE target_type = 0
				AND target_id = ' . (int) $msg_id;
		$this->db->sql_query($sql);

		$sql = 'DELETE FROM ' . $this->manager->get_messages_table() . '
			WHERE msg_id = ' . (int) $msg_id;
		$this->db->sql_query($sql);
		$this->record_sync_event('delete', 0, (int) $msg_id);

		return new JsonResponse(array('status' => 'ok', 'id' => (int) $msg_id));
	}

	public function toggle_reaction()
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();
		$this->assert_ajax_request();
		$this->assert_valid_ajax_token('isaac_sb_react');

		$uid = (int) $this->user->data['user_id'];
		if ($uid === ANONYMOUS || !empty($this->user->data['is_bot']))
		{
			throw new http_exception(403, 'ISAAC_SB_NO_PERMISSION');
		}

		$target_type = ($this->request->variable('target_type', 0) === 1) ? 1 : 0;
		$target_id = $this->request->variable('target_id', 0);
		$emoji = trim($this->request->variable('emoji', '', true));

		if ($target_id <= 0 || $emoji === '')
		{
			throw new http_exception(400, 'ISAAC_SB_MISSING_ID');
		}

		$allowed = $this->manager->get_allowed_reactions();
		if (!in_array($emoji, $allowed, true))
		{
			throw new http_exception(400, 'ISAAC_SB_INVALID_REACTION');
		}

		$emoji_hex = $this->manager->encode_emoji($emoji);
		if ($emoji_hex === '' || strlen($emoji_hex) > 64)
		{
			throw new http_exception(400, 'ISAAC_SB_INVALID_REACTION');
		}

		if ($target_type === 1)
		{
			$sql = 'SELECT p.post_id, p.forum_id
				FROM ' . POSTS_TABLE . ' p
				INNER JOIN ' . TOPICS_TABLE . ' t ON t.topic_id = p.topic_id
				WHERE p.post_id = ' . (int) $target_id . '
					AND p.post_visibility = ' . ITEM_APPROVED . '
					AND t.topic_visibility = ' . ITEM_APPROVED;
			$result = $this->db->sql_query($sql);
			$post = $this->db->sql_fetchrow($result);
			$this->db->sql_freeresult($result);

			if (!$post || !$this->auth->acl_get('f_read', (int) $post['forum_id']) || !$this->forum_password_ok((int) $post['forum_id']))
			{
				throw new http_exception(403, 'ISAAC_SB_NO_PERMISSION');
			}
		}
		else
		{
			if (!$this->manager->get_message($target_id))
			{
				throw new http_exception(404, 'ISAAC_SB_NOT_FOUND');
			}
		}

		$reactions_table = $this->manager->get_reactions_table();
		$sql = 'SELECT reaction_id
			FROM ' . $reactions_table . '
			WHERE target_type = ' . (int) $target_type . '
				AND target_id = ' . (int) $target_id . '
				AND user_id = ' . (int) $uid . "
				AND emoji = '" . $this->db->sql_escape($emoji_hex) . "'";
		$result = $this->db->sql_query($sql);
		$existing_id = (int) $this->db->sql_fetchfield('reaction_id');
		$this->db->sql_freeresult($result);

		if ($existing_id > 0)
		{
			$sql = 'DELETE FROM ' . $reactions_table . '
				WHERE reaction_id = ' . (int) $existing_id;
			$this->db->sql_query($sql);
		}
		else
		{
			$sql_ary = array(
				'target_type' => $target_type,
				'target_id'   => $target_id,
				'user_id'     => $uid,
				'emoji'       => $emoji_hex,
				'created_at'  => time(),
			);
			$sql = 'INSERT INTO ' . $reactions_table . ' ' . $this->db->sql_build_array('INSERT', $sql_ary);
			$this->db->sql_query($sql);
		}

		$map = $this->manager->get_reactions_for_targets($target_type, array($target_id));

		return new JsonResponse(array(
			'status'      => 'ok',
			'target_type' => $target_type,
			'target_id'   => $target_id,
			'reactions'   => $map[$target_id] ?? array(),
			'react_token' => $this->manager->build_ajax_token('isaac_sb_react'),
		));
	}

	public function fetch_dm_conversations()
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();

		$uid = (int) $this->user->data['user_id'];
		if ($uid === ANONYMOUS || !empty($this->user->data['is_bot']) || !$this->config['allow_privmsg'] || !$this->auth->acl_get('u_readpm'))
		{
			return new JsonResponse(array('conversations' => array()));
		}

		$sql = 'SELECT p.msg_id, p.author_id, p.message_time, pt.user_id AS box_user_id, pt.pm_unread
			FROM ' . PRIVMSGS_TO_TABLE . ' pt
			INNER JOIN ' . PRIVMSGS_TABLE . ' p ON p.msg_id = pt.msg_id
			WHERE pt.user_id = ' . (int) $uid . '
				AND pt.pm_deleted = 0
			ORDER BY p.message_time DESC, p.msg_id DESC';
		$result = $this->db->sql_query_limit($sql, 250);

		$partners = array();
		$msg_ids_sent = array();

		while ($row = $this->db->sql_fetchrow($result))
		{
			$author_id = (int) $row['author_id'];
			$msg_id = (int) $row['msg_id'];
			$msg_time = (int) $row['message_time'];
			$unread = !empty($row['pm_unread']);

			if ($author_id !== $uid && $author_id > 0 && $author_id !== ANONYMOUS)
			{
				if (!isset($partners[$author_id]))
				{
					$partners[$author_id] = array(
						'last_time' => $msg_time,
						'unread'    => $unread ? 1 : 0,
					);
				}
				else
				{
					if ($msg_time > $partners[$author_id]['last_time'])
					{
						$partners[$author_id]['last_time'] = $msg_time;
					}
					if ($unread)
					{
						$partners[$author_id]['unread']++;
					}
				}
			}
			else if ($author_id === $uid)
			{
				$msg_ids_sent[$msg_id] = $msg_time;
			}
		}
		$this->db->sql_freeresult($result);

		if (!empty($msg_ids_sent))
		{
			$sql_recip = 'SELECT msg_id, user_id
				FROM ' . PRIVMSGS_TO_TABLE . '
				WHERE ' . $this->db->sql_in_set('msg_id', array_keys($msg_ids_sent)) . '
					AND user_id <> ' . (int) $uid . '
					AND author_id = ' . (int) $uid;
			$res_recip = $this->db->sql_query($sql_recip);
			while ($r_row = $this->db->sql_fetchrow($res_recip))
			{
				$rid = (int) $r_row['user_id'];
				$mid = (int) $r_row['msg_id'];
				$mtime = $msg_ids_sent[$mid] ?? 0;
				if ($rid > 0 && $rid !== ANONYMOUS)
				{
					if (!isset($partners[$rid]))
					{
						$partners[$rid] = array(
							'last_time' => $mtime,
							'unread'    => 0,
						);
					}
					else if ($mtime > $partners[$rid]['last_time'])
					{
						$partners[$rid]['last_time'] = $mtime;
					}
				}
			}
			$this->db->sql_freeresult($res_recip);
		}

		if (empty($partners))
		{
			return new JsonResponse(array('conversations' => array()));
		}

		uasort($partners, function ($a, $b)
		{
			return $b['last_time'] <=> $a['last_time'];
		});
		$partners = array_slice($partners, 0, 20, true);

		$sql_users = 'SELECT user_id, username, user_colour, user_avatar, user_avatar_type, user_avatar_width, user_avatar_height
			FROM ' . USERS_TABLE . '
			WHERE ' . $this->db->sql_in_set('user_id', array_keys($partners)) . '
				AND user_type IN (' . USER_NORMAL . ', ' . USER_FOUNDER . ')';
		$res_users = $this->db->sql_query($sql_users);

		$user_rows = array();
		while ($u_row = $this->db->sql_fetchrow($res_users))
		{
			$user_rows[(int) $u_row['user_id']] = $u_row;
		}
		$this->db->sql_freeresult($res_users);

		$conversations = array();
		foreach ($partners as $pid => $meta)
		{
			if (!isset($user_rows[$pid]))
			{
				continue;
			}
			$u_row = $user_rows[$pid];
			$avatar = phpbb_get_user_avatar(array(
				'avatar'        => $u_row['user_avatar'],
				'avatar_type'   => $u_row['user_avatar_type'],
				'avatar_width'  => $u_row['user_avatar_width'],
				'avatar_height' => $u_row['user_avatar_height'],
			));

			$conversations[] = array(
				'user_id'   => $pid,
				'username'  => htmlspecialchars_decode((string) $u_row['username'], ENT_COMPAT),
				'user_html' => get_username_string('no_profile', $pid, (string) $u_row['username'], (string) $u_row['user_colour']),
				'avatar'    => $avatar,
				'unread'    => (int) $meta['unread'],
			);
		}

		return new JsonResponse(array('conversations' => $conversations));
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

		$smilies = array();
		$seen = array();
		$base_url = generate_board_url() . '/' . $this->config['smilies_path'] . '/';

		while ($row = $this->db->sql_fetchrow($result))
		{
			if (isset($seen[$row['smiley_url']]))
			{
				continue;
			}
			$seen[$row['smiley_url']] = true;

			$smilies[] = array(
				'code'    => $row['code'],
				'emotion' => $row['emotion'],
				'url'     => $base_url . $row['smiley_url'],
				'width'   => (int) $row['smiley_width'],
				'height'  => (int) $row['smiley_height'],
			);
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

		$this->assert_valid_ajax_token('isaac_sb_status');

		$status = $this->request->variable('status', 'online');
		if (!in_array($status, array('online', 'idle', 'dnd', 'invisible'), true))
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

		if ($saved_status === 'invisible')
		{
			$this->manager->set_user_typing($uid, (string) $this->user->data['username'], false, 0, 0);
		}

		$online = $this->manager->get_online_users();
		$new_status_key = $this->manager->build_ajax_token('isaac_sb_status');

		return new JsonResponse(array(
			'status'           => 'ok',
			'user_status'      => $saved_status,
			'status_remaining' => ($saved_status !== 'online' && $until > $now) ? ($until - $now) : 0,
			'status_time'      => $new_status_key['creation_time'],
			'status_token'     => $new_status_key['form_token'],
			'online_count'     => $online['count'],
			'online_users'     => $online['users'],
		));
	}

	public function update_typing()
	{
		$this->language->add_lang('shoutbox', 'isaac/shoutbox');
		$this->assert_can_view();
		$this->assert_ajax_request();

		$uid = (int) $this->user->data['user_id'];
		if ($uid === ANONYMOUS || !empty($this->user->data['is_bot']) || !$this->auth->acl_get('u_isaac_sb_post'))
		{
			return new JsonResponse(array('status' => 'ignored'));
		}

		$dm_user_id = $this->request->variable('dm_user_id', 0);
		$topic_id = 0;
		if ($dm_user_id > 0)
		{
			$partner = $this->resolve_dm_partner($dm_user_id);
			$dm_user_id = (int) $partner['user_id'];
		}
		else
		{
			$topic_row = $this->resolve_topic_room($this->request->variable('topic_id', 0));
			$topic_id = $topic_row ? (int) $topic_row['topic_id'] : 0;
		}

		$is_typing = (bool) $this->request->variable('typing', 1);
		$this->manager->set_user_typing($uid, (string) $this->user->data['username'], $is_typing, $topic_id, $dm_user_id);

		return new JsonResponse(array('status' => 'ok'));
	}

	protected function send_mention_notifications(array $mentioned_ids, $item_id, $topic_id, $post_id, $topic_title)
	{
		$sender_id = (int) $this->user->data['user_id'];
		if ($sender_id === ANONYMOUS || !empty($this->user->data['is_bot']))
		{
			return;
		}

		$filtered = array();
		foreach ($mentioned_ids as $uid)
		{
			$uid = (int) $uid;
			if ($uid > 0 && $uid !== ANONYMOUS && $uid !== $sender_id)
			{
				$filtered[$uid] = $uid;
			}
		}

		if (empty($filtered))
		{
			return;
		}

		$this->notification_manager->add_notifications(
			'isaac.shoutbox.notification.type.mention',
			array(
				'item_id'     => (int) $item_id,
				'sender_id'   => $sender_id,
				'topic_id'    => (int) $topic_id,
				'post_id'     => (int) $post_id,
				'topic_title' => (string) $topic_title,
				'user_ids'    => array_values($filtered),
			)
		);
	}

	protected function record_sync_event($type, $topic_id, $msg_id, $html = '')
	{
		$now = time();
		$events = $this->cache->get('_isaac_sb_sync');
		$events = is_array($events) ? $events : array();

		$filtered = array();
		foreach ($events as $ev)
		{
			if (is_array($ev) && !empty($ev['expires']) && (int) $ev['expires'] > $now)
			{
				$filtered[] = $ev;
			}
		}

		$filtered[] = array(
			'type'     => (string) $type,
			'topic_id' => (int) $topic_id,
			'id'       => (int) $msg_id,
			'message'  => (string) $html,
			'expires'  => $now + 90,
		);

		if (count($filtered) > 60)
		{
			$filtered = array_slice($filtered, -60);
		}

		$this->cache->put('_isaac_sb_sync', $filtered, 90);
	}

	protected function get_recent_sync_events($topic_id, $dm_user_id = 0)
	{
		$edited = array();
		$deleted = array();

		if ((int) $dm_user_id > 0)
		{
			return array('edited' => $edited, 'deleted' => $deleted);
		}

		$now = time();
		$events = $this->cache->get('_isaac_sb_sync');
		if (!is_array($events) || empty($events))
		{
			return array('edited' => $edited, 'deleted' => $deleted);
		}

		$topic_id = (int) $topic_id;
		foreach ($events as $ev)
		{
			if (!is_array($ev) || empty($ev['expires']) || (int) $ev['expires'] <= $now)
			{
				continue;
			}
			if ((int) ($ev['topic_id'] ?? 0) !== $topic_id)
			{
				continue;
			}
			$id = (int) ($ev['id'] ?? 0);
			if ($id <= 0)
			{
				continue;
			}
			if (($ev['type'] ?? '') === 'delete')
			{
				$deleted[$id] = $id;
				unset($edited[$id]);
			}
			else if (($ev['type'] ?? '') === 'edit' && !isset($deleted[$id]))
			{
				$edited[$id] = array(
					'id'      => $id,
					'message' => (string) ($ev['message'] ?? ''),
				);
			}
		}

		return array(
			'edited'  => array_values($edited),
			'deleted' => array_values($deleted),
		);
	}

	protected function resolve_dm_partner($partner_id)
	{
		$partner_id = (int) $partner_id;
		$current_uid = (int) $this->user->data['user_id'];

		if ($current_uid === ANONYMOUS
			|| !empty($this->user->data['is_bot'])
			|| !$this->config['allow_privmsg']
			|| !$this->auth->acl_get('u_sendpm')
			|| !$this->auth->acl_get('u_readpm')
			|| $partner_id <= 0
			|| $partner_id === ANONYMOUS
			|| $partner_id === $current_uid)
		{
			throw new http_exception(403, 'ISAAC_SB_NO_PERMISSION');
		}

		$sql = 'SELECT user_id, username, user_type, user_allow_pm
			FROM ' . USERS_TABLE . '
			WHERE user_id = ' . (int) $partner_id;
		$result = $this->db->sql_query($sql);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		if (!$row || empty($row['user_allow_pm']) || !in_array((int) $row['user_type'], array(USER_NORMAL, USER_FOUNDER), true))
		{
			throw new http_exception(404, 'NO_USER');
		}

		$sql_foe = 'SELECT foe
			FROM ' . ZEBRA_TABLE . '
			WHERE user_id = ' . (int) $partner_id . '
				AND zebra_id = ' . (int) $current_uid . '
				AND foe = 1';
		$res_foe = $this->db->sql_query($sql_foe);
		$is_foe = (bool) $this->db->sql_fetchfield('foe');
		$this->db->sql_freeresult($res_foe);

		if ($is_foe && !$this->auth->acl_get('a_') && !$this->auth->acl_get('m_'))
		{
			throw new http_exception(403, 'ISAAC_SB_NO_PERMISSION');
		}

		return $row;
	}

	protected function query_dm_rows($partner_id, $after_id, $before_id, $limit, $order_dir)
	{
		$current_uid = (int) $this->user->data['user_id'];
		$partner_id = (int) $partner_id;
		$order_dir = ($order_dir === 'ASC') ? 'ASC' : 'DESC';

		$where_id = '';
		if ((int) $after_id > 0)
		{
			$where_id = ' AND p.msg_id > ' . (int) $after_id;
		}
		else if ((int) $before_id > 0)
		{
			$where_id = ' AND p.msg_id < ' . (int) $before_id;
		}

		$sql = 'SELECT DISTINCT p.msg_id, p.author_id, p.message_time, p.message_text, p.bbcode_uid, p.bbcode_bitfield, p.enable_bbcode, p.enable_smilies, p.enable_magic_url, u.username, u.user_colour, u.user_avatar, u.user_avatar_type, u.user_avatar_width, u.user_avatar_height
			FROM ' . PRIVMSGS_TABLE . ' p
			INNER JOIN ' . PRIVMSGS_TO_TABLE . ' pt ON pt.msg_id = p.msg_id
			INNER JOIN ' . USERS_TABLE . ' u ON u.user_id = p.author_id
			WHERE ((p.author_id = ' . (int) $current_uid . ' AND pt.user_id = ' . (int) $partner_id . ' AND pt.author_id = ' . (int) $current_uid . ')
				OR (p.author_id = ' . (int) $partner_id . ' AND pt.user_id = ' . (int) $current_uid . ' AND pt.author_id = ' . (int) $partner_id . ' AND pt.pm_deleted = 0))' . $where_id . '
			ORDER BY p.message_time ' . $order_dir . ', p.msg_id ' . $order_dir;
		$result = $this->db->sql_query_limit($sql, (int) $limit);
		$rows = $this->db->sql_fetchrowset($result);
		$this->db->sql_freeresult($result);

		return $rows;
	}

	protected function mark_dm_as_read($partner_id)
	{
		$current_uid = (int) $this->user->data['user_id'];
		$partner_id = (int) $partner_id;

		$sql = 'SELECT msg_id
			FROM ' . PRIVMSGS_TO_TABLE . '
			WHERE user_id = ' . (int) $current_uid . '
				AND author_id = ' . (int) $partner_id . '
				AND pm_unread = 1
				AND pm_deleted = 0';
		$result = $this->db->sql_query($sql);
		$unread_ids = array();
		while ($row = $this->db->sql_fetchrow($result))
		{
			$unread_ids[] = (int) $row['msg_id'];
		}
		$this->db->sql_freeresult($result);

		if (empty($unread_ids))
		{
			return;
		}

		$sql = 'UPDATE ' . PRIVMSGS_TO_TABLE . '
			SET pm_unread = 0
			WHERE user_id = ' . (int) $current_uid . '
				AND ' . $this->db->sql_in_set('msg_id', $unread_ids);
		$this->db->sql_query($sql);

		$count_read = count($unread_ids);
		$sql = 'UPDATE ' . USERS_TABLE . '
			SET user_unread_privmsg = CASE WHEN user_unread_privmsg >= ' . (int) $count_read . ' THEN user_unread_privmsg - ' . (int) $count_read . ' ELSE 0 END
			WHERE user_id = ' . (int) $current_uid;
		$this->db->sql_query($sql);

		$this->notification_manager->mark_notifications(
			'notification.type.pm',
			$unread_ids,
			$current_uid
		);
	}

	protected function forum_password_ok($forum_id)
	{
		$sql = 'SELECT forum_password
			FROM ' . FORUMS_TABLE . '
			WHERE forum_id = ' . (int) $forum_id;
		$result = $this->db->sql_query($sql);
		$password = (string) $this->db->sql_fetchfield('forum_password');
		$this->db->sql_freeresult($result);

		if ($password === '')
		{
			return true;
		}

		$sql = 'SELECT forum_id
			FROM ' . FORUMS_ACCESS_TABLE . '
			WHERE forum_id = ' . (int) $forum_id . '
				AND user_id = ' . (int) $this->user->data['user_id'] . "
				AND session_id = '" . $this->db->sql_escape($this->user->session_id) . "'";
		$result = $this->db->sql_query($sql);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		return (bool) $row;
	}

	protected function resolve_topic_room($topic_id)
	{
		$topic_id = (int) $topic_id;
		if ($topic_id <= 0)
		{
			return null;
		}

		$sql = 'SELECT t.*, f.forum_status, f.forum_parents, f.forum_name
			FROM ' . TOPICS_TABLE . ' t
			INNER JOIN ' . FORUMS_TABLE . ' f ON f.forum_id = t.forum_id
			WHERE t.topic_id = ' . (int) $topic_id . '
				AND t.topic_visibility = ' . ITEM_APPROVED . '
				AND t.topic_moved_id = 0';
		$result = $this->db->sql_query($sql);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		if (!$row || !$this->auth->acl_get('f_read', (int) $row['forum_id']) || !$this->forum_password_ok((int) $row['forum_id']))
		{
			throw new http_exception(403, 'ISAAC_SB_TOPIC_NOT_FOUND');
		}

		return $row;
	}

	protected function get_topic_post_row($post_id, $topic_id)
	{
		$sql = 'SELECT p.*, t.topic_status, t.topic_first_post_id, t.topic_last_post_id, f.forum_status
			FROM ' . POSTS_TABLE . ' p
			INNER JOIN ' . TOPICS_TABLE . ' t ON t.topic_id = p.topic_id
			INNER JOIN ' . FORUMS_TABLE . ' f ON f.forum_id = p.forum_id
			WHERE p.post_id = ' . (int) $post_id . '
				AND p.topic_id = ' . (int) $topic_id . '
				AND p.post_visibility = ' . ITEM_APPROVED;
		$result = $this->db->sql_query($sql);
		$row = $this->db->sql_fetchrow($result);
		$this->db->sql_freeresult($result);

		if (!$row || !$this->auth->acl_get('f_read', (int) $row['forum_id']) || !$this->forum_password_ok((int) $row['forum_id']))
		{
			return null;
		}

		return $row;
	}

	protected function update_search_index($post_id, $forum_id, $poster_id, $subject, $message)
	{
		if (empty($this->config['search_type']))
		{
			return;
		}

		$search_type = (string) $this->config['search_type'];
		if (class_exists($search_type))
		{
			$error = false;
			$search = new $search_type($error, $this->root_path, $this->php_ext, $this->auth, $this->config, $this->db, $this->user, $this->dispatcher);
			if (!$error && method_exists($search, 'index'))
			{
				$search->index('edit', (int) $post_id, $message, $subject, (int) $poster_id, (int) $forum_id);
			}
		}
	}

	protected function assert_valid_ajax_token($form_name)
	{
		$creation_time = abs($this->request->variable('creation_time', 0));
		$token = $this->request->variable('form_token', '');
		$timespan = (int) ($this->config['form_token_lifetime'] ?? 7200);
		$now = time();

		if ($creation_time <= 0 || $token === '')
		{
			throw new http_exception(403, 'FORM_INVALID');
		}

		if ($timespan !== -1 && ($creation_time <= ($now - $timespan) || $creation_time > ($now + 5)))
		{
			throw new http_exception(403, 'FORM_INVALID');
		}

		$token_sid = ($this->user->data['user_id'] == ANONYMOUS && !empty($this->config['form_token_sid_guests'])) ? $this->user->session_id : '';
		$expected = sha1($creation_time . $this->user->data['user_form_salt'] . $form_name . $token_sid);

		if (!hash_equals($expected, $token))
		{
			throw new http_exception(403, 'FORM_INVALID');
		}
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
