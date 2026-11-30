@php($photoPath = $user->profile_photo_path ?: $fallbackPath)

<div class="{{ $size }} grid shrink-0 place-items-center overflow-hidden rounded-full bg-[#e6ede6] text-sm font-bold uppercase text-[#345236] ring-2 ring-white">
    @if ($photoPath)
        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($photoPath) }}" alt="Foto profil {{ $user->nama_user }}" class="h-full w-full object-cover" loading="lazy">
    @else
        <span aria-hidden="true">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($user->nama_user, 0, 1)) }}</span>
    @endif
</div>
