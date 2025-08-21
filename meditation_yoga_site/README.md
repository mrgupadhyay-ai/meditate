
# Meditation (Yoga) System — PHP + MySQL

A functional, module-based web app aligned with the project synopsis: user auth, guided sessions, content library, community forum, and habit tracking.

## Quick Setup (XAMPP)

1. Start Apache & MySQL in XAMPP.
2. Create database: `meditation_db`.
3. Import `schema.sql` into the database (via phpMyAdmin).
4. Copy this folder `meditation_yoga_site` into `htdocs` (Windows) or web root.
5. Visit: `http://localhost/meditation_yoga_site/`

### Admin Login
- Email: `admin@example.com`
- Password: `admin123`
- Admin panel: `http://localhost/meditation_yoga_site/admin/`

## Folders
- `auth/` — Register, login, logout
- `admin/` — Manage sessions and library
- `assets/` — CSS/JS
- Core pages: `index.php`, `dashboard.php`, `sessions.php`, `session_view.php`, `content.php`, `forum.php`, `track.php`

## Notes
- Uses prepared statements & password hashing.
- YouTube embed URLs used for demo sessions. Replace with your own videos/audio.
- Minimal Bootstrap for responsiveness.
