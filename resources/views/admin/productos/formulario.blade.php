<label for="nombre">Nombre</label>

<input type="text" name="nombre" id="nombre"
       value="{{ old('nombre', $producto['nombre'] ?? '') }}"
       required>

<label for="descripcion">Descripción</label>

<textarea name="descripcion" id="descripcion"
          required>{{ old('descripcion', $producto['descripcion'] ?? '') }}</textarea>

<label for="precio">Precio</label>

<input type="number" name="precio" id="precio"
       min="0" step="0.01"
       value="{{ old('precio', $producto['precio'] ?? '') }}"
       required>

<label for="categoria">Categoría</label>

<select name="categoria" id="categoria" required>

    <option value="">Seleccione una categoría</option>

    @foreach ($categorias as $categoria)

        <option value="{{ $categoria['id'] }}"
            @selected(old('categoria', $producto['categoria_id'] ?? '') == $categoria['id'])>

            {{ $categoria['nombre'] }}

        </option>

    @endforeach

</select>

<label for="subcategoria">Subcategoría</label>

<select name="subcategoria" id="subcategoria">

    <option value="">Seleccione una subcategoría</option>

    @foreach ($subcategorias as $subcategoria)

        <option value="{{ $subcategoria['id'] }}"
            @selected(old('subcategoria', $producto['subcategoria_id'] ?? '') == $subcategoria['id'])>

            {{ $subcategoria['nombre'] }}

        </option>

    @endforeach

</select>

<label for="marca">Marca</label>

<select name="marca" id="marca" required>

    <option value="">Seleccione una marca</option>

    @foreach ($marcas as $marca)

        <option value="{{ $marca['id'] }}"
            @selected(old('marca', $producto['marca_id'] ?? '') == $marca['id'])>

            {{ $marca['nombre'] }}

        </option>

    @endforeach

</select>

<label for="modelo">Modelo</label>

<input type="text" name="modelo" id="modelo"
       value="{{ old('modelo', $producto['modelo'] ?? '') }}">

<label for="imagen">Imagen</label>

<input type="text" name="imagen" id="imagen"
       value="{{ old('imagen', $producto['imagen'] ?? '') }}"
       placeholder="Ruta de la imagen">

<label>

    <input type="checkbox" name="destacado" value="1"
        @checked(old('destacado', $producto['destacado'] ?? false))>

    Producto destacado

</label>