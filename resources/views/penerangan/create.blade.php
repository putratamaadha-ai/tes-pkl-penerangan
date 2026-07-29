<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Penerangan Jalan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="container mx-auto px-4 py-10 max-w-xl">
        
        <div class="bg-white shadow-md rounded-lg p-6">
            <h1 class="text-xl font-bold text-gray-800 mb-6">Tambah Data Penerangan Jalan</h1>

            <form action="{{ route('penerangan.store') }}" method="POST">
                @csrf

                <!-- Nama Jalan -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Jalan</label>
                    <input type="text" name="nama_jalan" value="{{ old('nama_jalan') }}" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Contoh: Jl. Sudirman">
                </div>

                <!-- Kelurahan -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kelurahan</label>
                    <select name="kelurahan_id" required class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Kelurahan --</option>
                        @foreach($kelurahan as $item)
                            <option value="{{ $item->id }}">{{ $item->nama_kelurahan }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Kondisi -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kondisi Lampu</label>
                    <select name="kondisi" required class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="Baik">Baik</option>
                        <option value="Rusak Ringan">Rusak Ringan</option>
                        <option value="Rusak Berat">Rusak Berat</option>
                    </select>
                </div>

                <!-- Keterangan -->
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Keterangan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center justify-between">
                    <a href="{{ route('penerangan.index') }}" class="text-gray-600 hover:text-gray-800 text-sm font-semibold">Kembali</a>
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-lg shadow transition">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>

    </div>
</body>
</html>