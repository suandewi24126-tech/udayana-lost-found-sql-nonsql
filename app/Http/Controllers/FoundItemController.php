<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\FoundItem;
use App\Models\LostItem;
use App\Services\ItemSearchService;
use App\Support\ItemPayload;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class FoundItemController extends Controller
{
    public function __construct(private ItemSearchService $pencarian)
    {
    }

    private function categoryNames(): array
    {
        return Category::orderBy('category')->pluck('category')->all();
    }

    private function categoryOptions()
    {
        return Category::orderBy('category')->get();
    }

    public function index(Request $request)
    {
        $filter = [];
        if ($request->filled('category') && $request->input('category') !== 'Semua') {
            $filter['category'] = $request->input('category');
        }

        $search = trim((string) $request->input('search', ''));

        if ($search !== '') {
            // Pencarian teks: $text index MongoDB
            $foundItems = $this->pencarian->cariTeks(FoundItem::class, $search, $filter, 12);
        } else {
            $query = FoundItem::query()->orderByDesc('created_at');

            if (isset($filter['category'])) {
                $query->where('category', $filter['category']);
            }

            $foundItems = $query->paginate(12)->withQueryString();
        }

        return view('found-items.index', [
            'foundItems'     => $foundItems,
            'categories'     => $this->categoryNames(),
            'search'         => $search,
            'activeCategory' => $request->input('category', 'Semua'),
        ]);
    }

    public function show(FoundItem $foundItem)
    {
        return view('found-items.show', compact('foundItem'));
    }

    public function create(Request $request)
    {
        $linkedLostItem = null;

        if ($request->filled('lost_item_id')) {
            $linkedLostItem = ItemPayload::temukan(LostItem::class, $request->input('lost_item_id'));
        }

        return view('found-items.create', [
            'categories'     => $this->categoryOptions(),
            'linkedLostItem' => $linkedLostItem,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate(array_merge([
            'lost_item_id'  => ['nullable', 'string', function (string $attribute, mixed $value, Closure $fail) {
                if (filled($value) && ItemPayload::temukan(LostItem::class, $value) === null) {
                    $fail('Laporan barang hilang yang dituju tidak ditemukan.');
                }
            }],
            'item_name'     => ['required', 'string', 'max:120'],
            'category_id'   => ['required', 'integer', 'exists:categories,id'],
            'incident_date' => ['required', 'date', 'before_or_equal:today'],
            'location'      => ['required', 'string', 'max:180'],
            'description'   => ['required', 'string', 'max:1000'],
            'photo'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:20240'],
            'reporter_name' => ['required', 'string', 'max:120'],
            'phone'         => ['required', 'string', 'max:30'],
        ], ItemPayload::rules()), [
            'photo.uploaded' => 'Foto gagal diunggah. Pastikan ukuran file tidak melebihi 10 MB.',
            'photo.image'    => 'File harus berupa gambar.',
            'photo.mimes'    => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max'      => 'Ukuran foto maksimal 10 MB.',
        ]);

        $data = Arr::except($validated, ['photo', 'latitude', 'longitude', 'atribut', 'atribut_tambahan']);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('found-items', 'public');
        }

        $data['category']  = Category::findOrFail($validated['category_id'])->category;
        $data['atribut']   = ItemPayload::atribut($request);
        $data['user_id']   = Auth::id();
        $data['status']    = 'ditemukan';

        $lokasi = ItemPayload::lokasi($request);
        if ($lokasi !== null) {
            $data['lokasi'] = $lokasi;
        }

        $foundItem = FoundItem::create($data);

        if ($foundItem->lost_item_id) {
            $lostItem = ItemPayload::temukan(LostItem::class, $foundItem->lost_item_id);

            if ($lostItem && in_array($lostItem->status, ['hilang', 'dicari'])) {
                $lostItem->update([
                    'status'       => 'ditemukan',
                    'ditemukan_at' => now(),
                ]);
            }

            // Pemilik sudah diketahui, jadi temuan langsung berstatus dikembalikan
            $foundItem->update([
                'status'          => 'dikembalikan',
                'dikembalikan_at' => now(),
            ]);

            return redirect()
                ->route('lost-items.show', $foundItem->lost_item_id)
                ->with('success', 'Laporan barang ditemukan berhasil dikirim. Pemilik bisa melihat informasi temuan ini.');
        }

        return redirect()
            ->route('found-items.create')
            ->with('success', 'Laporan barang ditemukan berhasil dikirim dan menunggu verifikasi.');
    }

    public function adminIndex()
    {
        $foundItems = FoundItem::latest()->paginate(10);

        return view('admin.found-item.index', compact('foundItems'));
    }

    public function edit(FoundItem $foundItem)
    {
        return view('admin.found-item.edit', [
            'foundItem'  => $foundItem,
            'categories' => $this->categoryNames(),
        ]);
    }

    public function update(Request $request, FoundItem $foundItem)
    {
        // Nama field form admin (found_date, finder_name) dipetakan ke nama field dokumen
        $validated = $request->validate([
            'item_name'   => 'required|max:120',
            'category'    => ['required', Rule::exists('categories', 'category')],
            'found_date'  => 'required|date',
            'location'    => 'required|max:180',
            'description' => 'required',
            'finder_name' => 'required|max:120',
            'phone'       => 'required|max:30',
        ]);

        $data = [
            'item_name'     => $validated['item_name'],
            'category'      => $validated['category'],
            'category_id'   => Category::where('category', $validated['category'])->value('id'),
            'incident_date' => $validated['found_date'],
            'location'      => $validated['location'],
            'description'   => $validated['description'],
            'reporter_name' => $validated['finder_name'],
            'phone'         => $validated['phone'],
        ];

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('found-items', 'public');
        }

        $foundItem->update($data);

        return redirect()
            ->route('admin.found-items.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(FoundItem $foundItem)
    {
        $foundItem->delete();

        return redirect()
            ->route('admin.found-items.index')
            ->with('success', 'Data berhasil dihapus.');
    }

    public function adminUpdateStatus(Request $request, FoundItem $foundItem)
    {
        $request->validate([
            'status' => 'required|in:ditemukan,diklaim,dikembalikan,selesai',
        ]);

        $foundItem->update([
            'status' => $request->status,
        ]);

        // Jika temuan selesai dan terhubung ke laporan hilang, tutup juga laporan hilangnya
        if ($request->status === 'selesai' && $foundItem->lost_item_id) {
            $lostItem = ItemPayload::temukan(LostItem::class, $foundItem->lost_item_id);
            if ($lostItem && $lostItem->status !== 'selesai') {
                $lostItem->update([
                    'status'     => 'selesai',
                    'selesai_at' => now(),
                ]);
            }
        }

        return redirect()->back()->with('success', 'Status barang ditemukan berhasil diperbarui.');
    }
}
