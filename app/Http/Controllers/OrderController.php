<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Menu;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->query('q');
        $query = Order::with('menu');

        if($q){
            $query->where('nama_pemesan','like',"%{$q}%")
                  ->orWhereHas('menu', function($sub) use ($q){
                      $sub->where('nama','like',"%{$q}%");
                  });
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        return view('orders.index', compact('orders','q'));
    }

    public function create()
    {
        $menus = Menu::all();
        return view('orders.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_pemesan'=>'required',
            'menu_id'=>'required|exists:menus,id',
            'qty'=>'required|numeric|min:1',
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $data['total'] = $menu->harga * $request->qty;
        $data['tanggal_pesan'] = now()->toDateString();

        Order::create($data);
        return redirect()->route('orders.index')->with('success','Pesanan berhasil dibuat');
    }

    public function edit(Order $order)
    {
        $menus = Menu::all();
        return view('orders.edit', compact('order','menus'));
    }

    public function update(Request $request, Order $order)
    {
        $data = $request->validate([
            'nama_pemesan'=>'required',
            'menu_id'=>'required|exists:menus,id',
            'qty'=>'required|numeric|min:1',
            'status'=>'required'
        ]);

        $menu = Menu::findOrFail($request->menu_id);
        $data['total'] = $menu->harga * $request->qty;

        $order->update($data);
        return redirect()->route('orders.index')->with('success','Pesanan berhasil diupdate');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('orders.index')->with('success','Pesanan berhasil dihapus');
    }

    // Export PDF invoice
    public function export(Order $order)
    {
        $order->load('menu');
        $pdf = Pdf::loadView('orders.invoice', compact('order'));
        $filename = 'invoice_order_'.$order->id.'.pdf';
        return $pdf->download($filename);
    }
}
