<?php

namespace App\Livewire\Admin;

use App\Models\User;
use Livewire\Component;

class ListUser extends Component
{
    public $search = '';

    public function resetPasswordConfirm($id, $name)
    {
        $this->js(<<<JS
            Swal.fire({
                title : "Reset password $name ?",
                text : "Password akan direset ke default 'abcd1234'",
                icon : 'warning',
                showCancelButton : true,
                confirmButtonColor : '#3085d6',
                cancelButtonColor : '#d33', 
                confirmButtonText : 'Reset'
            }).then((result) => {
                if (result.isConfirmed) {
                    \$wire.resetPassword($id);
                }
            });
        JS);
    }

    public function resetPassword($id)
    {
        $user = User::findOrFail($id);
        $user->password = bcrypt('abcd1234');
        $user->save();

        $this->js(<<<JS
            Swal.fire({
                icon: 'success',
                title: 'Password berhasil direset ke default abcd1234',
                showConfirmButton: false,
                timer: 1500
            });
        JS);
    }

    public function render()
    {
        $users = User::query()->where('role', 'user')->withCount('laporans');

        if($this->search) {
            $users->where(function($query) {
                $query->where('name', 'like', '%'.$this->search.'%')
                      ->orWhere('username', 'like', '%'.$this->search.'%')
                      ->orWhere('email', 'like', '%'.$this->search.'%')
                      ->orWhere('whatsapp', 'like', '%'.$this->search.'%')
                      ->orWhere('alamat', 'like', '%'.$this->search.'%');
            });
        }

        return view('livewire.admin.list-user', [
            'users' => $users->get()
        ]);
    }
}
