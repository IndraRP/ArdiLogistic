<?php

namespace App\Livewire;

use App\Mail\SendEmail;
use App\Models\Barang;
use App\Models\StokHistory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\WithFileUploads;

class InputCodeBarang extends Component
{
    use WithFileUploads;
    public $stock_code;
    public $barang;
    public $step = 1;
    public $action;
    public $qtyMasuk;
    public $imageKondisi;
    public $kerusakanBarang;

    public function searchBarang()
    {
        $this->validate([
            'stock_code' => 'required'
        ]);

        $this->barang = Barang::where('stock_code', $this->stock_code)->first();

        if (!$this->barang) {
            session()->flash('message', 'Barang tidak ditemukan');
            return;
        }

        $this->step = 2;
    }

    public function pilihAksi($aksi)
    {
        $this->action = $aksi;
        $this->step = 3;
    }
    public function submitMasuk()
    {
        $this->validate([
            'qtyMasuk'    => 'required|numeric|min:1',
            'imageKondisi' => 'max:10240'
        ]);


        $imagePath = null;
        if ($this->imageKondisi) {
            $imagePath = $this->imageKondisi
                ->store('kondisi_barang/masuk', 'public');
        }


        $this->barang->increment('qty', $this->qtyMasuk);
        $this->barang->increment('soh_odoo', $this->qtyMasuk);

        $email = 'indraridho08@gmail.com';
        $EmailData = [
            'barang_id'    => $this->barang->id,
            'barang_name'  => $this->barang->nama_barang,
            'jumlah'       => $this->qtyMasuk,
            'status'       => 'masuk',
            'kerusakan'    => $this->kerusakanBarang,
            'requested_by' => Auth::user()->name
        ];
        // dd($EmailData);
        Mail::to($email)->send(new SendEmail($EmailData));

        StokHistory::create([
            'barang_id'    => $this->barang->id,
            'jumlah'       => $this->qtyMasuk,
            'kerusakan'    => $this->kerusakanBarang,
            'status'       => 'masuk',
            'image'        => $imagePath,
            'requested_by' => Auth::id(),
        ]);

        session()->flash('message', 'Barang masuk berhasil');
        $this->resetFlow();
    }

    public function resetFlow()
    {
        $this->reset([
            'stock_code',
            'barang',
            'step',
            'action',
            'qtyMasuk',
            'imageKondisi',
        ]);

        $this->step = 1;
    }

    public function render()
    {
        return view('livewire.input-code-barang')
            ->extends('layouts.app')
            ->section('content');
    }
}
