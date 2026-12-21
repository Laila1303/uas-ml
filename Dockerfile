FROM php:8.2-cli

# Install system dependencies, Python 3, and PHP extensions
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    python3 \
    python3-pip \
    python3-venv \
    libzip-dev \
    && docker-php-ext-install zip \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY . .

# Install PHP dependencies (Laravel)
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Install Python libraries for Gradient Boosting
RUN pip3 install --no-cache-dir --break-system-packages \
    pandas openpyxl scikit-learn joblib

# Siapkan environment Laravel minimal
RUN cp -n .env.example .env || true \
    && php artisan key:generate --force

ENV APP_ENV=production
ENV APP_DEBUG=false
ENV SESSION_DRIVER=file
ENV CACHE_STORE=file
ENV PYTHON_BIN=python3

# Train model otomatis saat build kalau file model belum ada di repo
RUN test -f python/model_tiket.joblib || python3 python/train_model.py

EXPOSE 8080

CMD php artisan serve --host=0.0.0.0 --port=${PORT:-8080}
