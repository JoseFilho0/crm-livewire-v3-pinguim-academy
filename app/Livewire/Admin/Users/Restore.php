<?php

namespace App\Livewire\Admin\Users;

use App\Enum\Can;
use App\Models\User;
use App\Notifications\UserRestoredAccessNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Rule;
use Livewire\Component;
use Mary\Traits\Toast;

class Restore extends Component
{
    use Toast;

    public User $user;

    #[Rule(['required', 'confirmed'])]
    public string $confirmation = 'YODA';

    public ?string $confirmation_confirmation = null;

    public bool $modal = false;

    public function render(): View
    {
        return view('livewire.admin.users.restore');
    }

    public function restore(): void
    {
        $this->authorize(Can::BE_AN_ADMIN->value);
        abort_if($this->user->is(auth()->user()), 403, 'Você não pode restaurar sua própria conta.');

        $this->validate();

        $restored = DB::transaction(function () {
            $user = User::onlyTrashed()->lockForUpdate()->find($this->user->getKey());

            if ($user === null) {
                return false;
            }

            $user->restored_at = now();
            $user->restoredBy()->associate(auth()->user());

            if (!$user->restore()) {
                return false;
            }

            $this->user = $user;

            return true;
        });

        if (!$restored) {
            return;
        }

        $this->user->notify(new UserRestoredAccessNotification());
        $this->reset('modal', 'confirmation_confirmation');
        $this->success('Usuário restaurado com sucesso.');
        $this->dispatch('user::restored');
    }
}
