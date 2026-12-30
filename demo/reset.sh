#!/usr/bin/env bash
# Puts the demo back in its state of reference (demo/snapshot.sh): the database and the files of moodledata, then
# empties the caches and the sessions (the visitors logged in to the site are logged out; those of the Moodle app keep
# their key, demo/tokens.php). Every hour, from the crontab of the user of the web server:
#
#   0 * * * * /path/to/epure/demo/reset.sh /var/www/moodle /var/lib/epure-demo >> /var/log/epure-demo-reset.log 2>&1
#
# It takes less than a minute for the demo; the site shows its maintenance page meanwhile.
set -euo pipefail

moodle=${1:?Usage: demo/reset.sh <moodle folder> <snapshot folder>}
snapshot=${2:?Usage: demo/reset.sh <moodle folder> <snapshot folder>}
here=$(cd "$(dirname "$0")" && pwd)
# The PHP of the command line: PHP=/opt/alt/php83/usr/bin/php in a crontab where « php » is another version.
php=${PHP:-php}

[ -f "$snapshot/database.sql.gz" ] || { echo "No state of reference in $snapshot: run demo/snapshot.sh first." >&2; exit 1; }
eval "$("$php" "$here/dbsettings.php" "$moodle")"
cli="$moodle/admin/cli"

echo "$(date -u +%FT%TZ) reset of the demo"
"$php" "$cli/maintenance.php" --enable > /dev/null
# The keys of the Moodle app, put back after the restore (demo/tokens.php): the visitors stay logged in to the app.
tokens=$(mktemp)
trap 'rm -f "$tokens"' EXIT
"$php" "$here/tokens.php" --moodle="$moodle" --save="$tokens"

case "$dbtype" in
    pgsql)
        # The dump drops and creates every table again (--clean --if-exists).
        gunzip -c "$snapshot/database.sql.gz" | PGPASSWORD="$dbpass" psql -q -v ON_ERROR_STOP=1 -h "$dbhost" \
            ${dbport:+-p "$dbport"} -U "$dbuser" "$dbname" > /dev/null
        ;;
    mysqli|mariadb|auroramysql)
        gunzip -c "$snapshot/database.sql.gz" | MYSQL_PWD="$dbpass" "$(command -v mariadb || command -v mysql)" -h "$dbhost" ${dbport:+-P "$dbport"} \
            -u "$dbuser" "$dbname"
        ;;
    *)
        echo "Database type $dbtype not handled: PostgreSQL or MariaDB/MySQL." >&2
        exit 1
        ;;
esac
# A table that a visitor would have made (none in Moodle without plugins installed by hand) is left as it is.

rsync -a --delete --exclude=/cache --exclude=/localcache --exclude=/sessions --exclude=/temp --exclude=/trashdir \
    --exclude=/lock --exclude=/climaintenance.html "$snapshot/moodledata/" "$dataroot/"
rm -rf "$dataroot/sessions/"* "$dataroot/cache/"* "$dataroot/localcache/"* "$dataroot/temp/"* 2> /dev/null || true

# The dates from today: the deadlines, the week of the course in weeks, the last visits (the state of reference keeps
# those of the day it was saved).
"$php" "$here/tokens.php" --moodle="$moodle" --restore="$tokens"
"$php" "$here/refresh.php" --moodle="$moodle"
"$php" "$cli/purge_caches.php"
"$php" "$cli/maintenance.php" --disable > /dev/null
echo "$(date -u +%FT%TZ) done"
