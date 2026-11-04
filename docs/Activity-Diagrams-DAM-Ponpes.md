# Activity Diagram - Sistem Management Aset Digital

Dokumen ini berisi 12 **Activity Diagram** yang dibuat sesuai dengan diagram **Use Case Visual Paradigm**.
Format diagram dibuat sederhana dengan jalur swimlane (Aktor vs Sistem), latar belakang putih bersih, serta node yang dapat disalin atau diunduh langsung.

---


### 1. Activity Diagram - Login dan Verifikasi
- **Aktor Terlibat:** Admin / User & Sistem
- **Deskripsi:** Alur proses autentikasi akun pengguna dan administrator serta verifikasi kredensial ke sistem.
- **Berkas Tersedia:** [`01_login_verifikasi.svg`](file:///C:/laragon/www/sistemManajementAsetDigitalBaron/dam-ponpes/public/docs/diagrams/01_login_verifikasi.svg)

```mermaid
%%{init: {'theme': 'base', 'themeVariables': { 'primaryColor': '#70CFFF', 'primaryTextColor': '#000000', 'primaryBorderColor': '#000000', 'lineColor': '#000000'}}}%%
flowchart TD
    startNode([● Awal])
    subgraph Aktor ["Admin / User"]
        startNode
    end
    subgraph Sistem ["Sistem"]
        endNode([◉ Akhir])
    end
```

---

### 2. Activity Diagram - Kelola Data User (Management User)
- **Aktor Terlibat:** Admin & Sistem
- **Deskripsi:** Alur proses administrator mengelola akun pengguna (melihat tabel, menambah user baru, serta mengedit/menghapus user).
- **Berkas Tersedia:** [`02_kelola_data_user.svg`](file:///C:/laragon/www/sistemManajementAsetDigitalBaron/dam-ponpes/public/docs/diagrams/02_kelola_data_user.svg)

```mermaid
%%{init: {'theme': 'base', 'themeVariables': { 'primaryColor': '#70CFFF', 'primaryTextColor': '#000000', 'primaryBorderColor': '#000000', 'lineColor': '#000000'}}}%%
flowchart TD
    startNode([● Awal])
    subgraph Aktor ["Admin"]
        startNode
    end
    subgraph Sistem ["Sistem"]
        endNode([◉ Akhir])
    end
```

---

### 3. Activity Diagram - Kelola Kategori
- **Aktor Terlibat:** Admin & Sistem
- **Deskripsi:** Alur proses administrator mengelola kategori aset digital (tambah, edit, dan hapus kategori).
- **Berkas Tersedia:** [`03_kelola_kategori.svg`](file:///C:/laragon/www/sistemManajementAsetDigitalBaron/dam-ponpes/public/docs/diagrams/03_kelola_kategori.svg)

```mermaid
%%{init: {'theme': 'base', 'themeVariables': { 'primaryColor': '#70CFFF', 'primaryTextColor': '#000000', 'primaryBorderColor': '#000000', 'lineColor': '#000000'}}}%%
flowchart TD
    startNode([● Awal])
    subgraph Aktor ["Admin"]
        startNode
    end
    subgraph Sistem ["Sistem"]
        endNode([◉ Akhir])
    end
```

---

### 4. Activity Diagram - Kelola Tag
- **Aktor Terlibat:** Admin & Sistem
- **Deskripsi:** Alur proses administrator mengelola label/tag untuk klasifikasi aset digital.
- **Berkas Tersedia:** [`04_kelola_tag.svg`](file:///C:/laragon/www/sistemManajementAsetDigitalBaron/dam-ponpes/public/docs/diagrams/04_kelola_tag.svg)

```mermaid
%%{init: {'theme': 'base', 'themeVariables': { 'primaryColor': '#70CFFF', 'primaryTextColor': '#000000', 'primaryBorderColor': '#000000', 'lineColor': '#000000'}}}%%
flowchart TD
    startNode([● Awal])
    subgraph Aktor ["Admin"]
        startNode
    end
    subgraph Sistem ["Sistem"]
        endNode([◉ Akhir])
    end
```

---

### 5. Activity Diagram - Upload Aset
- **Aktor Terlibat:** Admin / User & Sistem
- **Deskripsi:** Alur proses pengunggahan berkas aset digital baru lengkap dengan metadata (judul, kategori, tag, dan deskripsi).
- **Berkas Tersedia:** [`05_upload_aset.svg`](file:///C:/laragon/www/sistemManajementAsetDigitalBaron/dam-ponpes/public/docs/diagrams/05_upload_aset.svg)

```mermaid
%%{init: {'theme': 'base', 'themeVariables': { 'primaryColor': '#70CFFF', 'primaryTextColor': '#000000', 'primaryBorderColor': '#000000', 'lineColor': '#000000'}}}%%
flowchart TD
    startNode([● Awal])
    subgraph Aktor ["Admin / User"]
        startNode
    end
    subgraph Sistem ["Sistem"]
        endNode([◉ Akhir])
    end
```

---

### 6. Activity Diagram - Edit Aset
- **Aktor Terlibat:** Admin & Sistem
- **Deskripsi:** Alur proses administrator memperbarui metadata aset atau mengunggah berkas versi baru.
- **Berkas Tersedia:** [`06_edit_aset.svg`](file:///C:/laragon/www/sistemManajementAsetDigitalBaron/dam-ponpes/public/docs/diagrams/06_edit_aset.svg)

```mermaid
%%{init: {'theme': 'base', 'themeVariables': { 'primaryColor': '#70CFFF', 'primaryTextColor': '#000000', 'primaryBorderColor': '#000000', 'lineColor': '#000000'}}}%%
flowchart TD
    startNode([● Awal])
    subgraph Aktor ["Admin"]
        startNode
    end
    subgraph Sistem ["Sistem"]
        endNode([◉ Akhir])
    end
```

---

### 7. Activity Diagram - Lihat Galeri Aset
- **Aktor Terlibat:** Admin / User & Sistem
- **Deskripsi:** Alur proses eksplorasi katalog aset, pencarian kata kunci, serta penyaringan berdasarkan kategori dan tag.
- **Berkas Tersedia:** [`07_lihat_galeri_aset.svg`](file:///C:/laragon/www/sistemManajementAsetDigitalBaron/dam-ponpes/public/docs/diagrams/07_lihat_galeri_aset.svg)

```mermaid
%%{init: {'theme': 'base', 'themeVariables': { 'primaryColor': '#70CFFF', 'primaryTextColor': '#000000', 'primaryBorderColor': '#000000', 'lineColor': '#000000'}}}%%
flowchart TD
    startNode([● Awal])
    subgraph Aktor ["Admin / User"]
        startNode
    end
    subgraph Sistem ["Sistem"]
        endNode([◉ Akhir])
    end
```

---

### 8. Activity Diagram - Download Aset
- **Aktor Terlibat:** Admin / User & Sistem
- **Deskripsi:** Alur proses pengunduhan berkas aset digital tunggal ke perangkat pengguna.
- **Berkas Tersedia:** [`08_download_aset.svg`](file:///C:/laragon/www/sistemManajementAsetDigitalBaron/dam-ponpes/public/docs/diagrams/08_download_aset.svg)

```mermaid
%%{init: {'theme': 'base', 'themeVariables': { 'primaryColor': '#70CFFF', 'primaryTextColor': '#000000', 'primaryBorderColor': '#000000', 'lineColor': '#000000'}}}%%
flowchart TD
    startNode([● Awal])
    subgraph Aktor ["Admin / User"]
        startNode
    end
    subgraph Sistem ["Sistem"]
        endNode([◉ Akhir])
    end
```

---

### 9. Activity Diagram - Bulk Download
- **Aktor Terlibat:** Admin / User & Sistem
- **Deskripsi:** Alur proses pengunduhan banyak aset sekaligus yang dikemas otomatis dalam format arsip .ZIP.
- **Berkas Tersedia:** [`09_bulk_download.svg`](file:///C:/laragon/www/sistemManajementAsetDigitalBaron/dam-ponpes/public/docs/diagrams/09_bulk_download.svg)

```mermaid
%%{init: {'theme': 'base', 'themeVariables': { 'primaryColor': '#70CFFF', 'primaryTextColor': '#000000', 'primaryBorderColor': '#000000', 'lineColor': '#000000'}}}%%
flowchart TD
    startNode([● Awal])
    subgraph Aktor ["Admin / User"]
        startNode
    end
    subgraph Sistem ["Sistem"]
        endNode([◉ Akhir])
    end
```

---

### 10. Activity Diagram - Kelola Koleksi / Album
- **Aktor Terlibat:** Admin / User & Sistem
- **Deskripsi:** Alur proses pembuatan dan pengelolaan album/koleksi serta pengelompokan aset ke dalam koleksi.
- **Berkas Tersedia:** [`10_kelola_koleksi_album.svg`](file:///C:/laragon/www/sistemManajementAsetDigitalBaron/dam-ponpes/public/docs/diagrams/10_kelola_koleksi_album.svg)

```mermaid
%%{init: {'theme': 'base', 'themeVariables': { 'primaryColor': '#70CFFF', 'primaryTextColor': '#000000', 'primaryBorderColor': '#000000', 'lineColor': '#000000'}}}%%
flowchart TD
    startNode([● Awal])
    subgraph Aktor ["Admin / User"]
        startNode
    end
    subgraph Sistem ["Sistem"]
        endNode([◉ Akhir])
    end
```

---

### 11. Activity Diagram - Lihat Detail Aset (Extend: Link Share Publik)
- **Aktor Terlibat:** Admin / User & Sistem
- **Deskripsi:** Alur melihat rincian metadata lengkap dan riwayat versi aset, dengan opsi lanjutan (extend) membuat link share publik.
- **Berkas Tersedia:** [`11_lihat_detail_aset.svg`](file:///C:/laragon/www/sistemManajementAsetDigitalBaron/dam-ponpes/public/docs/diagrams/11_lihat_detail_aset.svg)

```mermaid
%%{init: {'theme': 'base', 'themeVariables': { 'primaryColor': '#70CFFF', 'primaryTextColor': '#000000', 'primaryBorderColor': '#000000', 'lineColor': '#000000'}}}%%
flowchart TD
    startNode([● Awal])
    subgraph Aktor ["Admin / User"]
        startNode
    end
    subgraph Sistem ["Sistem"]
        endNode([◉ Akhir])
    end
```

---

### 12. Activity Diagram - Akses File Publik
- **Aktor Terlibat:** Publik & Sistem
- **Deskripsi:** Alur akses oleh pihak luar/tamu untuk melihat dan mengunduh berkas melalui portal publik atau tautan berbagi.
- **Berkas Tersedia:** [`12_akses_file_publik.svg`](file:///C:/laragon/www/sistemManajementAsetDigitalBaron/dam-ponpes/public/docs/diagrams/12_akses_file_publik.svg)

```mermaid
%%{init: {'theme': 'base', 'themeVariables': { 'primaryColor': '#70CFFF', 'primaryTextColor': '#000000', 'primaryBorderColor': '#000000', 'lineColor': '#000000'}}}%%
flowchart TD
    startNode([● Awal])
    subgraph Aktor ["Publik"]
        startNode
    end
    subgraph Sistem ["Sistem"]
        endNode([◉ Akhir])
    end
```

---

