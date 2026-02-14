import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

/// Petrotrack brand colors - هوية بتروتراك الرسمية
/// Primary: #3E3378 | Accent: #E99F2C | Dark Grey: #5E696F
class AppColors {
  /// اللون الأساسي (بنفسجي غامق)
  static const Color primary = Color(0xFF3E3378);
  static const Color primaryDark = Color(0xFF2D2460);
  /// لون الخلفية الداكنة الموحدة (شاشة التحميل + شريط الأعلى)
  static const Color darkBg = Color(0xFF5E696F);
  /// لون الخلفية السوداء للشعار الأبيض
  static const Color darkBgBlack = Color(0xFF1A1A1A);
  /// اللون الت accents (برتقالي ذهبي)
  static const Color accent = Color(0xFFE99F2C);
  static const Color accentLight = Color(0xFFF0B04A);
  static const Color white = Color(0xFFFFFFFF);
  static const Color text = Color(0xFF1A2D3D);
  static const Color muted = Color(0xFF64748B);
  static const Color success = Color(0xFF059669);
  static const Color error = Color(0xFFDC2626);
}

/// مسارات الشعارات وفق الاستخدام
class AppLogos {
  /// شعار أبيض - للخلفيات الداكنة (تحميل، overlay)
  static const String white = 'assets/images/logo_white.png';
  /// شعار ملون - للخلفيات الفاتحة (بطاقة تسجيل الدخول)
  static const String brand = 'assets/images/logo_brand.png';
}

/// Cairo font family - يدعم العربية والإنجليزية
TextStyle cairoStyle({
  double? fontSize,
  FontWeight? fontWeight,
  Color? color,
  double? height,
}) {
  return GoogleFonts.cairo(
    fontSize: fontSize ?? 16,
    fontWeight: fontWeight ?? FontWeight.w500,
    color: color,
    height: height,
  );
}

class AppTheme {
  static ThemeData lightTheme(Locale locale) {
    final textTheme = GoogleFonts.cairoTextTheme();
    return ThemeData(
      useMaterial3: true,
      fontFamily: GoogleFonts.cairo().fontFamily,
      textTheme: textTheme.apply(
        bodyColor: AppColors.text,
        displayColor: AppColors.text,
      ),
      colorScheme: ColorScheme.fromSeed(
        seedColor: AppColors.primary,
        primary: AppColors.primary,
        secondary: AppColors.accent,
        error: AppColors.error,
        brightness: Brightness.light,
      ),
      scaffoldBackgroundColor: const Color(0xFFF5F6F8),
      appBarTheme: AppBarTheme(
        backgroundColor: AppColors.darkBg,
        foregroundColor: AppColors.white,
        elevation: 0,
        centerTitle: true,
        titleTextStyle: GoogleFonts.cairo(
          fontSize: 18,
          fontWeight: FontWeight.w800,
          color: AppColors.white,
        ),
      ),
      elevatedButtonTheme: ElevatedButtonThemeData(
        style: ElevatedButton.styleFrom(
          backgroundColor: AppColors.primary,
          foregroundColor: AppColors.white,
          padding: const EdgeInsets.symmetric(horizontal: 24, vertical: 16),
          shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
          elevation: 0,
          textStyle: GoogleFonts.cairo(fontSize: 16, fontWeight: FontWeight.w700),
        ),
      ),
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: Colors.white,
        border: OutlineInputBorder(borderRadius: BorderRadius.circular(14)),
        enabledBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(14),
          borderSide: const BorderSide(color: Color(0xFFE2E8F0)),
        ),
        focusedBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(14),
          borderSide: const BorderSide(color: AppColors.accent, width: 2),
        ),
        errorBorder: OutlineInputBorder(
          borderRadius: BorderRadius.circular(14),
          borderSide: const BorderSide(color: AppColors.error),
        ),
        contentPadding: const EdgeInsets.symmetric(horizontal: 18, vertical: 18),
        labelStyle: GoogleFonts.cairo(color: AppColors.muted),
        hintStyle: GoogleFonts.cairo(color: AppColors.muted.withOpacity(0.7)),
      ),
      cardTheme: CardThemeData(
        color: AppColors.white,
        elevation: 0,
        shadowColor: AppColors.primary.withOpacity(0.06),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(20)),
        margin: EdgeInsets.zero,
      ),
    );
  }
}
