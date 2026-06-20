@echo off

rem Server 1: Laravel Artisan Serve
start "Laravel Server" cmd /k "cd backend && php artisan serve"

rem Server 4: Frontend Dev Server
start "Frontend Dev" cmd /k "cd frontend && npm run dev"
