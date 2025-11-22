<?php
// Define the main Straw Hat crew characters
$strawHatCrew = [
    [
        'mal_id' => 1,
        'name' => 'Monkey D. Luffy',
        'nicknames' => ['Mugiwara no Luffy', 'Pirata del Sombrero de Paja', 'Luffy del Sombrero de Paja'],
        'role' => 'Capitán',
        'position' => 'Capitán de los Piratas del Sombrero de Paja',
        'abilities' => 'Gomu Gomu no Mi (Fruta del Diablo Paramecia)',
        'about' => 'El protagonista de la serie, un joven pirata con un espíritu libre y un sueño de convertirse en el Rey de los Piratas. Tiene un cuerpo de goma después de comer la Gomu Gomu no Mi.',
        'images' => ['jpg' => ['image_url' => 'https://cdn.myanimelist.net/images/characters/3/295797.jpg']],
        'favorites' => 150000
    ],
    [
        'mal_id' => 2,
        'name' => 'Roronoa Zoro',
        'nicknames' => ['Zoro', 'Pirata de las 3 Espadas', 'El cazador de piratas'],
        'role' => 'Espadachín',
        'position' => 'Espadachín de los Piratas del Sombrero de Paja',
        'abilities' => 'Técnica de la Tres Espadas (Santōryū)',
        'about' => 'El espadachín de la tripulación y primera oficial del Sombrero de Paja. Prometió a sus amigos que se convertiría en el mejor espadachín del mundo.',
        'images' => ['jpg' => ['image_url' => 'https://cdn.myanimelist.net/images/characters/5/295800.jpg']],
        'favorites' => 95000
    ],
    [
        'mal_id' => 3,
        'name' => 'Nami',
        'nicknames' => ['Nami la Ladrona de Tres Estrellas', 'La Navegante'],
        'role' => 'Navegante',
        'position' => 'Navegante de los Piratas del Sombrero de Paja',
        'abilities' => 'Clímax Espada y habilidades meteorológicas',
        'about' => 'La navegante de la tripulación, experta en cartografía y clima. Tiene la habilidad de crear clima localizado con sus herramientas y el Clima-Tact.',
        'images' => ['jpg' => ['image_url' => 'https://cdn.myanimelist.net/images/characters/3/295801.jpg']],
        'favorites' => 85000
    ],
    [
        'mal_id' => 4,
        'name' => 'Usopp',
        'nicknames' => ['God Usopp', 'Sogeking', 'El Francotirador'],
        'role' => 'Francotirador',
        'position' => 'Francotirador de los Piratas del Sombrero de Paja',
        'abilities' => 'Gran habilidad con la resortera y inventos',
        'about' => 'El francotirador del grupo y inventor del equipo. Es un mentiroso experto pero también un valiente guerrero que protege a sus amigos.',
        'images' => ['jpg' => ['image_url' => 'https://cdn.myanimelist.net/images/characters/3/295804.jpg']],
        'favorites' => 75000
    ],
    [
        'mal_id' => 5,
        'name' => 'Sanji',
        'nicknames' => ['Black Leg Sanji', 'El Cielo del Horno', 'Vinsmoke Sanji'],
        'role' => 'Cocinero',
        'position' => 'Cocinero de los Piratas del Sombrero de Paja',
        'abilities' => 'Técnicas de combate con piernas y Diable Jambe',
        'about' => 'El cocinero de la tripulación y luchador con técnicas de piernas. Tiene un profundo respeto por las mujeres y sueña con encontrar el All Blue.',
        'images' => ['jpg' => ['image_url' => 'https://cdn.myanimelist.net/images/characters/1/295805.jpg']],
        'favorites' => 100000
    ]
];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>One Piece Characters - Web App</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-pirate"></i> Piratas del Sombrero de Paja
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" id="home-nav">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="crew-nav">Tripulación</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" id="search-nav">Buscar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="display-4"><i class="bi bi-pirate"></i> Tripulación del Sombrero de Paja</h1>
                    <div class="d-flex">
                        <input type="text" id="search-input" class="form-control me-2" placeholder="Buscar personaje...">
                        <button id="search-btn" class="btn btn-primary">Buscar</button>
                    </div>
                </div>

                <!-- Loading indicator -->
                <div id="loading" class="text-center d-none">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Cargando...</span>
                    </div>
                    <p class="mt-2">Cargando personajes de la tripulación...</p>
                </div>

                <!-- Characters Grid -->
                <div id="characters-container" class="row">
                    <?php foreach ($strawHatCrew as $character): ?>
                        <div class="col-md-3 col-sm-6 mb-4">
                            <div class="card h-100 character-card straw-hat" data-bs-toggle="modal" data-bs-target="#characterModal" data-character-id="<?php echo $character['mal_id']; ?>">
                                <?php if (isset($character['images']['jpg']['image_url'])): ?>
                                    <img src="image_proxy.php?url=<?php echo urlencode($character['images']['jpg']['small_image_url'] ?? $character['images']['jpg']['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($character['name']); ?>" onerror="this.onerror=null; this.src='image_proxy.php?url=<?php echo urlencode($character['images']['jpg']['image_url']); ?>';">
                                <?php else: ?>
                                    <div class="image-placeholder bg-light d-flex align-items-center justify-content-center" style="height: 300px;">
                                        <span class="text-muted">No Image</span>
                                    </div>
                                <?php endif; ?>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?php echo htmlspecialchars($character['name']); ?></h5>
                                    <p class="card-text flex-grow-1">
                                        <small><strong>Rol:</strong> <?php echo htmlspecialchars($character['role']); ?></small><br>
                                        <?php if (!empty($character['nicknames'])): ?>
                                            <small><strong>Alias:</strong> <?php echo htmlspecialchars(implode(', ', array_slice($character['nicknames'], 0, 2))); ?></small><br>
                                        <?php endif; ?>
                                        <?php if (isset($character['favorites'])): ?>
                                            <small><strong>Favoritos:</strong> <?php echo number_format($character['favorites']); ?></small>
                                        <?php endif; ?>
                                    </p>
                                    <a href="#" class="btn btn-outline-primary mt-auto">Ver más detalles</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Character Details -->
    <div class="modal fade" id="characterModal" tabindex="-1" aria-labelledby="characterModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="characterModalLabel">Detalles del Personaje</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="character-details">
                        <p class="text-center">Cargando detalles del personaje...</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // JavaScript for handling character details modal
        document.addEventListener('DOMContentLoaded', function() {
            const modal = document.getElementById('characterModal');
            const characterDetails = document.getElementById('character-details');

            // Handle modal show event
            modal.addEventListener('show.bs.modal', function(event) {
                const button = event.relatedTarget; // Button that triggered the modal
                const characterId = button.getAttribute('data-character-id');

                if (characterId) {
                    // Find character data
                    const strawHatCrew = [
                        {
                            mal_id: 1,
                            name: 'Monkey D. Luffy',
                            nicknames: ['Mugiwara no Luffy', 'Pirata del Sombrero de Paja', 'Luffy del Sombrero de Paja'],
                            role: 'Capitán',
                            position: 'Capitán de los Piratas del Sombrero de Paja',
                            abilities: 'Gomu Gomu no Mi (Fruta del Diablo Paramecia)',
                            about: 'El protagonista de la serie, un joven pirata con un espíritu libre y un sueño de convertirse en el Rey de los Piratas. Tiene un cuerpo de goma después de comer la Gomu Gomu no Mi.',
                            images: {jpg: {image_url: 'https://cdn.myanimelist.net/images/characters/3/295797.jpg', small_image_url: 'https://cdn.myanimelist.net/r/96x136/images/characters/3/295797.jpg'}},
                            favorites: 150000
                        },
                        {
                            mal_id: 2,
                            name: 'Roronoa Zoro',
                            nicknames: ['Zoro', 'Pirata de las 3 Espadas', 'El cazador de piratas'],
                            role: 'Espadachín',
                            position: 'Espadachín de los Piratas del Sombrero de Paja',
                            abilities: 'Técnica de la Tres Espadas (Santōryū)',
                            about: 'El espadachín de la tripulación y primera oficial del Sombrero de Paja. Prometió a sus amigos que se convertiría en el mejor espadachín del mundo.',
                            images: {jpg: {image_url: 'https://cdn.myanimelist.net/images/characters/5/295800.jpg', small_image_url: 'https://cdn.myanimelist.net/r/96x136/images/characters/5/295800.jpg'}},
                            favorites: 95000
                        },
                        {
                            mal_id: 3,
                            name: 'Nami',
                            nicknames: ['Nami la Ladrona de Tres Estrellas', 'La Navegante'],
                            role: 'Navegante',
                            position: 'Navegante de los Piratas del Sombrero de Paja',
                            abilities: 'Clímax Espada y habilidades meteorológicas',
                            about: 'La navegante de la tripulación, experta en cartografía y clima. Tiene la habilidad de crear clima localizado con sus herramientas y el Clima-Tact.',
                            images: {jpg: {image_url: 'https://cdn.myanimelist.net/images/characters/3/295801.jpg', small_image_url: 'https://cdn.myanimelist.net/r/96x136/images/characters/3/295801.jpg'}},
                            favorites: 85000
                        },
                        {
                            mal_id: 4,
                            name: 'Usopp',
                            nicknames: ['God Usopp', 'Sogeking', 'El Francotirador'],
                            role: 'Francotirador',
                            position: 'Francotirador de los Piratas del Sombrero de Paja',
                            abilities: 'Gran habilidad con la resortera y inventos',
                            about: 'El francotirador del grupo y inventor del equipo. Es un mentiroso experto pero también un valiente guerrero que protege a sus amigos.',
                            images: {jpg: {image_url: 'https://cdn.myanimelist.net/images/characters/3/295804.jpg', small_image_url: 'https://cdn.myanimelist.net/r/96x136/images/characters/3/295804.jpg'}},
                            favorites: 75000
                        },
                        {
                            mal_id: 5,
                            name: 'Sanji',
                            nicknames: ['Black Leg Sanji', 'El Cielo del Horno', 'Vinsmoke Sanji'],
                            role: 'Cocinero',
                            position: 'Cocinero de los Piratas del Sombrero de Paja',
                            abilities: 'Técnicas de combate con piernas y Diable Jambe',
                            about: 'El cocinero de la tripulación y luchador con técnicas de piernas. Tiene un profundo respeto por las mujeres y sueña con encontrar el All Blue.',
                            images: {jpg: {image_url: 'https://cdn.myanimelist.net/images/characters/1/295805.jpg', small_image_url: 'https://cdn.myanimelist.net/r/96x136/images/characters/1/295805.jpg'}},
                            favorites: 100000
                        }
                    ];

                    const character = strawHatCrew.find(c => c.mal_id == characterId);
                    if (character) {
                        loadCharacterDetails(character);
                    }
                }
            });

            // Load character details
            function loadCharacterDetails(character) {
                characterDetails.innerHTML = '<p class="text-center">Cargando detalles del personaje...</p>';

                // Create HTML for character details
                let html = `
                    <div class="row">
                        <div class="col-md-4">
                            <img src="${character.images?.jpg?.image_url || 'https://placehold.co/300x400?text=No+Image'}"
                                 class="img-fluid rounded"
                                 alt="${character.name}">
                        </div>
                        <div class="col-md-8">
                            <h3>${character.name}</h3>

                            <p><strong>Rol:</strong> <span class="badge bg-primary">${character.role}</span></p>

                            <p><strong>Posición:</strong> ${character.position}</p>

                            ${character.nicknames && character.nicknames.length > 0 ?
                                `<p><strong>Alias:</strong> ${character.nicknames.join(', ')}</p>` : ''}

                            <p><strong>Acerca:</strong> ${character.about}</p>

                            <p><strong>Abilidades:</strong> ${character.abilities}</p>

                            <p><strong>Favoritos:</strong> ${character.favorites ? character.favorites.toLocaleString() : 'N/A'}</p>
                        </div>
                    </div>
                `;

                characterDetails.innerHTML = html;
            }

            // Search functionality (searches in our predefined crew)
            const searchBtn = document.getElementById('search-btn');
            const searchInput = document.getElementById('search-input');

            searchBtn.addEventListener('click', function() {
                searchCharacters(searchInput.value);
            });

            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    searchCharacters(searchInput.value);
                }
            });

            // Search characters in the predefined crew
            function searchCharacters(query) {
                if (!query.trim()) return;

                const loading = document.getElementById('loading');
                const container = document.getElementById('characters-container');

                loading.classList.remove('d-none');

                // Find matching characters
                const strawHatCrew = [
                    {
                        mal_id: 1,
                        name: 'Monkey D. Luffy',
                        nicknames: ['Mugiwara no Luffy', 'Pirata del Sombrero de Paja', 'Luffy del Sombrero de Paja'],
                        role: 'Capitán',
                        position: 'Capitán de los Piratas del Sombrero de Paja',
                        abilities: 'Gomu Gomu no Mi (Fruta del Diablo Paramecia)',
                        about: 'El protagonista de la serie, un joven pirata con un espíritu libre y un sueño de convertirse en el Rey de los Piratas. Tiene un cuerpo de goma después de comer la Gomu Gomu no Mi.',
                        images: {jpg: {image_url: 'https://cdn.myanimelist.net/images/characters/3/295797.jpg'}},
                        favorites: 150000
                    },
                    {
                        mal_id: 2,
                        name: 'Roronoa Zoro',
                        nicknames: ['Zoro', 'Pirata de las 3 Espadas', 'El cazador de piratas'],
                        role: 'Espadachín',
                        position: 'Espadachín de los Piratas del Sombrero de Paja',
                        abilities: 'Técnica de la Tres Espadas (Santōryū)',
                        about: 'El espadachín de la tripulación y primera oficial del Sombrero de Paja. Prometió a sus amigos que se convertiría en el mejor espadachín del mundo.',
                        images: {jpg: {image_url: 'https://cdn.myanimelist.net/images/characters/5/295800.jpg'}},
                        favorites: 95000
                    },
                    {
                        mal_id: 3,
                        name: 'Nami',
                        nicknames: ['Nami la Ladrona de Tres Estrellas', 'La Navegante'],
                        role: 'Navegante',
                        position: 'Navegante de los Piratas del Sombrero de Paja',
                        abilities: 'Clímax Espada y habilidades meteorológicas',
                        about: 'La navegante de la tripulación, experta en cartografía y clima. Tiene la habilidad de crear clima localizado con sus herramientas y el Clima-Tact.',
                        images: {jpg: {image_url: 'https://cdn.myanimelist.net/images/characters/3/295801.jpg'}},
                        favorites: 85000
                    },
                    {
                        mal_id: 4,
                        name: 'Usopp',
                        nicknames: ['God Usopp', 'Sogeking', 'El Francotirador'],
                        role: 'Francotirador',
                        position: 'Francotirador de los Piratas del Sombrero de Paja',
                        abilities: 'Gran habilidad con la resortera y inventos',
                        about: 'El francotirador del grupo y inventor del equipo. Es un mentiroso experto pero también un valiente guerrero que protege a sus amigos.',
                        images: {jpg: {image_url: 'https://cdn.myanimelist.net/images/characters/3/295804.jpg'}},
                        favorites: 75000
                    },
                    {
                        mal_id: 5,
                        name: 'Sanji',
                        nicknames: ['Black Leg Sanji', 'El Cielo del Horno', 'Vinsmoke Sanji'],
                        role: 'Cocinero',
                        position: 'Cocinero de los Piratas del Sombrero de Paja',
                        abilities: 'Técnicas de combate con piernas y Diable Jambe',
                        about: 'El cocinero de la tripulación y luchador con técnicas de piernas. Tiene un profundo respeto por las mujeres y sueña con encontrar el All Blue.',
                        images: {jpg: {image_url: 'https://cdn.myanimelist.net/images/characters/1/295805.jpg'}},
                        favorites: 100000
                    }
                ];

                const queryLower = query.toLowerCase();

                // Filter characters based on name, role, position, or nicknames
                const matches = strawHatCrew.filter(character => {
                    return (
                        character.name.toLowerCase().includes(queryLower) ||
                        character.role.toLowerCase().includes(queryLower) ||
                        character.position.toLowerCase().includes(queryLower) ||
                        character.nicknames.some(nickname => nickname.toLowerCase().includes(queryLower))
                    );
                });

                if (matches.length === 0) {
                    container.innerHTML = `<div class="col-12"><div class="alert alert-info">No se encontraron personajes para "${query}"</div></div>`;
                    loading.classList.add('d-none');
                    return;
                }

                let html = '';
                matches.forEach(character => {
                    html += `
                        <div class="col-md-3 col-sm-6 mb-4">
                            <div class="card h-100 character-card straw-hat" data-bs-toggle="modal" data-bs-target="#characterModal" data-character-id="${character.mal_id}">
                                <img src="${character.images.jpg.image_url}" class="card-img-top" alt="${character.name}">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">${character.name}</h5>
                                    <p class="card-text flex-grow-1">
                                        <small><strong>Rol:</strong> ${character.role}</small><br>
                                        <small><strong>Alias:</strong> ${character.nicknames.slice(0, 2).join(', ')}</small><br>
                                        <small><strong>Favoritos:</strong> ${character.favorites.toLocaleString()}</small>
                                    </p>
                                    <a href="#" class="btn btn-outline-primary mt-auto">Ver más detalles</a>
                                </div>
                            </div>
                        </div>
                    `;
                });

                container.innerHTML = html;
                loading.classList.add('d-none');
            }
        });
    </script>
</body>
</html>