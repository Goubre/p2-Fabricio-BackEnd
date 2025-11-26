1) docker compose up -d --build
2) docker compose exec app bash -lc "composer install || true"
3) docker compose exec app bash -lc "php artisan key:generate"
4) docker compose exec app bash -lc "php artisan migrate"
5) acessar http://localhost:8080
