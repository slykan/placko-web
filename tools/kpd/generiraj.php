<?php
/**
 * Generira config/kpd.php: sve KPD 2025 šifre razine 6 (NN.NN.NN) s nazivom, za odabir na stavkama eRačuna.
 *
 * Izvor: DZS KLASUS, JSON skup "kpd-2025" s data.gov.hr (data.gov.hr/ckan/dataset/kpd-2025),
 * plus izmjene od 01.01.2027. (NN 119/2026, tablica Porezne uprave) — brisane i umetnute šifre ispod.
 *
 * Pokretanje (iz korijena projekta):  php tools/kpd/generiraj.php [put/do/kpd.json]
 * Bez argumenta skida JSON s DZS-a.
 */

const IZVOR = 'http://web.dzs.hr/App/klasus/Download/GenericFillerFrm.aspx?id=17294173&parent=ClassificationVersion&content=ClassificationItems&action=downloadJson';

// NN 119/2026 — od 01.01.2027.
const BRISU_SE = [
    '01.27.09', '06.10.11', '06.10.12', '16.11.31', '16.11.32', '16.11.33', '16.12.00', '42.99.23',
    '60.20.11', '60.20.12', '60.20.13', '63.10.20', '63.10.31', '63.10.32', '66.12.04', '66.19.14', '68.32.04',
];
const UMECU_SE = [
    '06.10.10' => 'Nafta i ulja dobivena od bitumenskih minerala, sirova',
    '16.11.30' => 'Ostalo drvo, neobrađeno ili netretirano',
    '16.12.10' => 'Obrađeno i dorađeno drvo',
    '16.12.99' => 'Podugovarateljski poslovi kao dio obrade i dorade drva',
    '46.18.29' => 'Usluge trgovine na veliko, uz naplatu ili na osnovi ugovora, ostalim raznovrsnim određenim proizvodima, d. n.',
    '46.21.19' => 'Usluge trgovine na veliko poljoprivrednim sirovinama, d. n.',
    '58.29.50' => 'Usluge posredovanja u izdavanju ostalog softvera',
    '60.20.10' => 'Usluge emitiranja televizijskog programa',
    '63.10.21' => 'Kriptoimovina bez odgovarajuće odgovornosti',
    '63.10.22' => 'Usluge izdavanja kriptoimovine bez odgovarajuće odgovornosti',
    '64.99.05' => 'Usluge središnje klirinske druge ugovorne strane',
    '68.32.09' => 'Usluge procjene nekretnina i ostale usluge povezane s poslovanjem nekretninama uz naplatu ili na osnovi ugovora, d. n.',
];

$put = $argv[1] ?? null;
$json = $put ? file_get_contents($put) : file_get_contents(IZVOR, false, stream_context_create(['http' => ['header' => "User-Agent: Mozilla/5.0\r\n"]]));
$redovi = json_decode($json, true)['DTable'] ?? null;
if (! $redovi) {
    fwrite(STDERR, "Neispravan JSON.\n");
    exit(1);
}

$kpd = [];
foreach ($redovi as $r) {
    if ($r['LevelNumber'] === '6' && trim($r['EndingDate']) === '') {
        $kpd[$r['ItemCode']] = trim($r['OfficialTitle_HR']);
    }
}
foreach (BRISU_SE as $s) {
    unset($kpd[$s]);
}
$kpd = UMECU_SE + $kpd;
ksort($kpd, SORT_STRING);

$izlaz = "<?php\n\n// KPD 2025 (razina 6) sa izmjenama od 01.01.2027. — generirano: php tools/kpd/generiraj.php (" . date('d.m.Y.') . ")\n// " . count($kpd) . " šifri. Ne uređivati ručno.\n\nreturn " . var_export($kpd, true) . ";\n";
file_put_contents(__DIR__ . '/../../config/kpd.php', $izlaz);
echo count($kpd) . " šifri → config/kpd.php\n";
