<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">Foto Profil</h2>
        <p class="mt-1 text-sm text-gray-600">Unggah foto JPG, PNG, atau WEBP. Ukuran maksimal 5 MB.</p>
    </header>

    <div class="mt-5 flex items-center gap-4">
        @if ($user->profile_photo_path)
            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($user->profile_photo_path) }}" alt="Foto profil {{ $user->nama_user }}" class="h-16 w-16 rounded-full object-cover">
        @else
            <div class="grid h-16 w-16 place-items-center rounded-full bg-[#e6ede6] text-xl font-bold uppercase text-[#345236]" aria-label="Foto profil belum diunggah">
                {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->nama_user, 0, 1)) }}
            </div>
        @endif
        @if (session('status') === 'profile-photo-updated')
            <p role="status" class="text-sm font-medium text-green-700">Foto profil berhasil diperbarui.</p>
        @endif
    </div>

    <form method="POST" action="{{ route('profile.photo.update') }}" enctype="multipart/form-data" class="mt-5 space-y-4">
        @csrf
        <div>
            <x-input-label for="photo" value="Pilih foto profil" />
            <input id="photo" name="photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required
                class="mt-1 block w-full rounded-md border border-gray-300 text-sm text-gray-700 file:mr-4 file:rounded-md file:border-0 file:bg-[#e6ede6] file:px-4 file:py-2 file:font-semibold file:text-[#345236] hover:file:bg-[#dce7dc]">
            <x-input-error class="mt-2" :messages="$errors->get('photo')" />
        </div>
        <x-primary-button>Simpan foto</x-primary-button>
    </form>
</section>
