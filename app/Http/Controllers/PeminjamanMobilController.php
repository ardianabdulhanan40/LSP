<?php

namespace App\Http\Controllers;

use App\Services\PeminjamanServices;
use Illuminate\Http\Request;

class PeminjamanMobilController extends Controller
{
    protected $peminjamService;

    public function __construct(PeminjamanServices $peminjamService)
    {
        $this->peminjamService = $peminjamService;
    }

    public function dashboard()
    {
        $data = $this->peminjamService->getDashboardData();
        return view('dashboard', $data);
    }

    public function index()
    {
        $peminjam = $this->peminjamService->getAllPeminjam()->sortByDesc('tanggal_peminjaman');
        return view('datapeminjam', ['peminjam' => $peminjam]);
    }

    public function create()
    {
        $kota = ['Jakarta', 'Bandung', 'Surabaya', 'Medan', 'Makassar', 'Yogyakarta'];
        return view('create', ['kota' => $kota]);
    }

    public function store(Request $request)
    {
        $ValidateData =  [
            'nama' => 'required',
            'nik' => 'required|numeric|digits:16',
            'alamat' => 'required|min:10',
            'kota' => 'required',
            'hp' => 'required|numeric|digits_between:10,13',
            'pekerjaan' => 'required',
        ];
        $PesanError = [
            'nama.required' => 'Nama lengkap wajib diisi.',

            'nik.required' => 'Nomor Induk Kependudukan (NIK) wajib diisi.',
            'nik.numeric' => 'NIK harus berupa angka tanpa spasi maupun simbol',
            'nik.digits' => 'NIK harus memiliki panjang 16 digit.',
            
            'alamat.required' => 'Alamat tidak boleh kosong.',
            
            'kota.required' => 'Kota tidak boleh kosong.',
            
            'kota.required' => 'Kota tidak boleh kosong dan wajib dipilih.',
            
            'hp.required' => 'Nomor Handphone tidak boleh kosong.',
            'hp.numeric' => 'Nomor Handphone harus angka saja, tanpa spasi atau simbol.',
            'hp.digits_between' => 'Nomor Handphone harus memiliki panjang 10 hingga 13 digit.',
            
            'pekerjaan.required' => 'Pekerjaan boleh kosong.',

        ];

        $ValidateData = $request->validate($ValidateData,$PesanError);
        if($this->peminjamService->cekNIKSudahAda($ValidateData['nik'])){
            return back()->withErrors(['nik'=>'NIK telah terdaftar'])->withInput();
        }
        $this->peminjamService->addPeminjam($ValidateData);
        return redirect()->route('peminjam.index')->with('success', 'Data peminjaman berhasil ditambahkan!');
    }
}