cp .env.example .env
docker compose up -d
docker compose exec -it php composer install
