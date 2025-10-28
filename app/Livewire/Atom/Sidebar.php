<?php

namespace App\Livewire\Atom;

use Livewire\Component;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class Sidebar extends Component
{
    protected $listeners = ['profileUpdated' => 'refreshSidebar'];
    public $user;
    public $currentRoute;

    public function mount()
    {
        $this->refreshSidebar();
    }

    public function refreshSidebar()
    {
        $this->user = Auth::user();
        $this->currentRoute = Route::currentRouteName();
    }

    public function render()
    {
        return view('livewire.atom.sidebar');
    }
}
