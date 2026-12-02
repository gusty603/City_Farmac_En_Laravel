<x-layouts.admin>

    <h1>Modificar producto</h1>

    <form action="{{ route('admin.productos.update', $producto['id']) }}"
          method="POST"
          class="formulario-producto">

        @csrf
        @method('PUT')

        @include('admin.productos.formulario')

        <button type="submit">
            Guardar cambios
        </button>

        <a href="{{ route('admin.productos.index') }}">
            Cancelar
        </a>

    </form>

</x-layouts.admin>