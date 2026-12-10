<div>
    <x-button @click="$wire.modal = true" icon="o-arrow-path-rounded-square" class="btn-sm" spinner />

    <x-modal wire:model="modal" title="Confirmar Restauração" subtitle="Você está prestes a restaurar o usuário: {{ $user->name }}" separator>
        @error('confirmation')
            <x-alert icon="o-exclamation-triangle" class="alert-error">
                {{ $message }}
            </x-alert>
        @enderror

        <x-input label="Digite 'YODA' para confirmar a restauração." wire:model="confirmation_confirmation" />

        <x-slot:actions>
            <x-button label="Cancelar" @click="$wire.modal = false" icon="o-x-mark" class="input-sm" />
            <x-button label="Restaurar" wire:click="restore" icon="o-trash" class="btn-error input-sm" />
        </x-slot:actions>
    </x-modal>
</div>
