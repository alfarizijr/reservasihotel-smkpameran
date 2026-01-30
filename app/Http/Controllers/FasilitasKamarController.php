<?php

namespace App\Http\Controllers;

use App\Models\Fasilitaskamar;
use Illuminate\Http\Request;

class FasilitasKamarController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data['fasilitaskamar'] = Fasilitaskamar::all();
        return view('fasilitaskamar.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('fasilitaskamar.create');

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
            'nama_fasilitas' => 'unique:fasilitas_kamar,nama_fasilitas'
        ]);

        $data = [
            'nama_fasilitas' => $request->nama_fasilitas,
        ];

        Fasilitaskamar::create($data);
     
        return redirect()->route('fasilitaskamar.index')
                        ->with('success','Fasilitas created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Fasilitaskamar  $fasilitaskamar
     * @return \Illuminate\Http\Response
     */
    public function show(Fasilitaskamar $fasilitaskamar)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Fasilitaskamar  $fasilitaskamar
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $data['fasilitaskamar'] = Fasilitaskamar::find($id);

        return view('fasilitaskamar.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Fasilitaskamar  $fasilitaskamar
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $fkamar = Fasilitaskamar::findOrFail($id);

        $validatedData = $request->validate([
            'nama_fasilitas' => 'required',
        ]);

        $fkamar->nama_fasilitas = $validatedData['nama_fasilitas'];
        $fkamar->save();


        return redirect()->route('fasilitaskamar.index')
                        ->with('success','Fasilitas updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Fasilitaskamar  $fasilitaskamar
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $fasilitaskamar = Fasilitaskamar::find($id);

        $fasilitaskamar->delete();

        return redirect()->route('fasilitaskamar.index')->with('Data fasilitas berhasil dihapus');
    }
}
