<x-layouts.public>

    <section class="pagina-error">

        <h1>404</h1>

        <x-aviso tipo="error">

            La página que estás buscando no existe.

        </x-aviso>

        <p>Es posible que la página haya sido eliminada
           o que la dirección sea incorrecta.</p>

        <a href="{{ route('home') }}">
            Volver al inicio
        </a>

    </section>

</x-layouts.public>