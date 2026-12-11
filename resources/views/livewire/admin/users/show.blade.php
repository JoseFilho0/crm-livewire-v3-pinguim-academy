<div>
    <x-modal wire:model="modal" title="Detalhes do usuário" separator>
        @if ($user)
            <dl class="space-y-3">
                <div>
                    <dt class="font-semibold">Nome</dt>
                    <dd>{{ $user->name }}</dd>
                </div>
                <div>
                    <dt class="font-semibold">E-mail</dt>
                    <dd>{{ $user->email }}</dd>
                </div>
                <div>
                    <dt class="font-semibold">Criado em</dt>
                    <dd>{{ $user->created_at?->format('d/m/Y H:i:s') }}</dd>
                </div>
                <div>
                    <dt class="font-semibold">Atualizado em</dt>
                    <dd>{{ $user->updated_at?->format('d/m/Y H:i:s') }}</dd>
                </div>
                @if ($user->trashed())
                    <div>
                        <dt class="font-semibold">Excluído em</dt>
                        <dd>{{ $user->deleted_at->format('d/m/Y H:i:s') }}</dd>
                    </div>
                    <div>
                        <dt class="font-semibold">Excluído por</dt>
                        <dd>{{ $user->deletedBy?->name ?? 'N/A' }}</dd>
                    </div>
                @endif
            </dl>
        @endif

        <x-slot:actions>
            <x-button label="Fechar" @click="$wire.modal = false" />
        </x-slot:actions>
    </x-modal>
</div>
