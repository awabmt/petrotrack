// Run: dart run tools/convert_icon_to_rgb.dart
// Converts PNG from indexed to RGB - required before flutter_launcher_icons
// Use when adding a new app icon image
import 'dart:io';
import 'package:image/image.dart' as img;

void main() async {
  final imagePath = 'assets/images/logo_5.png';
  final file = File(imagePath);
  if (!await file.exists()) {
    print('File not found: $imagePath');
    exit(1);
  }
  final bytes = await file.readAsBytes();
  final image = img.decodeImage(bytes);
  if (image == null) {
    print('Could not decode image');
    exit(1);
  }
  final out = img.Image(width: image.width, height: image.height, numChannels: 4);
  for (var y = 0; y < image.height; y++) {
    for (var x = 0; x < image.width; x++) {
      out.setPixel(x, y, image.getPixel(x, y));
    }
  }
  await file.writeAsBytes(img.encodePng(out));
  print('Converted $imagePath to RGB');
}
