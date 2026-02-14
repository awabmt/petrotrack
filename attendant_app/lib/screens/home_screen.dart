import 'package:flutter/material.dart';
import 'package:provider/provider.dart';
import 'package:google_fonts/google_fonts.dart';
import '../theme/app_theme.dart';
import '../providers/auth_provider.dart';
import '../providers/locale_provider.dart';
import '../l10n/app_localizations.dart';
import 'vehicle_search_screen.dart';
import 'transactions_log_screen.dart';
import '../widgets/loading_overlay.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  bool _shiftOpen = false;
  bool _loading = false;
  String? _error;
  bool _connectionFailed = false;
  Map<String, dynamic>? _shiftData;

  @override
  void initState() {
    super.initState();
    _checkShift();
  }

  Future<void> _checkShift() async {
    setState(() => _loading = true);
    try {
      final data = await context.read<AuthProvider>().api.shiftTransactions();
      if (!mounted) return;
      setState(() {
        _shiftData = data;
        _shiftOpen = data['shift'] != null && (data['shift'] as Map?)?['closed_at'] == null;
        _loading = false;
        _error = null;
        _connectionFailed = false;
      });
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _shiftOpen = false;
        _error = _isConnectionError(e) ? null : e.toString();
        _connectionFailed = _isConnectionError(e);
      });
    }
  }

  static bool _isConnectionError(Object e) {
    final s = e.toString().toLowerCase();
    return s.contains('socketexception') ||
        s.contains('connection abort') ||
        s.contains('connection refused') ||
        s.contains('connection reset') ||
        s.contains('failed host lookup') ||
        s.contains('clientexception') ||
        s.contains('timeoutexception');
  }

  Future<void> _startShift() async {
    setState(() => _loading = true);
    try {
      await context.read<AuthProvider>().api.startShift();
      if (!mounted) return;
      await _checkShift();
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _error = _isConnectionError(e) ? null : e.toString();
        _connectionFailed = _isConnectionError(e);
      });
    }
  }

  Future<void> _endShift() async {
    final l10n = AppLocalizations.of(context);
    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: Text(l10n.get('end_shift_title'), style: GoogleFonts.cairo(fontWeight: FontWeight.w800)),
        content: Text(l10n.get('end_shift_confirm'), style: GoogleFonts.cairo()),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: Text(l10n.get('cancel'), style: GoogleFonts.cairo())),
          FilledButton(onPressed: () => Navigator.pop(ctx, true), child: Text(l10n.get('yes'), style: GoogleFonts.cairo())),
        ],
      ),
    );
    if (ok != true) return;
    if (!mounted) return;
    setState(() => _loading = true);
    try {
      await context.read<AuthProvider>().api.endShift();
      if (!mounted) return;
      await _checkShift();
    } catch (e) {
      if (!mounted) return;
      setState(() {
        _loading = false;
        _error = _isConnectionError(e) ? null : e.toString();
        _connectionFailed = _isConnectionError(e);
      });
    }
  }

  static String _avatarLetter(AuthProvider auth) {
    final s = (auth.userName ?? auth.userEmail ?? '?').trim();
    return (s.isEmpty ? '?' : s.substring(0, 1)).toUpperCase();
  }

  @override
  Widget build(BuildContext context) {
    final auth = context.watch<AuthProvider>();
    final l10n = AppLocalizations.of(context);
    final localeProvider = context.watch<LocaleProvider>();

    return Directionality(
      textDirection: localeProvider.isArabic ? TextDirection.rtl : TextDirection.ltr,
      child: Stack(
        children: [
          Scaffold(
        appBar: AppBar(
          title: Text('${l10n.get('app_name')} - ${l10n.get('attendant_app')}', style: GoogleFonts.cairo(fontWeight: FontWeight.w800)),
          actions: [
            IconButton(
              icon: Row(
                mainAxisSize: MainAxisSize.min,
                children: [
                  Text(localeProvider.isArabic ? 'EN' : 'ع', style: GoogleFonts.cairo(fontSize: 12, fontWeight: FontWeight.w700)),
                  const SizedBox(width: 4),
                  const Icon(Icons.language),
                ],
              ),
              onPressed: () => localeProvider.toggleLocale(),
            ),
            IconButton(icon: const Icon(Icons.logout), onPressed: () => auth.logout()),
          ],
        ),
        body: Container(
          color: const Color(0xFFF5F6F8),
          child: SafeArea(
            child: RefreshIndicator(
              onRefresh: _checkShift,
              child: SingleChildScrollView(
                physics: const AlwaysScrollableScrollPhysics(),
                padding: const EdgeInsets.all(20),
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.stretch,
                  children: [
                    // User profile card
                    Container(
                      padding: const EdgeInsets.all(24),
                      decoration: BoxDecoration(
                        color: Colors.white,
                        borderRadius: BorderRadius.circular(20),
                        boxShadow: [BoxShadow(color: AppColors.primary.withOpacity(0.06), blurRadius: 20, offset: const Offset(0, 8))],
                      ),
                      child: Row(
                        children: [
                          Container(
                            width: 56,
                            height: 56,
                            decoration: BoxDecoration(
                              gradient: LinearGradient(colors: [AppColors.accent.withOpacity(0.3), AppColors.accentLight.withOpacity(0.2)]),
                              shape: BoxShape.circle,
                            ),
                            child: Center(
                              child: Text(
                                _avatarLetter(auth),
                                style: GoogleFonts.cairo(fontSize: 24, fontWeight: FontWeight.w800, color: AppColors.primary),
                              ),
                            ),
                          ),
                          const SizedBox(width: 16),
                          Expanded(
                            child: Column(
                              crossAxisAlignment: CrossAxisAlignment.start,
                              children: [
                                Text(
                                  auth.userName ?? auth.userEmail ?? '—',
                                  style: GoogleFonts.cairo(fontSize: 18, fontWeight: FontWeight.w800, color: AppColors.primary),
                                ),
                                Text(
                                  auth.userEmail ?? '',
                                  style: GoogleFonts.cairo(color: AppColors.muted, fontSize: 14),
                                ),
                              ],
                            ),
                          ),
                        ],
                      ),
                    ),
                    const SizedBox(height: 20),
                    if (_error != null || _connectionFailed) ...[
                      Container(
                        padding: const EdgeInsets.all(16),
                        decoration: BoxDecoration(
                          color: AppColors.error.withOpacity(0.1),
                          borderRadius: BorderRadius.circular(14),
                        ),
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.stretch,
                          children: [
                            Text(
                              _connectionFailed ? l10n.get('connection_error') : _error!,
                              style: GoogleFonts.cairo(color: AppColors.error, fontSize: 14),
                            ),
                            if (_connectionFailed) ...[
                              const SizedBox(height: 12),
                              FilledButton.icon(
                                onPressed: () {
                                  setState(() => _error = null);
                                  _checkShift();
                                },
                                icon: const Icon(Icons.refresh, size: 20),
                                label: Text(l10n.get('retry'), style: GoogleFonts.cairo(fontWeight: FontWeight.w700)),
                                style: FilledButton.styleFrom(backgroundColor: AppColors.accent),
                              ),
                            ],
                          ],
                        ),
                      ),
                      const SizedBox(height: 20),
                    ],
                    if (_loading)
                      const SizedBox.shrink()
                    else ...[
                      // Shift status card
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
                            Row(
                              mainAxisAlignment: MainAxisAlignment.spaceBetween,
                              children: [
                                Text(l10n.get('shift_status'), style: GoogleFonts.cairo(fontSize: 16, fontWeight: FontWeight.w800, color: AppColors.primary)),
                                Container(
                                  padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 6),
                                  decoration: BoxDecoration(
                                    color: _shiftOpen ? AppColors.success.withOpacity(0.15) : AppColors.muted.withOpacity(0.15),
                                    borderRadius: BorderRadius.circular(20),
                                  ),
                                  child: Text(
                                    _shiftOpen ? l10n.get('open') : l10n.get('closed'),
                                    style: GoogleFonts.cairo(fontSize: 13, fontWeight: FontWeight.w700, color: _shiftOpen ? AppColors.success : AppColors.muted),
                                  ),
                                ),
                              ],
                            ),
                            if (_shiftData != null && _shiftOpen) ...[
                              const SizedBox(height: 16),
                              Row(
                                children: [
                                  Expanded(
                                    child: Column(
                                      crossAxisAlignment: CrossAxisAlignment.start,
                                      children: [
                                        Text(l10n.get('transactions'), style: GoogleFonts.cairo(fontSize: 12, color: AppColors.muted)),
                                        Text('${_shiftData!['transaction_count'] ?? 0}', style: GoogleFonts.cairo(fontSize: 22, fontWeight: FontWeight.w800, color: AppColors.primary)),
                                      ],
                                    ),
                                  ),
                                  Expanded(
                                    child: Column(
                                      crossAxisAlignment: CrossAxisAlignment.end,
                                      children: [
                                        Text(l10n.get('total'), style: GoogleFonts.cairo(fontSize: 12, color: AppColors.muted)),
                                        Text('${((_shiftData!['total_amount'] ?? 0) / 100).toStringAsFixed(0)} SDG', style: GoogleFonts.cairo(fontSize: 20, fontWeight: FontWeight.w800, color: AppColors.success)),
                                      ],
                                    ),
                                  ),
                                ],
                              ),
                              const SizedBox(height: 16),
                              OutlinedButton.icon(
                                onPressed: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const TransactionsLogScreen())).then((_) => _checkShift()),
                                icon: const Icon(Icons.receipt_long, size: 20),
                                label: Text(l10n.get('transactions_log'), style: GoogleFonts.cairo(fontWeight: FontWeight.w700)),
                                style: OutlinedButton.styleFrom(
                                  padding: const EdgeInsets.symmetric(vertical: 12),
                                  shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(12)),
                                  side: BorderSide(color: AppColors.accent),
                                  foregroundColor: AppColors.accent,
                                ),
                              ),
                            ],
                            const SizedBox(height: 24),
                            if (_shiftOpen)
                              FilledButton.icon(
                                onPressed: _endShift,
                                icon: const Icon(Icons.stop_circle, size: 22),
                                label: Text(l10n.get('end_shift'), style: GoogleFonts.cairo(fontSize: 16, fontWeight: FontWeight.w700)),
                                style: FilledButton.styleFrom(backgroundColor: AppColors.error, padding: const EdgeInsets.symmetric(vertical: 16), shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14))),
                              )
                            else
                              FilledButton.icon(
                                onPressed: _startShift,
                                icon: const Icon(Icons.play_circle, size: 22),
                                label: Text(l10n.get('start_shift'), style: GoogleFonts.cairo(fontSize: 16, fontWeight: FontWeight.w700)),
                                style: FilledButton.styleFrom(backgroundColor: AppColors.success, padding: const EdgeInsets.symmetric(vertical: 16), shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(14))),
                              ),
                          ],
                        ),
                      ),
                      const SizedBox(height: 20),
                      if (_shiftOpen)
                        Material(
                          color: Colors.white,
                          borderRadius: BorderRadius.circular(20),
                          child: InkWell(
                            onTap: () => Navigator.push(context, MaterialPageRoute(builder: (_) => const VehicleSearchScreen())).then((_) => _checkShift()),
                            borderRadius: BorderRadius.circular(20),
                            child: Container(
                              padding: const EdgeInsets.all(32),
                              decoration: BoxDecoration(
                                borderRadius: BorderRadius.circular(20),
                                boxShadow: [BoxShadow(color: AppColors.accent.withOpacity(0.12), blurRadius: 24, offset: const Offset(0, 8))],
                              ),
                              child: Column(
                                children: [
                                  Container(
                                    padding: const EdgeInsets.all(20),
                                    decoration: BoxDecoration(color: AppColors.accent.withOpacity(0.12), shape: BoxShape.circle),
                                    child: Icon(Icons.qr_code_scanner, size: 64, color: AppColors.accent),
                                  ),
                                  const SizedBox(height: 20),
                                  Text(l10n.get('scan_qr'), style: GoogleFonts.cairo(fontSize: 20, fontWeight: FontWeight.w800, color: AppColors.primary)),
                                  const SizedBox(height: 8),
                                  Text(l10n.get('scan_qr_desc'), style: GoogleFonts.cairo(color: AppColors.muted, fontSize: 14), textAlign: TextAlign.center),
                                ],
                              ),
                            ),
                          ),
                        )
                      else
                        Container(
                          padding: const EdgeInsets.all(28),
                          decoration: BoxDecoration(
                            color: AppColors.muted.withOpacity(0.08),
                            borderRadius: BorderRadius.circular(20),
                            border: Border.all(color: AppColors.muted.withOpacity(0.2)),
                          ),
                          child: Center(
                            child: Text(l10n.get('start_shift_first'), style: GoogleFonts.cairo(color: AppColors.muted, fontSize: 16)),
                          ),
                        ),
                    ],
                  ],
                ),
              ),
            ),
          ),
        ),
        ),
          if (_loading)
            const Positioned.fill(
              child: ModalBarrier(color: Colors.black54),
            ),
          if (_loading)
            const Positioned.fill(
              child: LoadingOverlay(message: ''),
            ),
        ],
      ),
    );
  }
}
