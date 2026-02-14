import 'package:flutter/foundation.dart';
import 'package:shared_preferences/shared_preferences.dart';
import '../services/api_service.dart';

class AuthProvider with ChangeNotifier {
  final ApiService _api = ApiService();
  static const _keyToken = 'petrotrack_token';
  static const _keyUserName = 'petrotrack_user_name';
  static const _keyEmail = 'petrotrack_email';
  static const _keyStationCode = 'petrotrack_station_code';

  String? _token;
  String? _userName;
  String? _userEmail;
  bool _isLoading = true;

  String? get token => _token;
  String? get userName => _userName;
  String? get userEmail => _userEmail;
  bool get isAuthenticated => _token != null && _token!.isNotEmpty;
  bool get isLoading => _isLoading;

  AuthProvider() {
    _loadStored();
  }

  Future<void> _loadStored() async {
    final prefs = await SharedPreferences.getInstance();
    _token = prefs.getString(_keyToken);
    _userName = prefs.getString(_keyUserName);
    _userEmail = prefs.getString(_keyEmail);
    if (_token != null) _api.setToken(_token);
    _isLoading = false;
    notifyListeners();
  }

  Future<void> login({
    required String stationCode,
    required String email,
    required String password,
  }) async {
    final data = await _api.login(stationCode: stationCode, email: email, password: password);
    _token = data['token'] as String?;
    _userName = (data['user'] as Map?)?['name'] as String?;
    _userEmail = (data['user'] as Map?)?['email'] as String?;
    _api.setToken(_token);
    final prefs = await SharedPreferences.getInstance();
    await prefs.setString(_keyToken, _token ?? '');
    if (_userName != null) await prefs.setString(_keyUserName, _userName!);
    await prefs.setString(_keyEmail, _userEmail ?? email);
    await prefs.setString(_keyStationCode, stationCode);
    notifyListeners();
  }

  Future<void> logout() async {
    try {
      await _api.logout();
    } catch (_) {}
    _token = null;
    _userName = null;
    _userEmail = null;
    _api.setToken(null);
    final prefs = await SharedPreferences.getInstance();
    await prefs.remove(_keyToken);
    await prefs.remove(_keyUserName);
    await prefs.remove(_keyEmail);
    await prefs.remove(_keyStationCode);
    notifyListeners();
  }

  ApiService get api => _api;
}
