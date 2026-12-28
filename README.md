# Isaac Shoutbox

A real-time AJAX shoutbox extension for phpBB 3.3.x with topic rooms, user profile popovers, online user presence, typing indicators, BBCode & smilies support, inline editing/deletion, dedicated full-page and mobile views, and automatic pruning.

## Features

- **Real-Time Live Chat**: Smooth AJAX polling without page reloads, automatic scroll-to-bottom, and infinite scroll upward for message history.
- **Topic Rooms**: Switch seamlessly between the main board index Lobby and live topic chat rooms.
- **User Profile Cards**: Hover (desktop) or tap (mobile) on any user's avatar or username to view their rank, post count, join date, profile link, and private message link.
- **Online Users & Presence**: Live sidebar grouping Administrators, Global Moderators, Bots, and Online users with status indicators (Online, Idle, Do Not Disturb, Invisible) and timed status durations.
- **BBCode & Smilies**: Quick-insert toolbar for board BBCode tags and clickable smilies loaded directly from your board's smiley database.
- **Mentions & Notifications**: One-click `@username` mention buttons, highlighted mentions, optional sound alerts (automatically muted in Do Not Disturb mode), and unread count in the browser tab title.
- **Inline Edit & Delete**: Users and moderators with the appropriate permissions can edit or delete messages directly inside the chat stream with real-time sync for all connected users.
- **Responsive & Mobile Fullscreen View**: Dedicated mobile page (`/shoutbox/mobile`) with fullscreen support, resizable sidebars on desktop, and full RTL/LTR support.
- **ACP Settings & Automatic Pruning**: Configure index position (top/bottom), chat height, refresh interval, anti-flood delay, maximum message length, default date format, and scheduled cron pruning.

## Requirements

- phpBB `3.3.20` or higher (`< 4.0.0@dev`)
- PHP `7.2.0` or higher

## Installation

1. Download or clone the extension files.
2. Upload the extension to `ext/isaac/shoutbox/` in your phpBB board root directory.
3. Navigate to **ACP -> Customise -> Manage extensions**.
4. Find **Isaac Shoutbox** under *Disabled Extensions* and click **Enable**.

## Configuration & Permissions

1. **Extension Settings**: Navigate to **ACP -> Extensions -> Isaac Shoutbox -> Shoutbox Settings** to customize display options, refresh interval, flood protection, and message pruning.
2. **Permissions**: By default, standard and full user roles receive view/post permissions, and global moderator roles receive moderation permissions. To customize permissions for Guests or specific groups, navigate to **ACP -> Permissions -> Group permissions** (or **User permissions**), select the target group, and look under the **Misc** tab (`Can view shoutbox`, `Can post messages in shoutbox`, etc.).
3. **Personal Date Format**: Registered users can choose their own shoutbox date format under **UCP -> Board preferences -> Edit global settings**.

## License

[GNU General Public License v2](http://opensource.org/licenses/GPL-2.0)
