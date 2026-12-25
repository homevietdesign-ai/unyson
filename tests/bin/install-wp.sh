#!/usr/bin/env bash
#
# Downloads WordPress and its PHPUnit library, then creates an empty database.
#
# Usage: tests/bin/install-wp.sh [wp-version]     e.g. tests/bin/install-wp.sh 7.2
#
# Settings come from the environment, see tests/readme.md.
# WARNING: every test run drops the tables in DB_NAME. Never point it at a real site.

set -euo pipefail

WP_VERSION="${1:-7.2}"
WP_ROOT="${WP_ROOT:-/tmp/unyson-tests}"
DB_NAME="${DB_NAME:-unyson_tests}"
DB_USER="${DB_USER:-root}"
DB_PASS="${DB_PASS:-}"
DB_HOST="${DB_HOST:-127.0.0.1}"

# WordPress/WordPress tags "7.2", wordpress-develop tags "7.2.0".
LIB_VERSION="$WP_VERSION"
[[ "$WP_VERSION" =~ ^[0-9]+\.[0-9]+$ ]] && LIB_VERSION="$WP_VERSION.0"

TARGET="$WP_ROOT/$WP_VERSION"
mkdir -p "$TARGET"

if [ ! -f "$TARGET/wordpress/wp-settings.php" ]; then
	git -c advice.detachedHead=false clone --quiet --depth 1 --branch "$WP_VERSION" \
		https://github.com/WordPress/WordPress.git "$TARGET/wordpress"
fi

if [ ! -f "$TARGET/develop/tests/phpunit/includes/bootstrap.php" ]; then
	git -c advice.detachedHead=false clone --quiet --depth 1 --branch "$LIB_VERSION" --filter=blob:none --sparse \
		https://github.com/WordPress/wordpress-develop.git "$TARGET/develop"
	git -C "$TARGET/develop" sparse-checkout set tests/phpunit/includes tests/phpunit/data
fi

cat > "$TARGET/develop/wp-tests-config.php" <<PHP
<?php
define( 'ABSPATH', '$TARGET/wordpress/' );
define( 'WP_DEBUG', true );
define( 'DB_NAME', '$DB_NAME' );
define( 'DB_USER', '$DB_USER' );
define( 'DB_PASSWORD', '$DB_PASS' );
define( 'DB_HOST', '$DB_HOST' );
define( 'DB_CHARSET', 'utf8mb4' );
define( 'DB_COLLATE', '' );
\$table_prefix = 'wptests_';
define( 'WP_TESTS_DOMAIN', 'example.org' );
define( 'WP_TESTS_EMAIL', 'admin@example.org' );
define( 'WP_TESTS_TITLE', 'Unyson tests' );
define( 'WP_PHP_BINARY', 'php' );
PHP

DB_HOST="$DB_HOST" DB_USER="$DB_USER" DB_PASS="$DB_PASS" DB_NAME="$DB_NAME" php -r '
	list( $host, $port ) = array_pad( explode( ":", getenv( "DB_HOST" ), 2 ), 2, 3306 );
	$db = new mysqli( $host, getenv( "DB_USER" ), getenv( "DB_PASS" ), "", (int) $port );
	$db->query( "CREATE DATABASE IF NOT EXISTS `" . getenv( "DB_NAME" ) . "`" );
'

echo "Ready. Run the tests with:"
echo "  WP_TESTS_DIR=$TARGET/develop/tests/phpunit/ tests/vendor/bin/phpunit -c tests/phpunit.xml"
