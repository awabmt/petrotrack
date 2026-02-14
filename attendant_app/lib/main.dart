import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:flutter_localizations/flutter_localizations.dart';
import 'package:provider/provider.dart';
import 'theme/app_theme.dart';
import 'providers/auth_provider.dart';
import 'providers/locale_provider.dart';
import 'l10n/app_localizations.dart';
import 'screens/login_screen.dart';
import 'screens/home_screen.dart';
import 'widgets/loading_overlay.dart';

void main() {
  WidgetsFlutterBinding.ensureInitialized();
  SystemChrome.setSystemUIOverlayStyle(const SystemUiOverlayStyle(
    statusBarColor: Colors.transparent,
    systemNavigationBarColor: Color(0xFF5E696F),
    systemNavigationBarIconBrightness: Brightness.light,
  ));
  runApp(const PetrotrackAttendantApp());
}

class PetrotrackAttendantApp extends StatelessWidget {
  const PetrotrackAttendantApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MultiProvider(
      providers: [
        ChangeNotifierProvider(create: (_) => AuthProvider()),
        ChangeNotifierProvider(create: (_) => LocaleProvider()),
      ],
      child: Consumer<LocaleProvider>(
        builder: (_, localeProvider, __) {
          return MaterialApp(
            title: 'Petrotrack',
            debugShowCheckedModeBanner: false,
            theme: AppTheme.lightTheme(localeProvider.locale),
            locale: localeProvider.locale,
            supportedLocales: const [
              Locale('ar'),
              Locale('en'),
            ],
            localizationsDelegates: const [
              AppLocalizations.delegate,
              GlobalMaterialLocalizations.delegate,
              GlobalWidgetsLocalizations.delegate,
              GlobalCupertinoLocalizations.delegate,
            ],
            home: Consumer<AuthProvider>(
              builder: (_, auth, child) {
                return Scaffold(
                  body: KeyedSubtree(
                    key: ValueKey('auth_${auth.isLoading}_${auth.isAuthenticated}'),
                    child: auth.isLoading
                        ? const InitialAuthLoading()
                        : auth.isAuthenticated
                            ? const HomeScreen()
                            : const LoginScreen(),
                  ),
                );
              },
            ),
          );
        },
      ),
    );
  }
}
