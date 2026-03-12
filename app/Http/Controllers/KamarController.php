<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kamar;

class KamarController extends Controller
{
    public function index()
    {
        $kamars = Kamar::all();
        return view('kamar.index', compact('kamars'));
    }

    public function create()
    {
        return view('kamar.create');
    }

    public function store(Request $request)
    {
        $data = $request->all();

        if($request->hasFile('foto_kamar')){
            $file = $request->file('foto_kamar');
            $namaFile = time().'.'.$file->getClientOriginalExtension();
            $file->move('foto_kamar',$namaFile);
            $data['foto_kamar'] = $namaFile;
        }

        Kamar::create($data);

        return redirect()->route('kamar.index');
    }

    public function edit($id)
    {
        $kamar = Kamar::findOrFail($id);
        return view('kamar.edit', compact('kamar'));
    }

    public function update(Request $request, $id)
    {
        $kamar = Kamar::findOrFail($id);
        $data = $request->all();

        if($request->hasFile('foto_kamar')){
            $file = $request->file('foto_kamar');
            $namaFile = time().'.'.$file->getClientOriginalExtension();
            $file->move('foto_kamar',$namaFile);
            $data['foto_kamar'] = $namaFile;
        }

        $kamar->update($data);

        return redirect()->route('kamar.index');
    }

    public function destroy($id)
    {
        $kamar = Kamar::findOrFail($id);
        $kamar->delete();

        return redirect()->route('kamar.index');
    }
}
