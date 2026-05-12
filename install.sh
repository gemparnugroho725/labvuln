#!/usr/bin/env bash
set -euo pipefail

APP_NAME="LAG-VulnLab-NoDocker"
DB_NAME="lag_vulnlab"
DB_USER="laguser"
DB_PASS="lagpass123"
WEB_ROOT="/var/www/html"

SCRIPT_DIR="$(cd "$(dirname "$0")" && pwd)"
DBCLI="mariadb"
command -v mariadb >/dev/null 2>&1 || DBCLI="mysql"

if [[ "${EUID:-$(id -u)}" -ne 0 ]]; then
  echo "[!] Please run as root: sudo bash install.sh"
  exit 1
fi

echo "[*] Installing packages..."
apt-get update -y
DEBIAN_FRONTEND=noninteractive apt-get install -y \
  apache2 \
  mariadb-server \
  php \
  php-mysql \
  libapache2-mod-php \
  curl

echo "[*] Enabling and starting services..."
systemctl enable --now apache2
systemctl enable --now mariadb

echo "[*] Creating database and user..."
# On Debian/Ubuntu, MariaDB root commonly uses unix_socket auth, so running as OS root works.
"${DBCLI}" -u root -e "CREATE DATABASE IF NOT EXISTS \`${DB_NAME}\`;"
"${DBCLI}" -u root -e "CREATE USER IF NOT EXISTS '${DB_USER}'@'localhost' IDENTIFIED BY '${DB_PASS}';"
"${DBCLI}" -u root -e "GRANT ALL PRIVILEGES ON \`${DB_NAME}\`.* TO '${DB_USER}'@'localhost'; FLUSH PRIVILEGES;"

echo "[*] Importing schema and seed..."
"${DBCLI}" -u root "${DB_NAME}" < "${SCRIPT_DIR}/database/schema.sql"
"${DBCLI}" -u root "${DB_NAME}" < "${SCRIPT_DIR}/database/seed.sql"

echo "[*] Installing web files to ${WEB_ROOT}..."
mkdir -p "${WEB_ROOT}"

# Safety: back up any existing index.php to avoid accidental loss.
if [[ -f "${WEB_ROOT}/index.php" && ! -f "${WEB_ROOT}/index.php.${APP_NAME}.bak" ]]; then
  cp -a "${WEB_ROOT}/index.php" "${WEB_ROOT}/index.php.${APP_NAME}.bak"
fi

cp -a "${SCRIPT_DIR}/web/." "${WEB_ROOT}/"
mkdir -p "${WEB_ROOT}/uploads"

echo "[*] Setting permissions..."
chown -R www-data:www-data "${WEB_ROOT}"
chmod -R 755 "${WEB_ROOT}"
chmod -R 775 "${WEB_ROOT}/uploads"

echo "[*] Restarting Apache..."
systemctl restart apache2

echo
echo "[+] Installed: ${APP_NAME}"
echo "[+] Access:"
echo "    http://localhost/"
echo "    http://IP-LAB/"
echo
echo "[i] Database:"
echo "    DB:   ${DB_NAME}"
echo "    User: ${DB_USER}"
echo "    Pass: ${DB_PASS}"
echo
echo "[!] WARNING: This project is a secure-coding training app."
echo "    It intentionally DOES NOT ship working SQLi/command-injection vulnerabilities."
echo "    See SECURE_VERSION_NOTES.md for what to change if you are studying mitigations."
