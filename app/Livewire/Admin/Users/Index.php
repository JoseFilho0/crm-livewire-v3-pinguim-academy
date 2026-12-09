<?php

namespace App\Livewire\Admin\Users;

use App\Enum\Can;
use App\Models\{Permission, User};
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\{Builder, Collection};
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\{Computed, On};
use Livewire\{Component, WithPagination};

class Index extends Component
{
    use WithPagination;

    public ?string $search = null;

    public array $search_permissions = [];

    public ?bool $search_trash = false;

    public Collection $permissionsToSearch;

    public array $sortBy = ['column' => 'name', 'direction' => 'asc'];

    public function mount(): void
    {
        $this->authorize(Can::BE_AN_ADMIN->value);
        $this->filterPermissions();
    }

    #[On('user::deleted')]
    #[On('user::restored')]
    public function render(): View
    {
        return view('livewire.admin.users.index');
    }

    public function updatedSearchTrash(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function users(): LengthAwarePaginator
    {
        $this->validate(['search_permissions' => 'exists:permissions,id']);

        return User::query()
            ->with('permissions')
            ->when($this->search, function ($query) {
                $term = strtolower("%{$this->search}%");

                $query->where(function (Builder $query) use ($term) {
                    $query->where(DB::raw('LOWER(name)'), 'like', $term)
                        ->orWhere(DB::raw('LOWER(email)'), 'like', $term);
                });
            })
            ->when($this->search_permissions, function (Builder $query, array $permissionIds) {
                $query->whereHas('permissions', function (Builder $permissions) use ($permissionIds) {
                    $permissions->whereIn('permissions.id', $permissionIds);
                });
            })
            ->when($this->search_trash, function (Builder $query) {
                $query->onlyTrashed();
            })
            ->orderBy($this->sortBy['column'], $this->sortBy['direction'])
            ->paginate(10);
    }

    #[Computed]
    public function headers(): array
    {
        return [
            ['key' => 'id', 'label' => '#'],
            ['key' => 'name', 'label' => 'Nome'],
            ['key' => 'email', 'label' => 'Email'],
            ['key' => 'permissions', 'label' => 'Permissões'],
        ];
    }

    public function filterPermissions(?string $value = null): void
    {
        $this->permissionsToSearch = Permission::query()
            ->when($value, fn (Builder $q) => $q->where('key', 'like', "%{$value}%"))
            ->orderBy('key')
            ->get();
    }
}
