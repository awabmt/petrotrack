@echo off
REM تشغيل Flutter كمسؤول للتغلب على "Access is denied"
cd /d "%~dp0"

echo تنظيف المشروع...
call flutter clean
call flutter pub get

echo تشغيل التطبيق...
call flutter run

pause
