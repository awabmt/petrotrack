import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:provider/provider.dart';
import 'package:google_fonts/google_fonts.dart';
import '../theme/app_theme.dart';
import '../providers/locale_provider.dart';
import '../l10n/app_localizations.dart';
import 'pin_verification_screen.dart';

class FuelingScreen extends StatefulWidget {
  final int vehicleId;
  final Map<String, dynamic> preview;

  const FuelingScreen({super.key, required this.vehicleId, required this.preview});

  @override
  State<FuelingScreen> createState() => _FuelingScreenState();
}

class _FuelingScreenState extends State<FuelingScreen> {
  final _amountController = TextEditingController();
  String? _error;

  int get _balance => (widget.preview['balance'] as num?)?.toInt() ?? 0;
  int? get _perLimit => (widget.preview['per_transaction_limit'] as num?)?.toInt();
  String get _plate => widget.preview['plate'] as String? ?? '—';
  String get _orgName => widget.preview['organization_name'] as String? ?? widget.preview['organization_name_ar'] as String? ?? '—';
  String get _brand => widget.preview['brand'] as String? ?? '—';
  String get _model => widget.preview['model'] as String? ?? '—';
  String get _fuelType => widget.preview['fuel_type'] as String? ?? '';

  static int _parseAmount(String s) {
    if (s.isEmpty) return 0;
    const arabicDigits = '٠١٢٣٤٥٦٧٨٩';
    final normalized = s.split('').map((c) {
      final i = arabicDigits.indexOf(c);
      return i >= 0 ? i.toString() : c;
    }).join();
    return int.tryParse(normalized) ?? 0;
  }

  @override
  void dispose() {
    _amountController.dispose();
    super.dispose();
  }

