<?php

namespace App\Livewire\User;

use App\Models\Laporan;
use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class EditLaporan extends Component
{
    use WithFileUploads;
    
    public $laporanId, $judul, $deskripsi, $tanggal, $gambar, $gambarLama;

    public function mount($id)
    {

        $laporan            = Laporan::findOrFail($id);
        if($laporan->user_id != Auth::user()->id) {
            abort(403);
        }
        $this->laporanId    = $id;
        $this->judul        = $laporan->judul;
        $this->deskripsi    = $laporan->deskripsi;
        $this->tanggal      = $laporan->tanggal;
        $this->gambarLama   = $laporan->gambar;
        
    }

    public function render()
    {
        return view('livewire.user.edit-laporan');
    }

    public function update()
    {
        $this->validate([
            'judul'     => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'tanggal'   => 'required|date',
            'gambar'    => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // nyari detail laporan berdasarkan id
        $laporan = Laporan::findOrFail($this->laporanId);

        // cek apakah laporan milik user yang sedang login
        if ($laporan->user_id !== Auth::id()) {
            abort(403);
        }

        // proses terjadi nya perubahan data
        $laporan->judul     = $this->judul;
        $laporan->deskripsi = $this->deskripsi;
        $laporan->tanggal   = $this->tanggal;


        // 🔹 handle upload gambar baru
        if ($this->gambar) {

            $gambarName = basename($laporan->getOriginal('gambar'));

            if($gambarName && Storage::exists('public/laporan/'.$gambarName)) {
                Storage::delete('public/laporan/'.$gambarName);
            }

            // simpan gambar baru
            $filename = $this->gambar->hashName();
            $this->gambar->storeAs('public/laporan', $filename);
            $laporan->gambar = $filename;
        }


        $laporan->save();


        $this->js(<<<'JS'
            Swal.fire({
                title: 'Berhasil!',
                text: 'Laporan berhasil diperbarui',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
        JS);


        return $this->redirect(route('user.laporan'), navigate: true);
    }

}
