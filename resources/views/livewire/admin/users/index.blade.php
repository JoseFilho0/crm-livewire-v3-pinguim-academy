<div>
    <x-header title="Usuários" separator />

    <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-start">
        <div class="w-full sm:w-1/3">
            <x-input icon="o-magnifying-glass" wire:model.live="search" class="input-sm" placeholder="Pesquisar..." />
        </div>
        <div class="w-full max-w-xs sm:min-w-0 sm:flex-1">
            <x-choices
                class="select-sm"
                placeholder="Filtrar por permissões..."
                :options="$this->permissionsToSearch"
                option-label="key"
                wire:model.live="search_permissions"
                search-function="filterPermissions"
                searchable
                no-result-text="Nenhuma permissão encontrada"
            />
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
