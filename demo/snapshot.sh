#!/usr/bin/env bash
# Saves the state of reference of the demo, which demo/reset.sh puts back: the database and the files of moodledata
# (without its caches, sessions and temporary files). Run it once the demo is built (demo/setup.php), and again after
# each change you want to keep (a new version of Épure, a new course).
#
#   demo/snapshot.sh /var/www/moodle /var/lib/epure-demo
#
# PostgreSQL and MariaDB/MySQL; the database settings are read from the config.php of Moodle.
set -euo pipefail

moodle=${1:?Usage: demo/snapshot.sh <moodle folder> <snapshot folder>}
snapshot=${2:?Usage: demo/snapshot.sh <moodle folder> <snapshot folder>}
here=$(cd "$(dirname "$0")" && pwd)
# The PHP of the command line: PHP=/opt/alt/php83/usr/bin/php in a crontab where « php » is another version.
php=${PHP:-php}

eval "$("$php" "$here/dbsettings.php" "$moodle")"
mkdir -p "$snapshot"

echo "- Database ($dbtype, $dbname)"
case "$dbtype" in
    pgsql)
        PGPASSWORD="$dbpass" pg_dump --clean --if-exists --no-owner --no-privileges -h "$dbhost" ${dbport:+-p "$dbport"} \
            -U "$dbuser" "$dbname" | gzip > "$snapshot/database.sql.gz.new"
        ;;
    mysqli|mariadb|auroramysql)
        MYSQL_PWD="$dbpass" "$(command -v mariadb-dump || command -v mysqldump)" --single-transaction --add-drop-table --default-character-set=utf8mb4 \
            -h "$dbhost" ${dbport:+-P "$dbport"} -u "$dbuser" "$dbname" | gzip > "$snapshot/database.sql.gz.new"
        ;;
    *)
        echo "Database type $dbtype not handled: PostgreSQL or MariaDB/MySQL." >&2
        exit 1
        ;;
esac
mv "$snapshot/database.sql.gz.new" "$snapshot/database.sql.gz"

echo "- Files ($dataroot)"
mkdir -p "$snapshot/moodledata"
rsync -a --delete --exclude=/cache --exclude=/localcache --exclude=/sessions --exclude=/temp --exclude=/trashdir \
    --exclude=/lock --exclude=/climaintenance.html "$dataroot/" "$snapshot/moodledata/"

date -u +%Y-%m-%dT%H:%M:%SZ > "$snapshot/taken"
echo "State of reference saved in $snapshot."
