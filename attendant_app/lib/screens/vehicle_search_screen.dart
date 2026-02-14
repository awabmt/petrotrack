import 'package:flutter/material.dart';
import 'package:flutter/services.dart';
import 'package:provider/provider.dart';
import 'package:google_fonts/google_fonts.dart';
import '../theme/app_theme.dart';
import '../widgets/loading_overlay.dart';
import '../providers/auth_provider.dart';
import '../providers/locale_provider.dart';
import '../l10n/app_localizations.dart';
import '../services/api_service.dart';
import 'scan_screen.dart';
import 'fueling_screen.dart';

class VehicleSearchScreen extends StatefulWidget {
  const VehicleSearchScreen({super.key});

  @override
  State<VehicleSearchScreen> createState() => _VehicleSearchScreenState();
}

class _VehicleSearchScreenState extends State<VehicleSearchScreen> {
  bool _showPlateForm = false;
  bool _loading = false;
  bool _vehicleNotFound = false;
  String? _error;

  final List<TextEditingController> _letterControllers = List.generate(3, (_) => TextEditingController());
  final List<TextEditingController> _numberControllers = List.generate(4, (_) => TextEditingController());
  final List<FocusNode> _letterFocus = List.generate(3, (_) => FocusNode());
  final List<FocusNode> _numberFocus = List.generate(4, (_) => FocusNode());

  @override
  void dispose() {
    for (final c in [..._letterControllers, ..._numberControllers]) {
      c.dispose();
    }
    for (final f in [..._letterFocus, ..._numberFocus]) {
      f.dispose();
    }
    super.dispose();
  }

  String get _plateInput {
    final letters = _letterControllers.map((c) => c.text.trim()).join();
    final numbers = _numberControllers.map((c) => _toLatinDigit(c.text)).join();
    return '$letters$numbers';
  }

  static String _toLatinDigit(String s) {
    if (s.isEmpty) return '';
    const arabicDigits = '٠١٢٣٤٥٦٧٨٩';
    final idx = arabicDigits.indexOf(s);
    return idx >= 0 ? idx.toString() : s;
  }

