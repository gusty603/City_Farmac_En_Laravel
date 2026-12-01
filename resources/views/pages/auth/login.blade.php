<x-layouts::auth title="Iniciar sesión">

    <div class="flex flex-col gap-6">

        <x-auth-header
            title="Iniciar sesión"
            description="Bienvenido a City Farmac"
        />

        <x-auth-session-status
            class="text-center"
            :status="session('status')"
        />

        <form method="POST"
              action="{{ route('login.simular') }}"
              class="flex flex-col gap-6">

            @csrf

            <flux:input
                name="email"
                label="Correo electrónico"
                :value="old('email')"
                type="email"
                required
                autofocus
                placeholder="email@example.com"
            />

            <flux:input
                name="password"
                label="Contraseña"
                type="password"
                required
                placeholder="Contraseña"
                viewable
            />

            <flux:button
                variant="primary"
                type="submit"
                class="w-full">

                Ingresar

            </flux:button>

        </form>

        <div class="text-sm text-center">

            <span>¿No tienes una cuenta?</span>

            <flux:link :href="route('register')">
                Registrarse
            </flux:link>

        </div>

        <flux:link :href="route('home')">
            Volver al inicio
        </flux:link>

    </div>

</x-layouts::auth>