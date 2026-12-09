// Primjeri popunjenih FINA obrazaca (public/primjeri/fina): službeni PRAZNI obrasci + izmišljeni podaci + oznaka PRIMJER.
// Treba pdf-lib@1.17.1 i @pdf-lib/fontkit@1.1.1 (npm install u nekoj mapi). Pokretanje: node tools/fina-primjeri.js <mapa s node_modules> <mapa s praznim obrascima> public/primjeri/fina
const base = process.argv[2], ulaz = process.argv[3], izlaz = process.argv[4];
const { PDFDocument, PDFName, rgb, degrees, PDFTextField, PDFCheckBox } = require(base + '/node_modules/pdf-lib');
const fontkit = require(base + '/node_modules/@pdf-lib/fontkit');
const fs = require('fs');

function oib(prvih10) { // ISO 7064, MOD 11,10
  let a = 10; for (const c of prvih10) { a = (a + +c) % 10; if (a === 0) a = 10; a = (a * 2) % 11; }
  return prvih10 + ((11 - a) % 10);
}
const OIB = oib('1234567890');
const P = { ime: 'Ivan', prezime: 'Horvat', puno: 'Ivan Horvat', naziv1: 'HORVAT IT, obrt za računalne', naziv2: 'djelatnosti',
  naziv: 'HORVAT IT, obrt za računalne djelatnosti', mb: '12345678', ulica: 'Ulica primjera 1', posta: '10000', mjesto: 'Zagreb',
  mob: '+385911234567', mail: 'ivan@horvat-it.hr', osobna: '123456789', zaporka: 'Primjer2027' };

const OBRASCI = [
  { iz: 'ZahtjevCertFiskal.pdf', u: 'primjer-zahtjev-certifikat-fiskalizacija.pdf', polja: {
    'Ime i prezime  osobe ovlaštene za zastupanje': P.puno, 'Skraćeni naziv poslovnog subjekta': P.naziv1, 'Skraćeni naziv poslovnog subjekta_nastavak': P.naziv2,
    'OIB poslovnog subjekta': OIB, 'Matični broj poslovnog subjekta': P.mb, 'Ulica i broj adrese sjedišta poslovnog subjekta': P.ulica,
    'Broj pošte adrese sjedišta poslovnog subjekta': P.posta, 'Mjesto adrese sjedišta poslovnog subjekta': P.mjesto, 'Država adrese sjedišta poslovnog subjekta': 'Hrvatska',
    'Ime skrbnika': P.ime, 'Prezime skrbnika': P.prezime, 'OIB skrbnika': OIB, 'Osobna iskaznica': true, 'Vrijedi do datuma': '31', 'Vrijedi do mjeseca': '12', 'Vrijedi do godine': '2030',
    'Broj identifikacijske isprave skrbnika': P.osobna, 'Državljanstvo skrbnika': 'hrvatsko', 'Broj mobitela skrbnika': P.mob, 'Adresa e-pošte skrbnika': P.mail,
    'Zaporka za opoziv i suspenziju certifikata': P.zaporka } },
  { iz: 'ZahtjevAplikacijskieIDASeRacun.pdf', u: 'primjer-zahtjev-certifikat-eracun.pdf', polja: {
    'Osobna iskaznica': 'X', 'Preuzimanje certifikata u obliku p12 datoteke': 'X', 'Zaporka za opoziv i suspenziju certifikata': P.zaporka,
    'Ime i prezime osobe ovlaštene za zastupanje': P.puno, 'Skraćeni naziv poslovnog subjekta': P.naziv1, 'Skraćeni naziv poslovnog subjekta_nastavak': P.naziv2,
    'OIB poslovnog subjekta': OIB, 'Matični broj poslovnog subjekta': P.mb, 'Ulica i broj adrese sjedišta poslovnog subjekta': P.ulica,
    'Broj pošte adrese sjedišta poslovnog subjekta': P.posta, 'Mjesto sjedišta poslovnog subjekta': P.mjesto, 'Država sjedišta poslovnog subjekta': 'Hrvatska',
    'Ime skrbnika': P.ime, 'Prezime skrbnika': P.prezime, 'OIB skrbnika': OIB, 'Vrijedi do datuma': '31', 'Vrijedi do mjeseca': '12', 'Vrijedi do godine': '2030',
    'Broj identifiakcijske isprave skrbnika': P.osobna, 'Državljanstvo skrbnika': 'hrvatsko', 'Mobitel skrbnika': P.mob, 'Adrea e-pošte skrbnika': P.mail,
    'Naziv aplikacije': 'Placko', 'Adresa e-pošte aplikacije ili servisa': P.mail } },
  { iz: 'UgovorAplikacijskieIDAS.pdf', u: 'primjer-ugovor-aplikacijski-certifikati.pdf', polja: {
    'topmostSubform[0].Page1[0].skraceniNaziv[0]': P.naziv, 'topmostSubform[0].Page1[0].sjediste[0]': 'Hrvatska, ' + P.mjesto + ', ' + P.ulica + ', OIB: ' + OIB,
    'topmostSubform[0].Page1[0].imePrezimeFunkcija[0]': P.puno + ', vlasnik obrta' } },
  { iz: 'PRISTUPNICA za internetski servis Fina e-Račun za poslovne subjekte.pdf', u: 'primjer-pristupnica-fina-eracun.pdf', polja: {
    'Text2.0.1': P.naziv + ', vl. ' + P.puno, 'undefined.0.0': P.mb, 'undefined.0.1': OIB, 'Text2.0.0.0': P.mjesto + ', ' + P.ulica, 'undefined.1.1.0': P.posta,
    'Text2.1': 'Hrvatska', 'undefined.3.0': 'HR', 'Check Box7.0.0': true, 'undefined.4.0.2': 'Placko', 'Text2.0.0.3': P.mail,
    'Check Box7.0.2': true, 'Check Box7.1.2': true, 'Check Box7.1.3': true, 'undefined_2': 'Zagrebu', 'undefined_3.0': '15.01.2027.' } },
];

