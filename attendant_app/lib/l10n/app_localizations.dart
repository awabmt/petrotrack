import 'package:flutter/material.dart';

class AppLocalizations {
  final Locale locale;

  AppLocalizations(this.locale);

  static AppLocalizations of(BuildContext context) {
    return Localizations.of<AppLocalizations>(context, AppLocalizations)!;
  }

  static const LocalizationsDelegate<AppLocalizations> delegate = _AppLocalizationsDelegate();

  static final Map<String, Map<String, String>> _localizedValues = {
    'ar': {
      'app_name': 'بترو تراك',
      'attendant_app': 'عامل المحطة',
      'station_code': 'كود المحطة',
      'station_code_hint': 'ST001',
      'email': 'البريد الإلكتروني',
      'password': 'كلمة المرور',
      'login': 'تسجيل الدخول',
      'enter_station_code': 'أدخل كود المحطة',
      'enter_email': 'أدخل البريد الإلكتروني',
      'enter_password': 'أدخل كلمة المرور',
      'error_occurred': 'حدث خطأ. تحقق من الاتصال بالإنترنت.',
      'connection_error': 'فشل الاتصال بالخادم. تأكد من تشغيل السيرفر ثم أعد المحاولة.',
      'retry': 'أعد المحاولة',
      'welcome_user': 'مرحباً',
      'shift_status': 'حالة الوردية',
      'open': 'مفتوحة',
      'closed': 'مغلقة',
      'transactions': 'المعاملات',
      'total': 'الإجمالي',
      'end_shift': 'إنهاء الوردية',
      'start_shift': 'بدء الوردية',
      'end_shift_title': 'إنهاء الوردية',
      'end_shift_confirm': 'هل تريد إنهاء الوردية الحالية؟',
      'cancel': 'إلغاء',
      'yes': 'نعم',
      'scan_qr': 'مسح رمز QR للمركبة',
      'scan_qr_desc': 'امسح رمز المركبة لبدء عملية التعبئة',
      'start_shift_first': 'ابدأ الوردية أولاً لتفعيل التعبئة',
      'scan_vehicle_title': 'مسح رمز المركبة',
      'point_camera': 'وجّه الكاميرا نحو رمز QR على المركبة',
      'invalid_qr': 'رمز QR غير صالح',
      'vehicle_locked': 'المركبة مقفلة حتى',
      'fueling': 'تعبئة وقود',
      'wallet_balance': 'رصيد المحفظة',
      'transaction_limit': 'حد المعاملة',
      'amount_sdg': 'المبلغ (SDG)',
      'amount_hint': 'أدخل المبلغ بالجنيه',
      'pin': 'الرمز السري (4 أرقام)',
      'pin_hint': '••••',
      'confirm_fueling': 'إتمام التعبئة',
      'enter_amount': 'أدخل المبلغ بالجنيه',
      'insufficient_balance': 'رصيد المركبة غير كافٍ',
      'limit_exceeded': 'تجاوز حد المعاملة',
      'pin_4_digits': 'الرمز السري 4 أرقام',
      'pin_verification': 'التحقق بالرمز السري',
      'pin_verification_message': 'أدخل رمز المركبة السري (4 أرقام) للتحقق من التعبئة:',
      'confirm': 'تأكيد',
      'success_title': 'تمت التعبئة بنجاح',
      'back_home': 'العودة للرئيسية',
      'logout': 'تسجيل الخروج',
      'language': 'اللغة',
      'arabic': 'العربية',
      'english': 'English',
      'search_vehicle': 'البحث عن المركبة',
      'scan_qr_option': 'مسح QR',
      'enter_plate_option': 'إدخال رقم اللوحة',
      'plate_letters': 'الحروف (3)',
      'plate_numbers': 'الأرقام (4)',
      'search': 'بحث',
      'searching_vehicle': 'جاري البحث عن المركبة...',
      'vehicle_not_found': 'لم يتم العثور على المركبة',
      'vehicle_not_found_title': 'المركبة غير موجودة',
      'vehicle_not_found_hint': 'تحقق من رقم اللوحة وأعد المحاولة',
      'try_again': 'إعادة المحاولة',
      'company': 'الشركة',
      'brand': 'الماركة',
      'model': 'الموديل',
      'fuel_type': 'نوع الوقود',
      'petrol': 'بنزين',
      'diesel': 'ديزل',
      'transactions_log': 'سجل العمليات',
      'processing': 'جاري المعالجة...',
      'plate': 'اللوحة',
      'amount': 'المبلغ',
      'date': 'التاريخ',
      'time': 'الوقت',
      'no_transactions': 'لا توجد عمليات في هذه الوردية',
    },
    'en': {
      'app_name': 'PETRO TRUCK',
      'attendant_app': 'Station Attendant',
      'station_code': 'Station code',
      'station_code_hint': 'ST001',
      'email': 'Email',
      'password': 'Password',
      'login': 'Login',
      'enter_station_code': 'Enter station code',
      'enter_email': 'Enter email',
      'enter_password': 'Enter password',
      'error_occurred': 'An error occurred. Check your internet connection.',
      'connection_error': 'Failed to connect to server. Make sure the server is running then try again.',
      'retry': 'Retry',
      'welcome_user': 'Welcome',
      'shift_status': 'Shift Status',
      'open': 'Open',
      'closed': 'Closed',
      'transactions': 'Transactions',
      'total': 'Total',
      'end_shift': 'End Shift',
      'start_shift': 'Start Shift',
      'end_shift_title': 'End Shift',
      'end_shift_confirm': 'Do you want to end the current shift?',
      'cancel': 'Cancel',
      'yes': 'Yes',
      'scan_qr': 'Scan vehicle QR code',
      'scan_qr_desc': 'Scan the vehicle code to start the refueling process',
      'start_shift_first': 'Start shift first to enable refueling',
      'scan_vehicle_title': 'Scan vehicle code',
      'point_camera': 'Point the camera at the vehicle QR code',
      'invalid_qr': 'Invalid QR code',
      'vehicle_locked': 'Vehicle locked until',
      'fueling': 'Refueling',
      'wallet_balance': 'Wallet balance',
      'transaction_limit': 'Transaction limit',
      'amount_sdg': 'Amount (SDG)',
      'amount_hint': 'Enter amount in pounds',
      'pin': 'PIN (4 digits)',
      'pin_hint': '••••',
      'confirm_fueling': 'Complete refueling',
      'enter_amount': 'Enter amount in pounds',
      'insufficient_balance': 'Insufficient vehicle balance',
      'limit_exceeded': 'Transaction limit exceeded',
      'pin_4_digits': 'PIN must be 4 digits',
      'pin_verification': 'PIN verification',
      'pin_verification_message': 'Enter the vehicle 4-digit PIN to verify the refueling:',
      'confirm': 'Confirm',
      'success_title': 'Refueling successful',
      'back_home': 'Back to home',
      'logout': 'Logout',
      'language': 'Language',
      'arabic': 'العربية',
      'english': 'English',
      'search_vehicle': 'Search for vehicle',
      'scan_qr_option': 'Scan QR',
      'enter_plate_option': 'Enter plate number',
      'plate_letters': 'Letters (3)',
      'plate_numbers': 'Numbers (4)',
      'search': 'Search',
      'searching_vehicle': 'Searching for vehicle...',
      'vehicle_not_found': 'Vehicle not found',
      'vehicle_not_found_title': 'Vehicle not found',
      'vehicle_not_found_hint': 'Verify the plate number and try again',
      'try_again': 'Try again',
      'company': 'Company',
      'brand': 'Brand',
      'model': 'Model',
      'fuel_type': 'Fuel type',
      'petrol': 'Petrol',
      'diesel': 'Diesel',
      'transactions_log': 'Transactions Log',
      'processing': 'Processing...',
      'plate': 'Plate',
      'amount': 'Amount',
      'date': 'Date',
      'time': 'Time',
      'no_transactions': 'No transactions in this shift',
    },
  };

  String get(String key) {
    return _localizedValues[locale.languageCode]?[key] ??
        _localizedValues['ar']?[key] ??
        key;
  }
}

class _AppLocalizationsDelegate extends LocalizationsDelegate<AppLocalizations> {
  const _AppLocalizationsDelegate();

  @override
  bool isSupported(Locale locale) => ['ar', 'en'].contains(locale.languageCode);

  @override
  Future<AppLocalizations> load(Locale locale) async {
    return AppLocalizations(locale);
  }

  @override
  bool shouldReload(_AppLocalizationsDelegate old) => false;
}
