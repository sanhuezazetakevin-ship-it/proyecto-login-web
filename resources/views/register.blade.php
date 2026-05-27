<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css'])
    
    <title>Registro de Usuarios</title>
    
</head>
<body>
    <h1 class="texto-titulo">REGISTRO DE ESTUDIANTES<h1>
    @if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif
<form action="{{ url('/register') }}" method="POST">
@csrf
<div class="formulario">
<label for="name">Nombre:</label>
<input type="text" class="input-general" id="name" name="name" required placeholder="Ingresa tu nombre completo"><br>
<label for="email">Correo:</label>
<input class="input-general" type="email" id="email" name="email" required placeholder="Ingresa tu correo/email"><br>
<label for="password">Contraseña:</label>
<input class="input-general" type="password" id="password" name="password" required placeholder="Ingresa tu contraseña"><br>
<label for="password_confirmation">Confirmar Contraseña:</label>
<input class="input-general" type="password" id="password_confirmation" name="password_confirmation" required placeholder="Confirma tu contraseña"><br>
<label for="career_id">Selecciona tu Carrera:</label>
<select class="input-general" name="career_id" id="career_id">
    <option value="">-- Seleccione una opción --</option>
    
    @foreach($careers as $career)
        <option value="{{ $career->id }}">{{ $career->name }}</option>
    @endforeach 
</select><br>
<label for="terms_accepted">
<input class='check-temrs' type="checkbox" name="terms_accepted" id="terms_accepted" required>

Acepto los términos y condiciones
</label><br>
<button class='submit-general' type="submit">REGISTRAR</button>
</div>

</form>
</body>
</html>
