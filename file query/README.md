# File Query SPARQL

Folder ini berisi kumpulan query **SPARQL 1.1** untuk proyek Web Semantik — Mobil Bekas Medan.
Isinya diambil dari query yang memang dipakai aplikasi (`CarCatalog`, `SparqlController`,
`OntologyCatalogue`, `CarController`), jadi bisa langsung dipakai untuk pengujian/demo.

## Endpoint

| Endpoint | Keterangan |
|---|---|
| `http://127.0.0.1:3030/TUBESWS/query` | Dataset lokal (Fuseki) — default |
| `https://query.wikidata.org/sparql` | Wikidata |
| `https://dbpedia.org/sparql` | DBpedia |

Namespace yang dipakai: `mb: <http://www.semanticweb.org/mobil-bekas-medan#>`
(sesuai `FUSEKI_NAMESPACE` di `.env`).

## Daftar file

| File | Fungsi | Endpoint |
|---|---|---|
| `carimobil.rq` | Cari mobil berdasarkan kata kunci (ganti `"avanza"`) | lokal |
| `detailmobil.rq` | Detail lengkap satu mobil (ganti `mb:Mobil_5`) | lokal |
| `semuamobil.rq` | Daftar seluruh mobil sesuai urutan iklan | lokal |
| `mobiltermahal.rq` | 10 mobil termahal | lokal |
| `mobiltermurah.rq` | 10 mobil termurah | lokal |
| `mobiltoyotamedanpetisah.rq` | Filter relasi manufaktur + lokasi | lokal |
| `jumlahpermerk.rq` | Jumlah unit per merek (`GROUP BY` + `COUNT`) | lokal |
| `mobilcicilan.rq` | Mobil dengan cicilan, tenor, dan uang muka (`OPTIONAL`) | lokal |
| `jumlahperkelas.rq` | Jumlah individu per kelas OWL | lokal |
| `mobilbergambar.rq` | Mobil yang punya tautan foto | lokal |
| `mobiltanpagambar.rq` | Mobil tanpa foto (`FILTER NOT EXISTS`) | lokal |
| `statistikdataset.rq` | Jumlah triple, subjek, predikat, IRI, literal | lokal |
| `daftarmerk.rq` | Daftar manufaktur + jumlah unit | lokal |
| `daftarlokasi.rq` | Daftar lokasi + jumlah unit | lokal |
| `tripleperindividu.rq` | Semua triple dari satu individu | lokal |
| `grafperindividu.rq` | Graf Turtle satu individu (`CONSTRUCT`) | lokal |
| `cariwikidatamerek.rq` | Tautan Wikidata sebuah merek (`owl:sameAs` / `rdfs:seeAlso`) | lokal |
| `federasiwikidata.rq` | Federasi TUBESWS + Wikidata lewat `SERVICE` | lokal (butuh internet) |
| `contohwikidata.rq` | Contoh label otomatis Wikidata | Wikidata |
| `contohwikidataask.rq` | Contoh query `ASK` Wikidata | Wikidata |
| `contohdbpedia.rq` | Contoh abstrak mobil DBpedia | DBpedia |

## Cara menjalankan

1. Pastikan Fuseki berjalan dan dataset sudah dimuat:

   ```bash
   php artisan fuseki:load --replace
   ```

2. Buka `/semantik/sparql`, pilih endpoint sesuai tabel, lalu salin isi salah satu
   file `.rq` ke editor query.

Atau lewat CLI (PowerShell, dari root proyek):

```powershell
php check-sparql.php (Get-Content "file query\carimobil.rq" -Raw)
```

> Catatan: file berformat teks SPARQL biasa. Ekstensi `.rq` bisa diganti `.sparql`
> tanpa mengubah isi. Bagian yang perlu disesuaikan ditandai dengan komentar
> `# Cara pakai:` di dalam file.
