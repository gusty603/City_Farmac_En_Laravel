<div>
    <!-- It is quality rather than quantity that matters. - Lucius Annaeus Seneca -->
     @props(['producto'])

<article class="tarjeta-producto">
    <img src="{{ asset($producto['imagen']) }}"
         alt="{{ $producto['nombre'] }}">


 <h3>{{ $producto['nombre'] }}</h3>

    <p>{{ $producto['marca_nombre'] }}</p>

    <p>${{ $producto['precio'] }}</p>

     <p>{{ $producto['ranking'] }}</p>


 <a href="{{ route('productos.show', $producto['id']) }}">
        Ver producto
    </a>

    

</article>
</div>