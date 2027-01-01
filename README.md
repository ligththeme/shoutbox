# Isaac Shoutbox

A real-time AJAX shoutbox extension for phpBB 3.3.x featuring topic rooms, live direct messages, two-way emoji reactions, `@username` autocomplete with native phpBB bell notifications, user profile popovers, online presence, typing indicators, BBCode & smilies support, inline editing/quoting/deletion, dedicated full-page and mobile views, and automatic pruning.

## Features

- **Real-Time Live Chat**: Smooth AJAX polling without page reloads, automatic background tab pause (`visibilitychange`), automatic scroll-to-bottom, and infinite scroll upward for message history.
- **Topic Rooms**: Switch seamlessly between the main board index Lobby and live topic chat rooms.
- **Live Direct Messages (DMs)**: Private real-time conversations inside the shoutbox sidebar, fully synchronized (sending, receiving, read status, and deletion) with phpBB's native Private Messaging system.
- **Emoji Reactions**: Real-time, two-way Unicode emoji reactions synced between shoutbox messages and forum topic posts (`viewtopic`), with customizable reaction emojis in the ACP.
- **@Mention Autocomplete & Bell Notifications**: Type `@` above the input bar for instant username autocomplete, one-click `@username` mention buttons, highlighted mentions, and native phpBB bell notifications when mentioned.
- **User Profile Cards**: Hover (desktop) or tap (mobile) on any user's avatar or username (in chat, online list, or DM list) to view their rank, post count, join date, profile link, PM link, and quick Live Chat button.
- **Online Users & Presence**: Cached live sidebar grouping Administrators, Global Moderators, Bots, and Online users by priority, with status indicators (Online, Idle, Do Not Disturb, Invisible), timed status durations, and configurable display limits.
- **BBCode, Smilies & Quick Quote**: Quick-insert toolbar for board BBCode tags, clickable board smilies, and one-click message quoting.
- **Inline Edit & Delete**: Users and moderators with the appropriate permissions can edit or delete messages directly inside the chat stream with real-time sync for all connected users.
- **Responsive & Mobile Fullscreen View**: Dedicated mobile page (`/shoutbox/mobile`) with fullscreen support, resizable sidebars on desktop, and full RTL/LTR support.
- **ACP Settings & Automatic Pruning**: Configure index position (top, bottom, or hidden), chat height (`350–850px`), refresh interval, displayed online users limit, allowed reaction emojis, anti-flood delay, maximum message length, default date format, and scheduled cron pruning.

## Requirements

- phpBB `3.3.0` or higher (`< 4.0.0@dev`)
- PHP `7.2.0` or higher (`< 8.4.0`)

## Installation

1. Download or clone the extension files.
2. Upload the extension to `ext/isaac/shoutbox/` in your phpBB board root directory.
3. Navigate to **ACP -> Customise -> Manage extensions**.
4. Find **Shoutbox** under *Disabled Extensions* and click **Enable**.

## Configuration & Permissions

1. **Extension Settings**: Navigate to **ACP -> Extensions -> Shoutbox -> Shoutbox Settings** to customize display options, refresh interval, online list limit, reaction emojis, flood protection, and message pruning.
2. **Permissions**: By default, standard and full user roles receive view/post permissions, and global moderator roles receive moderation permissions. To customize permissions for Guests or specific groups, navigate to **ACP -> Permissions -> Group permissions** (or **User permissions**), select the target group, and look under the **Misc** tab (`Can view shoutbox`, `Can post messages in shoutbox`, etc.).
3. **Personal Date Format**: Registered users can choose their own shoutbox date format under **UCP -> Board preferences -> Edit global settings**.

## License

[GNU General Public License v2](http://opensource.org/licenses/GPL-2.0)
