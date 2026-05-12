<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculator</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="min-h-screen bg-zinc-100 text-zinc-900">
    <div class="mx-auto max-w-3xl px-6 py-10">
        <header class="mb-8 rounded-xl bg-white p-6 shadow-sm">
            <h1 class="text-3xl font-bold">Kalkulator</h1>
            <p class="mt-2 text-sm text-zinc-600">Tambah, kurang, kali, dan bagi dua angka.</p>
        </header>

        <div class="rounded-xl bg-white p-6 shadow-sm">
            <form action="{{ route('calculator.calculate') }}" method="post" class="space-y-6">
                @csrf

                <div>
                    <label class="block text-sm font-semibold text-zinc-700">Angka 1</label>
                    <input type="number" name="angka1" step="any" value="{{ old('angka1', $angka1 ?? '') }}"
                        class="mt-2 w-full rounded border border-zinc-300 bg-zinc-50 px-4 py-3 focus:border-blue-500 focus:outline-none" />
                    @error('angka1')
                        <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-zinc-700">Operasi</label>
                    <select name="operasi"
                        class="mt-2 w-full rounded border border-zinc-300 bg-zinc-50 px-4 py-3 focus:border-blue-500 focus:outline-none">
                        <option value="tambah" {{ old('operasi', $operasi ?? '') === 'tambah' ? 'selected' : '' }}>Tambah</option>
                        <option value="kurang" {{ old('operasi', $operasi ?? '') === 'kurang' ? 'selected' : '' }}>Kurang</option>
                        <option value="kali" {{ old('operasi', $operasi ?? '') === 'kali' ? 'selected' : '' }}>Kali</option>
                        <option value="bagi" {{ old('operasi', $operasi ?? '') === 'bagi' ? 'selected' : '' }}>Bagi</option>
                    </select>
                    @error('operasi')
                        <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-semibold text-zinc-700">Angka 2</label>
                    <input type="number" name="angka2" step="any" value="{{ old('angka2', $angka2 ?? '') }}"
                        class="mt-2 w-full rounded border border-zinc-300 bg-zinc-50 px-4 py-3 focus:border-blue-500 focus:outline-none" />
                    @error('angka2')
                        <div class="mt-1 text-sm text-red-600">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit"
                    class="rounded bg-blue-600 px-5 py-3 text-white transition hover:bg-blue-700">Hitung</button>
            </form>

            @if(isset($hasil))
                <div class="mt-8 rounded border border-green-200 bg-emerald-50 p-4 text-green-900">
                    <h2 class="font-semibold">Hasil</h2>
                    <p class="mt-2 text-lg">{{ $keterangan }}</p>
                </div>
            @endif
        </div>

        <div class="mt-6 text-sm text-zinc-600">
            <p>Atau gunakan API: <code>/calculator/{angka1}/{angka2}/{operasi}</code></p>
            <p>Contoh: <code>/calculator/12/4/tambah</code></p>
        </div>
    </div>
</body>

</html>
