<div>
    <x-header title="Usuários" separator />

    <div class="mb-4 flex flex-col gap-2 sm:flex-row sm:items-start">
        <div class="w-full sm:w-1/3">
            <x-input icon="o-magnifying-glass" wire:model.live="search" class="input-sm" placeholder="Pesquisar..." />
        </div>
        <div class="w-full flex items-center gap-2">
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

            <x-checkbox
                wire:model.live="search_trash"
                label="Mostrar apenas usuários excluídos"
                class="checkbox-sm checkbox-primary"
                right
                tight
            />
        </div>
    </div>

    <x-table :headers="$this->headers" :rows="$this->users" :sort-by="$sortBy" with-pagination>
        @scope('header_name', $header)
            {{ $header['label'] }} 
        @endscope
        @scope('cell_permissions', $user)
            @foreach($user->permissions as $permission)
                <x-badge :value="$permission->key" class="badge-primary" />
            @endforeach
        @endscope

        @scope('actions', $user)
            <div class="flex items-center space-x-2">
                <x-button
                    icon="o-eye"
                    class="btn-sm"
                    wire:key="show-btn-{{ $user->id }}"
                    aria-label="Visualizar usuário"
                    wire:click="$dispatchTo('admin.users.show', 'user::show', { id: {{ $user->id }} })"
                />
                @if($user->trashed())
                    <livewire:admin.users.restore :$user wire:key="restore-btn-{{ $user->id }}" />
                @elseif(!$user->is(auth()->user()))
                    <livewire:admin.users.delete :$user wire:key="delete-btn-{{ $user->id }}" />
                @endif
            </div>
        @endscope
    </x-table>

    <livewire:admin.users.show />
</div>
