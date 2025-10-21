#!/bin/sh
set -e

# … keep the composer install / .env / key:generate bits …

echo "Waiting for MySQL (via PDO) at $DB_HOST..."

php -r '
$h = getenv("DB_HOST") ?: "mysql";
$u = getenv("DB_USERNAME") ?: "root";
$p = getenv("DB_PASSWORD") ?: "root";
$db = getenv("DB_DATABASE") ?: null;
$port = getenv("DB_PORT") ?: "3306";
$dsn = "mysql:host=$h;port=$port" . ($db ? ";dbname=$db" : "");
$tries = 30;
while ($tries--) {
    try {
        new PDO($dsn, $u, $p, [PDO::ATTR_TIMEOUT => 2]);
        echo "MySQL is up\n";
        exit(0);
    } catch (Throwable $e) {
        echo "Waiting for MySQL... (" . $e->getMessage() . ")\n";
        sleep(2);
    }
}
fwrite(STDERR, "MySQL did not become available in time\n");
exit(1);
'

echo "Running migrations and seeding..."
php artisan migrate --force || true
php artisan db:seed --class=DataSourceSeeder --force || true

php artisan config:cache || true
php artisan route:cache || true

exec "$@"
