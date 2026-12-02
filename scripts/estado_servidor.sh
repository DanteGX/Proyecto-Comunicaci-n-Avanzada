#!/usr/bin/env bash
set -u

SERVICIOS=(httpd mariadb sshd docker)

echo "========================================"
echo " Dante's Cocktails - Estado del servidor"
echo "========================================"
echo
printf "Host: %s\n" "$(hostname)"
printf "Fecha: %s\n" "$(date '+%Y-%m-%d %H:%M:%S')"
printf "Uptime: %s\n" "$(uptime -p 2>/dev/null || true)"
echo

for servicio in "${SERVICIOS[@]}"; do
    if systemctl is-active --quiet "$servicio" 2>/dev/null; then
        printf "%-12s ACTIVO\n" "$servicio"
    else
        printf "%-12s INACTIVO/NO DISPONIBLE\n" "$servicio"
    fi
done

echo
echo "--- Memoria ---"
free -h | sed -n '1,2p'

echo
echo "--- Disco / ---"
df -h / | sed -n '1,2p'

echo
echo "--- Puertos principales ---"
ss -lnt 2>/dev/null | awk 'NR==1 || /:22 |:80 |:3306 |:5060 |:5066 |:8080 /'

echo
echo "--- Docker ---"
if command -v docker >/dev/null 2>&1; then
    docker ps --format 'table {{.Names}}\t{{.Status}}\t{{.Ports}}' 2>/dev/null || true
else
    echo "Docker no instalado."
fi
