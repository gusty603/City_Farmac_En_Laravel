@props(['tipo' => 'info'])

<div class="aviso aviso-{{ $tipo }}">

    {{ $slot }}

</div>