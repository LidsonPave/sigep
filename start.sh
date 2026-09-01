#!/data/data/com.termux/files/usr/bin/bash
cd ~/Projetos-TI/sigep

echo "=== MariaDB ==="
if ! pgrep -f mariadbd > /dev/null; then
    mysqld_safe --datadir=$PREFIX/var/lib/mysql > $PREFIX/var/log/mariadb.log 2>&1 &
    sleep 5
    echo "MariaDB iniciado."
else
    echo "MariaDB já estava a correr."
fi

echo ""
echo "=== Laravel serve ==="
if ! pgrep -f "artisan serve" > /dev/null; then
    nohup php artisan serve --host=127.0.0.1 --port=8000 > storage/logs/artisan_serve.log 2>&1 &
    sleep 3
    echo "Laravel serve iniciado."
else
    echo "Laravel serve já estava a correr."
fi

echo ""
echo "=== Estado ==="
ps aux | grep -iE "mariadb|artisan serve" | grep -v grep
curl -s -o /dev/null -w "HTTP status login: %{http_code}\n" http://127.0.0.1:8000/login
echo ""
echo "Aceda a: http://127.0.0.1:8000/login"
