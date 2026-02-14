import 'package:flutter_test/flutter_test.dart';
import 'package:petrotrack_attendant/main.dart';

void main() {
  testWidgets('App loads smoke test', (WidgetTester tester) async {
    await tester.pumpWidget(const PetrotrackAttendantApp());
    await tester.pump();
  });
}
