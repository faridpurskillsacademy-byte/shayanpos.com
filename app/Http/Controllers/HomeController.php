<?php
namespace App\Http\Controllers;
use App\Models\Lead; use Illuminate\Http\Request;
class HomeController extends Controller {
    public function index() { return view('home', ['products' => config('shayanpos.products')]); }
    public function storeLead(Request $request) {
        $data = $request->validate([
            'name' => 'required|string|max:100', 'shop_name' => 'nullable|string|max:150',
            'phone' => 'required|string|max:20', 'email' => 'nullable|email|max:150',
            'product' => 'required|in:pos,pos_website', 'message' => 'nullable|string|max:2000',
            'website' => 'nullable|max:0',
        ]);
        unset($data['website']);
        Lead::create($data);
        return back()->with('success', 'ধন্যবাদ! আমরা শীঘ্রই যোগাযোগ করব।')->withFragment('order');
    }
    public function page(string $slug) {
        abort_unless(in_array($slug, ['privacy','terms','refund'], true), 404);
        return view('page', ['slug' => $slug]);
    }
}
