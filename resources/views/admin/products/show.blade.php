@extends('marketplace.layout')

@section('title', 'Detail Produk')

@section('content')
    <a href="{{ route('admin.dashboard') }}#produk" class="mb-5 inline-flex items-center gap-2 rounded-full border border-[#d9e3d9] bg-white px-4 py-2.5 text-sm font-semibold text-[#345236] transition hover:bg-[#f4f7f4]">
        <span aria-hidden="true">&larr;</span> Kembali ke daftar produk
    </a>

    <section class="relative isolate mb-6 overflow-hidden rounded-[2rem] bg-[#26402e] shadow-lg shadow-[#26402e]/10">
        <div class="absolute inset-0 -z-10 bg-cover bg-center" style="background-image: linear-gradient(90deg, rgba(30,51,37,.98) 0%, rgba(38,64,46,.92) 58%, rgba(38,64,46,.55) 100%), url('{{ asset('images/landing/hero-composition.png') }}')"></div>
        <div class="px-6 py-8 sm:px-10 sm:py-10 lg:px-14">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-semibold tracking-wide text-[#f5efe3]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#e9a46e]"></span>
                    DETAIL PRODUK · {{ $product->category?->name ?? 'Tanpa kategori' }}
                </span>
                <h1 class="mt-5 text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl">{{ $product->name }}</h1>
                <p class="mt-3 max-w-2xl text-sm leading-7 text-[#f4eee2]">Dikelola oleh {{ $product->store?->name ?? 'toko yang tidak tersedia' }} · ID produk #{{ $product->id }}</p>
            </div>
        </div>
    </section>

    <section class="grid items-start gap-5 lg:grid-cols-[minmax(0,1.25fr)_minmax(18rem,.75fr)]">
        <article class="overflow-hidden rounded-2xl border border-[#ede8dc] bg-white shadow-sm shadow-stone-900/[0.02]">
            @if ($product->images->isNotEmpty())
                <img src="{{ $product->images->first()->url }}" alt="Foto {{ $product->name }}" class="max-h-[30rem] w-full bg-[#f3f0e8] object-cover">
            @else
                <div class="grid min-h-56 place-items-center bg-[#f4f7f4] text-[#416743]">
                    <svg class="h-12 w-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m12 3 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5M3 16l9 5 9-5" />
                    </svg>
                </div>
            @endif
            <div class="p-5 sm:p-7">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[.14em] text-[#558257]">Tentang produk</p>
                        <h2 class="mt-1 text-xl font-bold text-[#26402e]">Deskripsi</h2>
                    </div>
                    <span class="rounded-full px-3.5 py-1.5 text-xs font-semibold {{ $product->status === 'active' ? 'bg-emerald-50 text-emerald-700' : ($product->status === 'draft' ? 'bg-amber-50 text-amber-800' : 'bg-stone-100 text-stone-700') }}">{{ ucfirst($product->status) }}</span>
                </div>
                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-stone-600">{{ $product->description ?: 'Belum ada deskripsi produk.' }}</p>
                @if ($product->craftsman_story)
                    <div class="mt-6 border-t border-[#f0ebd9] pt-5">
                        <h3 class="font-semibold text-[#26402e]">Cerita produk</h3>
                        <p class="mt-2 whitespace-pre-line text-sm leading-7 text-stone-600">{{ $product->craftsman_story }}</p>
                    </div>
                @endif
            </div>
        </article>

        <aside class="space-y-5">
            <section class="overflow-hidden rounded-2xl border border-[#ede8dc] bg-white shadow-sm shadow-stone-900/[0.02]">
                <div class="border-b border-[#f0ebd9] px-5 py-4 sm:px-6">
                    <p class="text-xs font-semibold uppercase tracking-[.14em] text-[#558257]">Ringkasan katalog</p>
                    <h2 class="mt-1 text-lg font-bold text-[#26402e]">Informasi produk</h2>
                </div>
                <dl class="divide-y divide-[#f3f0e9] px-5 sm:px-6">
                    <div class="flex items-center justify-between gap-4 py-4 text-sm">
                        <dt class="text-stone-500">Harga mulai</dt>
                        <dd class="font-semibold text-[#26402e]">Rp {{ number_format((float) $product->price_min, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-4 text-sm">
                        <dt class="text-stone-500">Total stok</dt>
                        <dd class="font-semibold text-stone-800">{{ number_format($product->variants->sum('stock')) }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-4 text-sm">
                        <dt class="text-stone-500">Berat</dt>
                        <dd class="font-semibold text-stone-800">{{ number_format((int) $product->weight_gram, 0, ',', '.') }} gram</dd>
                    </div>
                </dl>
                @if ($product->variants->isNotEmpty())
                    <div class="border-t border-[#f0ebd9] px-5 py-4 sm:px-6">
                        <h3 class="text-sm font-semibold text-[#26402e]">Varian</h3>
                        <ul class="mt-3 space-y-2">
                            @foreach ($product->variants as $variant)
                                <li class="flex items-center justify-between gap-3 rounded-xl bg-[#fbf9f4] px-3.5 py-3 text-xs">
                                    <span class="font-medium text-stone-700">{{ $variant->label ?: 'Default' }}</span>
                                    <span class="text-right text-stone-500">Rp {{ number_format((float) $variant->price, 0, ',', '.') }} · stok {{ $variant->stock }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>

            <section class="rounded-2xl border border-[#ede8dc] bg-white p-5 shadow-sm shadow-stone-900/[0.02] sm:p-6">
                <p class="text-xs font-semibold uppercase tracking-[.14em] text-[#558257]">Akun marketplace</p>
                <h2 class="mt-1 text-lg font-bold text-[#26402e]">Penjual</h2>
                @if ($product->store?->owner)
                    <div class="mt-4 flex items-center gap-3">
                        <x-admin.user-avatar :user="$product->store->owner" :fallback-path="$product->store->logo" />
                        <div class="min-w-0">
                            <p class="truncate font-semibold text-stone-800">{{ $product->store->owner->nama_user }}</p>
                            <p class="mt-1 truncate text-sm text-stone-500">{{ $product->store->name ?? 'Toko tidak tersedia' }}</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.users.show', ['userId' => $product->store->owner->id_user]) }}" class="mt-4 inline-flex rounded-full border border-[#d9e3d9] px-4 py-2.5 text-xs font-semibold text-[#345236] transition hover:bg-[#f4f7f4]">Lihat profil penjual</a>
                @else
                    <p class="mt-4 text-sm text-stone-500">Toko atau profil penjual tidak tersedia.</p>
                @endif
            </section>

            <form method="POST" action="{{ route('admin.products.destroy', ['productId' => $product->id]) }}" onsubmit="return confirm('Hapus produk ini dari katalog?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex w-full items-center justify-center gap-2 rounded-full border border-red-200 bg-white px-5 py-3 text-sm font-semibold text-red-700 transition hover:bg-red-50">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3" />
                    </svg>
                    Hapus produk
                </button>
            </form>
        </aside>
    </section>
@endsection
