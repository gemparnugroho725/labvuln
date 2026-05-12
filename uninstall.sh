#!/usr/bin/env bash
set -euo pipefail

APP_NAME="LAG-VulnLab-NoDocker"
DB_NAME="lag_vulnlab"
DB_USER="laguser"
WEB_ROOT="/var/www/html"
DBCLI="mariadb"
command -v mariadb >/dev/null 2>&1 || DBCLI="mysql"

if [[ "${EUID:-$(id -u)}" -ne 0 ]]; then
  echo "[!] Please run as root: sudo bash uninstall.sh"
  exit 1
fi

echo "[*] Removing web files from ${WEB_ROOT}..."
# Remove only known app files to avoid nuking unrelated sites.
rm -f \
  "${WEB_ROOT}/index.php" \
  "${WEB_ROOT}/login.php" \
  "${WEB_ROOT}/logout.php" \
  "${WEB_ROOT}/dashboard.php" \
  "${WEB_ROOT}/search.php" \
  "${WEB_ROOT}/tools.php" \
  "${WEB_ROOT}/backup.php" \
  "${WEB_ROOT}/upload.php" \
  "${WEB_ROOT}/config.php" \
  "${WEB_ROOT}/style.css"

if [[ -d "${WEB_ROOT}/uploads" ]]; then
  rm -rf "${WEB_ROOT}/uploads"
fi

echo "[*] Dropping database and user..."
"${DBCLI}" -u root -e "DROP DATABASE IF EXISTS \`${DB_NAME}\`;"
"${DBCLI}" -u root -e "DROP USER IF EXISTS '${DB_USER}'@'localhost'; FLUSH PRIVILEGES;"

echo "[*] Restarting Apache..."
systemctl restart apache2

echo
echo "[+] Uninstalled: ${APP_NAME}"
echo "[i] Apache/MariaDB packages were NOT removed."
echo "    Remove them manually if desired:"
echo "    sudo apt-get purge apache2 mariadb-server php php-mysql libapache2-mod-php"
