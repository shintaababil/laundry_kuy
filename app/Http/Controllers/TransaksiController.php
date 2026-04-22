<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Customer;
use App\Models\Member;
use App\Models\Service;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['customer','member','service'])
            ->latest()
            ->paginate(10);

        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        return view('transaksi.create', [
            'customers' => Customer::all(),
            'members'   => Member::all(),
            'services'  => Service::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'service_id'  => 'required|exists:services,id',
            'berat'       => 'required|numeric|min:1',
            'status'      => 'required'
        ]);

        $service = Service::findOrFail($request->service_id);

        $total_harga = $service->harga * $request->berat;

        $member = null;
        if ($request->member_id) {
            $member = Member::find($request->member_id);
        }

        $diskon = $member ? $total_harga * 0.1 : 0;
        $total_bayar = $total_harga - $diskon;

        Transaksi::create([
            'customer_id' => $request->customer_id,
            'member_id'   => $request->member_id,
            'service_id'  => $request->service_id,
            'total_harga' => $total_harga,
            'diskon'      => $diskon,
            'total_bayar' => $total_bayar,
            'status'      => $request->status,
        ]);

        return redirect()->route('transaksi.index')
            ->with('success','Transaksi berhasil ditambahkan');
    }

    public function edit(Transaksi $transaksi)
    {
        return view('transaksi.edit', [
            'transaksi' => $transaksi,
            'customers' => Customer::all(),
            'members'   => Member::all(),
            'services'  => Service::all(),
        ]);
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'customer_id' => 'required',
            'service_id'  => 'required',
            'status'      => 'required'
        ]);

        $service = Service::findOrFail($request->service_id);

        $total_harga = $service->harga * ($request->berat ?? 1);

        $member = $request->member_id ? Member::find($request->member_id) : null;

        $diskon = $member ? $total_harga * 0.1 : 0;
        $total_bayar = $total_harga - $diskon;

        $transaksi->update([
            'customer_id' => $request->customer_id,
            'member_id'   => $request->member_id,
            'service_id'  => $request->service_id,
            'total_harga' => $total_harga,
            'diskon'      => $diskon,
            'total_bayar' => $total_bayar,
            'status'      => $request->status,
        ]);

        return redirect()->route('transaksi.index')
            ->with('success','Transaksi berhasil diupdate');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return back()->with('success','Transaksi berhasil dihapus');
    }
}