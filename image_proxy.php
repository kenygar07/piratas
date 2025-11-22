<?php
// image_proxy.php - Proxy to fetch images and serve them to avoid CORS issues
if (isset($_GET['url'])) {
    $imageUrl = $_GET['url'];

    // Validar que la URL sea de una fuente confiable
    $allowedDomains = ['cdn.myanimelist.net'];
    $urlDomain = parse_url($imageUrl, PHP_URL_HOST);

    if ($urlDomain && in_array($urlDomain, $allowedDomains)) {
        // Usar cURL para obtener la imagen
        $curl = curl_init();

        curl_setopt_array($curl, [
            CURLOPT_URL => $imageUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_HEADER => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 10
        ]);

        $imageData = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $contentType = curl_getinfo($curl, CURLINFO_CONTENT_TYPE);

        curl_close($curl);

        if ($httpCode === 200 && $imageData) {
            // Establecer el tipo de contenido correcto
            header('Content-Type: ' . $contentType);
            header('Cache-Control: public, max-age=3600'); // Cachear por 1 hora
            echo $imageData;
            exit();
        }
    }
}

// Si algo falla, generar una imagen PNG por defecto
header('Content-Type: image/png');

// Crear imagen PNG transparente
$width = 300;
$height = 400;
$image = imagecreate($width, $height);

// Definir colores
$bgColor = imagecolorallocate($image, 240, 240, 240); // Fondo gris claro
$textColor = imagecolorallocate($image, 100, 100, 100); // Texto gris oscuro
$borderColor = imagecolorallocate($image, 200, 200, 200); // Borde

// Rellenar fondo
imagefill($image, 0, 0, $bgColor);

// Dibujar borde
imagerectangle($image, 0, 0, $width-1, $height-1, $borderColor);

// Añadir texto
$text = "No Image";
$font = 5; // Fuente por defecto
$textWidth = imagefontwidth($font) * strlen($text);
$textHeight = imagefontheight($font);
$x = ($width - $textWidth) / 2;
$y = ($height - $textHeight) / 2;

imagestring($image, $font, $x, $y, $text, $textColor);

// Mostrar imagen
imagepng($image);
imagedestroy($image);
?>