# Catatan Belajar PPW2: Laravel

Ringkasan inti materi Praktikum Pemrograman Web 2 (Bab I sampai Eloquent ORM), untuk bahan belajar ulangan.

## Daftar Isi

1. [CRUD PHP Native & Pengenalan Laravel](#1-crud-php-native--pengenalan-laravel)
2. [Instalasi](#2-instalasi)
3. [Routing](#3-routing)
4. [View & Blade](#4-view--blade)
5. [Controller & Model](#5-controller--model)
6. [CRUD di Laravel](#6-crud-di-laravel)
7. [Eloquent ORM](#7-eloquent-orm)
8. [Cheat Sheet](#8-cheat-sheet)

---

## 1. CRUD PHP Native & Pengenalan Laravel

**CRUD** = 4 operasi dasar pada data.

| Huruf | Arti | SQL |
|---|---|---|
| Create | Tambah data | `INSERT` |
| Read | Lihat data | `SELECT` |
| Update | Ubah data | `UPDATE` |
| Delete | Hapus data | `DELETE` |

**CRUD PHP native** (contoh tabel `buku`):

- `koneksi.php` : koneksi ke database, di-`include` di file lain agar tidak ditulis ulang
- `tambah.php` + `proses_tambah.php` : form + proses `INSERT`
- `index.php` : `SELECT` lalu tampilkan dengan `while` + `mysqli_fetch_assoc()`
- `edit.php` + `proses_edit.php` : form berisi data lama + proses `UPDATE`
- `proses_hapus.php` : `DELETE ... WHERE id = ...`
- `header("Location: index.php")` : redirect setelah proses selesai

**Kelemahan PHP native:** kode panjang dan berulang, query SQL manual, rentan **SQL Injection** (input `$_POST`/`$_GET` langsung masuk query). Solusinya *prepared statement* (`mysqli_prepare()` + `bind_param()`).

> `DELETE FROM buku;` **tanpa `WHERE`** akan menghapus **semua** data.

**Laravel** = framework PHP yang membuat CRUD lebih ringkas, terstruktur, dan mudah dikembangkan. Cocok untuk kerja tim karena ada **migration**.

---

## 2. Instalasi

| Alat | Fungsi |
|---|---|
| **XAMPP** | Server lokal: Apache (web server), MySQL (database), PHP, phpMyAdmin |
| **Composer** | *Dependency manager* PHP, mengunduh Laravel beserta library-nya |
| **Laravel** | Framework-nya, dipasang lewat Composer |

```bash
composer -v                                   # cek Composer
composer create-project laravel/laravel blog  # buat proyek baru
cd blog
php artisan serve                             # jalankan server
```

Buka `http://127.0.0.1:8000`. Hentikan server dengan `Ctrl + C`.

- PHP native: file ditaruh di folder `htdocs`, Apache dan MySQL harus **Start**.
- Laravel: tidak harus di `htdocs`, tapi **MySQL tetap harus nyala**.

---

## 3. Routing

Route = alamat yang menentukan halaman mana yang tampil. File: `routes/web.php`.

```php
Route::get('/halo-dunia', function () {
    return '<h1>Halo dunia</h1>';
});
```

**Jenis route:** `get` (buka halaman), `post` (kirim form), `put`/`patch` (update), `delete` (hapus), `resource` (semua route CRUD).

### Parameter

```php
Route::get('/halo/{nama}', function ($nama) { ... });   // wajib diisi, kalau kosong: 404
Route::get('/halo/{nama?}', function ($nama = 'Tanpa Nama') { ... });  // opsional
```

Parameter opsional butuh **dua hal**: tanda `?` di URL dan nilai default di fungsi.

### Redirect, Named Route, Group

```php
Route::redirect('/lama', '/baru');

// Named route: link tetap aman walau URL berubah
Route::get('/about', fn() => view('about'))->name('about');
// di Blade:  <a href="{{ route('about') }}">About</a>
// di PHP:    return redirect()->route('about');
// dengan parameter: route('halo', ['nama' => 'Emcha'])

// Group dengan prefix
Route::prefix('portfolio')->group(function () {
    Route::get('/about', ...);   // jadi /portfolio/about
});
```

```bash
php artisan route:list    # lihat semua route
```

---

## 4. View & Blade

- **View** = file tampilan, ada di `resources/views/`, ekstensi `.blade.php`
- **Blade** = template engine Laravel

```php
return view('halo_dunia');          // resources/views/halo_dunia.blade.php
return view('portfolio.home');      // titik = pemisah folder
```

### Mengirim data ke view (3 cara, hasilnya sama)

```php
return view('profil', ['nama' => 'Emcha', 'umur' => 20]);         // array
return view('profil')->with('nama', 'Emcha')->with('umur', 20);   // with()
return view('profil', compact('nama', 'umur'));                   // compact()
```

### Sintaks Blade

| Blade | Sama dengan |
|---|---|
| `{{ $nama }}` | `<?php echo $nama; ?>` |
| `{{-- komentar --}}` | komentar yang tidak muncul di HTML |

Perintah diawali `@` dan **harus ditutup** dengan `@end...`.

```php
@if($umur >= 17) ... @elseif($umur >= 13) ... @else ... @endif

@foreach($projects as $project)
    <li>{{ $project }}</li>
@endforeach

@forelse($projects as $project)      {{-- foreach + cadangan kalau kosong --}}
    <li>{{ $project }}</li>
@empty
    <p>Belum ada data.</p>
@endforelse

@for($i = 0; $i < 5; $i++) ... @endfor
@isset($nama) ... @endisset
@php $total = count($projects); @endphp
```

Blade berhenti di kondisi pertama yang benar, jadi **urutan kondisi penting**.

### Layout (template inheritance)

```php
{{-- layouts/app.blade.php --}}
<title>@yield('title')</title>
<nav>...</nav>
@yield('content')
@stack('scripts')
```

```php
{{-- home.blade.php --}}
@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <h1>Selamat datang</h1>
@endsection

@push('scripts')
    <script>...</script>
@endpush
```

| Perintah | Fungsi |
|---|---|
| `@extends` | Halaman memakai kerangka dari layout (paling atas) |
| `@yield('x')` / `@section('x')` | Lubang di layout / isinya di halaman anak (nama harus sama) |
| `@stack('x')` / `@push('x')` | Slot script/CSS tambahan, bisa ditumpuk |
| `@include('partials.navbar')` | Menyisipkan potongan kecil (navbar, footer, card) |

---

## 5. Controller & Model

### Alur MVC

```
Browser -> Route -> Controller -> Model -> Database
Browser <- View  <- Controller (membawa data)
```

| Bagian | Tugas |
|---|---|
| Route | Menentukan URL diurus siapa |
| Controller | Mengatur proses (penghubung) |
| Model | Berkomunikasi dengan database |
| View | Tampilan akhir |

### Controller

```bash
php artisan make:controller PostController              # kosong
php artisan make:controller PostController --resource   # lengkap dengan 7 method CRUD
```

Nama class harus sama dengan nama file dan `extends Controller`.

| Method | URL | HTTP | Fungsi |
|---|---|---|---|
| `index()` | `/posts` | GET | Semua data |
| `create()` | `/posts/create` | GET | Form tambah |
| `store()` | `/posts` | POST | Simpan data baru |
| `show()` | `/posts/{id}` | GET | Detail satu data |
| `edit()` | `/posts/{id}/edit` | GET | Form edit |
| `update()` | `/posts/{id}` | PUT/PATCH | Simpan perubahan |
| `destroy()` | `/posts/{id}` | DELETE | Hapus data |

Pasangan: `create` -> `store`, `edit` -> `update`.

```php
use App\Http\Controllers\PostController;
Route::resource('posts', PostController::class);   // setara 7 route di atas
```

### Model & Migration

```bash
php artisan make:model Post --migration   # buat Model + file migration
php artisan migrate                       # jalankan migration (buat tabel)
```

Urutan kerja: buat database -> atur `.env` -> `make:model --migration` -> isi kolom di migration -> `migrate`.

```php
// migration
public function up()
{
    Schema::create('posts', function (Blueprint $table) {
        $table->id();
        $table->string('title', 200);
        $table->mediumText('description');
        $table->timestamps();   // created_at & updated_at
    });
}
public function down() { Schema::dropIfExists('posts'); }
```

- `up()` dijalankan saat membuat tabel, `down()` saat membatalkan.
- Model `Post` otomatis terhubung ke tabel `posts` (tunggal -> jamak).

---

## 6. CRUD di Laravel

```php
use App\Models\Post;
```

### Read

```php
public function index()
{
    return view('posts.index', ['posts' => Post::all()]);
}

public function show($id)
{
    return view('posts.show', ['post' => Post::findOrFail($id)]);
}
```

`all()` = banyak data (pakai `@foreach`), `find()` = satu data.

### Create

```php
public function create() { return view('posts.create'); }

public function store(Request $request)
{
    $request->validate([
        'title'       => 'required|max:200',
        'description' => 'required',
    ]);

    Post::create($request->only(['title', 'description']));

    return redirect()->route('posts.index')
        ->with('success', 'Post berhasil ditambahkan.');
}
```

```php
<form action="{{ route('posts.store') }}" method="POST">
    @csrf
    <input type="text" name="title">
    <textarea name="description"></textarea>
    <button type="submit">Submit</button>
</form>
```

- `name` di form harus sama dengan yang dipanggil di Controller.
- Model wajib punya `$fillable` agar `create()` dan `update()` bisa jalan:

```php
protected $fillable = ['title', 'description'];
```

### Update

```php
public function edit(string $id)
{
    return view('posts.edit', ['post' => Post::findOrFail($id)]);
}

public function update(Request $request, string $id)
{
    $validated = $request->validate([
        'title'       => 'required|string|min:5|max:255',
        'description' => 'required|string|min:10',
    ]);

    Post::findOrFail($id)->update($validated);

    return redirect()->route('posts.index')
        ->with('success', 'Post berhasil diperbarui.');
}
```

```php
<form action="{{ route('posts.update', $post->id) }}" method="POST">
    @csrf
    @method('PUT')
    <input type="text" name="title" value="{{ old('title', $post->title) }}">
    @error('title')
        <div>{{ $message }}</div>
    @enderror
    <textarea name="description">{{ old('description', $post->description) }}</textarea>
    <button type="submit">Submit</button>
</form>
```

### Delete

```php
public function destroy(string $id)
{
    Post::findOrFail($id)->delete();

    return redirect()->route('posts.index')
        ->with('success', 'Post berhasil dihapus.');
}
```

```php
<form action="{{ route('posts.destroy', $post->id) }}" method="POST"
      onsubmit="return confirm('Yakin mau menghapus?')">
    @csrf
    @method('DELETE')
    <button type="submit">Delete</button>
</form>
```

### Konsep penting

| Konsep | Penjelasan |
|---|---|
| **CSRF** (`@csrf`) | Token pelindung dari serangan request palsu. Lupa menulisnya = error **419** |
| **Method spoofing** | Form HTML hanya bisa GET/POST. `@method('PUT')` / `@method('DELETE')` membuat Laravel memperlakukan request sebagai PUT/DELETE |
| **`findOrFail()`** | Seperti `find()`, tapi otomatis **404** kalau data tidak ada |
| **Route model binding** | `show(Post $post)` : Laravel mengambil model otomatis dari ID di URL |
| **`old('field', $default)`** | Menampilkan isian lama saat validasi gagal, kalau tidak ada pakai data database |
| **`@error('field')`** | Menampilkan pesan error validasi |
| **Flash message** | `->with('success', '...')` di Controller, `session('success')` di View. Hilang setelah satu kali tampil. Kuncinya harus sama |

**Kenapa hapus pakai `<form>`, bukan `<a>`?**

1. `<a>` mengirim **GET**, sedangkan route hapus butuh **DELETE**.
2. GET tidak boleh mengubah data (bot bisa menghapus data tanpa sengaja).
3. GET tidak dilindungi CSRF.

**Aturan validasi umum:** `required`, `string`, `min:5`, `max:200`.

---

## 7. Eloquent ORM

**ORM** = menghubungkan tabel database dengan objek di kode.

| Database | Kode |
|---|---|
| Tabel | Model |
| Baris | Satu objek |
| Kolom | Properti |

**Keuntungan Eloquent:** query pakai sintaks PHP, aman dari SQL Injection (PDO binding), hasil berupa object, fitur lanjutan (relasi, events, scope).

### Konvensi Model (bisa diubah)

| Hal | Default | Ubah dengan |
|---|---|---|
| Nama tabel | jamak snake_case (`Post` -> `posts`) | `protected $table = '...'` |
| Primary key | `id` | `protected $primaryKey = '...'` |
| Tipe PK | auto-increment | `public $incrementing = false` |
| Timestamps | `created_at`, `updated_at` | `public $timestamps = false` |
| Koneksi | dari `.env` | `protected $connection = '...'` |

```bash
php artisan tinker          # terminal untuk mencoba Eloquent
php artisan model:show Post # lihat info model
```

### Mengambil data

```php
Post::all();                                   // semua
Post::where('id', '>', 3)->get();              // dengan syarat (get() harus di akhir)
Post::where('title', 'like', '%Post%')         // % = teks apa saja
     ->orderBy('created_at', 'desc')           // desc = besar ke kecil / terbaru dulu
     ->limit(5)
     ->get();

Post::find(1);              // satu data atau null
Post::findOrFail(1);        // satu data atau 404
Post::where(...)->first();  // baris pertama yang cocok
Post::where(...)->exists(); // true / false
```

Akhiran `OrFail` = otomatis 404 kalau tidak ketemu.

### Agregasi (hasil satu nilai)

```php
Post::count();  Post::max('id');  Post::min('id');
Buku::sum('harga');  Buku::avg('harga');
```

### Menyimpan data (5 cara)

| Cara | Keterangan |
|---|---|
| `new Post` + `save()` | Isi properti satu per satu |
| `create([...])` | Mass assignment, butuh `$fillable` |
| `firstOrCreate(cari, tambahan)` | Kalau ada: kembalikan data lama (**tidak diubah**). Kalau tidak: buat dan simpan |
| `firstOrNew(cari)` | Seperti di atas, tapi **tidak otomatis menyimpan** (perlu `save()`) |
| `updateOrCreate(cari, isi)` | Kalau ada: **di-update**. Kalau tidak: dibuat |

`$post->wasRecentlyCreated` = `true` kalau data baru dibuat.

### Mengubah data (3 cara)

```php
$post = Post::find(1); $post->title = 'Baru'; $post->save();   // ambil + set + save
Post::find(1)->update(['title' => 'Baru']);                    // update()
Post::where('id', '>', 5)->update([...]);                      // mass update (tanpa events)
```

| Method | Arti |
|---|---|
| `isDirty()` | Ada perubahan yang **belum** di-save? |
| `isClean()` | Kebalikan `isDirty()` |
| `wasChanged()` | Ada yang berubah saat `save()` **terakhir**? |
| `getOriginal('kolom')` | Nilai asli sebelum diubah |

### Mass assignment

| | `$fillable` | `$guarded` |
|---|---|---|
| Sebutan | Daftar putih | Daftar hitam |
| Artinya | Kolom yang **boleh** diisi | Kolom yang **dilarang** diisi |

- `$guarded = []` = semua kolom boleh diisi (berbahaya kalau input tidak divalidasi).
- `fill([...])` mengisi properti **tanpa menyimpan** (perlu `save()`).

### Menghapus data (3 cara)

```php
$post->delete();                          // memicu events
Post::destroy(1);  Post::destroy([4,5,6]); // by primary key
Post::where('id', '>', 10)->delete();     // mass delete: tanpa events, return jumlah baris
```

### Soft Delete (data masuk "tempat sampah")

```php
// migration baru (pakai Schema::table, bukan create)
$table->softDeletes();        // up()
$table->dropSoftDeletes();    // down()

// Model
use Illuminate\Database\Eloquent\SoftDeletes;
class Post extends Model { use SoftDeletes; }
```

| Kode | Hasil |
|---|---|
| `Post::get()` | Hanya data aktif |
| `Post::withTrashed()->get()` | Aktif + terhapus |
| `Post::onlyTrashed()->get()` | Hanya yang terhapus |
| `->restore()` | Kembalikan data |
| `->forceDelete()` | Hapus permanen |
| `$post->trashed()` | `true` kalau sudah soft-deleted |

`delete()` hanya mengisi kolom `deleted_at`, barisnya tetap ada.

### Query Scope

```php
public function scopeToday(Builder $query): Builder
{
    return $query->whereDate('created_at', today());
}
public function scopeSearch(Builder $query, string $keyword): Builder
{
    return $query->where('title', 'like', "%{$keyword}%");
}

Post::today()->get();                       // awalan "scope" dibuang, huruf pertama kecil
Post::today()->search('Post')->latest()->get();   // bisa dirantai
```

### Collection & Events

- Hasil `get()`/`all()`/`paginate()` berupa **Collection** dengan helper: `count`, `first`, `last`, `pluck`, `where`, `filter`, `map`, `each`, `isEmpty`, `toArray`, `toJson`, `groupBy`.
- `where()` di Collection menyaring di **memori**, `where()` sebelum `get()` menyaring di **database** (lebih efisien).
- **Model events:** `creating/created`, `updating/updated`, `saving/saved`, `deleting/deleted`, `retrieved`. Akhiran **-ing** = sebelum, **-ed** = sesudah.
- Penanganan events: method `boot()` di Model, atau **Observer** (`php artisan make:observer PostObserver --model=Post`, didaftarkan lewat `Post::observe(PostObserver::class)` di `AppServiceProvider`).
- Mass update/delete **tidak** memicu events.

---

## 8. Cheat Sheet

### Perintah artisan

| Perintah | Fungsi |
|---|---|
| `php artisan serve` | Jalankan server |
| `php artisan route:list` | Lihat semua route |
| `php artisan make:controller X --resource` | Buat controller CRUD |
| `php artisan make:model X --migration` | Buat model + migration |
| `php artisan make:migration nama` | Buat migration baru |
| `php artisan migrate` | Jalankan migration |
| `php artisan tinker` | Terminal percobaan Eloquent |
| `php artisan model:show X` | Info model |
| `php artisan make:observer XObserver --model=X` | Buat observer |

### Ingat baik-baik

- Semua form POST/PUT/DELETE wajib `@csrf`.
- Form edit/delete: `method="POST"` + `@method('PUT')` / `@method('DELETE')`.
- `create()` dan `update([...])` wajib `$fillable`.
- `name` input di form = kunci di `$request->input('...')`.
- `get()` harus di **akhir** query kondisi.
- `>` dan `<` tidak termasuk nilai yang sama.
- Query biasa tidak menyertakan data soft-deleted.
- `firstOrCreate` tidak mengubah data lama, `updateOrCreate` mengubahnya.
- Saat memanggil scope: buang `scope`, huruf pertama kecil (`scopeToday` -> `today()`).