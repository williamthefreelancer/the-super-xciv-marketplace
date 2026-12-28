# The Super Ninety Four — Web App Platform

Invitation-only hospitality marketplace platform. WordPress headless backend + Nuxt 4 frontend, deployed with Docker Compose.

## Architecture

| Service | Port | Purpose |
|---------|------|---------|
| WordPress | 8080 | Headless CMS + WooCommerce + WPGraphQL |
| MariaDB | 3306 | WordPress database |
| Nuxt Frontend | 3000 | Marketplace frontend (Vue 3) |

## Repo Layout

```
frontend/                 # Nuxt 4 marketplace app
wp-content/
  themes/
    the-super-ninety-four-web-app-platform/  # WordPress theme
  plugins/
    super-ninety-four/                        # Custom WordPress plugin
.github/
  workflows/
    docker-compose.yml                        # CI: build + verify stack
docker-compose.yml                              # Local dev stack
.gitignore                                      # Excludes WP core, vendor, build outputs
```

## WP Admin Credentials (Docker defaults)

- **Site:** `http://localhost:8080`
- **Admin:** `http://localhost:8080/wp-admin`
- **User:** `suprxcivmarketplace`
- **Email:** `william@superninetyfour.com`
- **Password:** set via `WP_ADMIN_PASSWORD` env var (default in `docker-compose.yml`)

> Passwords are intentionally not committed. Override via `.env` or GitHub Secrets.

## Local Development

```bash
# Copy env example if present
cp .env.example .env   # optional

# Start the stack
docker compose up -d

# WordPress: http://localhost:8080 (auto-installs on first run)
# Nuxt frontend: http://localhost:3000

# Stop and remove volumes
docker compose down -v
```

## Frontend (Nuxt)

```bash
cd frontend
npm install
npm run dev      # http://localhost:3000
npm run build    # production build
```

Connects to WordPress GraphQL at `http://localhost:8080/graphql` via the `useWpGraphql()` composable.

## CI

`.github/workflows/docker-compose.yml` runs on push/PR to `main`/`master`:

1. Builds the Nuxt frontend image
2. Starts WordPress + MariaDB + Nuxt via Docker Compose
3. Installs WordPress on first boot (one-shot `wordpress-setup` service) and waits for it
4. Verifies WordPress is installed (`/wp-login.php` returns 200)
5. Verifies Nuxt frontend (`:3000`) responds
6. Tears down the stack

## Environment Variables

| Variable | Default | Description |
|----------|---------|-------------|
| `WP_DB_USER` | `bn_wordpress` | DB user |
| `WP_DB_PASSWORD` | `change-me-db` | DB password |
| `WP_DB_NAME` | `wordpress` | DB name |
| `WP_DB_ROOT_PASSWORD` | `change-me-root` | DB root password |
| `WP_ADMIN_USER` | `suprxcivmarketplace` | WP admin user |
| `WP_ADMIN_PASSWORD` | `Sx94eventsco5@` | WP admin password |
| `WP_ADMIN_EMAIL` | `william@superninetyfour.com` | WP admin email |

Set these in `.env` (local) or GitHub repository Secrets (CI).

## Security

- `wp-content/plugins/*/vendor/` and `wp-content/themes/*/vendor/` are gitignored
- `.env`, `.kilo/`, `*.code-workspace`, Nuxt build outputs (`.nuxt/`, `.output/`, `dist/`, `node_modules/`) are gitignored
- WordPress core files (`wp-admin/`, `wp-includes/`, `wp-*.php`) are gitignored
