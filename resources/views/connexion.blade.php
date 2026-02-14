<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Netfly</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100">

<div class="min-h-screen flex flex-col justify-center py-12 px-6">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
        
        <div class="text-center mb-6">
            <a href="/" class="text-3xl font-bold text-green-600">Netfly</a>
        </div>

        <div class="bg-white py-10 px-8 shadow-xl rounded-2xl">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-gray-900">Connexion</h2>
                <p class="text-gray-500 mt-2">Heureux de vous revoir !</p>
            </div>

            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('connexion') }}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Adresse Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none transition">
                </div>

                <div>
                    <div class="flex justify-between mb-1">
                        <label class="block text-sm font-semibold text-gray-700">Mot de passe</label>
                        <a href="#" class="text-xs text-green-600 hover:underline">Oublié ?</a>
                    </div>
                    <input type="password" name="password" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 outline-none transition">
                </div>

                <div class="flex items-center">
                    <input type="checkbox" id="remember" name="remember" class="h-4 w-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                    <label for="remember" class="ml-2 text-sm text-gray-600">Se souvenir de moi</label>
                </div>

                <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 rounded-lg hover:bg-green-700 shadow-lg transform transition hover:-translate-y-0.5">
                    Se connecter
                </button>
            </form>

            <p class="text-center mt-8 text-sm text-gray-600">
                Nouveau ici ? 
                <a href="{{ route('inscription') }}" class="text-green-600 font-bold hover:underline">
                    Créer un compte
                </a>
            </p>
        </div>
    </div>
</div>

</body>
</html>