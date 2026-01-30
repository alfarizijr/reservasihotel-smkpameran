<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;
use App\Models\FasilitasHotel;
use Illuminate\Http\Request;

class FasilitasHotelController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['fasilitashotel'] = FasilitasHotel::all();
        return view('fasilitashotel.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('fasilitashotel.create');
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
            'nama_fasilitas_hotel' => 'required',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp',
            'keterangan' => 'required',
        ]);
        $input = $request->all();

        if($foto = $request->file('foto')) {
            $destinationPath = 'foto/';
            $profilefoto = date('YmdHis') . "." . $foto->getClientOriginalExtension();
            $foto->move($destinationPath, $profilefoto);
            $input['foto'] = "$profilefoto";
        }

        FasilitasHotel::create($input);
       


    return redirect(route('fasilitashotel.index'))->with('success', 'Added!');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\FasilitasHotel  $fasilitasHotel
     * @return \Illuminate\Http\Response
     */
    public function show(FasilitasHotel $fasilitasHotel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\FasilitasHotel  $fasilitasHotel
     * @return \Illuminate\Http\Response
     */
    public function edit(FasilitasHotel $fasilitashotel)
    {

        return view('fasilitashotel.edit', compact('fasilitashotel'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\FasilitasHotel  $fasilitasHotel
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, FasilitasHotel $fasilitashotel)
    {
        $request->validate([
            'nama_fasilitas_hotel' => 'required',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp',
            'keterangan' => 'required',
        ]);
        $input = $request->all();

        if ($foto = $request->file('foto')) {
            $destinationPath = 'foto';
            $profileFoto = date('YmdHis') . "." . $foto->getClientOriginalExtension();
            $foto->move($destinationPath, $profileFoto);
            $input['foto'] = "$profileFoto";
        } else {
            unset($input['foto']);
        }

        $fasilitashotel->update($input);

        return redirect()->route('fasilitashotel.index')->with('success', 'Fasilitas Hotel Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\FasilitasHotel  $fasilitasHotel
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $fhotel = FasilitasHotel::find($id);
        File::delete('Foto/' . $fhotel->foto);
        $fhotel->delete();
        

        return redirect()->route('fasilitashotel.index')->with('Data Fasilitas Hotel berhasil dihapus');
    }
}
