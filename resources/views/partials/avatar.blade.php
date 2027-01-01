@if ($user->foto)
    <img class="avatar" src="{{ asset('storage/'.$user->foto) }}" alt="">
@else
    <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
@endif
