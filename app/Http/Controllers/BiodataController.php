<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BiodataController extends Controller
{
    public function index()
    {
        $biodatas = Biodata::latest()->get();

        return view('biodata.index', compact('biodatas'));
    }

    public function create()
    {
        return view('biodata.create');
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('foto', 'public');
        }

        Biodata::create($data);

        return redirect()
            ->route('biodata.index')
            ->with('success', 'Biodata berhasil ditambahkan.');
    }

    public function edit(Biodata $biodata)
    {
        return view('biodata.edit', compact('biodata'));
    }

    public function update(Request $request, Biodata $biodata)
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('foto')) {
            if ($biodata->foto && Storage::disk('public')->exists($biodata->foto)) {
                Storage::disk('public')->delete($biodata->foto);
            }

            $data['foto'] = $request->file('foto')->store('foto', 'public');
        }

        $biodata->update($data);

        return redirect()
            ->route('biodata.index')
            ->with('success', 'Biodata berhasil diperbarui.');
    }

    public function destroy(Biodata $biodata)
    {
        if ($biodata->foto && Storage::disk('public')->exists($biodata->foto)) {
            Storage::disk('public')->delete($biodata->foto);
        }

        $biodata->delete();

        return redirect()
            ->route('biodata.index')
            ->with('success', 'Biodata berhasil dihapus.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'nama'      => ['required', 'string', 'max:255'],
            'nim'       => ['required', 'string', 'max:20'],
            'deskripsi' => ['required', 'string'],
            'foto'      => ['nullable', 'image', 'max:2048'],
        ]);
    }
}