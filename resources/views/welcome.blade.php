@extends('layouts/app')

@section('title', 'Plateforme de Stages - Trouvez votre futur talent')

@section('content')

<section class="relative bg-cover bg-center h-96" style="background-image: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)), url('https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=1920&q=80');">
    <div class="container mx-auto px-6 h-full flex items-center">
        <div class="text-white max-w-2xl">
            <h1 class="text-5xl font-bold mb-4">
                Propulsez votre carrière,<br>Devenez stagiaire chez nous
            </h1>
            <p class="text-lg mb-8">
                Rejoignez une équipe de passionnés. Nous offrons des opportunités concrètes en design, développement et marketing pour former les leaders de demain.
            </p>
            <div class="flex space-x-4">
                <a href="#demande" class="inline-block bg-green-500 text-white px-8 py-3 rounded-full font-semibold hover:bg-green-600 transition">
                    Déposer une demande
                </a>
                <a href="#offres" class="inline-block border-2 border-white text-white px-8 py-3 rounded-full hover:bg-white hover:text-gray-800 transition">
                    Voir les offres
                </a>
            </div>
        </div>
    </div>
</section>

<section class="py-20">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-4">Un accompagnement personnalisé pour votre réussite</h2>
                <p class="text-gray-600 mb-6 italic">Nous croyons que le stage est le premier pas vers l'excellence professionnelle.</p>
                
                <div class="space-y-4">
                    <div class="flex items-start">
                        <i class="fas fa-check text-green-500 mt-1 mr-3"></i>
                        <p class="text-gray-600">Mentorat actif par des experts du domaine.</p>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check text-green-500 mt-1 mr-3"></i>
                        <p class="text-gray-600">Projets réels avec un impact direct sur l'entreprise.</p>
                    </div>
                    <div class="flex items-start">
                        <i class="fas fa-check text-green-500 mt-1 mr-3"></i>
                        <p class="text-gray-600">Possibilité d'embauche à la fin de la période de stage selon les performances.</p>
                    </div>
                </div>
                
                <a href="#" class="inline-block mt-8 bg-green-500 text-white px-8 py-3 rounded-md hover:bg-green-600 transition">
                    En savoir plus <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
            
            <div>
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=800&q=80" alt="Équipe" class="rounded-lg shadow-lg">
            </div>
        </div>
    </div>
</section>

<section class="bg-gray-100 py-16">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <h3 class="text-5xl font-bold text-green-500 mb-2">450+</h3>
                <p class="text-gray-600">Stagiaires formés</p>
            </div>
            <div>
                <h3 class="text-5xl font-bold text-green-500 mb-2">120</h3>
                <p class="text-gray-600">Offres actives</p>
            </div>
            <div>
                <h3 class="text-5xl font-bold text-green-500 mb-2">15</h3>
                <p class="text-gray-600">Domaines d'activité</p>
            </div>
            <div>
                <h3 class="text-5xl font-bold text-green-500 mb-2">85%</h3>
                <p class="text-gray-600">Taux d'insertion</p>
            </div>
        </div>
    </div>
</section>

<section class="py-20">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="bg-green-500 text-white p-8 rounded-lg">
                <h3 class="text-2xl font-bold mb-4">Pourquoi postuler chez nous ?</h3>
                <p class="mb-6">Nous offrons un environnement de travail moderne, flexible et axé sur l'apprentissage continu pour chaque étudiant.</p>
                <a href="#" class="inline-block text-white border-b-2 border-white pb-1 hover:border-green-300 transition">
                    Découvrir <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
            
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-graduation-cap text-green-500 text-2xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-800 mb-2">Formation Continue</h4>
                <p class="text-gray-600 text-sm">Accès à des ressources exclusives pour monter en compétences rapidement.</p>
            </div>
            
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-users text-green-500 text-2xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-800 mb-2">Réseautage</h4>
                <p class="text-gray-600 text-sm">Connectez-vous avec des professionnels influents de votre secteur.</p>
            </div>
            
            <div class="text-center p-6">
                <div class="w-16 h-16 bg-green-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-briefcase text-green-500 text-2xl"></i>
                </div>
                <h4 class="text-lg font-semibold text-gray-800 mb-2">Expérience Réelle</h4>
                <p class="text-gray-600 text-sm">Oubliez les photocopies, vous travaillez sur de vrais projets clients.</p>
            </div>
        </div>
    </div>
