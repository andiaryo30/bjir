<?php

namespace App\Http\Controllers;

use App\Models\Skripsi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SkripsiController extends Controller
{
    // Halaman list skripsi mahasiswa (hanya skripsi miliknya)
    public function index()
    {
        $mahasiswa = auth()->user()->mahasiswa;

        if (! $mahasiswa) {
            return redirect()->route('dashboard')
                ->with('error', 'Akun ini belum terhubung ke data mahasiswa. Hubungi admin untuk melengkapi data.');
        }

        $skripsi = Skripsi::where('mahasiswa_id', $mahasiswa->id)->first();

        return view('skripsi.index', compact('skripsi'));
    }

    public function create()
    {
        if (! auth()->user()->mahasiswa) {
            return redirect()->route('dashboard')
                ->with('error', 'Akun ini belum terhubung ke data mahasiswa. Hubungi admin untuk melengkapi data.');
        }
        return view('skripsi.create');
    }

   public function store(Request $request)
{
    $mahasiswa = auth()->user()->mahasiswa;

    if (! $mahasiswa) {
        return redirect()->route('dashboard')
            ->with('error', 'Akun ini belum terhubung ke data mahasiswa. Hubungi admin untuk melengkapi data.');
    }

    $request->validate([
        'judul' => 'required|string|max:255',
        'abstrak' => 'nullable|string',
        'file_skripsi' => 'required|mimes:pdf|max:20480',
        'tahun' => 'required|digits:4'
    ]);

    $filePath = $request->file('file_skripsi')->store('skripsi', 'public');

    $mahasiswaId = $mahasiswa->id;

    Skripsi::create([
        'mahasiswa_id' => $mahasiswaId,
        'judul' => $request->judul,
        'abstrak' => $request->abstrak,
        'file_skripsi' => $filePath,
        'tahun' => $request->tahun,
        'status' => 'pending'
    ]);

    return redirect()->route('skripsi.index')
        ->with('success', 'Skripsi berhasil diupload, menunggu verifikasi.');
}


    public function edit($id)
    {
        $mahasiswa = auth()->user()->mahasiswa;

        if (! $mahasiswa) {
            return redirect()->route('dashboard')
                ->with('error', 'Akun ini belum terhubung ke data mahasiswa. Hubungi admin untuk melengkapi data.');
        }

        $skripsi = Skripsi::where('mahasiswa_id', $mahasiswa->id)->findOrFail($id);

        return view('skripsi.edit', compact('skripsi'));
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = auth()->user()->mahasiswa;

        if (! $mahasiswa) {
            return redirect()->route('dashboard')
                ->with('error', 'Akun ini belum terhubung ke data mahasiswa. Hubungi admin untuk melengkapi data.');
        }

        $skripsi = Skripsi::where('mahasiswa_id', $mahasiswa->id)->findOrFail($id);

        if ($skripsi->status == 'verified') {
            return back()->with('error', 'Skripsi sudah diverifikasi, tidak dapat diubah.');
        }

        $request->validate([
            'judul' => 'required|string|max:255',
            'abstrak' => 'nullable|string',
            'file_skripsi' => 'nullable|mimes:pdf|max:20480',
            'tahun' => 'required|digits:4'
        ]);

        $data = $request->only(['judul', 'abstrak', 'tahun']);

        if ($request->hasFile('file_skripsi')) {
            Storage::disk('public')->delete($skripsi->file_skripsi);

            $data['file_skripsi'] = $request->file('file_skripsi')->store('skripsi', 'public');
        }

        $skripsi->update($data);

        return redirect()->route('skripsi.index')->with('success', 'Skripsi berhasil diperbarui.');
    }

    // List skripsi pending milik prodi koordinator
// public function verifikasiIndex()
// {
//     $user = auth()->user();

//     // cari prodi milik koordinator
//     $prodi = $user->koordinator->prodi_id;

//     $skripsis = Skripsi::whereHas('mahasiswa', function ($q) use ($prodi) {
//         $q->where('prodi_id', $prodi);
//     })
//     ->where('status', 'pending')
//     ->latest()
//     ->paginate(10);

//     return view('koordinator.skripsi.index', compact('skripsis'));
// }
public function verifikasiIndex()
{
    $user = auth()->user();

    if (!$user->koordinator) {
        return abort(403, 'Anda bukan koordinator');
    }

    $prodi = auth()->user()->koordinator->prodi_id;

$skripsis = Skripsi::whereHas('mahasiswa', function ($q) use ($prodi) {
    $q->where('prodi_id', $prodi); 
})
->where('status', 'pending')
->latest()
->paginate(10);


    return view('koordinator.skripsi.index', compact('skripsis'));
}

// detail skripsi
public function verifikasiShow(Skripsi $skripsi)
{
    return view('koordinator.skripsi.show', compact('skripsi'));
}

// approve
public function approve(Skripsi $skripsi)
{
    $skripsi->update([
        'status' => 'verified',
        'catatan' => null,
    ]);

    return redirect()->route('koordinator.skripsi.index')
        ->with('success', 'Skripsi berhasil diverifikasi.');
}

// reject
public function reject(Request $request, Skripsi $skripsi)
{
    $request->validate([
        'catatan' => 'required|string',
    ]);

    $skripsi->update([
        'status' => 'rejected',
        'catatan' => $request->catatan,
    ]);

    return redirect()->route('koordinator.skripsi.index')
        ->with('success', 'Skripsi berhasil ditolak.');
}

public function perpustakaanIndex(Request $request)
{
    $keyword = $request->keyword;

    $skripsis = Skripsi::where('status', 'verified')
        ->whereHas('mahasiswa', function ($q) use ($keyword) {
            if ($keyword) {
                $q->where('nama', 'like', "%$keyword%");
            }
        })
        ->latest()
        ->paginate(10);

    return view('perpus.skripsi.index', compact('skripsis'));
}

public function perpustakaanShow(Skripsi $skripsi)
{
    if ($skripsi->status !== 'verified') {
        return abort(403, 'Skripsi ini belum diverifikasi.');
    }

    return view('perpus.skripsi.show', compact('skripsi'));
}

    /**
     * ADMIN: list semua skripsi pending untuk disetujui.
     */
    public function adminIndex()
    {
        $skripsis = Skripsi::with('mahasiswa.prodi')
            ->where('status', 'pending')
            ->latest()
            ->paginate(12);

        return view('admin.skripsi.index', compact('skripsis'));
    }

    /**
     * ADMIN: detail skripsi.
     */
    public function adminShow(Skripsi $skripsi)
    {
        return view('admin.skripsi.show', compact('skripsi'));
    }

    /**
     * ADMIN: setujui skripsi → otomatis menjadi verified dan tampil di menu skripsi/perpus.
     */
    public function adminApprove(Skripsi $skripsi)
    {
        $skripsi->update([
            'status' => 'verified',
            'catatan' => null,
        ]);

        return redirect()->route('admin.skripsi.index')->with('success', 'Skripsi disetujui dan dipublikasikan.');
    }

    /**
     * ADMIN: tolak skripsi dengan catatan.
     */
    public function adminReject(Request $request, Skripsi $skripsi)
    {
        $request->validate([
            'catatan' => 'required|string',
        ]);

        $skripsi->update([
            'status' => 'rejected',
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('admin.skripsi.index')->with('success', 'Skripsi ditolak.');
    }

    /**
     * Mahasiswa: cari referensi skripsi terverifikasi dengan kata kunci judul/nama.
     */
    public function referensi(Request $request)
    {
        $keyword = $request->input('keyword');

        $skripsis = Skripsi::with('mahasiswa.prodi')
            ->where('status', 'verified')
            ->when($keyword, function ($q) use ($keyword) {
                $q->where(function ($q2) use ($keyword) {
                    $q2->where('judul', 'like', "%{$keyword}%")
                        ->orWhereHas('mahasiswa', function ($q3) use ($keyword) {
                            $q3->where('nama', 'like', "%{$keyword}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('skripsi.referensi', compact('skripsis', 'keyword'));
    }


}
