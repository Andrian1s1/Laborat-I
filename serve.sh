#!/usr/bin/env bash
# Start Laravel dev server from project root using XAMPP PHP if available.
# Usage: ./serve.sh [port]

PORT=${1:-8000}
cd "$(dirname "$0")"

# Prefer XAMPP PHP on Windows Git Bash (/c/xampp/php/php)
if [ -x "/c/xampp/php/php" ]; then
  /c/xampp/php/php artisan serve --host=127.0.0.1 --port=${PORT}
elif command -v php >/dev/null 2>&1; then
  php artisan serve --host=127.0.0.1 --port=${PORT}
else
  echo "PHP executable not found. Add XAMPP PHP to PATH or install PHP."
  exit 1
fi
