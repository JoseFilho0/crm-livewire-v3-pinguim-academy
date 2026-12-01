<div>
    <x-header title="Usuários" separator />

    <div class="mb-4">
        <div class="w-1/3">
            <x-input icon="o-magnifying-glass" wire:model.live="search" class="input-sm" placeholder="Pesquisar..." />
        </div>
    </div>

    <x-table :headers="$this->headers" :rows="$this->users">
        @scope('cell_permissions', $user)
            @foreach($user->permissions as $permission)
                <x-badge :value="$permission->key" class="badge-primary" />
            @endforeach
        @endscope

        @scope('actions', $users)
            <x-button wire:click="delete({{ $users->id }})" icon="o-trash" class="btn-sm" spinner />
        @endscope
    </x-table>
</div>
