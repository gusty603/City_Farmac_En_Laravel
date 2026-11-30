<div>
    <!-- It is quality rather than quantity that matters. - Lucius Annaeus Seneca -->
     @props(['producto'])

<article class="tarjeta-producto">

 <h3>{{ $producto['nombre'] }}</h3>

    <p>{{ $producto['marca'] }}</p>

    <p>${{ $producto['precio'] }}</p>

     <p>${{ $producto['ranking'] }}</p>


    <button>Ver producto</button>
    

</article>
</div>