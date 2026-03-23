#!/bin/bash

echo "🚀 กำลังเปิดระบบ BUU LIB Training..."

# 1. สั่งรัน Docker ทุก Container (เว็บ, ฐานข้อมูล, Queue, Schedule) แบบเบื้องหลัง
docker compose up -d

# 2. รอให้ Container ฐานข้อมูลพร้อมสัก 5 วินาที
sleep 5

# 3. รันคำสั่งเคลียร์แคชและเตรียมความพร้อมต่างๆ เข้าไปใน container 'training-app'
docker compose exec training-app php artisan optimize:clear
# docker compose exec training-app php artisan migrate --force
docker compose exec training-app php artisan storage:link

echo "✅ ระบบพร้อมใช้งานแล้ว!"