</section>

<section id="offres" class="bg-gray-100 py-20">
    <div class="container mx-auto px-6">
        <div class="mb-12">
            <p class="text-green-500 text-sm font-semibold mb-2">OFFRES</p>
            <h2 class="text-4xl font-bold text-gray-800">OFFRES RÉCENTES</h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                <img src="https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=800&q=80" alt="Web Design" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-green-500 font-semibold">Développement Web</span>
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded">6 Mois</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Stage Développeur Fullstack</h3>
                    <p class="text-gray-600 text-sm mb-4">Participez à la création d'applications web innovantes en utilisant Laravel et Tailwind CSS.</p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <div class="flex items-center space-x-3">
                            <span class="text-gray-700 text-sm font-medium"><i class="fas fa-map-marker-alt mr-1"></i> Paris / Hybride</span>
                        </div>
                        <a href="#" class="text-green-500 font-bold hover:underline">Postuler</a>
                    </div>
                </div>
            </div>
            
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80" alt="SEO" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-green-500 font-semibold">Marketing</span>
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded">4 Mois</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Assistant Digital Marketing</h3>
                    <p class="text-gray-600 text-sm mb-4">Gérez nos réseaux sociaux et participez à l'élaboration de stratégies SEO performantes.</p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <div class="flex items-center space-x-3">
                            <span class="text-gray-700 text-sm font-medium"><i class="fas fa-map-marker-alt mr-1"></i> Lyon / Distanciel</span>
                        </div>
                        <a href="#" class="text-green-500 font-bold hover:underline">Postuler</a>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
                <img src="https://images.unsplash.com/photo-1488590528505-98d2b5aba04b?auto=format&fit=crop&w=800&q=80" alt="UI/UX" class="w-full h-48 object-cover">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-green-500 font-semibold">Design</span>
                        <span class="bg-green-100 text-green-700 text-xs px-2 py-1 rounded">3-6 Mois</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2">Stage UI/UX Designer</h3>
                    <p class="text-gray-600 text-sm mb-4">Concevez des interfaces utilisateurs intuitives et participez aux tests utilisateurs.</p>
                    
                    <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                        <div class="flex items-center space-x-3">
                            <span class="text-gray-700 text-sm font-medium"><i class="fas fa-map-marker-alt mr-1"></i> Bordeaux</span>
                        </div>
                        <a href="#" class="text-green-500 font-bold hover:underline">Postuler</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-20">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-12">Nos Experts Accompagnateurs</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80" alt="Jean Dupont" class="w-full h-80 object-cover rounded-lg mb-4">
                <h3 class="text-xl font-bold text-gray-800 mb-1">Jean Dupont</h3>
                <p class="text-green-500 font-semibold text-sm mb-3">Expert Web</p>
                <p class="text-gray-600 text-sm mb-4 italic">Plus de 10 ans d'expérience dans l'accompagnement de jeunes talents.</p>
            </div>
            
            <div class="text-center">
                <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=400&q=80" alt="Sophie Martin" class="w-full h-80 object-cover rounded-lg mb-4">
                <h3 class="text-xl font-bold text-gray-800 mb-1">Sophie Martin</h3>
                <p class="text-green-500 font-semibold text-sm mb-3">Responsable Marketing</p>
                <p class="text-gray-600 text-sm mb-4 italic">Spécialiste en stratégie digitale et mentorat créatif.</p>
            </div>
            
            <div class="text-center">
                <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=400&q=80" alt="Thomas Roux" class="w-full h-80 object-cover rounded-lg mb-4">
                <h3 class="text-xl font-bold text-gray-800 mb-1">Thomas Roux</h3>
                <p class="text-green-500 font-semibold text-sm mb-3">Lead Designer</p>
                <p class="text-gray-600 text-sm mb-4 italic">Passionné par la transmission du savoir-faire artistique.</p>
            </div>
        </div>
    </div>
</section>

@endsection