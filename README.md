
# PBO PERTEMUAN 6
## Abstraction dan Polymorphism

### Identitas Mahasiswa
- Nama: Ahmad Maulandani Kevin
- NIM: 24.24.033014
- Program Studi: Informatika

### Deskripsi Project
Project ini merupakan implementasi Pemrograman Berorientasi Objek (PBO) menggunakan PHP 8 dengan menerapkan konsep Abstraction, Interface, dan Polymorphism.

### Tujuan Praktikum
1. Menerapkan abstract class dan abstract method.
2. Mengimplementasikan interface.
3. Menerapkan konsep polymorphism.
4. Menggunakan type hinting dan instanceof.

### Fitur Program

**Bangun Datar:**
- Lingkaran
- Persegi
- Segitiga
- Persegi Panjang

Setiap bangun datar memiliki method luas(), keliling(), dan nama().

**Sistem Notifikasi:**
- Email
- WhatsApp
- SMS

Semua class menerapkan interface Notifikasi dengan method kirim().

### Analisis Abstract Class dan Interface

**1. Abstract Class**

Abstract class digunakan ketika beberapa class memiliki kerangka dasar dan perilaku yang sama.

Dalam project ini, BangunDatar menjadi class induk bagi Lingkaran, Persegi, Segitiga, dan PersegiPanjang.

**2. Interface**

Interface digunakan sebagai kontrak yang harus dipenuhi oleh class yang mengimplementasikannya.

Dalam project ini, Notifikasi menjadi kontrak bagi Email, WhatsApp, dan SMS.

### Penerapan Polymorphism

Polymorphism diterapkan melalui fungsi kirimSemua() yang menerima array berisi berbagai object notifikasi.

Setiap object menjalankan method kirim() dengan perilaku yang berbeda meskipun menggunakan pemanggilan method yang sama.

### Struktur Folder

```text
PBO_Pertemuan_6/
├── SRC/
│   ├── BangunDatar.php
│   ├── Lingkaran.php
│   ├── Persegi.php
│   ├── Segitiga.php
│   ├── PersegiPanjang.php
│   ├── Notifikasi.php
│   ├── Email.php
│   ├── WhatsApp.php
│   └── SMS.php
├── index.php
└── README.md
```

### Cara Menjalankan Program

Buka terminal pada folder project, kemudian jalankan:

```bash
php index.php
```

### Kesimpulan

Melalui praktikum ini, mahasiswa dapat memahami penerapan Abstraction, Interface, dan Polymorphism menggunakan PHP 8. Konsep tersebut membuat program lebih terstruktur, fleksibel, dan mudah dikembangkan.
