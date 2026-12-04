<div>
    <x-button @click="$wire.modal = true" icon="o-trash" class="btn-sm" spinner />

    <x-modal wire:model="modal" title="Confirmar Exclusão" subtitle="Você está prestes a excluir o usuário: {{ $user->name }}" separator>
        @error('confirmation')
            <x-alert icon="o-exclamation-triangle" class="alert-error">
                {{ $message }}
            </x-alert>
        @enderror

        <x-input label="Digite 'DART VADER' para confirmar a exclusão." wire:model="confirmation_confirmation" />

        <x-slot:actions>
            <x-button label="Cancelar" @click="$wire.modal = false" icon="o-x-mark" class="input-sm" />
            <x-button label="Excluir" wire:click="destroy" icon="o-trash" class="btn-error input-sm" />
        </x-slot:actions>
    </x-modal>
</div>
