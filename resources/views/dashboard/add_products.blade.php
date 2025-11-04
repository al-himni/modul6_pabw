<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Tambah Produk</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f4f4f4;
      margin: 0;
      padding: 2rem;
    }

    .card {
      background: white;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
      max-width: 1000px;
      margin: auto;
    }

    h1 {
      margin-bottom: 1.5rem;
    }

    form {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    .form-group {
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"],
    select,
    textarea {
      padding: 0.75rem;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
    }

    textarea {
      resize: vertical;
    }

    .form-columns {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 2rem;
    }

    .btn {
      display: inline-block;
      padding: 0.75rem 1.5rem;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      cursor: pointer;
      text-decoration: none;
      color: white;
    }

    .btn-success {
      background-color: #28a745;
    }

    .btn-danger {
      background-color: #dc3545;
    }

    small {
      color: #666;
    }

    .alert-error {
      color: red;
      background-color: #ffe0e0;
      border: 1px solid red;
      padding: 0.75rem;
      margin-bottom: 1rem;
      border-radius: 4px;
    }

    .alert-success {
      color: green;
      background-color: #e0ffe0;
      border: 1px solid green;
      padding: 0.75rem;
      margin-bottom: 1rem;
      border-radius: 4px;
    }
  </style>
</head>
<body>

<div class="card">
  <h1>➕ Tambah Produk Baru</h1>

  @if ($errors->any())
    <div class="alert-error">
      @foreach ($errors->all() as $error)
        {{ $error }}<br>
      @endforeach
    </div>
  @endif

  @if (session('error'))
    <div class="alert-error">
      {{ session('error') }}
    </div>
  @endif

  @if (session('success'))
    <div class="alert-success">
      {{ session('success') }}
    </div>
  @endif

  <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="form-columns">
      <div>
        <div class="form-group">
          <label>Nama Produk:</label>
          <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" required placeholder="Masukkan nama produk">
        </div>

        <div class="form-group">
          <label>Kategori:</label>
          <select name="id_kat" required>
            <option value="">Pilih kategori</option>
            @foreach ($kategoriList as $kat)
              <option value="{{ $kat['id_kat'] }}" {{ old('id_kat') == $kat['id_kat'] ? 'selected' : '' }}>
                {{ $kat['nama_kat'] }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label>Harga (Rp):</label>
          <input type="number" name="harga" value="{{ old('harga') }}" required placeholder="0" min="0">
        </div>

        <div class="form-group">
          <label>Stok:</label>
          <input type="number" name="stok" value="{{ old('stok') }}" required placeholder="0" min="0">
        </div>

        <div class="form-group">
          <label>Satuan (opsional):</label>
          <input type="text" name="satuan" value="{{ old('satuan') }}" placeholder="misal: gram, kg, pcs">
        </div>
      </div>

      <div>
        <div class="form-group">
          <label>Gambar Produk:</label>
          <input type="file" name="gambar" accept="image/*">
          <small>Format: JPG, PNG, maksimal 2MB</small>
        </div>

        <div class="form-group">
          <label>Status Produk:</label>
          <select name="statusPro" required>
            <option value="Aktif" {{ old('statusPro') == 'Aktif' ? 'selected' : '' }}>Aktif</option>
            <option value="Tidak Aktif" {{ old('statusPro') == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
          </select>
        </div>
      </div>
    </div>

    <div style="display: flex; gap: 1rem;">
      <button type="submit" class="btn btn-success">💾 Simpan Produk</button>
      <a href="{{ route('dashboard.products') }}" class="btn btn-danger">❌ Batal</a>
    </div>
  </form>
</div>

</body>
</html>