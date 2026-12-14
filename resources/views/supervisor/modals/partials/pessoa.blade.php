{{-- Pessoa com avatar. Recebe $pessoa (User|null), $vazio (texto) e opcionalmente $nota --}}
<div class="org-person">
    @if ($pessoa)
        <img src="{{ asset('assets/images/users/' . $pessoa->avatar) }}" class="rounded-circle org-avatar" alt="">
        <div class="org-minw0">
            <div class="org-nome">{{ $pessoa->name }}</div>
            @if (!empty($nota))
                <small class="text-muted d-block text-truncate">{{ $nota }}</small>
            @endif
        </div>
    @else
        <span class="avatar-title rounded-circle bg-light text-muted org-avatar d-flex align-items-center justify-content-center">
            <i class="mdi mdi-account-off-outline"></i>
        </span>
        <span class="text-muted fst-italic">{{ $vazio }}</span>
    @endif
</div>
