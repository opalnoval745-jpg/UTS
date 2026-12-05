<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BiodataController extends Controller
{
    /**
     * Tampilkan daftar biodata mahasiswa.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $programStudi = (string) $request->query('program_studi', '');

        $biodatas = Biodata::query()
            ->with('user')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('nim', 'like', "%{$search}%")
                        ->orWhere('no_hp', 'like', "%{$search}%");
                });
            })
            ->when(array_key_exists($programStudi, Biodata::PROGRAM_STUDI), function ($query) use ($programStudi) {
                $query->where('program_studi', $programStudi);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('biodata.index', [
            'biodatas' => $biodatas,
            'search' => $search,
            'programStudi' => $programStudi,
            'stats' => [
                'total' => Biodata::count(),
                'putra' => Biodata::where('jenis_kelamin', 'L')->count(),
                'putri' => Biodata::where('jenis_kelamin', 'P')->count(),
            ],
        ]);
    }

    /**
     * Tampilkan form tambah biodata.
     */
    public function create(): View
    {
        return view('biodata.create', [
            'biodata' => new Biodata(),
            'programStudiOptions' => Biodata::PROGRAM_STUDI,
            'jenisKelaminOptions' => Biodata::JENIS_KELAMIN,
        ]);
    }

    /**
     * Simpan biodata baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBiodata($request);
        $validated['user_id'] = $request->user()->id;

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto-biodata', 'public');
        }

        Biodata::create($validated);

        return redirect()
            ->route('biodata.index')
            ->with('success', 'Biodata mahasiswa berhasil ditambahkan.');
    }

    /**
     * Tampilkan detail biodata.
     */
    public function show(Biodata $biodata): View
    {
        $biodata->load('user');

        return view('biodata.show', compact('biodata'));
    }

    /**
     * Tampilkan form edit biodata.
     */
    public function edit(Biodata $biodata): View
    {
        return view('biodata.edit', [
            'biodata' => $biodata,
            'programStudiOptions' => Biodata::PROGRAM_STUDI,
            'jenisKelaminOptions' => Biodata::JENIS_KELAMIN,
        ]);
    }

    /**
     * Perbarui biodata.
     */
    public function update(Request $request, Biodata $biodata): RedirectResponse
    {
        $validated = $this->validateBiodata($request, $biodata);
        $oldPhoto = $biodata->foto;

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto-biodata', 'public');
        }

        $biodata->update($validated);

        if ($request->hasFile('foto') && $oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()
            ->route('biodata.show', $biodata)
            ->with('success', 'Biodata mahasiswa berhasil diperbarui.');
    }

    /**
     * Hapus biodata beserta file fotonya.
     */
    public function destroy(Biodata $biodata): RedirectResponse
    {
        $nama = $biodata->nama_lengkap;
        $foto = $biodata->foto;

        $biodata->delete();

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()
            ->route('biodata.index')
            ->with('success', "Biodata {$nama} berhasil dihapus.");
    }

    /**
     * Validasi seluruh input biodata, termasuk unique NIM saat update.
     *
     * @return array<string, mixed>
     */
    private function validateBiodata(Request $request, ?Biodata $biodata = null): array
    {
        return $request->validate([
            'nim' => [
                'required',
                'string',
                'max:20',
                Rule::unique('biodatas', 'nim')->ignore($biodata?->id),
            ],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'program_studi' => ['required', Rule::in(array_keys(Biodata::PROGRAM_STUDI))],
            'jenis_kelamin' => ['required', Rule::in(array_keys(Biodata::JENIS_KELAMIN))],
            'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
            'no_hp' => ['required', 'string', 'regex:/^[0-9]+$/', 'digits_between:10,15'],
            'alamat' => ['required', 'string', 'max:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM sudah terdaftar pada data lain.',
            'nim.max' => 'NIM maksimal 20 karakter.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 100 karakter.',
            'program_studi.required' => 'Program studi wajib dipilih.',
            'program_studi.in' => 'Program studi yang dipilih tidak valid.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin yang dipilih tidak valid.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka.',
            'no_hp.digits_between' => 'Nomor HP harus terdiri dari 10 sampai 15 digit.',
            'alamat.required' => 'Alamat wajib diisi.',
            'alamat.max' => 'Alamat maksimal 1.000 karakter.',
            'foto.image' => 'Foto harus berupa file gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, JPEG, atau PNG.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ], [
            'nim' => 'NIM',
            'nama_lengkap' => 'Nama lengkap',
            'program_studi' => 'Program studi',
            'jenis_kelamin' => 'Jenis kelamin',
            'tanggal_lahir' => 'Tanggal lahir',
            'no_hp' => 'Nomor HP',
            'alamat' => 'Alamat',
            'foto' => 'Foto profil',
        ]);
    }
}
