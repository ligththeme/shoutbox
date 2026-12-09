# Shoutbox for phpBB 3.3

A modern, real-time, AJAX-powered Shoutbox extension for phpBB 3.3+, featuring a Discord-inspired online users sidebar, custom presence statuses with timed auto-expiry and live countdown, inline message editing, `@username` mentions, board smilies, and full RTLLTR support.

---

## Features

- Flexible Display Modes
  - Embedded directly on the board index page (configurable above or below the forum list).
  - Dedicated full-screen page (`shoutbox`) accessible from the navbar.
  - Pop-out standalone window mode.
- Discord-Style Online Sidebar
  - Automatically groups connected members into Administrators (gold crown), Global Moderators (purple shield), and Online members.
  - Displays circular user avatars with live status indicator badges in the bottom-right corner.
  - Toggleable visibility and a draggable sidebar resizer saved per user in `localStorage`.
- Custom Presence Statuses & Live Countdown
  - Choose between Online (green), Idle (orange), Do Not Disturb (red — automatically mutes sound notifications), and Invisible (gray — hides you from other users while keeping you visible to yourself).
  - Timed status durations (15 Minutes, 1 Hour, 8 Hours, 24 Hours, 3 Days, or Forever) with a live ticking countdown on the status button and automatic reversion to Online upon expiry.
- Rich Messaging Tools
  - Supports board smilies, basic BBCode (`[b]`, `[i]`, `[u]`, `[url]`), live character counter, and one-click `@username` mentions from messages or the sidebar.
  - Inline message editing and deletion with confirmation dialogs.
- Smart Auto-Refresh & Notifications
  - Lightweight AJAX polling with optional Web Audio sound alerts (muteable per user), unread message count in the browser tab title, and upward scrolling to load older history.
- ACP, UCP & Granular ACL Permissions
  - Full ACP configuration (index position, chat height, refresh interval, anti-flood delay, max message length, default date format, automatic daily cron pruning, and manual purge).
  - Custom per-user shoutbox date format in the UCP.
  - Separate user and moderator permissions for viewing, posting, mentioning, using BBCode, editing, and deleting messages.
- RTL & Multilingual Ready (11 Languages Included)
  - Native support for both LTR and RTL layouts, bundled out of the box with
    - English (`en`)
    - Hebrew (`he`)
    - Arabic (`ar`)
    - German (`de`)
    - Spanish (`es_x_tu`)
    - French (`fr`)
    - Indonesian (`id`)
    - Japanese (`ja`)
    - Portuguese (`pt`)
    - Russian (`ru`)
    - Simplified Chinese (`zh_cmn_hans`)

---

## Requirements

- phpBB 3.3.0 or higher
- PHP 7.2.0 or higher

---

## Installation

1. Download or clone the repository.
2. Copy the extension files into `ext/isaac/shoutbox` inside your phpBB root directory.
3. Log in to the Administration Control Panel (ACP) and go to Customise - Manage extensions.
4. Locate Shoutbox under Disabled Extensions and click Enable.
5. Configure your settings under ACP - Extensions - Shoutbox - Shoutbox Settings.

---

## Uninstallation

1. Navigate to ACP - Customise - Manage extensions.
2. Click Disable next to Shoutbox.
3. Click Delete data to cleanly remove all database tables, user columns, permissions, and configuration entries.
4. Delete the `ext/isaac/shoutbox` directory from your server.

---

## License

[GNU General Public License v2 (GPL-2.0)](license.txt)
