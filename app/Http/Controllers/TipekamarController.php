<?php

namespace App\Http\Controllers;

use App\Models\Tipekamar;
use Illuminate\Http\Request;
use App\Models\Fasilitaskamar;
use Illuminate\Support\Facades\File;


class TipekamarController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */

     
    public function index()
    {
        $data['tipekamar'] = Tipekamar::all();
        return view('tipekamar.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $fasilitas = Fasilitaskamar::all();
        return view('tipekamar.create', compact('fasilitas'));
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
            'nama_tipe' => 'required',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif,webp',
            'harga' => 'required|min:1|numeric',
            'fasilitas' => 'required',
            'jml_kamar' => 'required|numeric|min:1',
        ]);
        
        $input = $request->all();
        $input['fasilitas'] = implode(', ',$input['fasilitas']);

        if($foto = $request->file('foto')) {
            $destinationPath = 'foto/';
            $profilefoto = date('YmdHis') . "." . $foto->getClientOriginalExtension();
            $foto->move($destinationPath, $profilefoto);
            $input['foto'] = "$profilefoto";
        }

        Tipekamar::create($input);
       


    return redirect(route('tipekamar.index'))->with('success', 'Added!');
        
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Tipekamar  $tipekamar
     * @return \Illuminate\Http\Response
     */
    public function show(Tipekamar $tipekamar)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Tipekamar  $tipekamar
     * @return \Illuminate\Http\Response
     */
    public function edit(Tipekamar $tipekamar)
    {
        $fasilitas = Fasilitaskamar::all();
        return view('tipekamar.edit', compact('tipekamar','fasilitas'));

    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Tipekamar  $tipekamar
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Tipekamar $tipekamar)
    {
        $request->validate([
            'nama_tipe' => 'required',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif,svg,webp',
            'harga' => 'required|min:1|numeric',
            'fasilitas' => 'required',
            'jml_kamar' => 'required|numeric|min:1',
        ]);
        $input = $request->all();
        $input['fasilitas'] = implode(', ',$input['fasilitas']);

        if ($foto = $request->file('foto')) {
            $destinationPath = 'foto';
            $profileFoto = date('YmdHis') . "." . $foto->getClientOriginalExtension();
            $foto->move($destinationPath, $profileFoto);
            $input['foto'] = "$profileFoto";
        } else {
            unset($input['foto']);
        }

        $tipekamar->update($input);

        return redirect()->route('tipekamar.index')->with('success', 'Tipe Kamar Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Tipekamar  $tipekamar
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $tipekamar = Tipekamar::find($id);
        File::delete('Foto/' . $tipekamar->foto);
        $tipekamar->delete();

        return redirect()->route('tipekamar.index')->with('Data Tipe Kamar berhasil dihapus');
    }
}
