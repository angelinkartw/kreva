@extends('marketplace.layout')

@section('title', 'Dashboard Admin')

@section('content')
    <section class="relative isolate mb-8 overflow-hidden rounded-[2rem] bg-[#26402e] shadow-lg shadow-[#26402e]/10">
        <div class="absolute inset-0 -z-10 bg-cover bg-center" style="background-image: linear-gradient(90deg, rgba(30,51,37,.98) 0%, rgba(38,64,46,.92) 50%, rgba(38,64,46,.48) 100%), url('{{ asset('images/landing/hero-composition.png') }}')"></div>
        <div class="absolute -right-20 -top-28 -z-10 h-80 w-80 rounded-full border border-white/10"></div>
        <div class="absolute -right-8 -top-16 -z-10 h-56 w-56 rounded-full border border-white/10"></div>
        <div class="px-6 py-9 sm:px-10 sm:py-12 lg:px-14">
            <div class="max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-semibold tracking-wide text-[#f5efe3]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#e9a46e]"></span>
                    PANEL ADMINISTRASI
                </span>
                <h1 class="mt-5 text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl lg:text-5xl">
                    Halo Admin
                </h1>
                <p class="mt-3 max-w-xl text-sm leading-7 text-[#f4eee2] sm:text-base">
                    Kelola katalog dan pantau akun penjual serta pembeli dalam satu ruang kerja.
                </p>
                <nav aria-label="Navigasi dashboard admin" class="mt-7 flex flex-wrap gap-3">
                    <a href="#produk" class="inline-flex items-center rounded-full bg-[#f8f5ee] px-5 py-3 text-sm font-semibold text-[#26402e] shadow-sm transition hover:-translate-y-0.5 hover:bg-white">Kelola produk</a>
                    <a href="#penjual" class="inline-flex items-center rounded-full border border-white/35 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Profil penjual</a>
                    <a href="#pembeli" class="inline-flex items-center rounded-full border border-white/35 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Profil pembeli</a>
                </nav>
            </div>
        </div>
    </section>

    <section aria-label="Ringkasan marketplace" class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <article class="rounded-2xl border border-[#ede8dc] bg-white p-5 shadow-sm shadow-stone-900/[0.02]">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-stone-500">Total produk</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#e6ede6] text-[#345236]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="m12 3 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5M3 16l9 5 9-5" />
                    </svg>
                </span>
            </div>
            <p class="mt-4 text-3xl font-bold tracking-tight text-[#26402e]">{{ number_format($productCount) }}</p>
            <p class="mt-1 text-xs text-stone-500">Produk yang dikelola di katalog</p>
        </article>
        <article class="rounded-2xl border border-[#ede8dc] bg-white p-5 shadow-sm shadow-stone-900/[0.02]">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-stone-500">Penjual</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-50 text-emerald-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m6-10a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm10 10v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </span>
            </div>
            <p class="mt-4 text-3xl font-bold tracking-tight text-[#26402e]">{{ number_format($sellerCount) }}</p>
            <p class="mt-1 text-xs text-stone-500">Akun pelaku usaha terdaftar</p>
        </article>
        <article class="rounded-2xl border border-[#ede8dc] bg-white p-5 shadow-sm shadow-stone-900/[0.02]">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-stone-500">Pembeli</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#f8ede1] text-[#b65b2d]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 8H6m5 13h.01M18 21h.01" />
                    </svg>
                </span>
            </div>
            <p class="mt-4 text-3xl font-bold tracking-tight text-[#26402e]">{{ number_format($buyerCount) }}</p>
            <p class="mt-1 text-xs text-stone-500">Akun pelanggan terdaftar</p>
        </article>
        <article class="rounded-2xl border border-[#ede8dc] bg-white p-5 shadow-sm shadow-stone-900/[0.02]">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-stone-500">UMKM</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-[#f4f7f4] text-[#345236]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M3 10h18M5 10V6l1-2h12l1 2v4m-14 0v10h14V10m-9 10v-6h4v6" />
                    </svg>
                </span>
            </div>
            <p class="mt-4 text-3xl font-bold tracking-tight text-[#26402e]">{{ number_format($umkmCount) }}</p>
            <p class="mt-1 text-xs text-stone-500">Data usaha yang terdaftar</p>
        </article>
        <article class="rounded-2xl border border-[#ede8dc] bg-white p-5 shadow-sm shadow-stone-900/[0.02]">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-stone-500">Survei selesai</p>
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-emerald-50 text-emerald-700">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m5 12 4 4L19 6" />
                    </svg>
                </span>
            </div>
            <p class="mt-4 text-3xl font-bold tracking-tight text-[#26402e]">{{ number_format($completedAssessmentCount) }}</p>
            <p class="mt-1 text-xs text-stone-500">Dari {{ number_format($assessmentCount) }} respon</p>
        </article>
    </section>

    <section class="mb-8 overflow-hidden rounded-2xl border border-[#ede8dc] bg-white shadow-sm shadow-stone-900/[0.02]">
        <div class="border-b border-[#f0ebd9] px-5 py-5 sm:px-7">
            <p class="text-xs font-semibold uppercase tracking-[.14em] text-[#558257]">Ringkasan survei</p>
            <h2 class="mt-1 text-xl font-bold text-[#26402e] sm:text-2xl">Sebaran UMKM berdasarkan tipe bisnis</h2>
            <p class="mt-1 text-sm text-stone-500">Distribusi dari kategori industri yang diisi pada data UMKM.</p>
        </div>
        @if (! $industryDataAvailable)
            <div role="status" class="px-5 py-10 text-center sm:px-8">
                <p class="font-semibold text-[#26402e]">Data UMKM belum tersedia</p>
                <p class="mt-1 text-sm text-stone-500">Data kategori bisnis survei belum tersedia untuk ditampilkan.</p>
            </div>
        @elseif ($industryTotal === 0)
            <div class="px-5 py-10 text-center sm:px-8">
                <p class="font-semibold text-[#26402e]">Belum ada data UMKM</p>
                <p class="mt-1 text-sm text-stone-500">Grafik akan terisi setelah data UMKM dan tipe bisnis tercatat.</p>
            </div>
        @else
            <div class="grid items-center gap-8 p-5 sm:p-7 md:grid-cols-[minmax(14rem,.8fr)_minmax(0,1.2fr)]">
                <div class="flex flex-col items-center justify-center">
                    <div role="img" aria-label="Grafik lingkaran tipe bisnis UMKM" class="relative h-52 w-52 rounded-full p-5 shadow-inner" style="{{ $industryChartStyle }}">
                        <div class="flex h-full w-full flex-col items-center justify-center rounded-full bg-white text-center shadow-sm">
                            <span class="text-3xl font-bold tracking-tight text-[#26402e]">{{ number_format($industryTotal) }}</span>
                            <span class="mt-1 text-xs font-medium uppercase tracking-wide text-stone-500">Total UMKM</span>
                        </div>
                    </div>
                    <p class="mt-4 text-xs text-stone-500">Total respon survei UMKM: {{ number_format($assessmentCount) }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-semibold text-[#26402e]">Kategori industri</h3>
                    <ul class="mt-3 space-y-4">
                        @foreach ($industryDistribution as $industry)
                            @php($industryPercent = $industryTotal > 0 ? $industry['count'] / $industryTotal * 100 : 0)
                            <li>
                                <div class="mb-2 flex items-center justify-between gap-3 text-sm">
                                    <span class="flex min-w-0 items-center gap-2.5 font-medium text-stone-700">
                                        <span class="h-3 w-3 shrink-0 rounded-full" style="background-color: {{ $industry['color'] }}"></span>
                                        <span class="truncate">{{ $industry['label'] }}</span>
                                    </span>
                                    <span class="shrink-0 text-stone-500">{{ number_format($industry['count']) }} · {{ number_format($industryPercent, 1) }}%</span>
                                </div>
                                <div class="h-2 overflow-hidden rounded-full bg-[#f3f0e9]">
                                    <div class="h-full rounded-full" style="width: {{ $industryPercent }}%; background-color: {{ $industry['color'] }}"></div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-6 rounded-xl bg-[#f4f7f4] px-4 py-3 text-xs leading-5 text-[#345236]">
                        Survei selesai: <strong>{{ number_format($completedAssessmentCount) }}</strong> dari <strong>{{ number_format($assessmentCount) }}</strong> respon.
                    </div>
                </div>
            </div>
        @endif
    </section>

    <form method="GET" action="{{ route('admin.dashboard') }}" class="mb-8 rounded-2xl border border-[#ede8dc] bg-white p-4 shadow-sm shadow-stone-900/[0.02] sm:p-5">
        <label for="q" class="mb-2 block text-sm font-semibold text-[#26402e]">Cari di panel admin</label>
        <div class="flex flex-col gap-3 sm:flex-row">
            <div class="relative min-w-0 flex-1">
                <svg class="pointer-events-none absolute left-4 top-1/2 h-4 w-4 -translate-y-1/2 text-stone-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <circle cx="11" cy="11" r="7" stroke-width="1.8" />
                    <path stroke-linecap="round" stroke-width="1.8" d="m16 16 4 4" />
                </svg>
                <input id="q" name="q" type="search" value="{{ $search }}" placeholder="Nama produk, toko, nama akun, atau email"
                    class="w-full rounded-xl border border-stone-200 bg-[#fbf9f4] py-3 pl-11 pr-4 text-sm focus:border-[#558257] focus:outline-none focus:ring-2 focus:ring-green-100">
            </div>
            <div class="flex gap-2">
                <button type="submit" class="inline-flex flex-1 items-center justify-center rounded-full bg-[#26402e] px-6 py-3 text-sm font-semibold text-white transition hover:bg-[#1e3325] sm:flex-none">Cari</button>
                @if ($search !== '')
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex flex-1 items-center justify-center rounded-full border border-[#d9e3d9] px-5 py-3 text-sm font-semibold text-[#345236] transition hover:bg-[#f4f7f4] sm:flex-none">Reset</a>
                @endif
            </div>
        </div>
    </form>

    <section id="produk" class="mb-10 scroll-mt-6">
        <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[.14em] text-[#558257]">Moderasi katalog</p>
                <h2 class="mt-1 text-xl font-bold text-[#26402e] sm:text-2xl">Produk</h2>
                <p class="mt-1 text-sm text-stone-500">Tinjau detail produk dan hapus yang tidak sesuai.</p>
            </div>
            <span class="rounded-full bg-[#f4f7f4] px-3.5 py-1.5 text-xs font-semibold text-[#345236]">{{ $products->total() }} produk</span>
        </div>
        <div class="overflow-hidden rounded-2xl border border-[#ede8dc] bg-white shadow-sm shadow-stone-900/[0.02]">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#f0ebd9] text-left text-sm">
                    <thead class="bg-[#fbf9f4] text-[11px] uppercase tracking-[.12em] text-stone-500">
                        <tr>
                            <th class="px-5 py-4">Produk</th>
                            <th class="px-5 py-4">Toko / Penjual</th>
                            <th class="px-5 py-4">Kategori</th>
                            <th class="px-5 py-4">Harga / Stok</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#f3f0e9]">
                        @forelse ($products as $product)
                            <tr class="transition hover:bg-[#fcfbf7]">
                                <td class="max-w-xs px-5 py-4 sm:px-6">
                                    <div class="flex min-w-52 items-center gap-3">
                                        @if ($product->images->isNotEmpty())
                                            <img src="{{ $product->images->first()->url }}" alt="Foto {{ $product->name }}" class="h-12 w-12 shrink-0 rounded-xl bg-[#f3f0e8] object-cover" loading="lazy">
                                        @else
                                            <div class="grid h-12 w-12 shrink-0 place-items-center rounded-xl bg-[#f4f7f4] text-[#416743]" aria-label="Foto produk tidak tersedia">
                                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="m12 3 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5M3 16l9 5 9-5" />
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="min-w-0">
                                            <p class="truncate font-semibold text-stone-900">{{ $product->name }}</p>
                                            <p class="mt-1 text-xs text-stone-500">#{{ $product->id }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 sm:px-6">
                                    <p class="font-medium">{{ $product->store?->name ?? 'Toko tidak tersedia' }}</p>
                                    <p class="mt-1 text-xs text-stone-500">{{ $product->store?->owner?->nama_user ?? '—' }}</p>
                                </td>
                                <td class="px-5 py-4">{{ $product->category?->name ?? '—' }}</td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <p>Rp {{ number_format((float) $product->price_min, 0, ',', '.') }}</p>
                                    <p class="mt-1 text-xs text-stone-500">Stok {{ $product->variants_sum_stock ?? 0 }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $product->status === 'active' ? 'bg-emerald-50 text-emerald-700' : ($product->status === 'draft' ? 'bg-amber-50 text-amber-800' : 'bg-stone-100 text-stone-700') }}">{{ ucfirst($product->status) }}</span>
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.products.show', ['productId' => $product->id]) }}" class="rounded-full border border-[#d9e3d9] px-3.5 py-2 text-xs font-semibold text-[#345236] transition hover:bg-[#f4f7f4]">Lihat</a>
                                        <form method="POST" action="{{ route('admin.products.destroy', ['productId' => $product->id]) }}" onsubmit="return confirm('Hapus produk ini dari katalog?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-full border border-red-200 px-3.5 py-2 text-xs font-semibold text-red-700 transition hover:bg-red-50">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-12 text-center text-sm text-stone-500">Tidak ada produk yang cocok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($products->hasPages())
                <div class="border-t border-[#f0ebd9] px-5 py-4">{{ $products->links() }}</div>
            @endif
        </div>
    </section>

    <section id="penjual" class="mb-10 scroll-mt-6">
        <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[.14em] text-[#558257]">Akun marketplace</p>
                <h2 class="mt-1 text-xl font-bold text-[#26402e] sm:text-2xl">Profil Penjual</h2>
                <p class="mt-1 text-sm text-stone-500">Informasi dasar penjual dan toko terdaftar.</p>
            </div>
            <span class="rounded-full bg-[#f4f7f4] px-3.5 py-1.5 text-xs font-semibold text-[#345236]">{{ $sellers->total() }} penjual</span>
        </div>
        <div class="overflow-hidden rounded-2xl border border-[#ede8dc] bg-white shadow-sm shadow-stone-900/[0.02]">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#f0ebd9] text-left text-sm">
                    <thead class="bg-[#fbf9f4] text-[11px] uppercase tracking-[.12em] text-stone-500">
                        <tr><th class="px-5 py-4">Akun</th><th class="px-5 py-4">Email</th><th class="px-5 py-4">Toko</th><th class="px-5 py-4">Verifikasi</th><th class="px-5 py-4">Profil</th></tr>
                    </thead>
                    <tbody class="divide-y divide-[#f3f0e9]">
                        @forelse ($sellers as $seller)
                            <tr class="transition hover:bg-[#fcfbf7]">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <x-admin.user-avatar :user="$seller" :fallback-path="$seller->store?->logo" />
                                        <span class="font-semibold text-stone-800">{{ $seller->nama_user }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4">{{ $seller->email ?: '—' }}</td>
                                <td class="px-5 py-4">{{ $seller->store?->name ?? 'Belum memiliki toko' }}</td>
                                <td class="px-5 py-4">
                                    @if ($seller->store)
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $seller->store->verification_status === 'verified' ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-800' }}">{{ ucfirst($seller->store->verification_status) }}</span>
                                    @else
                                        <span class="text-stone-400">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4"><a href="{{ route('admin.users.show', ['userId' => $seller->id_user]) }}" class="rounded-full border border-[#d9e3d9] px-3.5 py-2 text-xs font-semibold text-[#345236] transition hover:bg-[#f4f7f4]">Lihat profil</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-stone-500">Tidak ada penjual yang cocok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($sellers->hasPages())
                <div class="border-t border-[#f0ebd9] px-5 py-4">{{ $sellers->links() }}</div>
            @endif
        </div>
    </section>

    <section id="pembeli" class="scroll-mt-6">
        <div class="mb-4 flex flex-wrap items-end justify-between gap-2">
            <div>
                <p class="text-xs font-semibold uppercase tracking-[.14em] text-[#558257]">Akun marketplace</p>
                <h2 class="mt-1 text-xl font-bold text-[#26402e] sm:text-2xl">Profil Pembeli</h2>
                <p class="mt-1 text-sm text-stone-500">Akun pelanggan yang menggunakan marketplace KREVA.</p>
            </div>
            <span class="rounded-full bg-[#f4f7f4] px-3.5 py-1.5 text-xs font-semibold text-[#345236]">{{ $buyers->total() }} pembeli</span>
        </div>
        <div class="overflow-hidden rounded-2xl border border-[#ede8dc] bg-white shadow-sm shadow-stone-900/[0.02]">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#f0ebd9] text-left text-sm">
                    <thead class="bg-[#fbf9f4] text-[11px] uppercase tracking-[.12em] text-stone-500">
                        <tr><th class="px-5 py-4">Akun</th><th class="px-5 py-4">Email</th><th class="px-5 py-4">Bergabung</th><th class="px-5 py-4">Profil</th></tr>
                    </thead>
                    <tbody class="divide-y divide-[#f3f0e9]">
                        @forelse ($buyers as $buyer)
                            <tr class="transition hover:bg-[#fcfbf7]">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <x-admin.user-avatar :user="$buyer" />
                                        <span class="font-semibold text-stone-800">{{ $buyer->nama_user }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4">{{ $buyer->email ?: '—' }}</td>
                                <td class="px-5 py-4">{{ $buyer->created_at?->format('d M Y') ?? '—' }}</td>
                                <td class="px-5 py-4"><a href="{{ route('admin.users.show', ['userId' => $buyer->id_user]) }}" class="rounded-full border border-[#d9e3d9] px-3.5 py-2 text-xs font-semibold text-[#345236] transition hover:bg-[#f4f7f4]">Lihat profil</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-12 text-center text-sm text-stone-500">Tidak ada pembeli yang cocok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($buyers->hasPages())
                <div class="border-t border-[#f0ebd9] px-5 py-4">{{ $buyers->links() }}</div>
            @endif
        </div>
    </section>
@endsection
