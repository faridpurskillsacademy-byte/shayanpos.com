<?php
namespace App\Http\Controllers;
use App\Models\{Client, SupportTicket}; use Illuminate\Http\Request;
class ClientController extends Controller {
    private function client(): ?Client { return Client::where('user_id', auth()->id())->first(); }
    public function dashboard() {
        $client = $this->client();
        return view('client.dashboard', ['client' => $client,
            'licenses' => $client?->licenses()->latest()->get() ?? collect(),
            'invoices' => $client?->invoices()->latest()->get() ?? collect()]);
    }
    public function storeTicket(Request $request) {
        $data = $request->validate(['subject'=>'required|string|max:200','message'=>'required|string|max:5000']);
        SupportTicket::create($data + ['client_id'=>$this->client()?->id,'user_id'=>auth()->id()]);
        return back()->with('success','সাপোর্ট টিকিট পাঠানো হয়েছে।');
    }
}
