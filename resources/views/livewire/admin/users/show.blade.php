<div>
    @if ($user)
        {{ $user->name }}
        {{ $user->email }}
        {{ $user->created_at->format('d/m/Y H:i:s') }}
        {{ $user->updated_at->format('d/m/Y H:i:s') }}
        {{ $user->deleted_at->format('d/m/Y H:i:s') }}
        {{ $user->deleted_by->name ?? 'N/A' }}
    @endif
</div>
