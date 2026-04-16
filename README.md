# Aspirasi App - Sistem Aspirasi Sekolah

## 🎯 Fitur Utama
Sistem manajemen aspirasi siswa dengan role **Admin** & **Siswa**. Semantic HTML5, modern CSS, zero bloat.

## 📁 File Views & Fungsi

### Layout Base
**`resources/views/layouts/app.blade.php`**
```
HEADER logo "Aspirasi App" (gradient, particles)
NAVIGATION: Dashboard | Aspirasi Saya | Logout (glassmorphism)
MAIN content area (cards, animations)
FOOTER copyright
```
- Custom CSS: Gradients, shadows, hovers, responsive grid/flex
- FontAwesome icons
- Global alerts/success messages

### Auth
**`resources/views/auth/login.blade.php`**
- Centered card form: email + password
- POST `/login`
- Error handling `@if($errors->any())`

### Siswa Views
**`resources/views/siswa/dashboard.blade.php`**
```
[Header: "Dashboard Siswa" + nama]
[Tambah Aspirasi Button - primary + icon]
[Aspirasi Cards List]:
  • Numbered avatar (with status badge)
  • Judul H4
  • Badges: kategori + tanggal
  • Isi preview (limit 140)
  • "Lihat Detail →" button
[Empty state: clipboard icon + CTA]
```
- Data: `$aspirasi` collection from SiswaController@dashboard

**`resources/views/siswa/create_aspirasi.blade.php`**
```
Centered form card:
• Kategori dropdown ($kategori)
• Judul input
• Isi textarea
[Kirim | Batal]
```
- POST `siswa.aspirasi.store`

**`resources/views/siswa/detail.blade.php`**
```
[Aspirasi Card: judul, kategori, status, tanggal, isi]
[Feedback Card: list dari $aspirasi->feedback]
[Progress Card: list dari $aspirasi->progress]
[Kembali button]
```

### Admin Views
**`resources/views/admin/dashboard.blade.php`**
```
[Header: "Dashboard Admin"]
[Filter Card: tanggal | kategori | nama_siswa | Filter/Reset]
[Aspirasi Cards List]:
  • Number badge
  • Judul H4
  • Badges kategori/status/nama/tanggal
  • Isi preview
  • Eye detail button
[Menu Cepat: Kelola Kategori | ✨ Tambah Kategori]
```
- Filters via GET params to AdminController@dashboard
- Data: `$aspirasi` (filtered), `$kategori` all

**`resources/views/admin/detail_aspirasi.blade.php`**
```
[Aspirasi info card: pengirim, kategori, status, isi]
[Tambah Feedback form + list existing]
[Update Status dropdown (dikirim/diproses/selesai)]
[Kembali]
```
- POST feedback `admin.aspirasi.feedback`
- POST status `admin.aspirasi.progress`

### Kategori CRUD
**`resources/views/admin/kategori/index.blade.php`**
```
[Header: "Kategori" + Tambah button]
[Table: ID | nama | Edit | Hapus (confirm)]
```
- Resource controller standard

**`create.blade.php` / `edit.blade.php`**
```
Centered form: nama_kategori input
[Simpan/Update | Batal]
```

## 🎨 Design System
- **Semantic HTML5** (header/main/section/article)
- **Glassmorphism** cards (backdrop-blur)
- **Gradient primaries**, hover animations
- **Numbered avatars**, badges, icons everywhere
- **Responsive** mobile-first (clamp, grid)
- **No external CSS/JS** except FontAwesome

## 🚀 Routes
```
siswa.dashboard → SiswaController@dashboard
siswa.aspirasi.create/store → SiswaController
siswa.aspirasi.detail → SiswaController@detailAspirasi

admin.dashboard → AdminController@dashboard (filters)
admin.aspirasi.detail → AdminController@detailAspirasi
admin.aspirasi.feedback/progress → AdminController

kategori.* → KategoriController (CRUD)
```

## ✅ Status
All views **rapih, menarik, semantic, simple**. Functions 100% preserved.

**Test:** Login admin/siswa → full flow works perfectly!

