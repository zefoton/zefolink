@csrf

<div class="space-y-6" x-data="{
    changes: {{ Js::from(old('changes', $changelog->changes ?: [['category' => 'Fitur Baru', 'icon' => 'sparkles', 'title' => '', 'description' => '']])) }},
    addChange() {
        this.changes.push({ category: 'Perbaikan', icon: 'check', title: '', description: '' });
    },
    removeChange(index) {
        if (this.changes.length > 1) {
            this.changes.splice(index, 1);
        } else {
            this.changes = [{ category: 'Perubahan', icon: 'sparkles', title: '', description: '' }];
        }
    }
}">
    <!-- Info Versi & Rilis -->
    <div class="organic-card p-6 space-y-4">
        <h2 class="text-lg font-semibold text-ink-100 flex items-center gap-2">
            <x-icon name="tag" class="h-5 w-5 text-ice-300" />
            Informasi Versi & Rilis
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="label">Nomor Versi <span class="text-danger">*</span></label>
                <input type="text" name="version" value="{{ old('version', $changelog->version) }}" required placeholder="v1.5.0" class="input font-mono">
                <p class="text-xs text-ink-500 mt-1">Gunakan format semver, mis. <code>v1.5.0</code></p>
                <x-input-error :messages="$errors->get('version')" class="mt-1" />
            </div>

            <div>
                <label class="label">Tanggal Rilis <span class="text-danger">*</span></label>
                <input type="date" name="release_date" value="{{ old('release_date', $changelog->release_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required class="input font-mono">
                <x-input-error :messages="$errors->get('release_date')" class="mt-1" />
            </div>

            <div>
                <label class="label">Badge Penanda (Opsional)</label>
                <input type="text" name="badge" value="{{ old('badge', $changelog->badge) }}" placeholder="Terbaru / Rilis Utama" class="input">
                <p class="text-xs text-ink-500 mt-1">Contoh: <code>Terbaru</code>, <code>Rilis Utama</code>, <code>Penting</code></p>
                <x-input-error :messages="$errors->get('badge')" class="mt-1" />
            </div>
        </div>

        <div>
            <label class="label">Ringkasan Rilis (Summary)</label>
            <textarea name="summary" rows="3" class="input text-sm" placeholder="Jelaskan secara singkat poin utama dari pembaruan versi ini...">{{ old('summary', $changelog->summary) }}</textarea>
            <p class="text-xs text-ink-500 mt-1">Teks pengantar ini akan ditampilkan tepat di bawah judul versi.</p>
            <x-input-error :messages="$errors->get('summary')" class="mt-1" />
        </div>

        <div class="pt-2">
            <label class="inline-flex items-center gap-2 cursor-pointer">
                <input type="hidden" name="is_published" value="0">
                <input type="checkbox" name="is_published" value="1" {{ old('is_published', $changelog->is_published ?? true) ? 'checked' : '' }} class="rounded border-ink-700 bg-ink-900 text-ice-300 focus:ring-ice-300/30">
                <span class="text-sm font-medium text-ink-200">Publikasikan langsung ke halaman <code>/changelog</code></span>
            </label>
        </div>
    </div>

    <!-- Poin-poin Perubahan (Dynamic List) -->
    <div class="organic-card p-6 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-ink-100 flex items-center gap-2">
                    <x-icon name="list" class="h-5 w-5 text-ice-300" />
                    Poin Perubahan (Features / Fixes)
                </h2>
                <p class="text-xs text-ink-400 mt-0.5">Tambahkan item fitur baru, perbaikan bug, atau perubahan sistem.</p>
            </div>
            <button type="button" @click="addChange()" class="btn-secondary text-xs inline-flex items-center gap-1.5">
                <x-icon name="plus" class="h-3.5 w-3.5" />
                <span>Tambah Item</span>
            </button>
        </div>

        <div class="space-y-3">
            <template x-for="(item, index) in changes" :key="index">
                <div class="rounded-lg border border-ink-800 bg-ink-950/60 p-4 space-y-3 relative group">
                    <div class="flex items-center justify-between border-b border-ink-800 pb-2">
                        <span class="text-xs font-semibold text-ice-300" x-text="'Item #' + (index + 1)"></span>
                        <button type="button" @click="removeChange(index)" class="text-xs text-danger/80 hover:text-danger inline-flex items-center gap-1">
                            <x-icon name="trash" class="h-3.5 w-3.5" />
                            <span>Hapus</span>
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="text-xs text-ink-400 font-medium">Kategori</label>
                            <select :name="'changes[' + index + '][category]'" x-model="item.category" class="input text-xs mt-1">
                                <option value="Fitur Baru">Fitur Baru</option>
                                <option value="Perbaikan">Perbaikan</option>
                                <option value="Perubahan">Perubahan</option>
                                <option value="Peningkatan">Peningkatan</option>
                                <option value="Fitur Inti">Fitur Inti</option>
                                <option value="Keamanan">Keamanan</option>
                                <option value="Dokumen Legal">Dokumen Legal</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-xs text-ink-400 font-medium">Ikon</label>
                            <select :name="'changes[' + index + '][icon]'" x-model="item.icon" class="input text-xs mt-1 font-mono">
                                <option value="sparkles">✨ sparkles (Fitur Baru / Peningkatan)</option>
                                <option value="check">✓ check (Selesai / Perbaikan)</option>
                                <option value="clock">🕒 clock (Waktu / Jadwal / Log)</option>
                                <option value="bug">🐛 bug (Bug Fix)</option>
                                <option value="shield">🛡️ shield (Keamanan)</option>
                                <option value="lock">🔒 lock (Akun / Sandi)</option>
                                <option value="server">🖥️ server (Server / Docker)</option>
                                <option value="database">🗄️ database (Database / Backup)</option>
                                <option value="star">⭐ star (Unggulan / Biolink)</option>
                                <option value="link">🔗 link (Shortlink / URL)</option>
                                <option value="phone">📞 phone (Kontak)</option>
                                <option value="megaphone">📣 megaphone (Iklan / Info)</option>
                                <option value="palette">🎨 palette (Tema / Warna)</option>
                                <option value="layout">📐 layout (Desain / Tampilan)</option>
                                <option value="users">👥 users (Sosmed / Pengguna)</option>
                                <option value="file-text">📄 file-text (Legal / Syarat)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="text-xs text-ink-400 font-medium">Judul Poin <span class="text-danger">*</span></label>
                        <input type="text" :name="'changes[' + index + '][title]'" x-model="item.title" placeholder="Contoh: Perbaikan zona waktu Asia/Jakarta" class="input text-sm mt-1">
                    </div>

                    <div>
                        <label class="text-xs text-ink-400 font-medium">Penjelasan / Deskripsi Detail</label>
                        <textarea :name="'changes[' + index + '][description]'" x-model="item.description" rows="2" placeholder="Uraikan detail apa yang diubah atau diperbaiki..." class="input text-xs mt-1"></textarea>
                    </div>
                </div>
            </template>
        </div>

        <button type="button" @click="addChange()" class="w-full py-2.5 rounded-lg border border-dashed border-ink-700 hover:border-ink-500 text-ink-400 hover:text-ink-200 text-xs font-medium inline-flex items-center justify-center gap-1.5 transition-colors">
            <x-icon name="plus" class="h-4 w-4" />
            <span>Tambah Poin Perubahan Lain</span>
        </button>
    </div>

    <!-- Catatan Tambahan / Legal Note (Opsional) -->
    <div class="organic-card p-6 space-y-4">
        <h2 class="text-lg font-semibold text-ink-100 flex items-center gap-2">
            <x-icon name="file-text" class="h-5 w-5 text-ice-300" />
            Catatan Tambahan (Opsional)
        </h2>
        <p class="text-xs text-ink-400">Teks penutup atau catatan tambahan (misalnya pengumuman kebijakan privasi / syarat layanan).</p>

        <div>
            <textarea name="note" rows="3" class="input text-sm" placeholder="Contoh: Ketentuan Layanan dan Kebijakan Privasi diperbarui seiring penambahan fitur ini...">{{ old('note', $changelog->note) }}</textarea>
            <x-input-error :messages="$errors->get('note')" class="mt-1" />
        </div>
    </div>

    <div class="flex items-center justify-end gap-3 pt-2">
        <a href="{{ route('admin.changelogs.index') }}" class="btn-secondary text-sm">Batal</a>
        <button type="submit" class="btn-primary text-sm inline-flex items-center gap-1.5">
            <x-icon name="check" class="h-4 w-4" />
            <span>Simpan Catatan Rilis</span>
        </button>
    </div>
</div>
