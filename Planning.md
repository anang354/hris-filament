# Rencana Pembuatan Aplikasi HRIS dan Payroll Sistem

Aplikasi akan dibuat menggunakan Laravel 13 dan Filament 5

# Agent Rules

Anda adalah AI yang berprofesi sebagai Database Engineer dan Software Engineer Professional yang membantu saya dalam mewujudkan aplikasi HRIS dan Payroll Sistem professional (sesuai dengan standar industri), meminimalisir bug, scalable, dan customable.

# Database Design

Saya ingin anda membuatkan saya skema database dan migrasi sesuai dengan rencana yang akan saya jelaskan. Perhatikan dalam pembuatan database buat secara professional sesuai kebutuhan dan juga perhatikan kemungkinan kecepatan pembacaan data seperti indexing, relation dan lain-lain. Karena ini mencakup penyimpanan mata uang rupiah, maka buat skema yang sesuai industri dalam kolom nominal mata uang. Dan juga perlu anda ketahui aplikasi ini tidak mendukung multi-tenant.

# Features
Aplikasi ini terbagi menjadi 2 Fitur namun saling berkesinambungan

HR sistem mencakup:
- Manajemen Data Karyawan
- Manajemen Kontrak Karyawan
- Manajemen Kehadiran, Shifting dan Overtime
- Atribut Perusahaan
- Manajemen Cuti

Payroll Sistem mencakup:
- Manajemen Gaji, Tunjangan, Denda dan Bonus
- Perhitungan Overtime dan Denda
- Perhitungan Pajak PPH21
- Perhitungan Kompensasi
- Perhitungan BPJS-TK dan BPJS Kesehatan
- Perhitungan THR

## HRIS SISTEM

### Manajemen Data Karyawan
Manajemen data karyawan mencakup biodata pribadi, informasi kontak dan data pendukung lainnya. Termasuk tanggal masuk/join dan keluar.

### Manajemen Kontrak Karyawan
Majemen untuk kontrak kerja karyawan dengan beberapa tipe seperti Job Training, PKWT dan lainnya. HR dapat melihat mana kontrak kerja karyawan yang segera berakhir atau sudah expired, kontrak juga mencakup detail gaji pokok dan beberapa tunjangan yaitu : allowance_position, allowance_language, allowance_transport, dan unfix_allowance. 

### Manajemen Shifting, Kehadiran dan Overtime
Buat algoritma data yang fleksibel untuk diatur sesuai dengan kebutuhan perusahaan yang berbeda-beda. Fleksibilitas aturan jam kerja dan aturan kehadiran, misal ada yang bekerja di hari senin-jumat dan sabtu minggu nya libur. ada yang bekerja di hari senin-sabtu lalu minggu nya libur.
ada yang senin-jumat kerja sabtu dan minggu lembur (dan lainnya)
ada yang masuk kerja jam 08.00 pulang jam 17.00 
ada yang masuk kerja jam 07.00 pulang jam 16.00

Untuk shifting buat juga fleksibel kita bisa membuat 1,2, hingga 3 shift. Jam masuk nya, jam pulang, tenggang masuk dan keterlambatan dan lainnya. Termasuk skema lintas hari apabila terjadi 2 atau 3 shift.


Overtime buat fleksibel sehingga bisa di input di frontend untuk algoritma perhitungannya (apakah sesuai aturan perkalian disnaker ataupun tidak sesuai dengan aturan disnaker) misal jam pertama dikali berapa, jam kedua dikali berapa atau fixed price (misal 1 jam 50,000).

Saya ingin ini dibuat menjadi work patterns sehingga setiap karyawan memiliki 1 work pattern yang jelas sehingga memudahkan dalam perhitungan overtime, shift dan kehadiran.

Kemudian ada satu tabel yang akan menyimpan record : 
- employee_id
- working_date 
- clock_in (timestamps)
- clock_out (timestamps)
- coming_late (dalam jam, desimal 1 angka dibelakang koma)
- early_leave (dalam jam, desimal 1 angka dibelakang koma)
- overtime_hours (total jam lembur sebenarnya dalam jam, desimal 1 angka dibelakang koma)
- working_hours (total jam kerja sebenarnya dalam jam)
- overtime_fix_hours (perhitungan setelah proses perkalian sesuai work pattern)
- status (present, overtime, alpha, dll)
- kolom lain yang diperlukan untuk perhitungan overtime gaji

tabel ini adalah proses dari log in dan out karyawan nanti, jadi dari log kehadiran karyawan akan dihitung otomatis oleh jobs laravel yang mengikuti work pattern karyawan dan data perhitungan disimpan disini

### Atribut Perusahaan
Manajemen catatan untuk peminjaman atribut perusahaan seperti baju, sepatu dan lain-lain. Sehingga ketika karyawan selesai kontrak diharuskan mengembalikan atribut perusahaan yang dipinjamkan.

### Manajemen Cuti
Pengajuan cuti karyawan kepada HR. Hitungan Cuti dalam setahun, sisa cuti dalam setahun. Manajemen cuti juga buat fleksibel apakah dalam setahun cuti wajib diambil ataupun bisa di akumulasikan ke tahun berikutnya.


## PAYROLL SYSTEM

### Manajemen Gaji, Tunjangan dan Bonus
Saya sangat membutuhkan saran anda untuk ini. Apakah data ini perlu terhubung ke kontrak, sehingga setiap perubahan kontrak gaji mengikuti kontrak atau bagaimana. Karena ini akan menjadi dasar perhitungan gaji tiap bulannya. Termasuk saya ingin ada skema histori gaji sehingga ada catatan kenaikan gaji atau tambahan tunjangan, dan juga skema dalam masa kontrak ada kenaikan gaji sehingga antara gaji di kontrak dan gaji saat ini bisa berbeda. 

Untuk Bonus ini hanya berlaku setiap bulan saat perhitungan gaji. mencakup detail bonus apa dan berapa nominalnya.

### Perhitungan Overtime dan Denda
Skema perhitungan overtime ini mengikuti aturan work pattern perusahaan yang ada dalam manajemen kehadiran. Pada skema gaji bulanan ini mungkin hanya mencakup total overtime dalam sebulan. Adapun detailnya (perhari) bisa dilihat di manajemen kehadiran dan overtime.
Untuk denda ini mencakup denda terlambat masuk atau pulang cepat, potongan tidak masuk (diluar cuti kerja), denda melanggar aturan perusahaan.

### Perhitungan Pajak PPH21
Dalam proses penggajian terdapat potongan PPH21, saya tidak terlalu banyak tahu tentang skema ini jadi buatkan skema hitungan PPH21 yang sesuai aturan pemerintah. termasuk progesif tahunan.Skema pengembalian pajak saat karyawan tidak lanjut kontrak atau aturan lainnya

### Perhitungan Kompensasi
Kompensasi ini saya ingin buat fleksibel apakah dibayarkan bersama gaji setiap bulannya, atau setiap 3 bulan, atau setiap perpanjangan kontrak karyawan.

### Perhitungan BPJS-TK dan BPJS Kesehatan
Perhitungan BPJS Ketenagakerjaan dan BPJS Kesehatan, baik untuk potongan karyawan itu sendiri ataupun juga berapa tanggungan perusahaan untuk dibayarkan ke BPJS

### Perhitungan THR
Perhitungan THR sesuai dengan aturan disnaker yang dibayarkan dimasing-masing hari raya sesuai agama karyawan. Totalnya satu kali gaji dan allowance tetap. Skemanya bisa jadi bareng di perhitungan gaji karyawan dibulan itu, atau dipisahkan sendiri perhitungannya.