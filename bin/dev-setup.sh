#!/usr/bin/env bash
# Installs WordPress in the compose containers, activates the plugin, and makes a page with the shortcode.
set -euo pipefail
cd "$(dirname "$0")/.."
wp() { docker compose run --rm -T cli wp "$@"; }
until wp core version >/dev/null 2>&1; do sleep 2; done
wp core is-installed 2>/dev/null || wp core install --url=http://wp.localhost:8890 --title="ST plugin test" \
  --admin_user=admin --admin_password=admin --admin_email=admin@example.test --skip-email
wp plugin activate simplified-travel-planner
# Our own testing: aim the plugin at the local platform (not a setting, so clients can't do this)
wp config set ST_API_URL http://localhost --type=constant >/dev/null
wp option update st_settings '{"environment":"production","planner":"leif"}' --format=json >/dev/null
wp rewrite structure '/%postname%/' --hard >/dev/null
wp post list --post_type=page --name=plan-builder --field=ID | grep -q . || \
  wp post create --post_type=page --post_status=publish --post_title="Plan builder" --post_name=plan-builder \
    --post_content='[simplified_travel]'
echo "Open http://wp.localhost:8890/plan-builder/ (admin: http://wp.localhost:8890/wp-admin, admin / admin)"
