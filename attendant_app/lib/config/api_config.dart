/// Base URL for Petrotrack API.
/// Production: https://petrotrack.org/api/v1
/// Development: set via --dart-define=API_BASE_URL=http://10.0.2.2:8000/api/v1
const String kApiBaseUrl = String.fromEnvironment(
  'API_BASE_URL',
  defaultValue: 'https://petrotrack.org/api/v1',
);
