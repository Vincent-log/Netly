<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Mentor - Learning Platform')</title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
    
    @yield('styles')
</head>
<body class="bg-gray-50">
    
    <!-- Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="flex items-center">
                    <span class="text-2xl font-bold text-green-500">Netfly</span>
                </div>
                
                <!-- Menu Desktop -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="#" class="text-gray-700 hover:text-green-500 transition">Accueil</a>
                    <a href="#" class="text-gray-700 hover:text-green-500 transition">À Propos</a>
                    <a href="#" class="text-gray-700 hover:text-green-500 transition">Entreprises partenaires</a>

                    <div class="relative group">
                        <button class="flex items-center text-gray-700 group-hover:text-green-500 transition focus:outline-none">
                            <span>Stages</span>
                            <i class="fas fa-chevron-down ml-1 text-xs transition-transform group-hover:rotate-180"></i>
                        </button>

                        <div class="absolute left-0 mt-2 w-40 bg-white border border-gray-100 shadow-lg rounded-md py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-500">
                                Offres de stage
                            </a>
                            <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-green-50 hover:text-green-500">
                                Déposer une demande de stage
                            </a>
                        </div>
                    </div>

                    <a href="#" class="text-gray-700 hover:text-green-500 transition">Contact</a>
                    <a href="{{ route('connexion') }}" class="text-gray-700 hover:text-green-500 transition">Connexion</a>
                    <a href="{{ route('inscription') }}" class="text-gray-700 hover:text-green-500 transition">Inscription</a>
                </div>                
                
                <!-- Get Started Button -->
                <div class="hidden md:block">
                    <a href="#" class="bg-green-500 text-white px-6 py-2 rounded-full hover:bg-green-600 transition">
                        Commencer
                    </a>
                </div>
                
                <!-- Mobile Menu Button -->
                <button class="md:hidden text-gray-700">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white mt-20 pt-16 pb-8">
        <div class="container mx-auto px-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <!-- About -->
                <div>
                    <h3 class="text-2xl font-bold text-gray-800 mb-4">Netfly</h3>
                    <p class="text-gray-600 mb-4">Bénin<br>Kandi, BP 34</p>
                    <p class="text-gray-600 mb-2"><strong>Phone:</strong> +229 0193531709</p>
                    <p class="text-gray-600 mb-4"><strong>Email:</strong> info@gmail.com</p>
                    <div class="flex space-x-3">
                        <a href="#" class="w-10 h-10 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-green-500 hover:text-white hover:border-green-500 transition">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-green-500 hover:text-white hover:border-green-500 transition">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-green-500 hover:text-white hover:border-green-500 transition">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-10 h-10 rounded-full border border-gray-300 flex items-center justify-center text-gray-600 hover:bg-green-500 hover:text-white hover:border-green-500 transition">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Useful Links -->
                <div>
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Useful Links</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-600 hover:text-green-500 transition flex items-center"><i class="fas fa-chevron-right text-green-500 text-xs mr-2"></i> Acceuil</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-green-500 transition flex items-center"><i class="fas fa-chevron-right text-green-500 text-xs mr-2"></i> A Propos</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-green-500 transition flex items-center"><i class="fas fa-chevron-right text-green-500 text-xs mr-2"></i> Entreprises parténaire</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-green-500 transition flex items-center"><i class="fas fa-chevron-right text-green-500 text-xs mr-2"></i> Stages</a></li>
                        <li><a href="#" class="text-gray-600 hover:text-green-500 transition flex items-center"><i class="fas fa-chevron-right text-green-500 text-xs mr-2"></i> Contact</a></li>
                    </ul>
                </div>
                
                <!-- Newsletter -->
                <div>
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">Our Newsletter</h4>
                    <p class="text-gray-600 mb-4">Subscribe to our newsletter and receive the latest news about our products and services!</p>
                    <form class="flex">
                        <input type="email" placeholder="Your email" class="flex-1 px-4 py-2 border border-gray-300 rounded-l-full focus:outline-none focus:border-green-500">
                        <button type="submit" class="bg-green-500 text-white px-6 py-2 rounded-r-full hover:bg-green-600 transition">
                            Subscribe
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Copyright -->
            <div class="border-t border-gray-200 pt-8 text-center">
                <p class="text-gray-600">© Copyright <strong>Mentor</strong>. All Rights Reserved</p>
                <p class="text-gray-500 text-sm mt-2">Designed by <a href="#" class="text-green-500 hover:underline">BootstrapMade</a></p>
            </div>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>