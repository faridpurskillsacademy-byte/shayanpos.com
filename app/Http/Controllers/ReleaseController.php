<?php
namespace App\Http\Controllers;
use App\Models\Release;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/** Admin: central update distribution — publish/manage software releases. */
class ReleaseController extends Controller {
    public function index() {
        Release::ensureSchema();
        return view('admin.releases', [
            'releases' => Release::orderByDesc('released_at')->orderByDesc('id')->paginate(25),
            'products' => Release::PRODUCTS,
        ]);
    }

    public function store(Request $request) {
        Release::ensureSchema();
        $release = Release::create($this->validated($request));
        return back()->with('success', 'রিলিজ প্রকাশ হয়েছে: v'.$release->version.' ('.$release->productLabel().') — ক্লায়েন্ট সফটওয়্যার আপডেট চেক করলেই পেয়ে যাবে।');
    }

    public function edit(Release $release) {
        Release::ensureSchema();
        return view('admin.release-edit', ['release' => $release, 'products' => Release::PRODUCTS]);
    }

    public function update(Request $request, Release $release) {
        Release::ensureSchema();
        $release->update($this->validated($request, $release));
        return redirect('/admin/releases')->with('success', 'রিলিজ আপডেট হয়েছে: v'.$release->version);
    }

    public function destroy(Release $release) {
        Release::ensureSchema();
        $version = $release->version;
        $release->delete();
        return redirect('/admin/releases')->with('success', 'রিলিজ মুছে ফেলা হয়েছে: v'.$version.' — ক্লায়েন্টরা আর এই আপডেট দেখবে না।');
    }

    private function validated(Request $request, ?Release $release = null): array {
        $data = $request->validate([
            'version' => ['required', 'string', 'max:20', 'regex:/^\d+\.\d+(\.\d+)?([.-][A-Za-z0-9]+)?$/',
                Rule::unique('releases', 'version')
                    ->where('product', $request->input('product', 'both'))
                    ->ignore($release?->id)],
            'product' => 'required|in:both,pos,pos_website',
            'notes' => 'nullable|string|max:10000',
            'download_url' => 'nullable|url|max:1000',
            'file_name' => 'nullable|string|max:255',
            'file_size_mb' => 'nullable|numeric|min:0|max:2048',
            'released_at' => 'nullable|date',
        ], [
            'version.regex' => 'ভার্সন এই ফরম্যাটে দিন, যেমন 1.2.0',
            'version.unique' => 'এই প্রোডাক্টের জন্য এই ভার্সনের রিলিজ আগেই আছে।',
            'download_url.url' => 'ডাউনলোড লিংক সঠিক URL হতে হবে (https:// দিয়ে শুরু)।',
        ]);
        $data['mandatory'] = $request->boolean('mandatory');
        $data['released_at'] = $data['released_at'] ?? now()->toDateString();
        $data['file_size'] = isset($data['file_size_mb']) && $data['file_size_mb'] !== null && $data['file_size_mb'] !== ''
            ? (int) round(((float) $data['file_size_mb']) * 1048576) : null;
        unset($data['file_size_mb']);
        if (empty($data['file_name']) && !empty($data['download_url'])) {
            $data['file_name'] = basename((string) parse_url($data['download_url'], PHP_URL_PATH)) ?: null;
        }
        return $data;
    }
}
