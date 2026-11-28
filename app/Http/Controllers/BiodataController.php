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

    public function edit(Biodata $biodatum)
    {
        return view('biodata.edit', compact('biodatum'));
    }

    public function update(Request $request, Biodata $biodatum)
    {
        $data = $this->validatedData($request);

        if ($request->hasFile('foto')) {
            $this->deleteLocalFoto($biodatum);
            $data['foto'] = $request->file('foto')->store('foto', 'public');
        }

        $biodatum->update($data);

        return redirect()
            ->route('biodata.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Biodata $biodatum)
    {
        $this->deleteLocalFoto($biodatum);
        $biodatum->delete();

        return redirect()
            ->route('biodata.index')
            ->with('success', 'Data berhasil dihapus');
    }

    private function deleteLocalFoto(Biodata $biodatum): void
    {
        if (empty($biodatum->foto) || $biodatum->isExternalFoto()) {
            return;
        }

        $cleanPath = ltrim(str_replace('\\', '/', $biodatum->foto), '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            $cleanPath = substr($cleanPath, strlen('storage/'));
        }

        if (Storage::disk('public')->exists($cleanPath)) {
            Storage::disk('public')->delete($cleanPath);
        }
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