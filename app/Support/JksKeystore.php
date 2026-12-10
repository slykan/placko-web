<?php

namespace App\Support;

/**
 * Minimalni zapis Java keystorea (JKS v2) u čistom PHP-u.
 *
 * Treba za FINA eRačun middleware (Java). Ne koristi keytool ni openssl iz
 * naredbenog retka jer je exec() na poslužitelju isključen, a lozinka tako
 * ne završava u privremenim datotekama ni u popisu procesa.
 */
class JksKeystore
{
    /**
     * @param  string  $kljucPem  privatni ključ, PKCS#8 PEM ("BEGIN PRIVATE KEY")
     * @param  string[]  $lanacPem  certifikat vlasnika i (neobavezno) međucertifikati
     * @param  array<string, string>  $caPem  alias => CA certifikat kojem se vjeruje
     */
    public static function izradi(string $alias, string $kljucPem, array $lanacPem, array $caPem, string $lozinka): string
    {
        if (! str_contains($kljucPem, '-----BEGIN PRIVATE KEY-----')) {
            throw new \RuntimeException('Privatni ključ nije u PKCS#8 obliku.');
        }

        $pass    = mb_convert_encoding($lozinka, 'UTF-16BE', 'UTF-8');
        $vrijeme = pack('J', (int) (microtime(true) * 1000));

        $kljuc = self::zasticeniKljuc(self::der($kljucPem), $pass);

        $d = pack('N3', 0xFEEDFEED, 2, 1 + count($caPem));
        $d .= pack('N', 1) . self::utf(strtolower($alias)) . $vrijeme;
        $d .= pack('N', strlen($kljuc)) . $kljuc . pack('N', count($lanacPem));
        foreach ($lanacPem as $pem) {
            $d .= self::certifikat($pem);
        }
        foreach ($caPem as $caAlias => $pem) {
            $d .= pack('N', 2) . self::utf(strtolower($caAlias)) . $vrijeme . self::certifikat($pem);
        }

        return $d . sha1($pass . 'Mighty Aphrodite' . $d, true);
    }

    /** DER prvog PEM bloka (tekst ispred bloka se zanemaruje). */
    public static function der(string $pem): string
    {
        if (! preg_match('/-----BEGIN ([A-Z0-9 ]+)-----(.+?)-----END \1-----/s', $pem, $m)) {
            throw new \RuntimeException('Neispravan PEM zapis.');
        }

        return base64_decode(preg_replace('/\s+/', '', $m[2]));
    }

    /** Sunov KeyProtector (OID 1.3.6.1.4.1.42.2.17.1.1) u EncryptedPrivateKeyInfo. */
    private static function zasticeniKljuc(string $pkcs8, string $pass): string
    {
        $salt  = random_bytes(20);
        $niz   = '';
        $blok  = $salt;
        while (strlen($niz) < strlen($pkcs8)) {
            $blok = sha1($pass . $blok, true);
            $niz .= $blok;
        }
        $podaci = $salt . ($pkcs8 ^ substr($niz, 0, strlen($pkcs8))) . sha1($pass . $pkcs8, true);

        $oid = hex2bin('060a2b060104012a021101010500');

        return self::tlv(0x30, self::tlv(0x30, $oid) . self::tlv(0x04, $podaci));
    }

    private static function tlv(int $oznaka, string $sadrzaj): string
    {
        $n = strlen($sadrzaj);
        if ($n < 0x80) {
            $duljina = chr($n);
        } else {
            $b       = ltrim(pack('N', $n), "\0");
            $duljina = chr(0x80 | strlen($b)) . $b;
        }

        return chr($oznaka) . $duljina . $sadrzaj;
    }

    private static function utf(string $s): string
    {
        return pack('n', strlen($s)) . $s;
    }

    private static function certifikat(string $pem): string
    {
        $der = self::der($pem);

        return self::utf('X.509') . pack('N', strlen($der)) . $der;
    }
}
