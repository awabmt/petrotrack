import 'package:flutter/material.dart';
import 'package:mobile_scanner/mobile_scanner.dart';
import 'package:provider/provider.dart';
import 'package:google_fonts/google_fonts.dart';
import '../theme/app_theme.dart';
import '../providers/auth_provider.dart';
import '../providers/locale_provider.dart';
import '../l10n/app_localizations.dart';
import 'fueling_screen.dart';
import '../widgets/loading_overlay.dart';

class ScanScreen extends StatefulWidget {
  const ScanScreen({super.key});

  @override
  State<ScanScreen> createState() => _ScanScreenState();
}

class _ScanScreenState extends State<ScanScreen> {
  MobileScannerController _controller = MobileScannerController(
    detectionSpeed: DetectionSpeed.normal,
    facing: CameraFacing.back,
  );
  bool _scanned = false;

  @override
  void dispose() {
    _controller.dispose();
    super.dispose();
  }

  void _onDetect(BarcodeCapture capture) async {
    if (_scanned) return;
    final codes = capture.barcodes;
    if (codes.isEmpty) return;
    final code = codes.first.rawValue;
    if (code == null || code.isEmpty) return;
    setState(() => _scanned = true);
    final vehicleId = int.tryParse(code);
    if (vehicleId == null) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(AppLocalizations.of(context).get('invalid_qr'))));
      setState(() => _scanned = false);
      return;
    }
    _previewAndNavigate(vehicleId);
  }

  Future<void> _previewAndNavigate(int vehicleId) async {
    final l10n = AppLocalizations.of(context);
    try {
      final data = await context.read<AuthProvider>().api.scanVehicle(vehicleId: vehicleId);
      if (!mounted) return;
      if (data['locked'] == true) {
        ScaffoldMessenger.of(context).showSnackBar(SnackBar(
          content: Text('${l10n.get('vehicle_locked')} ${data['locked_until'] ?? ''}'),
        ));
        setState(() => _scanned = false);
        return;
      }
      Navigator.pushReplacement(context, MaterialPageRoute(builder: (_) => FuelingScreen(vehicleId: vehicleId, preview: data)));
    } catch (e) {
      if (!mounted) return;
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(content: Text(e.toString())));
      setState(() => _scanned = false);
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
          title: Text(l10n.get('scan_vehicle_title'), style: GoogleFonts.cairo(fontWeight: FontWeight.w800)),
          leading: IconButton(icon: const Icon(Icons.arrow_back), onPressed: () => Navigator.pop(context)),
        ),
        body: Stack(
          children: [
            MobileScanner(controller: _controller, onDetect: _onDetect),
            Container(
              margin: const EdgeInsets.symmetric(horizontal: 40, vertical: 100),
              decoration: BoxDecoration(
                border: Border.all(color: AppColors.accent, width: 3),
                borderRadius: BorderRadius.circular(24),
                boxShadow: [BoxShadow(color: AppColors.accent.withOpacity(0.3), blurRadius: 20)],
              ),
              child: const Center(
                child: SizedBox(width: 240, height: 240, child: ColoredBox(color: Colors.transparent)),
              ),
            ),
            Positioned(
              bottom: 48,
              left: 24,
              right: 24,
              child: Container(
                padding: const EdgeInsets.symmetric(horizontal: 20, vertical: 16),
                decoration: BoxDecoration(
                  color: Colors.black54,
                  borderRadius: BorderRadius.circular(16),
                ),
                child: Text(
                  l10n.get('point_camera'),
                  textAlign: TextAlign.center,
                  style: GoogleFonts.cairo(color: Colors.white, fontSize: 16, fontWeight: FontWeight.w600),
                ),
              ),
            ),
          ],
        ),
      ),
          if (_scanned)
            const Positioned.fill(
              child: ModalBarrier(color: Colors.black54),
            ),
          if (_scanned)
            const Positioned.fill(
              child: LoadingOverlay(message: ''),
            ),
        ],
      ),
    );
  }
}
