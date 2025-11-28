FROM php:8.4-fpm

# 1. ติดตั้ง System Dependencies ที่จำเป็น + Build Tools
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libicu-dev \
    zip \
    unzip \
    gnupg \
    ca-certificates \
    autoconf \
    g++ \
    make

# 2. ติดตั้ง Node.js v20 (LTS) และ NPM
# จำเป็นสำหรับ Vite (Compile CSS/JS)
RUN curl -fsSL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# 3. ติดตั้ง PHP Extensions พื้นฐาน + Intl
RUN docker-php-ext-configure intl \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd intl zip

# 4. ติดตั้ง Redis Extension (ผ่าน PECL)
# จำเป็นถ้าคุณจะใช้ Redis เป็น Cache หรือ Queue Driver
RUN pecl install redis \
    && docker-php-ext-enable redis

# 5. Clear cache (ลดขนาด Image)
RUN apt-get clean && rm -rf /var/lib/apt/lists/*

# 6. ติดตั้ง Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html