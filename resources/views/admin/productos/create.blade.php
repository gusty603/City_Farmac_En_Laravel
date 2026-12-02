<x-layouts.admin>

    <h1>Registrar producto</h1>

    <form action="{{ route('admin.productos.create') }}"
          method="POST"
          class="formulario-producto">

        @csrf

        @include('admin.productos.formulario')

        <button type="submit">
            Registrar producto
        </button>

        <a href="{{ route('admin.productos.index') }}">
            Cancelar
        </a>

    </form>

</x-layouts.admin>