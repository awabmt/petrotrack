@echo off
REM بناء ملف APK لتطبيق Petrotrack
REM رابط API على petrotrack.org (الافتراضي في api_config.dart)

set API_URL=https://petrotrack.org/api/v1
echo Building APK with API: %API_URL%

flutter pub get
flutter build apk --release --dart-define=API_BASE_URL=%API_URL%

echo.
echo تم البناء! الملف في: build\app\outputs\flutter-apk\app-release.apk
pause
