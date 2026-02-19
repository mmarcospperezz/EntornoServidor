

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<title>{{ config('app.name', 'Laravel') }} - Login</title>
         <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
	</head>

	<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] min-h-screen flex items-center">
		@include('components.header')

		<div class="w-full flex justify-center p-6">
			<div class="max-w-lg w-full bg-white dark:bg-[#161615] rounded-lg shadow-md overflow-hidden lg:flex">
				<div class="w-full p-8 lg:p-12">
					<h2 class="text-2xl font-semibold mb-4">Iniciar sesión</h2>

					@if(session('status'))
						<div class="mb-4 text-sm text-green-600">{{ session('status') }}</div>
					@endif

					<form method="POST" action="{{ route('login') }}">
						@csrf

						<div class="mb-4">
							<label for="email" class="block text-sm font-medium">Email</label>
							<input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
								   class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 bg-white dark:bg-[#161615]">
							@error('email') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
						</div>

						<div class="mb-4">
							<label for="password" class="block text-sm font-medium">Contraseña</label>
							<input id="password" type="password" name="password" required
								   class="mt-1 block w-full border border-gray-300 rounded px-3 py-2 bg-white dark:bg-[#161615]">
							@error('password') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
						</div>

						<div class="mb-4 flex items-center">
							<input id="remember" type="checkbox" name="remember" class="mr-2">
							<label for="remember" class="text-sm">Recuérdame</label>
						</div>

						<div class="mb-4">
							<button type="submit" class="w-full bg-[#1b1b18] text-dark py-2 rounded">Entrar</button>
						</div>

						<div class="flex items-center justify-between text-sm">
							@if (Route::has('password.request'))
								<a href="{{ route('password.request') }}" class="text-[#f53003] underline">¿Olvidaste tu contraseña?</a>
							@endif

							@if (Route::has('register'))
								<a href="{{ route('register') }}" class="text-[#1b1b18] underline">Crear cuenta</a>
							@endif
						</div>
					</form>
				</div>

				<div class="hidden lg:block lg:w-1/3 bg-[#fff2f2] dark:bg-[#1D0002] p-6">
					<h3 class="font-medium text-sm mb-2">Bienvenido</h3>
					<p class="text-sm text-[#706f6c] dark:text-[#A1A09A]">Introduce tus credenciales para acceder al panel.</p>
				</div>
			</div>
		</div>
	</body>
</html>
