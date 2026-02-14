import 'dart:convert';
import 'package:http/http.dart' as http;
import '../config/api_config.dart';

class ApiService {
  static const String _base = kApiBaseUrl;
  String? _token;

  void setToken(String? token) => _token = token;

  Map<String, String> get _headers {
    final h = {'Content-Type': 'application/json', 'Accept': 'application/json'};
    if (_token != null) h['Authorization'] = 'Bearer $_token';
    return h;
  }

  /// Check API health - no auth required.
  Future<Map<String, dynamic>> health() async {
    final res = await http
        .get(Uri.parse('$_base/health'), headers: {'Accept': 'application/json'})
        .timeout(const Duration(seconds: 10));
    return jsonDecode(res.body) as Map<String, dynamic>;
  }

  Future<Map<String, dynamic>> login({
    required String stationCode,
    required String email,
    required String password,
  }) async {
    final res = await http
        .post(
          Uri.parse('$_base/login'),
          headers: _headers,
          body: jsonEncode({
            'station_code': stationCode,
            'email': email,
            'password': password,
          }),
        )
        .timeout(const Duration(seconds: 15));
    final data = jsonDecode(res.body) as Map<String, dynamic>;
    if (res.statusCode >= 400) {
      final msg = _extractErrorMessage(data);
      throw ApiException(msg);
    }
    return data;
  }

  Future<void> logout() async {
    await http.post(Uri.parse('$_base/logout'), headers: _headers);
  }

  Future<Map<String, dynamic>> startShift() async {
    final res = await http
        .post(
          Uri.parse('$_base/attendant/shift/start'),
          headers: _headers,
        )
        .timeout(const Duration(seconds: 10));
    return _handleJson(res);
  }

  Future<Map<String, dynamic>> endShift() async {
    final res = await http.post(
      Uri.parse('$_base/attendant/shift/end'),
      headers: _headers,
    );
    return _handleJson(res);
  }

  Future<Map<String, dynamic>> scanVehicle({int? vehicleId, String? qrToken, String? plate}) async {
    final body = <String, dynamic>{};
    if (vehicleId != null) body['vehicle_id'] = vehicleId;
    if (qrToken != null) body['qr_token'] = qrToken;
    if (plate != null && plate.isNotEmpty) body['plate'] = plate;
    final res = await http.post(
      Uri.parse('$_base/attendant/scan'),
      headers: _headers,
      body: jsonEncode(body),
    );
    return _handleJson(res);
  }

  Future<Map<String, dynamic>> confirmFueling({
    required int vehicleId,
    required String pin,
    required int amountSdg,
    String? idempotencyKey,
  }) async {
    final amount = amountSdg * 100; // piastres
    final headers = Map<String, String>.from(_headers);
    if (idempotencyKey != null) headers['Idempotency-Key'] = idempotencyKey;
    final res = await http
        .post(
          Uri.parse('$_base/attendant/confirm'),
          headers: headers,
          body: jsonEncode({
            'vehicle_id': vehicleId,
            'pin': pin,
            'amount': amount,
          }),
        )
        .timeout(const Duration(seconds: 15));
    return _handleJson(res);
  }

  Future<Map<String, dynamic>> shiftTransactions() async {
    final res = await http
        .get(
          Uri.parse('$_base/attendant/shift/transactions'),
          headers: _headers,
        )
        .timeout(const Duration(seconds: 10));
    return _handleJson(res);
  }

  Map<String, dynamic> _handleJson(http.Response res) {
    final data = jsonDecode(res.body) as Map<String, dynamic>;
    if (res.statusCode >= 400) {
      throw ApiException(_extractErrorMessage(data));
    }
    return data;
  }

  static String _extractErrorMessage(Map<String, dynamic> data) {
    final msg = data['message'] as String?;
    final errors = data['errors'] as Map<String, dynamic>?;
    if (errors != null && errors.isNotEmpty) {
      final first = errors.values.first;
      if (first is List && first.isNotEmpty) return first.first as String;
      if (first is String) return first;
    }
    return msg ?? 'Request failed';
  }
}

class ApiException implements Exception {
  final String message;
  ApiException(this.message);
  @override
  String toString() => message;
}
