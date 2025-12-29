<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use Illuminate\Http\Request;

class PoliController extends Controller
{
    // Display a listing of the resource.
    public function index()
    {
        $polis = Poli::all();

        if (view()->exists('admin.polis.index')) {
            return view('admin.polis.index', compact('polis'));
        }

        return response()->json($polis);
    }

    // Show the form for creating a new resource.
    public function create()
    {
        if (view()->exists('admin.polis.create')) {
            return view('admin.polis.create');
        }

        return response()->noContent();
    }

    // Store a newly created resource in storage.
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_poli' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $poli = Poli::create($data);

        if (request()->wantsJson()) {
            return response()->json($poli, 201);
        }

        return redirect()->back()->with('success', 'Poli created');
    }

    // Display the specified resource.
    public function show($id)
    {
        $poli = Poli::findOrFail($id);

        if (view()->exists('admin.polis.show')) {
            return view('admin.polis.show', compact('poli'));
        }

        return response()->json($poli);
    }

    // Show the form for editing the specified resource.
    public function edit($id)
    {
        $poli = Poli::findOrFail($id);

        if (view()->exists('admin.polis.edit')) {
            return view('admin.polis.edit', compact('poli'));
        }

        return response()->noContent();
    }

    // Update the specified resource in storage.
    public function update(Request $request, $id)
    {
        $poli = Poli::findOrFail($id);

        $data = $request->validate([
            'nama_poli' => 'required|string|max:255',
            'keterangan' => 'nullable|string',
        ]);

        $poli->update($data);

        if (request()->wantsJson()) {
            return response()->json($poli);
        }

        return redirect()->back()->with('success', 'Poli updated');
    }

    // Remove the specified resource from storage.
    public function destroy($id)
    {
        $poli = Poli::findOrFail($id);
        $poli->delete();

        if (request()->wantsJson()) {
            return response()->noContent();
        }

        return redirect()->back()->with('success', 'Poli deleted');
    }
}