  Future<void> _confirm() async {
    final l10n = AppLocalizations.of(context);
    setState(() => _error = null);
    final amountSdg = _parseAmount(_amountController.text.trim());
    if (amountSdg < 1) {
      setState(() => _error = l10n.get('enter_amount'));
      return;
    }
    final amountPiastres = amountSdg * 100;
    if (amountPiastres > _balance) {
      setState(() => _error = l10n.get('insufficient_balance'));
      return;
    }
    if (_perLimit != null && _perLimit! > 0 && amountPiastres > _perLimit!) {
      setState(() => _error = l10n.get('limit_exceeded'));
      return;
    }
    // الانتقال إلى شاشة OTP/الرمز السري بدلاً من dialog لتجنب أخطاء _dependents
    if (!mounted) return;
    Navigator.of(context).push(
      MaterialPageRoute(
        builder: (_) => PinVerificationScreen(
          vehicleId: widget.vehicleId,
          amountSdg: amountSdg,
          plate: _plate,
          preview: widget.preview,
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    final l10n = AppLocalizations.of(context);
    final localeProvider = context.watch<LocaleProvider>();

    return Directionality(
      textDirection: localeProvider.isArabic ? TextDirection.rtl : TextDirection.ltr,
      child: Scaffold(
        appBar: AppBar(
          title: Text(l10n.get('fueling'), style: GoogleFonts.cairo(fontWeight: FontWeight.w800)),
          leading: IconButton(icon: const Icon(Icons.arrow_back), onPressed: () => Navigator.pop(context)),
        ),
        body: Container(
          color: const Color(0xFFF5F6F8),
          child: SafeArea(
            child: SingleChildScrollView(
              padding: const EdgeInsets.all(20),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.stretch,
                children: [
                  _buildVehicleCard(l10n),
                  const SizedBox(height: 24),
                  _buildAmountCard(l10n),
                  if (_error != null) ...[
                    const SizedBox(height: 16),
                    _buildErrorBanner(),
                  ],
                  const SizedBox(height: 24),
                  _buildConfirmButton(l10n),
                ],
              ),
            ),
          ),
        ),
      ),
    );
  }

  Widget _buildVehicleCard(AppLocalizations l10n) {
    final fuelLabel = _fuelType == 'diesel' ? l10n.get('diesel') : (_fuelType == 'petrol' ? l10n.get('petrol') : '');

    return Container(
      padding: const EdgeInsets.all(24),
      decoration: BoxDecoration(
        gradient: LinearGradient(
          begin: Alignment.topLeft,
          end: Alignment.bottomRight,
          colors: [
            AppColors.primary,
            AppColors.primaryDark,
          ],
        ),
        borderRadius: BorderRadius.circular(24),
        boxShadow: [
          BoxShadow(
            color: AppColors.primary.withOpacity(0.35),
            blurRadius: 24,
            offset: const Offset(0, 12),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Container(
                padding: const EdgeInsets.all(16),
                decoration: BoxDecoration(
                  color: Colors.white.withOpacity(0.15),
                  borderRadius: BorderRadius.circular(16),
                ),
                child: const Icon(Icons.directions_car, size: 44, color: Colors.white),
              ),
              const SizedBox(width: 20),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      _plate,
                      style: GoogleFonts.cairo(
                        fontSize: 28,
                        fontWeight: FontWeight.w800,
                        color: Colors.white,
                        letterSpacing: 1.2,
                      ),
                    ),
                    if (_brand != '—' || _model != '—') ...[
                      const SizedBox(height: 4),
                      Text(
                        '${_brand != '—' ? _brand : ''} ${_model != '—' ? _model : ''}'.trim(),
                        style: GoogleFonts.cairo(
                          fontSize: 15,
                          fontWeight: FontWeight.w600,
                          color: Colors.white70,
                        ),
                      ),
                    ],
                  ],
                ),
              ),
            ],
          ),
          const SizedBox(height: 20),
          Container(
            padding: const EdgeInsets.symmetric(vertical: 12, horizontal: 16),
            decoration: BoxDecoration(
              color: Colors.white.withOpacity(0.1),
              borderRadius: BorderRadius.circular(12),
            ),
            child: Row(
              children: [
                Icon(Icons.business, size: 20, color: AppColors.accent),
                const SizedBox(width: 10),
                Expanded(
                  child: Text(
                    _orgName,
                    style: GoogleFonts.cairo(
                      fontSize: 15,
                      fontWeight: FontWeight.w700,
                      color: Colors.white,
                    ),
                  ),
                ),
              ],
            ),
          ),
          const SizedBox(height: 12),
          Row(
            children: [
              Expanded(
                child: _buildInfoChip(
                  icon: Icons.account_balance_wallet,
                  label: l10n.get('wallet_balance'),
                  value: '${(_balance / 100).toStringAsFixed(0)} SDG',
                ),
              ),
              if (_perLimit != null && _perLimit! > 0) ...[
                const SizedBox(width: 12),
                Expanded(
                  child: _buildInfoChip(
                    icon: Icons.speed,
                    label: l10n.get('transaction_limit'),
                    value: '${(_perLimit! / 100).toStringAsFixed(0)} SDG',
                  ),
                ),
              ],
            ],
          ),
          if (fuelLabel.isNotEmpty) ...[
            const SizedBox(height: 12),
            _buildInfoChip(
              icon: Icons.local_gas_station,
              label: l10n.get('fuel_type'),
              value: fuelLabel,
            ),
          ],
        ],
      ),
    );
  }

  Widget _buildInfoChip({required IconData icon, required String label, required String value}) {
    return Container(
      padding: const EdgeInsets.symmetric(vertical: 10, horizontal: 14),
      decoration: BoxDecoration(
        color: Colors.white.withOpacity(0.1),
        borderRadius: BorderRadius.circular(12),
      ),
      child: Row(
        children: [
          Icon(icon, size: 18, color: AppColors.accent),
          const SizedBox(width: 8),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  label,
                  style: GoogleFonts.cairo(fontSize: 11, color: Colors.white70, fontWeight: FontWeight.w600),
                ),
                Text(
                  value,
                  style: GoogleFonts.cairo(fontSize: 14, color: Colors.white, fontWeight: FontWeight.w800),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildAmountCard(AppLocalizations l10n) {
    return Container(
      padding: const EdgeInsets.all(24),
      decoration: BoxDecoration(
        color: Colors.white,
        borderRadius: BorderRadius.circular(24),
        boxShadow: [
          BoxShadow(
            color: AppColors.primary.withOpacity(0.08),
            blurRadius: 24,
            offset: const Offset(0, 8),
          ),
        ],
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.stretch,
        children: [
          Text(
            l10n.get('amount_sdg'),
            style: GoogleFonts.cairo(fontSize: 14, fontWeight: FontWeight.w700, color: AppColors.muted),
          ),
          const SizedBox(height: 12),
          TextFormField(
            controller: _amountController,
            keyboardType: TextInputType.number,
            inputFormatters: [
              FilteringTextInputFormatter.allow(RegExp(r'[0-9\u0660-\u0669]')),
            ],
            style: GoogleFonts.cairo(fontSize: 20, fontWeight: FontWeight.w800),
            decoration: InputDecoration(
              hintText: l10n.get('amount_hint'),
              prefixIcon: const Icon(Icons.attach_money, color: AppColors.accent),
              filled: true,
              fillColor: const Color(0xFFF8FAFC),
              border: OutlineInputBorder(borderRadius: BorderRadius.circular(16)),
              enabledBorder: OutlineInputBorder(
                borderRadius: BorderRadius.circular(16),
                borderSide: const BorderSide(color: Color(0xFFE2E8F0)),
              ),
              focusedBorder: OutlineInputBorder(
                borderRadius: BorderRadius.circular(16),
                borderSide: const BorderSide(color: AppColors.accent, width: 2),
              ),
              contentPadding: const EdgeInsets.symmetric(horizontal: 20, vertical: 18),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildErrorBanner() {
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: AppColors.error.withOpacity(0.1),
        borderRadius: BorderRadius.circular(16),
        border: Border.all(color: AppColors.error.withOpacity(0.3)),
      ),
      child: Row(
        children: [
          Icon(Icons.error_outline, color: AppColors.error, size: 24),
          const SizedBox(width: 12),
          Expanded(
            child: Text(
              _error!,
              style: GoogleFonts.cairo(color: AppColors.error, fontWeight: FontWeight.w700, fontSize: 14),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildConfirmButton(AppLocalizations l10n) {
    return FilledButton(
      onPressed: _confirm,
      style: FilledButton.styleFrom(
        backgroundColor: AppColors.accent,
        padding: const EdgeInsets.symmetric(vertical: 20),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(16)),
        elevation: 0,
      ),
      child: Text(
        l10n.get('confirm_fueling'),
        style: GoogleFonts.cairo(fontSize: 18, fontWeight: FontWeight.w800),
      ),
    );
  }
}
