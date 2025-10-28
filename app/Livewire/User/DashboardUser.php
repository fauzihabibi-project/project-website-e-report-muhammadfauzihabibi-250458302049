<?php

namespace App\Livewire\User;

use Carbon\Carbon;
use App\Models\Laporan;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class DashboardUser extends Component
{
    public $totalLaporan;
    public $laporanPending;
    public $laporanProses;
    public $laporanSelesai;
    public $laporanPerBulan;

    // protected $listeners = [
    //     'laporanCreated' => 'mount',
    //     'laporanUpdated' => 'mount',
    //     'laporanDeleted' => 'mount',
    // ];

    public function mount()
    {
        $userId = Auth::id(); 
        
        $this->totalLaporan = Laporan::where('user_id', Auth::user()->id)->count();
        $this->laporanPending = Laporan::where('user_id', Auth::user()->id)->where('status', 'pending')->count();
        $this->laporanProses = Laporan::where('user_id', Auth::user()->id)->where('status', 'diproses')->count();
        $this->laporanSelesai = Laporan::where('user_id', Auth::user()->id)->where('status', 'selesai')->count();

        // laporan per bulan khusus user ini
        $this->laporanPerBulan = Laporan::where('user_id', $userId)
            ->whereYear('tanggal', now()->year)
            ->get()
            ->groupBy(function ($item) {
                return Carbon::parse($item->tanggal)->format('m');
            })
            ->map->count()
            ->toArray();
    }
    public function render()
    {
        return view('livewire.user.dashboard-user');
    }
}
