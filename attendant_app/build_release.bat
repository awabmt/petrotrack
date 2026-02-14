@echo off
REM بناء تطبيق Petrotrack للإنتاج - جوجل بلاي
REM رابط API على petrotrack.org (الافتراضي في api_config.dart)

set API_URL=https://petrotrack.org/api/v1
echo Building with API: %API_URL%

flutter pub get
flutter build appbundle --dart-define=API_BASE_URL=%API_URL%

echo.
echo تم البناء! الملف في: build\app\outputs\bundle\release\app-release.aab
pause