(async () => {
  fs.mkdirSync(izlaz, { recursive: true });
  const ttf = fs.readFileSync('C:/Windows/Fonts/arial.ttf'), ttfB = fs.readFileSync('C:/Windows/Fonts/arialbd.ttf');
  for (const o of OBRASCI) {
    const pdf = await PDFDocument.load(fs.readFileSync(ulaz + '/' + o.iz), { ignoreEncryption: true });
    pdf.registerFontkit(fontkit);
    const font = await pdf.embedFont(ttf, { subset: true }), bold = await pdf.embedFont(ttfB, { subset: true });
    const form = pdf.getForm();
    form.acroForm.dict.delete(PDFName.of('XFA'));   // Ugovor je i XFA obrazac: prikaži AcroForm polja
    for (const f of form.getFields()) { if (f instanceof PDFTextField && f.getText()) throw new Error(o.iz + ': prazni obrazac nije prazan (' + f.getName() + ')'); }
    for (const [ime, v] of Object.entries(o.polja)) {
      const f = form.getField(ime);
      if (f instanceof PDFCheckBox) { v ? f.check() : f.uncheck(); }
      else { if (f.getMaxLength && f.getMaxLength() !== undefined && String(v).length > f.getMaxLength()) f.setMaxLength(undefined); f.setText(String(v)); f.setFontSize(o.iz.startsWith('Ugovor') ? 11 : 10); }
    }
    // polja za potpis i sliku (Ugovor) nemaju izgled pa ruše spajanje: makni ih, potpis ide rukom
    for (const f of form.getFields()) { const n = f.constructor.name; if (n !== 'PDFSignature' && n !== 'PDFButton') continue;
      for (const w of f.acroField.getWidgets()) { const ref = pdf.context.getObjectRef(w.dict); pdf.getPages().forEach(pg => { const an = pg.node.Annots(); if (!an) return; for (let i = an.size() - 1; i >= 0; i--) { if (an.get(i) === ref) an.remove(i); } }); }
      form.acroForm.removeField(f.acroField); }
    form.updateFieldAppearances(font);
    form.flatten();
    pdf.getPages().forEach((pg, i) => {
      const { width: w, height: h } = pg.getSize();
      pg.drawText('PRIMJER', { x: w * 0.17, y: h * 0.3, size: 120, font: bold, color: rgb(0.85, 0.1, 0.1), opacity: 0.11, rotate: degrees(40) });
      pg.drawRectangle({ x: 0, y: 0, width: w, height: 20, color: rgb(1, 0.95, 0.75), opacity: 0.95 });
      pg.drawText('PRIMJER POPUNJAVANJA · izmišljeni podaci (Ivan Horvat, HORVAT IT obrt) · upišite svoje podatke · placko.app', { x: 18, y: 7, size: 8.5, font: bold, color: rgb(0.55, 0.3, 0) });
    });
    pdf.setTitle('Primjer popunjavanja: ' + o.iz.replace('.pdf', '')); pdf.setAuthor('Placko'); pdf.setCreator('Placko'); pdf.setProducer('Placko'); pdf.setSubject('Izmišljeni podaci');
    fs.writeFileSync(izlaz + '/' + o.u, await pdf.save());
    console.log('ok', o.u, 'OIB', OIB);
  }
})().catch(e => { console.error('GREŠKA', e.message); process.exit(1); });
