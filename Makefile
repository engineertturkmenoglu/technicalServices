.PHONY: help up down restart build logs shell artisan migrate seed fresh test composer

help: ## Bu yardım menüsünü göster
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) | awk 'BEGIN {FS = ":.*?## "}; {printf "\033[36m%-20s\033[0m %s\n", $$1, $$2}'

up: ## Container'ları başlat
	docker compose up -d

down: ## Container'ları durdur
	docker compose down

restart: ## Container'ları yeniden başlat
	docker compose restart

build: ## Image'ları yeniden build et
	docker compose build --no-cache

logs: ## Tüm logları izle
	docker compose logs -f

logs-app: ## Sadece app loglarını izle
	docker compose logs -f app

shell: ## App container'a gir
	docker compose exec app bash

shell-mysql: ## MySQL'e gir
	docker compose exec mysql mysql -u techserv_user -ptechserv_pass techserv

artisan: ## php artisan komutu (make artisan CMD="route:list")
	docker compose exec app php artisan $(CMD)

migrate: ## Migration'ları çalıştır
	docker compose exec app php artisan migrate

migrate-fresh: ## Veritabanını sıfırla ve seed et
	docker compose exec app php artisan migrate:fresh --seed

seed: ## Seeder'ları çalıştır
	docker compose exec app php artisan db:seed

tinker: ## Laravel Tinker
	docker compose exec app php artisan tinker

test: ## Testleri çalıştır
	docker compose exec app php artisan test

composer: ## Composer komutu (make composer CMD="require package")
	docker compose exec app composer $(CMD)

cache-clear: ## Tüm cache'leri temizle
	docker compose exec app php artisan cache:clear
	docker compose exec app php artisan config:clear
	docker compose exec app php artisan route:clear
	docker compose exec app php artisan view:clear

perm: ## Storage izinlerini düzelt
	docker compose exec app chmod -R 775 storage bootstrap/cache

init: ## İlk kurulum: composer install, key, migrate, seed
	docker compose build
	docker compose up -d
	@echo "MySQL hazır bekleniyor..."
	@sleep 15
	docker compose exec app composer install
	docker compose exec app cp .env.docker .env
	docker compose exec app php artisan key:generate
	docker compose exec app php artisan storage:link
	docker compose exec app php artisan migrate --seed
	@echo ""
	@echo "\033[32m✓ Kurulum tamamlandı!\033[0m"
	@echo "  URL:   http://localhost:8080"
	@echo "  Admin: admin@techserv.local / Admin123!"
