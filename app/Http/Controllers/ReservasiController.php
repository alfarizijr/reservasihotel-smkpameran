<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\Request;
use App\Models\Tipekamar;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class ReservasiController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        if (auth()->user()->level != 'Guest') {
            $data ['reservasi'] = Reservasi::all();
        } else {
            $data ['reservasi'] = Reservasi::where('user_id', auth()->user()->id)->get();
        }
        return view('reservasi.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $tipekamar = Tipekamar::all();
        return view('reservasi.create', compact('tipekamar'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'kamar_id' => 'required',
            'nama_tamu' => 'required',
            'nama_pemesan' => 'required',
            'tgl_checkin' => 'required|date|after_or_equal:today',
            'tgl_checkout' => 'required|date|after:tgl_checkin',
            'email' => 'required|email',
            'nomor_hp' => 'required|numeric|min:10',
            'jml_kamar' => 'required|numeric|min:1|max:5',
        ]);
        $tipekamar = Tipekamar::find($request->get('kamar_id'));
        $harga = $tipekamar->harga;


        $check_in = new Carbon($request->get('tgl_checkin'));
        $check_out = new Carbon($request->get('tgl_checkout'));
        $lama_menginap = $check_in->diffInDays($check_out);

        $total = $harga * $lama_menginap * $request->get('jml_kamar');
        $data = [
            'user_id' => Auth::id(),
            'kamar_id' => $request->kamar_id,
            'nama_tamu' => $request->nama_tamu,
            'nama_pemesan' => $request->nama_pemesan,
            'tgl_checkin' => $request->tgl_checkin,
            'tgl_checkout' => $request->tgl_checkout,
            'email' => $request->email,
            'nomor_hp' => $request->nomor_hp,
            'lama_menginap' => $lama_menginap,
            'jml_kamar' => $request->jml_kamar,
            'total' => $total,
        ];

        Reservasi::create($data);
     
        return redirect()->route('reservasi.index')
                        ->with('success','Reservasi created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Reservasi  $reservasi
     * @return \Illuminate\Http\Response
     */
    public function show(Reservasi $reservasi)
    {
        return view('reservasi.show',compact('reservasi'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Reservasi  $reservasi
     * @return \Illuminate\Http\Response
     */
    public function edit(Reservasi $reservasi)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Reservasi  $reservasi
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Reservasi $reservasi)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Reservasi  $reservasi
     * @return \Illuminate\Http\Response
     */
    public function destroy(Reservasi $reservasi, $id)
    {
        $reservasi = Reservasi::find($id);

        $reservasi->delete();

        return redirect()->route('reservasi.index')->with('Berhasil Cancel Order');
    }
}
