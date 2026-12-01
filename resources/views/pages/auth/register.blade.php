<x-layouts::auth title="Registro">

    <div class="flex flex-col gap-6">

        <x-auth-header
            title="Crear una cuenta"
            description="Complete sus datos para registrarse en City Farmac"
        />

        <form method="POST"
              action="{{ route('registro.simular') }}"
              class="flex flex-col gap-6">

            @csrf

            <!-- Nombre -->
            <flux:input
                name="name"
                label="Nombre y apellido"
                :value="old('name')"
                type="text"
                required
                autofocus
                placeholder="Nombre completo"
            />

            <!-- Email -->
            <flux:input
                name="email"
                label="Correo electrónico"
                :value="old('email')"
                type="email"
                required
                placeholder="email@example.com"
            />

            <!-- Contraseña -->
            <flux:input
                name="password"
                label="Contraseña"
                type="password"
                required
                placeholder="Contraseña"
                autocomplete="new-password"
                viewable
            />

            <!-- Confirmar contraseña -->
            <flux:input
                name="password_confirmation"
                label="Confirmar contraseña"
                type="password"
                required
                placeholder="Confirmar contraseña"
                autocomplete="new-password"
                viewable
            />

            <flux:button
                type="submit"
                variant="primary"
                class="w-full">

                Registrarse

            </flux:button>

        </form>

        <div class="text-center text-sm">

            <span>¿Ya tienes una cuenta?</span>

            <flux:link :href="route('login')">
                Iniciar sesión
            </flux:link>

        </div>

        <flux:link :href="route('home')">
            Volver al inicio
        </flux:link>

    </div>

</x-layouts::auth>