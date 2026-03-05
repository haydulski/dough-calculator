.PHONY: up build dev help

help:
	@echo "Pizza Dough Calculator - Laravel Edition"
	@echo ""
	@echo "Available commands:"
	@echo "  make up       - Start the Docker container"
	@echo "  make build    - Build the Docker image"
	@echo "  make dev      - Run in development mode (no Docker)"
	@echo "  make help     - Show this help message"

up:
	docker-compose up

build:
	docker-compose build

dev:
	npm run dev & php artisan serve --host=0.0.0.0 --port=8000
