<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Product;
use App\Models\Umkm;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
        ]);
        $search = trim($filters['q'] ?? '');

        $products = Product::query()
            ->with(['category:id,name', 'store:id,user_id,name', 'store.owner:id_user,nama_user', 'images'])
            ->withSum('variants', 'stock')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('products.name', 'like', "%{$search}%")
                        ->orWhereHas('store', fn ($store) => $store->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('products.created_at')
            ->paginate(8, ['*'], 'products_page')
            ->appends(['q' => $search]);

        $usersQuery = User::query()
            ->whereIn('account_type', ['seller', 'buyer'])
            ->whereNotIn('role', ['admin', 'employee', 'support'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nama_user', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            });

        $sellers = (clone $usersQuery)
            ->where('account_type', 'seller')
            ->with('store:id,user_id,name,city,province,verification_status,logo')
            ->latest('id_user')
            ->paginate(8, ['*'], 'sellers_page')
            ->appends(['q' => $search]);

        $buyers = (clone $usersQuery)
            ->where('account_type', 'buyer')
            ->latest('id_user')
            ->paginate(8, ['*'], 'buyers_page')
            ->appends(['q' => $search]);

        $umkmSummary = $this->umkmSurveySummary();

        return view('admin.dashboard', [
            'products' => $products,
            'sellers' => $sellers,
            'buyers' => $buyers,
            'search' => $search,
            'productCount' => Product::count(),
            'sellerCount' => User::where('account_type', 'seller')->whereNotIn('role', ['admin', 'employee', 'support'])->count(),
            'buyerCount' => User::where('account_type', 'buyer')->whereNotIn('role', ['admin', 'employee', 'support'])->count(),
            ...$umkmSummary,
        ]);
    }

    private function umkmSurveySummary(): array
    {
        $umkmTableAvailable = Schema::hasTable('umkm');
        $industryDataAvailable = $umkmTableAvailable && Schema::hasColumn('umkm', 'industry');
        $industryCounts = $industryDataAvailable
            ? Umkm::query()->select('industry')->selectRaw('COUNT(*) as total')->groupBy('industry')->pluck('total', 'industry')
            : collect();

        $industryDistribution = collect([
            ['code' => '1', 'label' => 'Makanan dan Minuman', 'color' => '#416743'],
            ['code' => '2', 'label' => 'Fashion', 'color' => '#d6a467'],
            ['code' => '3', 'label' => 'Grosir dan Eceran', 'color' => '#7796a8'],
        ])->map(fn (array $industry) => [
            'label' => $industry['label'],
            'color' => $industry['color'],
            'count' => (int) ($industryCounts->get($industry['code']) ?? $industryCounts->get((int) $industry['code'], 0)),
        ]);

        $otherIndustryCount = (int) $industryCounts->except([1, 2, 3])->sum();
        if ($otherIndustryCount > 0) {
            $industryDistribution->push([
                'label' => 'Lainnya / belum diisi',
                'color' => '#b7b1a3',
                'count' => $otherIndustryCount,
            ]);
        }

        $industryTotal = $industryDistribution->sum('count');
        $industryChartSegments = [];
        if ($industryDataAvailable && $industryTotal > 0) {
            $currentPercent = 0;
            foreach ($industryDistribution as $industry) {
                if ($industry['count'] === 0) {
                    continue;
                }

                $nextPercent = $currentPercent + ($industry['count'] / $industryTotal * 100);
                $industryChartSegments[] = "{$industry['color']} {$currentPercent}% {$nextPercent}%";
                $currentPercent = $nextPercent;
            }
        }

        $assessmentTableAvailable = Schema::hasTable('assessments');

        return [
            'umkmCount' => $umkmTableAvailable ? Umkm::count() : 0,
            'assessmentCount' => $assessmentTableAvailable ? Assessment::count() : 0,
            'completedAssessmentCount' => $assessmentTableAvailable && Schema::hasColumn('assessments', 'status')
                ? Assessment::whereIn('status', ['Selesai', 'finished'])->count()
                : 0,
            'industryDataAvailable' => $industryDataAvailable,
            'industryDistribution' => $industryDistribution,
            'industryTotal' => $industryTotal,
            'industryChartStyle' => $industryChartSegments === []
                ? 'background: conic-gradient(#e7e5df 0% 100%)'
                : 'background: conic-gradient('.implode(', ', $industryChartSegments).')',
        ];
    }

    public function showUser(int $userId): View
    {
        $user = User::query()
            ->whereIn('account_type', ['seller', 'buyer'])
            ->whereNotIn('role', ['admin', 'employee', 'support'])
            ->with('store:id,user_id,name,description,city,province,verification_status,created_at,logo')
            ->findOrFail($userId);

        AuditLogger::log('admin.view_user_profile', $user, [
            'account_type' => $user->account_type,
        ]);

        return view('admin.users.show', compact('user'));
    }

    public function showProduct(int $productId): View
    {
        $product = Product::query()
            ->with([
                'category:id,name',
                'store:id,user_id,name,description,city,province,verification_status',
                'store.owner:id_user,nama_user,email',
                'images',
                'variants',
            ])
            ->findOrFail($productId);

        return view('admin.products.show', compact('product'));
    }

    public function destroyProduct(int $productId): RedirectResponse
    {
        $product = Product::findOrFail($productId);
        $productName = $product->getAttribute('name');
        DB::transaction(function () use ($product, $productName) {
            $product->delete();
            AuditLogger::log('admin.product_deleted', $product, [
                'name' => $productName,
            ]);
        });

        return redirect()->route('admin.dashboard', ['q' => request('q')])
            ->with('status', 'Produk berhasil dihapus dari katalog.');
    }
}
