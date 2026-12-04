<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use App\Notifications\UserDeletedNotification;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Mary\Traits\Toast;

class Delete extends Component
{
    use Toast;

    public User $user;

    #[Rule(['required', 'confirmed'])]
    public string $confirmation = 'DART VADER';

    public ?string $confirmation_confirmation = null;

    public bool $modal = false;

    public function render(): View
    {
        return view('livewire.admin.users.delete');
    }

    public function destroy(): void
    {
        abort_if($this->user->is(auth()->user()), 403, 'Você não pode excluir sua própria conta.');

        $this->validate();
        $this->user->delete();
        $this->user->notify(new UserDeletedNotification());
        $this->reset('modal', 'confirmation_confirmation');
        $this->success('Usuário excluído com sucesso.');
        $this->dispatch('user::deleted');
    }
}
