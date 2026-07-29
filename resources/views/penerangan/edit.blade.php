<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Penerangan Jalan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased">
    <div class="container mx-auto px-4 py-10 max-w-xl">
        
        <div class="bg-white shadow-md rounded-lg p-6">
            <h1 class="text-xl font-bold text-gray-800 mb-6">Edit Data Penerangan Jalan</h1>

            <form action="{{ route('penerangan.update', $penerangan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Nama Jalan -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Nama Jalan</label>
                    <input type="text" name="nama_jalan" value="{{ old('nama_jalan', $penerangan->nama_jalan) }}" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>

                <!-- Kelurahan -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kelurahan</label>
                    <select name="kelurahan_id" required class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Pilih Kelurahan --</option>
                        @foreach($kelurahan as $item)
                            <option value="{{ $item->id }}" {{ $penerangan->kelurahan_id == $item->id ? 'selected' : '' }}>
                                {{ $item->nama_kelurahan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Kondisi -->
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Kondisi Lampu</label>
                    <select name="kondisi" required class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="Baik" {{ $penerangan->kondisi == 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Rusak Ringan" {{ $penerangan->kondisi == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                        <option value="Rusak Berat" {{ $penerangan->kondisi == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                    </select>
                </div>

                <!-- Keterangan -->
                <div class="mb-6">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Keterangan</label>
                    <textarea name="keterangan" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('keterangan', $penerangan->keterangan) }}</textarea>
                </div>

                <!-- Tombol Aksi -->
                <div class="flex items-center justify-between">
                    <a href="{{ route('penerangan.index') }}" class="text-gray-600 hover:text-gray-800 text-sm font-semibold">Kembali</a>
                    <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white font-bold py-2 px-4 rounded-lg shadow transition">
                        Perbarui Data
                    </button>
                </div>
            </form>
        </div>

    </div>
</body>
</html>