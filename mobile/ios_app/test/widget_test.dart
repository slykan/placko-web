import 'package:flutter_test/flutter_test.dart';
import 'package:placko/main.dart';

void main() {
  test('samo placko.app je unutarnja adresa', () {
    expect(jeInterna(Uri.parse('https://placko.app/admin')), isTrue);
    expect(jeInterna(Uri.parse('https://placko.app.zlo.hr/admin')), isFalse);
    expect(jeInterna(Uri.parse('http://placko.app/admin')), isFalse);
    expect(tvrtkaIz('/admin/12/racuns'), '12');
    expect(tvrtkaIz('/admin/login'), isNull);
  });
}
