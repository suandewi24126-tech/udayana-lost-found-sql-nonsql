<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\FoundItem;
use App\Models\LostItem;
use App\Services\ItemSearchService;
use App\Support\ItemPayload;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class LostItemController extends Controller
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
            $lostItems = $this->pencarian->cariTeks(LostItem::class, $search, $filter, 12);
        } else {
            $query = LostItem::query()->orderByDesc('created_at');

            if (isset($filter['category'])) {
                $query->where('category', $filter['category']);
            }

            $lostItems = $query->paginate(12)->withQueryString();
        }

        return view('lost-items.index', [
            'lostItems'      => $lostItems,
            'categories'     => $this->categoryNames(),
            'search'         => $search,
            'activeCategory' => $request->input('category', 'Semua'),
        ]);
    }

    public function show(LostItem $lostItem)
    {
        // Barang temuan dalam radius tertentu dari lokasi kehilangan: query $near
        $laporanDekat = collect();

        $koordinat = $lostItem->lokasi['coordinates'] ?? null;
        if (is_array($koordinat) && count($koordinat) === 2) {
            [$lng, $lat] = $koordinat;
            $laporanDekat = $this->pencarian->dekatLokasi(
                FoundItem::class,
                (float) $lng,
                (float) $lat,
                (int) config('lost_found.radius_pencarian_meter')
            );
        }

        return view('lost-items.show', compact('lostItem', 'laporanDekat'));
    }

    public function create()
    {
        return view('lost-items.create', [
            'categories' => $this->categoryOptions(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate(array_merge([
            'item_name'     => ['required', 'string', 'max:120'],
            'category_id'   => ['required', 'integer', 'exists:categories,id'],
            'incident_date' => ['required', 'date', 'before_or_equal:today'],
            'location'      => ['required', 'string', 'max:180'],
            'description'   => ['required', 'string', 'max:1000'],
            'photo'         => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'reporter_name' => ['required', 'string', 'max:120'],
            'phone'         => ['required', 'string', 'max:30'],
        ], ItemPayload::rules()), [
            'photo.uploaded' => 'Foto gagal diunggah. Pastikan ukuran file tidak melebihi batas upload PHP/Herd.',
            'photo.image'    => 'File harus berupa gambar.',
            'photo.mimes'    => 'Foto harus berformat JPG, JPEG, PNG, atau WEBP.',
            'photo.max'      => 'Ukuran foto maksimal 10 MB.',
        ]);

        $data = Arr::except($validated, ['photo', 'latitude', 'longitude', 'atribut', 'atribut_tambahan']);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('lost-items', 'public');
        }

        $data['category']  = Category::findOrFail($validated['category_id'])->category;
        $data['atribut']   = ItemPayload::atribut($request);
        $data['user_id']   = Auth::id();
        $data['status']    = 'hilang';

        // Field lokasi hanya ditulis jika koordinat diisi (index 2dsphere tidak menerima null)
        $lokasi = ItemPayload::lokasi($request);
        if ($lokasi !== null) {
            $data['lokasi'] = $lokasi;
        }

        LostItem::create($data);

        return redirect()
            ->route('lost-items.create')
            ->with('success', 'Laporan barang hilang berhasil dikirim dan menunggu verifikasi.');
    }

    public function adminIndex()
    {
        $lostItems = LostItem::latest()->paginate(10);

        return view('admin.lost-items.index', [
            'lostItems' => $lostItems,
        ]);
    }

    public function edit(LostItem $lostItem)
    {
        return view('admin.lost-items.edit', [
            'lostItem'   => $lostItem,
            'categories' => $this->categoryNames(),
        ]);
    }

    public function update(Request $request, LostItem $lostItem)
    {
        $validated = $request->validate([
            'item_name'     => 'required|max:120',
            'category'      => ['required', Rule::exists('categories', 'category')],
            'incident_date' => 'required|date',
            'location'      => 'required|max:180',
            'description'   => 'required',
            'reporter_name' => 'required|max:120',
            'phone'         => 'required|max:30',
        ]);

        $validated['category_id'] = Category::where('category', $validated['category'])->value('id');

        $lostItem->update($validated);

        return redirect()
            ->route('admin.lost-items.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(LostItem $lostItem)
    {
        $lostItem->delete();

        return redirect()
            ->route('admin.lost-items.index')
            ->with('success', 'Data berhasil dihapus.');
    }

    /**
     * Tandai barang hilang sebagai telah ditemukan.
     * Dipanggil oleh pemilik laporan dari halaman "Klaim Saya".
     */
    public function markFound(LostItem $lostItem)
    {
        // Hanya pemilik laporan yang boleh
        if (Auth::id() !== $lostItem->user_id) {
            abort(403, 'Tidak diizinkan.');
        }

        if ($lostItem->status !== 'selesai') {
            $lostItem->update([
                'status'     => 'selesai',
                'selesai_at' => now(),
            ]);
        }

        // Tandai semua laporan temuan yang terkait menjadi selesai
        foreach ($lostItem->foundReports as $foundReport) {
            if ($foundReport->status !== 'selesai') {
                $foundReport->update([
                    'status'     => 'selesai',
                    'selesai_at' => now(),
                ]);
            }
        }

        return redirect()
            ->route('claims.laporan')
            ->with('success', 'Status barang hilang diperbarui: Selesai – barang telah diterima/ditemukan!');
    }

    public function adminUpdateStatus(Request $request, LostItem $lostItem)
    {
        $request->validate([
            'status' => 'required|in:hilang,dicari,selesai',
        ]);

        $lostItem->update([
            'status' => $request->status,
        ]);

        return redirect()->back()->with('success', 'Status barang hilang berhasil diperbarui.');
    }

    public function adminMarkFound(Request $request, LostItem $lostItem)
    {
        $request->validate([
            'item_name'     => 'required|string|max:255',
            'category'      => 'required|string|max:100',
            'location'      => 'required|string|max:255',
            'incident_date' => 'required|date',
            'description'   => 'required|string|max:1000',
            'reporter_name' => 'required|string|max:255',
            'phone'         => 'required|string|max:20',
            'photo'         => 'nullable|image|max:2048',
        ]);

        $data = $request->except(['photo', '_token', '_method']);
        $data['category_id']  = Category::where('category', $data['category'])->value('id');
        $data['user_id']      = Auth::id();
        $data['status']       = 'ditemukan';
        $data['lost_item_id'] = $lostItem->id; // mutator mengubah ke ObjectId

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('found_items', 'public');
        }

        FoundItem::create($data);

        // Admin menandai barang sebagai ditemukan secara eksplisit
        $lostItem->update([
            'status' => 'ditemukan',
        ]);

        return redirect()->route('admin.lost-items.index')->with('success', 'Barang hilang berhasil ditandai sebagai ditemukan dan laporan temuan telah dibuat.');
    }
}