  Future<void> _searchByPlate() async {
    final plate = _plateInput;
    if (plate.length < 6 || plate.length > 7) return; // 3 letters + 3 or 4 digits

    setState(() => _error = null);
    setState(() => _loading = true);

    try {
      final data = await context.read<AuthProvider>().api.scanVehicle(plate: plate);
      if (!mounted) return;
      if (data['locked'] == true) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(
          content: Text('${AppLocalizations.of(context).get('vehicle_locked')} ${data['locked_until'] ?? ''}'),
        ));
        setState(() => _loading = false);
        return;
      }
      final vehicleId = data['vehicle_id'] as int?;
      if (vehicleId == null) {
        setState(() {
          _loading = false;
          _vehicleNotFound = true;
        });
        return;
      }
      Navigator.pushReplacement(
        context,
        MaterialPageRoute(builder: (_) => FuelingScreen(vehicleId: vehicleId, preview: data)),
      );
    } on ApiException catch (e) {
      if (!mounted) return;
      final msg = e.message;
      final notFoundKey = AppLocalizations.of(context).get('vehicle_not_found');
      final isNotFound = msg == notFoundKey ||
          msg.toLowerCase().contains('not found') ||
          msg.contains('غير موجود') ||
          msg.contains('لم يتم العثور');
      setState(() {
        _loading = false;
        if (isNotFound) {
          _vehicleNotFound = true;
        } else {
          _error = msg;
        }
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
      child: Scaffold(
        appBar: AppBar(
          title: Text(l10n.get('search_vehicle'), style: GoogleFonts.cairo(fontWeight: FontWeight.w800)),
          leading: IconButton(icon: const Icon(Icons.arrow_back), onPressed: () => Navigator.pop(context)),
        ),
        body: Stack(
          children: [
            Container(
              color: const Color(0xFFF5F6F8),
              child: SafeArea(
                child: SingleChildScrollView(
                  padding: const EdgeInsets.all(20),
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.stretch,
                    children: [
                      if (!_showPlateForm) ...[
                        _buildOptionCard(
                          icon: Icons.qr_code_scanner,
                          title: l10n.get('scan_qr_option'),
                          subtitle: l10n.get('scan_qr_desc'),
                          onTap: () => Navigator.pushReplacement(
                            context,
                            MaterialPageRoute(builder: (_) => const ScanScreen()),
                          ),
                        ),
                        const SizedBox(height: 16),
                        _buildOptionCard(
                          icon: Icons.directions_car,
                          title: l10n.get('enter_plate_option'),
                          subtitle: '3 ${l10n.get('plate_letters')} + 3–4 ${l10n.get('plate_numbers')}',
                          onTap: () => setState(() => _showPlateForm = true),
                        ),
                      ] else ...[
                        GestureDetector(
                          onTap: () => setState(() => _showPlateForm = false),
                          child: Padding(
                            padding: const EdgeInsets.only(bottom: 16),
                            child: Row(
                              children: [
                                Icon(Icons.arrow_back, size: 20, color: AppColors.primary),
                                const SizedBox(width: 8),
                                Text(l10n.get('cancel'), style: GoogleFonts.cairo(color: AppColors.primary, fontWeight: FontWeight.w600)),
                              ],
                            ),
                          ),
                        ),
                        Container(
                          padding: const EdgeInsets.all(24),
                          decoration: BoxDecoration(
                            color: Colors.white,
                            borderRadius: BorderRadius.circular(20),
                            boxShadow: [BoxShadow(color: AppColors.primary.withOpacity(0.06), blurRadius: 20, offset: const Offset(0, 8))],
                          ),
                          child: Column(
                            crossAxisAlignment: CrossAxisAlignment.stretch,
                            children: [
                              Text(
                                l10n.get('plate_letters'),
                                style: GoogleFonts.cairo(fontSize: 14, fontWeight: FontWeight.w700, color: AppColors.muted),
                              ),
                              const SizedBox(height: 12),
                              Row(
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: List.generate(3, (i) => _buildPlateField(
                                  controller: _letterControllers[i],
                                  focusNode: _letterFocus[i],
                                  nextFocus: i < 2 ? _letterFocus[i + 1] : _numberFocus[0],
                                  prevFocus: i > 0 ? _letterFocus[i - 1] : null,
                                  lettersOnly: true,
                                  onChanged: () => setState(() {}),
                                )),
                              ),
                              const SizedBox(height: 24),
                              Text(
                                l10n.get('plate_numbers'),
                                style: GoogleFonts.cairo(fontSize: 14, fontWeight: FontWeight.w700, color: AppColors.muted),
                              ),
                              const SizedBox(height: 12),
                              Row(
                                mainAxisAlignment: MainAxisAlignment.center,
                                children: List.generate(4, (i) => _buildPlateField(
                                  controller: _numberControllers[i],
                                  focusNode: _numberFocus[i],
                                  nextFocus: i < 3 ? _numberFocus[i + 1] : null,
                                  prevFocus: i > 0 ? _numberFocus[i - 1] : _letterFocus[2],
                                  lettersOnly: false,
                                  onChanged: () => setState(() {}),
                                )),
                              ),
                              if (_error != null) ...[
                                const SizedBox(height: 16),
                                Container(
                                  padding: const EdgeInsets.all(14),
                                  decoration: BoxDecoration(
                                    color: AppColors.error.withOpacity(0.1),
                                    borderRadius: BorderRadius.circular(14),
                                  ),
                                  child: Row(
                                    children: [
                                      Icon(Icons.error_outline, color: AppColors.error, size: 22),
                                      const SizedBox(width: 10),
                                      Expanded(
                                        child: Text(_error!, style: GoogleFonts.cairo(color: AppColors.error, fontWeight: FontWeight.w600)),
                                      ),
                                    ],
                                  ),
                                ),
                              ],
                              const SizedBox(height: 24),
                              FilledButton(
                                onPressed: (_loading || _plateInput.length < 6 || _plateInput.length > 7) ? null : _searchByPlate,
                                style: FilledButton.styleFrom(
                                  backgroundColor: AppColors.accent,
                                  padding: const EdgeInsets.symmetric(vertical: 18),
                                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14)),
                                ),
                                child: _loading
                                    ? const SizedBox(height: 24, width: 24, child: CircularProgressIndicator(strokeWidth: 2, color: Colors.white))
                                    : Text(l10n.get('search'), style: GoogleFonts.cairo(fontSize: 17, fontWeight: FontWeight.w700)),
                              ),
                            ],
                          ),
                        ),
                      ],
                  ],
                ),
              ),
            ),
          ),
            if (_loading)
              Positioned.fill(
                child: LoadingOverlay(message: l10n.get('searching_vehicle')),
              ),
            if (_vehicleNotFound)
              Positioned.fill(
                child: VehicleNotFoundOverlay(
                  title: l10n.get('vehicle_not_found_title'),
                  hint: l10n.get('vehicle_not_found_hint'),
                  tryAgainLabel: l10n.get('try_again'),
                  onTryAgain: () => setState(() => _vehicleNotFound = false),
                ),
              ),
          ],
        ),
      ),
    );
  }

  Widget _buildOptionCard({
    required IconData icon,
    required String title,
    required String subtitle,
    required VoidCallback onTap,
  }) {
    return Material(
      color: Colors.white,
      borderRadius: BorderRadius.circular(20),
      child: InkWell(
        onTap: onTap,
        borderRadius: BorderRadius.circular(20),
        child: Container(
          padding: const EdgeInsets.all(28),
          decoration: BoxDecoration(
            borderRadius: BorderRadius.circular(20),
            boxShadow: [BoxShadow(color: AppColors.primary.withOpacity(0.06), blurRadius: 20, offset: const Offset(0, 8))],
          ),
          child: Column(
            children: [
              Container(
                padding: const EdgeInsets.all(20),
                decoration: BoxDecoration(
                  color: AppColors.accent.withOpacity(0.12),
                  shape: BoxShape.circle,
                ),
                child: Icon(icon, size: 56, color: AppColors.accent),
              ),
              const SizedBox(height: 20),
              Text(
                title,
                style: GoogleFonts.cairo(fontSize: 20, fontWeight: FontWeight.w800, color: AppColors.primary),
                textAlign: TextAlign.center,
              ),
              const SizedBox(height: 8),
              Text(
                subtitle,
                style: GoogleFonts.cairo(color: AppColors.muted, fontSize: 14),
                textAlign: TextAlign.center,
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildPlateField({
    required TextEditingController controller,
    required FocusNode focusNode,
    FocusNode? nextFocus,
    FocusNode? prevFocus,
    required bool lettersOnly,
    VoidCallback? onChanged,
  }) {
    return Padding(
      padding: const EdgeInsets.symmetric(horizontal: 6),
      child: SizedBox(
        width: 48,
        height: 56,
        child: CallbackShortcuts(
          bindings: {
            const SingleActivator(LogicalKeyboardKey.backspace): () {
              if (controller.text.isEmpty && prevFocus != null) {
                FocusScope.of(context).requestFocus(prevFocus);
              }
            },
          },
          child: TextField(
          controller: controller,
          focusNode: focusNode,
          textAlign: TextAlign.center,
          maxLength: 1,
          style: GoogleFonts.cairo(fontSize: 22, fontWeight: FontWeight.w800),
          keyboardType: lettersOnly ? TextInputType.text : TextInputType.number,
          inputFormatters: lettersOnly
              ? [FilteringTextInputFormatter.allow(RegExp(r'[A-Za-z\u0600-\u06FF]')), LengthLimitingTextInputFormatter(1)]
              : [FilteringTextInputFormatter.allow(RegExp(r'[0-9\u0660-\u0669]')), LengthLimitingTextInputFormatter(1)],
          textCapitalization: lettersOnly ? TextCapitalization.characters : TextCapitalization.none,
          decoration: InputDecoration(
            counterText: '',
            contentPadding: EdgeInsets.zero,
            border: OutlineInputBorder(borderRadius: BorderRadius.circular(12)),
            enabledBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: const BorderSide(color: Color(0xFFE2E8F0)),
            ),
            focusedBorder: OutlineInputBorder(
              borderRadius: BorderRadius.circular(12),
              borderSide: const BorderSide(color: AppColors.accent, width: 2),
            ),
          ),
          onChanged: (v) {
            if (v.length == 1 && nextFocus != null) {
              FocusScope.of(context).requestFocus(nextFocus);
            }
            onChanged?.call();
          },
        ),
        ),
      ),
    );
  }
}
