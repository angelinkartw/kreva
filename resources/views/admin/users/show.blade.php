@extends('marketplace.layout')

@section('title', 'Profil Akun')

@section('content')
    <a href="{{ route('admin.dashboard', ['q' => $user->nama_user]) }}" class="mb-5 inline-flex items-center gap-2 rounded-full border border-[#d9e3d9] bg-white px-4 py-2.5 text-sm font-semibold text-[#345236] transition hover:bg-[#f4f7f4]">
        <span aria-hidden="true">&larr;</span> Kembali ke dashboard
    </a>

    <section class="relative isolate mb-6 overflow-hidden rounded-[2rem] bg-[#26402e] shadow-lg shadow-[#26402e]/10">
        <div class="absolute inset-0 -z-10 bg-cover bg-center" style="background-image: linear-gradient(90deg, rgba(30,51,37,.98) 0%, rgba(38,64,46,.92) 58%, rgba(38,64,46,.55) 100%), url('{{ asset('images/landing/hero-composition.png') }}')"></div>
        <div class="absolute -right-12 -top-20 -z-10 h-64 w-64 rounded-full border border-white/10"></div>
        <div class="px-6 py-8 sm:px-10 sm:py-10 lg:px-14">
            <div class="flex items-center gap-5">
                <x-admin.user-avatar :user="$user" :fallback-path="$user->store?->logo" size="h-16 w-16 sm:h-20 sm:w-20" />
                <div class="max-w-3xl">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-semibold tracking-wide text-[#f5efe3]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#e9a46e]"></span>
                        PROFIL {{ $user->account_type === 'seller' ? 'PENJUAL' : 'PEMBELI' }}
                    </span>
                    <h1 class="mt-3 text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl">{{ $user->nama_user }}</h1>
                    <p class="mt-2 text-sm leading-7 text-[#f4eee2] sm:text-base">Informasi akun marketplace yang dapat ditinjau oleh admin.</p>
                </div>
            </div>
        </div>
    </section>

    <section aria-label="Ringkasan profil" class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <article class="rounded-2xl border border-[#ede8dc] bg-white p-5 shadow-sm shadow-stone-900/[0.02]">
            <p class="text-xs font-semibold uppercase tracking-wide text-[#558257]">Jenis akun</p>
            <p class="mt-3 text-lg font-bold text-[#26402e]">{{ $user->account_type === 'seller' ? 'Penjual' : 'Pembeli' }}</p>
            <p class="mt-1 text-xs text-stone-500">Peran di marketplace</p>
        </article>
        <article class="rounded-2xl border border-[#ede8dc] bg-white p-5 shadow-sm shadow-stone-900/[0.02]">
            <p class="text-xs font-semibold uppercase tracking-wide text-[#558257]">Bergabung</p>
            <p class="mt-3 text-lg font-bold text-[#26402e]">{{ $user->created_at?->format('d M Y') ?? '—' }}</p>
            <p class="mt-1 text-xs text-stone-500">Tanggal akun dibuat</p>
        </article>
        <article class="rounded-2xl border border-[#ede8dc] bg-white p-5 shadow-sm shadow-stone-900/[0.02]">
            <p class="text-xs font-semibold uppercase tracking-wide text-[#558257]">ID akun</p>
            <p class="mt-3 text-lg font-bold text-[#26402e]">#{{ $user->id_user }}</p>
            <p class="mt-1 text-xs text-stone-500">Identitas internal akun</p>
        </article>
        <article class="rounded-2xl border border-[#ede8dc] bg-white p-5 shadow-sm shadow-stone-900/[0.02]">
            <p class="text-xs font-semibold uppercase tracking-wide text-[#558257]">Email</p>
            <p class="mt-3 break-all text-sm font-semibold text-[#26402e]">{{ $user->email ?: 'Belum diisi' }}</p>
            <p class="mt-1 text-xs text-stone-500">Kontak akun</p>
        </article>
    </section>

    @if ($user->account_type === 'seller')
        <section class="overflow-hidden rounded-2xl border border-[#ede8dc] bg-white shadow-sm shadow-stone-900/[0.02]">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#f0ebd9] px-5 py-5 sm:px-7">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[.14em] text-[#558257]">Detail penjual</p>
                    <h2 class="mt-1 text-xl font-bold text-[#26402e]">Informasi toko</h2>
                </div>
                @if ($user->store)
                    <span class="rounded-full px-3.5 py-1.5 text-xs font-semibold {{ $user->store->verification_status === 'verified' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">{{ ucfirst($user->store->verification_status) }}</span>
                @endif
            </div>
            @if ($user->store)
                <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-7">
                    <div class="rounded-xl bg-[#fbf9f4] p-4">
                        <p class="text-xs font-medium text-stone-500">Nama toko</p>
                        <p class="mt-1 font-semibold text-stone-800">{{ $user->store->name }}</p>
                    </div>
                    <div class="rounded-xl bg-[#fbf9f4] p-4">
                        <p class="text-xs font-medium text-stone-500">Lokasi</p>
                        <p class="mt-1 font-semibold text-stone-800">{{ collect([$user->store->city, $user->store->province])->filter()->join(', ') ?: 'Belum diisi' }}</p>
                    </div>
                    <div class="rounded-xl bg-[#fbf9f4] p-4">
                        <p class="text-xs font-medium text-stone-500">Toko dibuat</p>
                        <p class="mt-1 font-semibold text-stone-800">{{ $user->store->created_at?->format('d M Y') ?? '—' }}</p>
                    </div>
                    <div class="rounded-xl bg-[#fbf9f4] p-4">
                        <p class="text-xs font-medium text-stone-500">Status verifikasi</p>
                        <p class="mt-1 font-semibold text-stone-800">{{ ucfirst($user->store->verification_status) }}</p>
                    </div>
                    <div class="rounded-xl bg-[#fbf9f4] p-4 sm:col-span-2">
                        <p class="text-xs font-medium text-stone-500">Deskripsi toko</p>
                        <p class="mt-1 whitespace-pre-line text-sm leading-6 text-stone-700">{{ $user->store->description ?: 'Belum ada deskripsi.' }}</p>
                    </div>
                </div>
            @else
                <div class="px-5 py-10 text-center sm:px-8">
                    <div class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-[#f4f7f4] text-[#416743]">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 10h18M5 10V6l1-2h12l1 2v4m-14 0v10h14V10m-9 10v-6h4v6" />
                        </svg>
                    </div>
                    <h3 class="mt-4 font-semibold text-[#26402e]">Toko belum dibuat</h3>
                    <p class="mt-1 text-sm text-stone-500">Penjual ini belum melengkapi informasi tokonya.</p>
                </div>
            @endif
        </section>
    @endif
@endsection
