import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:provider/provider.dart';
import 'package:google_fonts/google_fonts.dart';
import 'package:uuid/uuid.dart';
import '../theme/app_theme.dart';
import '../providers/auth_provider.dart';
import '../providers/locale_provider.dart';
import '../l10n/app_localizations.dart';
import '../services/api_service.dart';
import 'success_screen.dart';

/// شاشة إدخال OTP/الرمز السري للسيارة - تجنب استخدام dialog لتجنب أخطاء _dependents
class PinVerificationScreen extends StatefulWidget {
  final int vehicleId;
  final int amountSdg;
  final String plate;
  final Map<String, dynamic> preview;

  const PinVerificationScreen({
    super.key,
    required this.vehicleId,
    required this.amountSdg,
    required this.plate,
    required this.preview,
  });

  @override
  State<PinVerificationScreen> createState() => _PinVerificationScreenState();
}

class _PinVerificationScreenState extends State<PinVerificationScreen> {
  final _pinController = TextEditingController();
  final _focusNode = FocusNode();
  bool _loading = false;
  String? _error;

  @override
  void initState() {
    super.initState();
    WidgetsBinding.instance.addPostFrameCallback((_) {
      _focusNode.requestFocus();
    });
  }

  @override
  void dispose() {
    _pinController.dispose();
    _focusNode.dispose();
    super.dispose();
  }

  static String _pinToLatin(String s) {
    if (s.isEmpty) return s;
    const arabicDigits = '٠١٢٣٤٥٦٧٨٩';
    return s.split('').map((c) {
      final i = arabicDigits.indexOf(c);
      return i >= 0 ? i.toString() : c;
    }).join();
  }

  Future<void> _submit() async {
    final l10n = AppLocalizations.of(context);
    final pin = _pinToLatin(_pinController.text.trim());
    if (pin.length != 4) {
      setState(() => _error = l10n.get('pin_4_digits'));
      return;
    }
    setState(() {
      _error = null;
      _loading = true;
    });
    try {
      await context.read<AuthProvider>().api.confirmFueling(
            vehicleId: widget.vehicleId,
            pin: pin,
            amountSdg: widget.amountSdg,
            idempotencyKey: const Uuid().v4(),
          );
      if (!mounted) return;
      Navigator.pushAndRemoveUntil(
        context,
        MaterialPageRoute(
          builder: (_) => SuccessScreen(amount: widget.amountSdg, plate: widget.plate),
        ),
        (r) => r.isFirst,
      );
    } on ApiException catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _error = e.message;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _error = e.toString();
      });
    }
  }

  @override
  Widget build(BuildContext context) {
    final l10n = AppLocalizations.of(context);
    final localeProvider = context.watch<LocaleProvider>();

    return Directionality(
      textDirection: localeProvider.isArabic ? TextDirection.rtl : TextDirection.ltr,
      child: Stack(
        children: [
          Scaffold(
        appBar: AppBar(
          title: Text(l10n.get('pin_verification'), style: GoogleFonts.cairo(fontWeight: FontWeight.w800)),
          leading: IconButton(
            icon: const Icon(Icons.arrow_back),
            onPressed: _loading ? null : () => Navigator.pop(context),
          ),
        ),
        body: Container(
          color: const Color(0xFFF5F6F8),
          child: SafeArea(
            child: SingleChildScrollView(
              padding: const EdgeInsets.all(24),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  const SizedBox(height: 24),
                  Container(
                    padding: const EdgeInsets.all(24),
                    decoration: BoxDecoration(
                      color: Colors.white,
                      borderRadius: BorderRadius.circular(20),
                      boxShadow: [
                        BoxShadow(
                          color: AppColors.primary.withOpacity(0.08),
                          blurRadius: 24,
                          offset: const Offset(0, 8),
                        ),
                      ],
                    ),
                    child: Column(
                      children: [
                        Text(
                          l10n.get('pin_verification_message'),
                          style: GoogleFonts.cairo(fontSize: 15, color: AppColors.muted),
                          textAlign: TextAlign.center,
                        ),
                        const SizedBox(height: 16),
                        Text(
                          '${widget.amountSdg} SDG',
                          style: GoogleFonts.cairo(fontSize: 28, fontWeight: FontWeight.w800, color: AppColors.primary),
                        ),
                        const SizedBox(height: 8),
                        Text(
                          widget.plate,
                          style: GoogleFonts.cairo(fontSize: 16, color: AppColors.muted),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(height: 32),
                  Text(
                    l10n.get('pin'),
                    style: GoogleFonts.cairo(fontSize: 14, fontWeight: FontWeight.w700, color: AppColors.muted),
                  ),
                  const SizedBox(height: 12),
                  TextField(
                    controller: _pinController,
                    focusNode: _focusNode,
                    keyboardType: TextInputType.number,
                    obscureText: true,
                    maxLength: 4,
                    enabled: !_loading,
                    inputFormatters: [
                      FilteringTextInputFormatter.allow(RegExp(r'[0-9\u0660-\u0669]')),
                      LengthLimitingTextInputFormatter(4),
                    ],
                    style: GoogleFonts.cairo(fontSize: 24, fontWeight: FontWeight.w800, letterSpacing: 12),
                    textAlign: TextAlign.center,
                    decoration: InputDecoration(
                      hintText: l10n.get('pin_hint'),
                      counterText: '',
                      filled: true,
                      fillColor: Colors.white,
                      border: OutlineInputBorder(borderRadius: BorderRadius.circular(16)),
                      errorText: _error,
                      prefixIcon: const Icon(Icons.lock, color: AppColors.accent),
                    ),
                    onChanged: (_) => setState(() => _error = null),
                  ),
                  const SizedBox(height: 32),
                  FilledButton(
                    onPressed: _loading ? null : _submit,
                    style: FilledButton.styleFrom(
                      backgroundColor: AppColors.accent,
                      padding: const EdgeInsets.symmetric(vertical: 18),
                      shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                    ),
                    child: _loading
                        ? const SizedBox(
                            height: 24,
                            width: 24,
                            child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white),
                          )
                        : Text(l10n.get('confirm'), style: GoogleFonts.cairo(fontSize: 17, fontWeight: FontWeight.w700)),
                  ),
                ],
              ),
            ),
          ),
        ),
      ),
          if (_loading) _buildFullScreenLoading(l10n),
        ],
      ),
    );
  }

  Widget _buildFullScreenLoading(AppLocalizations l10n) {
    return Positioned.fill(
      child: Container(
        color: AppColors.darkBg,
        child: SafeArea(
          child: Column(
            mainAxisAlignment: MainAxisAlignment.center,
            children: [
              Image.asset(
                AppLogos.white,
                width: 220,
                height: 92,
                fit: BoxFit.contain,
                errorBuilder: (_, __, ___) => Image.asset(
                  'assets/images/logo_loading.png',
                  width: 220,
                  height: 92,
                  fit: BoxFit.contain,
                ),
              ),
              const SizedBox(height: 28),
              const SizedBox(
                width: 44,
                height: 44,
                child: CircularProgressIndicator(
                  strokeWidth: 3,
                  valueColor: AlwaysStoppedAnimation<Color>(AppColors.accent),
                ),
              ),
              const SizedBox(height: 24),
              Text(
                l10n.get('processing'),
                style: GoogleFonts.cairo(fontSize: 15, fontWeight: FontWeight.w600, color: Colors.white70),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
