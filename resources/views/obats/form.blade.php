<div class="grid gap-5 md:grid-cols-2">
    @php($value = fn ($field, $default = '') => old($field, $obat->{$field} ?? $default))

    <div>
        <label class="mb-1.5 block text-sm font-semibold text-slate-700">Kode Obat <span class="text-red-600">*</span></label>
        <input type="text" name="kode_obat" value="{{ $value('kode_obat') }}" required maxlength="255" class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
    </div>
    <div>
        <label class="mb-1.5 block text-sm font-semibold text-slate-700">Nama Obat <span class="text-red-600">*</span></label>
        <input type="text" name="nama_obat" value="{{ $value('nama_obat') }}" required maxlength="255" class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
    </div>
    <div>
        <label class="mb-1.5 block text-sm font-semibold text-slate-700">Kategori</label>
        <input type="text" name="kategori" value="{{ $value('kategori') }}" list="kategori-obat" placeholder="Contoh: Analgesik" class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
        <datalist id="kategori-obat"><option value="Analgesik"><option value="Antibiotik"><option value="Vitamin"><option value="Sirup"><option value="Alat Kesehatan"></datalist>
    </div>
    <div>
        <label class="mb-1.5 block text-sm font-semibold text-slate-700">Satuan <span class="text-red-600">*</span></label>
        <input type="text" name="satuan" value="{{ $value('satuan', 'Strip') }}" required maxlength="255" class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
    </div>
    <div>
        <label class="mb-1.5 block text-sm font-semibold text-slate-700">Stok <span class="text-red-600">*</span></label>
        <input type="number" name="stok" value="{{ $value('stok', 0) }}" required min="0" step="1" class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
    </div>
    <div>
        <label class="mb-1.5 block text-sm font-semibold text-slate-700">Stok Minimum <span class="text-red-600">*</span></label>
        <input type="number" name="stok_minimum" value="{{ $value('stok_minimum', 10) }}" required min="0" step="1" class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
    </div>
    <div>
        <label class="mb-1.5 block text-sm font-semibold text-slate-700">Tanggal Kedaluwarsa</label>
        <input type="date" name="tanggal_kedaluwarsa" value="{{ old('tanggal_kedaluwarsa', isset($obat) && $obat->tanggal_kedaluwarsa ? $obat->tanggal_kedaluwarsa->format('Y-m-d') : '') }}" class="w-full rounded-lg border-slate-300 focus:border-teal-600 focus:ring-teal-600">
    </div>
</div>

<div class="mt-6 flex justify-end gap-3 border-t border-slate-100 pt-5">
    <a href="{{ route('obats.index') }}" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</a>
    <button type="submit" class="rounded-lg bg-teal-700 px-5 py-2.5 text-sm font-semibold text-white hover:bg-teal-800">{{ $buttonText }}</button>
</div>
