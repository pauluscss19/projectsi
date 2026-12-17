<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PegawaiController extends Controller
{
    /**
     * Menampilkan dashboard statistik pegawai.
     */
    public function dashboard()
    {
        $total = Pegawai::count();

        $laki = Pegawai::where(
            'jenis_kelamin',
            'Laki-laki'
        )->count();

        $perempuan = Pegawai::where(
            'jenis_kelamin',
            'Perempuan'
        )->count();

        $pendidikan = [
            Pegawai::where('pendidikan_terakhir', 'SD')->count(),
            Pegawai::where('pendidikan_terakhir', 'SMP')->count(),
            Pegawai::where('pendidikan_terakhir', 'SMA/SMK')->count(),
            Pegawai::where('pendidikan_terakhir', 'D3')->count(),
            Pegawai::where('pendidikan_terakhir', 'S1')->count(),
            Pegawai::where('pendidikan_terakhir', 'S2')->count(),
            Pegawai::where('pendidikan_terakhir', 'S3')->count(),
        ];

        $usia = [
            '<25' => 0,
            '25-35' => 0,
            '36-45' => 0,
            '46-55' => 0,
            '>55' => 0,
        ];

        foreach (Pegawai::all() as $pegawai) {
            $umur = Carbon::parse(
                $pegawai->tanggal_lahir
            )->age;

            if ($umur < 25) {
                $usia['<25']++;
            } elseif ($umur <= 35) {
                $usia['25-35']++;
            } elseif ($umur <= 45) {
                $usia['36-45']++;
            } elseif ($umur <= 55) {
                $usia['46-55']++;
            } else {
                $usia['>55']++;
            }
        }

        return view('dashboard', compact(
            'total',
            'laki',
            'perempuan',
            'pendidikan',
            'usia'
        ));
    }

    /**
     * Menampilkan seluruh data pegawai.
     */
    public function index()
    {
        $pegawai = Pegawai::latest()->get();

        return view('pegawai.index', compact('pegawai'));
    }

    /**
     * Menampilkan halaman tambah pegawai.
     */
    public function create()
    {
        return view('pegawai.create');
    }

    /**
     * Menyimpan data pegawai baru.
     */
    public function store(Request $request)
    {
        // Membersihkan nama sebelum proses validasi.
        $request->merge([
            'nama_pegawai' => trim(
                strip_tags((string) $request->input('nama_pegawai'))
            ),
        ]);

        $validated = $request->validate([
            'nama_pegawai' => [
                'required',
                'string',
                'min:3',
                'max:100',
                'unique:pegawais,nama_pegawai',
            ],

            'jenis_kelamin' => [
                'required',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],

            'pendidikan_terakhir' => [
                'required',
                Rule::in([
                    'SD',
                    'SMP',
                    'SMA/SMK',
                    'D3',
                    'S1',
                    'S2',
                    'S3',
                ]),
            ],

            'tanggal_lahir' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'nama_pegawai.required' =>
                'Nama pegawai wajib diisi.',

            'nama_pegawai.min' =>
                'Nama pegawai minimal 3 karakter.',

            'nama_pegawai.max' =>
                'Nama pegawai maksimal 100 karakter.',

            'nama_pegawai.unique' =>
                'Nama pegawai sudah terdaftar di sistem.',

            'jenis_kelamin.required' =>
                'Jenis kelamin wajib dipilih.',

            'jenis_kelamin.in' =>
                'Pilihan jenis kelamin tidak valid.',

            'pendidikan_terakhir.required' =>
                'Pendidikan terakhir wajib dipilih.',

            'pendidikan_terakhir.in' =>
                'Pilihan pendidikan terakhir tidak valid.',

            'tanggal_lahir.required' =>
                'Tanggal lahir wajib diisi.',

            'tanggal_lahir.before_or_equal' =>
                'Tanggal lahir tidak boleh melebihi hari ini.',

            'foto.image' =>
                'Berkas harus berupa gambar.',

            'foto.mimes' =>
                'Format foto hanya boleh JPG, JPEG, atau PNG.',

            'foto.max' =>
                'Ukuran foto maksimal 2 MB.',
        ]);

        // Upload foto jika pengguna memilih berkas.
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request
                ->file('foto')
                ->store('pegawai', 'public');
        }

        // Simpan data pegawai.
        Pegawai::create($validated);

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail pegawai.
     */
    public function show($id)
    {
        $pegawai = Pegawai::findOrFail($id);

        return view('pegawai.show', compact('pegawai'));
    }

    /**
     * Menampilkan halaman edit pegawai.
     */
    public function edit($id)
    {
        $pegawai = Pegawai::findOrFail($id);

        return view('pegawai.edit', compact('pegawai'));
    }

    /**
     * Memperbarui data pegawai.
     */
    public function update(Request $request, $id)
    {
        $pegawai = Pegawai::findOrFail($id);

        $request->merge([
            'nama_pegawai' => trim(
                strip_tags((string) $request->input('nama_pegawai'))
            ),
        ]);

        $validated = $request->validate([
            'nama_pegawai' => [
                'required',
                'string',
                'min:3',
                'max:100',
                Rule::unique('pegawais', 'nama_pegawai')
                    ->ignore($pegawai->id),
            ],

            'jenis_kelamin' => [
                'required',
                Rule::in(['Laki-laki', 'Perempuan']),
            ],

            'pendidikan_terakhir' => [
                'required',
                Rule::in([
                    'SD',
                    'SMP',
                    'SMA/SMK',
                    'D3',
                    'S1',
                    'S2',
                    'S3',
                ]),
            ],

            'tanggal_lahir' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'foto' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'nama_pegawai.required' =>
                'Nama pegawai wajib diisi.',

            'nama_pegawai.min' =>
                'Nama pegawai minimal 3 karakter.',

            'nama_pegawai.max' =>
                'Nama pegawai maksimal 100 karakter.',

            'nama_pegawai.unique' =>
                'Nama pegawai sudah digunakan oleh data lain.',

            'jenis_kelamin.in' =>
                'Pilihan jenis kelamin tidak valid.',

            'pendidikan_terakhir.in' =>
                'Pilihan pendidikan terakhir tidak valid.',

            'tanggal_lahir.before_or_equal' =>
                'Tanggal lahir tidak boleh melebihi hari ini.',

            'foto.image' =>
                'Berkas harus berupa gambar.',

            'foto.mimes' =>
                'Format foto hanya boleh JPG, JPEG, atau PNG.',

            'foto.max' =>
                'Ukuran foto maksimal 2 MB.',
        ]);

        // Simpan lokasi foto lama.
        $fotoLama = $pegawai->foto;

        // Jika ada foto baru, unggah terlebih dahulu.
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request
                ->file('foto')
                ->store('pegawai', 'public');
        }

        // Perbarui data pegawai.
        $pegawai->update($validated);

        // Hapus foto lama setelah pembaruan berhasil.
        if (
            $request->hasFile('foto') &&
            $fotoLama &&
            Storage::disk('public')->exists($fotoLama)
        ) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil diperbarui.');
    }

    /**
     * Menghapus data pegawai.
     */
    public function destroy($id)
    {
        $pegawai = Pegawai::findOrFail($id);

        // Simpan lokasi foto sebelum data dihapus.
        $foto = $pegawai->foto;

        // Hapus data dari database.
        $pegawai->delete();

        // Hapus foto dari penyimpanan.
        if (
            $foto &&
            Storage::disk('public')->exists($foto)
        ) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()
            ->route('pegawai.index')
            ->with('success', 'Data pegawai berhasil dihapus.');
    }
}
