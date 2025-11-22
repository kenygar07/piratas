<?php
// Straw Hat Pirates API Information
// This file provides information about the Straw Hat Pirates crew
// Since we're focusing on the main characters, we're using static data

class StrawHatPiratesAPI
{
    public function getStrawHatCrew()
    {
        return [
            [
                'mal_id' => 1,
                'name' => 'Monkey D. Luffy',
                'nicknames' => ['Mugiwara no Luffy', 'Pirata del Sombrero de Paja', 'Luffy del Sombrero de Paja'],
                'role' => 'Capitán',
                'position' => 'Capitán de los Piratas del Sombrero de Paja',
                'abilities' => 'Gomu Gomu no Mi (Fruta del Diablo Paramecia)',
                'about' => 'El protagonista de la serie, un joven pirata con un espíritu libre y un sueño de convertirse en el Rey de los Piratas. Tiene un cuerpo de goma después de comer la Gomu Gomu no Mi.',
                'images' => ['jpg' => ['image_url' => 'https://cdn.myanimelist.net/images/characters/3/295797.jpg', 'small_image_url' => 'https://cdn.myanimelist.net/r/96x136/images/characters/3/295797.jpg']],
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
                'images' => ['jpg' => ['image_url' => 'https://cdn.myanimelist.net/images/characters/5/295800.jpg', 'small_image_url' => 'https://cdn.myanimelist.net/r/96x136/images/characters/5/295800.jpg']],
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
                'images' => ['jpg' => ['image_url' => 'https://cdn.myanimelist.net/images/characters/3/295801.jpg', 'small_image_url' => 'https://cdn.myanimelist.net/r/96x136/images/characters/3/295801.jpg']],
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
                'images' => ['jpg' => ['image_url' => 'https://cdn.myanimelist.net/images/characters/3/295804.jpg', 'small_image_url' => 'https://cdn.myanimelist.net/r/96x136/images/characters/3/295804.jpg']],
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
                'images' => ['jpg' => ['image_url' => 'https://cdn.myanimelist.net/images/characters/1/295805.jpg', 'small_image_url' => 'https://cdn.myanimelist.net/r/96x136/images/characters/1/295805.jpg']],
                'favorites' => 100000
            ]
        ];
    }

    public function getCharacterById($id)
    {
        $crew = $this->getStrawHatCrew();
        foreach ($crew as $member) {
            if ($member['mal_id'] == $id) {
                return $member;
            }
        }
        return null;
    }
}