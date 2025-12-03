
<?php
session_start();

$car_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($car_id <= 0) die("Car ID is missing or invalid.");

$api_url = "https://encar-api.site/api/v1/cars/{$car_id}";
$api_key = "RdbjXGyZF4Xa3qGAtEPJsoAYK6g61Oh0";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "x-api-key: $api_key",
    "Accept: application/json"
]);
$response = curl_exec($ch);
if (curl_errno($ch)) die('cURL error: ' . curl_error($ch));
curl_close($ch);

$data = json_decode($response, true);
if (!$data['success'] || empty($data['data'])) die("Car details not found.");
$car = $data['data'];

$current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$message = "Pershendetje, jam i interesuar ne kete veture: " . $current_url;

function translateFuel($fuel) {
    $translations = [
        'gasoline' => 'Benzinë',
        'diesel' => 'Naftë',
        'hybrid' => 'Hibrid',
        'electric' => 'Elektrik',
        'gas' => 'Gaz'
    ];
    return $translations[$fuel] ?? ucfirst($fuel);
}

function translateColor($color) {
    $translations = [
        'white' => 'E bardhë',
        'black' => 'E zezë',
        'silver' => 'Argjendte',
        'gray' => 'Gri',
        'red' => 'E kuqe',
        'blue' => 'Blu',
        'green' => 'Jeshile',
        'yellow' => 'E verdhë',
        'brown' => 'Kafe'
    ];
    return $translations[$color] ?? ucfirst($color);
}
?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <?php include_once('./components/head.php'); ?>
    <meta name="description" content="<?= htmlspecialchars($car['manufacturer_name'] . ' ' . $car['model_name'] . ' ' . $car['badge']) ?> - AutoKorea AF - Vetura të cilësisë nga Korea">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>

         .gold-gradient {
            background: linear-gradient(135deg, #e5c38f, #d4af37, #f6e2b3);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
             border-radius: 50px;
        }
        
        .gold-border-visible {
            border: 4px solid;
            border-image: linear-gradient(135deg, #e5c38f, #d4af37, #f6e2b3) 1;
            box-shadow: 0 0 20px rgba(212, 175, 55, 0.3);
            border-radius: 20px; 
        }
        
        .car-animation {
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }
        
        .social-card {
            width: 95vw;
            max-width: 800px;
            height: auto;
            min-height: 95vh;
            max-height: 800px;
            background: #000000; 
            border-radius: 20px; 
        }
        
        .glow-text {
            text-shadow: 0 0 30px rgba(212, 175, 55, 0.5);
            color: #d4af37;
        }


        .carousel {
            scroll-behavior: smooth;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }
        .carousel::-webkit-scrollbar {
            display: none;
        }
        .sticky-bottom {
            transform: translateY(100%);
            transition: transform 0.3s ease;
        }
        .sticky-bottom.visible {
            transform: translateY(0);
        }
      
        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        
        .modal.active {
            opacity: 1;
            visibility: visible;
        }
        
        .modal-content {
            background: white;
            border-radius: 1rem;
            max-width: 90%;
            max-height: 80vh;
            width: 100%;
            margin: 2rem;
            transform: scale(0.9);
            transition: transform 0.3s ease;
            overflow: hidden;
            position: relative;
        }
        
        .modal.active .modal-content {
            transform: scale(1);
        }
        
        .accordion-content {
            border:#d4af37;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }
        .accordion.active .accordion-content {
            max-height: 500px;
        }
        .carousel-dot.active {
            background-color: #d4af37;
            transform: scale(1.2);
        }
    
    </style>
</head>
<body class="font-['Manrope'] bg-gray-50">
    <?php include_once('./components/header.php'); ?>
<div class="mt-10 container mx-auto px-4 pb-24 "></div>
    
    <div class="container mx-auto px-4 pb-24">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
          
            <div class="lg:col-span-2 space-y-8 ">
            
                <div class="bg-white rounded-2xl shadow-lg overflow-hidden relative ">
                    <div id="carousel" class=" carousel flex overflow-x-auto snap-x snap-mandatory h-auto">
                        <?php foreach($car['images'] as $index => $img): ?>
                            <div class="w-full flex-shrink-0 snap-start aspect-[12/9] bg-gray-100 ">
                                <img src="<?= htmlspecialchars($img) ?>" alt="Car image <?= $index + 1 ?>" 
                                    class="w-full h-full object-cover">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <!-- Butoni Fullscreen -->
                    <button onclick="openFullscreen()" 
                            class="absolute bottom-3 right-3 bg-black/60 text-white px-3 py-2 rounded-lg text-sm">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" 
                            viewBox="0 0 24 24" fill="none" stroke="currentColor" 
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8 3H5a2 2 0 0 0-2 2v3"/>
                            <path d="M21 8V5a2 2 0 0 0-2-2h-3"/>
                            <path d="M3 16v3a2 2 0 0 0 2 2h3"/>
                            <path d="M16 21h3a2 2 0 0 0 2-2v-3"/>
                        </svg>
                    </button>
                    <!-- MODAL FULLSCREEN -->
                    <div id="imageModal" class="hidden fixed inset-0 bg-black/80 flex items-center justify-center z-50">

                        <div class="relative w-[90%] h-[90%] flex items-center justify-center">
                            
                        
                            <img id="modalImage"
                                src=""
                                class="w-full h-full object-contain rounded-xl">

                            
                            <button onclick="closeModal()"
                                class="absolute top-3 right-3 bg-black/60 text-white px-3 py-2 rounded-full">
                                ✕
                            </button>

                        
                            <button onclick="prevImage()"
                                class="absolute left-3 top-1/2 -translate-y-1/2 bg-black/60 text-white px-4 py-2 rounded-full">
                                ‹
                            </button>

                        
                            <button onclick="nextImage()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 bg-black/60 text-white px-4 py-2 rounded-full">
                                ›
                            </button>
                        </div>
                    </div>

                    <button id="prev" class="absolute left-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white w-12 h-12 rounded-full shadow-lg flex items-center justify-center transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <button id="next" class="absolute right-4 top-1/2 -translate-y-1/2 bg-white/90 hover:bg-white w-12 h-12 rounded-full shadow-lg flex items-center justify-center transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                    <div class="carousel-dots absolute bottom-4 left-1/2 -translate-x-1/2 flex gap-2">
                        <?php foreach($car['images'] as $index => $img): ?>
                            <div class="carousel-dot w-3 h-3 rounded-full bg-white/50 cursor-pointer transition-all <?= $index === 0 ? 'active' : '' ?>" data-index="<?= $index ?>"></div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <div class="bg-gradient-to-br bg-white py-8 text-black   mb-8 rounded-3xl shadow-xl  gold-border-visible backdrop-blur-lg overflow-hidden ">
                <div class="container mx-auto px-4">
                <h1 class="text-xl md:text-3xl font-bold mb-2 "><?= htmlspecialchars($car['manufacturer_name'] . ' ' . $car['model_name'] . ' ' . $car['badge']) ?></h1>

                <div class="flex  justify-between p-2">
                <div class="text-xl md:text-3xl font-bold  glow-text "><?= number_format($car['price_eur_with_fee'], 0, '.', ',') ?> €</div>
                <div class="text-sm pt-3 opacity-80">Deri ne Durrës</div>
            </div></div></div>

                        <div class="grid grid-cols-5 sm:grid-cols-3  gap-5 bg-white rounded-xl p-10 pb-8 mt-3 shadow-md border border-gray-300 w-full">

                                    <!-- Sunroof/Panorame -->
                                    <div class="flex flex-col  items-center justify-center gap-1 ">
                                        <img class="h-8 w-8" src="./assets/images/icon_sunroof.webp" alt="">
                                        <div class="text-sm text-center">
                                            Panoramë
                                        </div>
                                    </div>

                                    <!-- LED Lights -->
                                    <div class="flex flex-col items-center justify-center gap-1 ">
                                        <img class="h-8 w-8 object-contain" src="./assets/images/icon_headlamp.webp" alt="">
                                        <div class="text-sm text-center">
                                            Drita LED
                                        </div>
                                    </div>

                                    <!-- Parking Sensors -->
                                    <div class="flex flex-col items-center justify-center gap-1 ">
                                        <img class="h-8 w-8" src="./assets/images/icon_sensor.webp" alt="">
                                        <div class="text-sm text-center">
                                            Senzora parkimi
                                        </div>
                                    </div>

                                    <!-- Parking Camera -->
                                    <div class="flex flex-col  items-center justify-center gap-1 ">
                                        <img class="h-8 w-8" src="./assets/images/icon_camera.webp" alt="">
                                        <div class="text-sm text-center">
                                            Kamerë parkimi
                                        </div>
                                    </div>

                                    <!-- Smart Key -->
                                    <div class="flex flex-col items-center justify-center gap-1 ">
                                        <img class="h-8 w-8" src="./assets/images/icon_keys.webp" alt="">
                                        <div class="text-sm text-center">
                                            Celes i menqur
                                        </div>
                                    </div>

                                    <!-- Air Conditioning -->
                                    <div class="flex flex-col  items-center justify-center gap-1 ">
                                        <img class="h-8 w-8" src="./assets/images/icon_conditioner.webp" alt="">
                                        <div class="text-xs md:text-sm text-center">
                                            Kondicioner
                                        </div>
                                    </div>

                                    <!-- Navigation -->
                                    <div class="flex flex-col  items-center justify-center gap-1 ">
                                        <img class="h-8 w-8" src="./assets/images/icon_navigation.webp" alt="">
                                        <div class="text-xs md:text-sm text-center">
                                            Navigacion
                                        </div>
                                    </div>
                                
                                    <!-- Heated Seats -->
                                    <div class="flex flex-col items-center justify-center gap-1 opacity-20">
                                        <img class="h-8 w-8" src="./assets/images/icon_heated_seats.webp" alt="">
                                        <div class="text-sm text-center">
                                            Ulëse me ngrohje
                                        </div>
                                    </div>

                                    <!-- Ventilated Seats -->
                                    <div class="flex flex-col  items-center justify-center gap-1 opacity-20">
                                        <img class="h-8 w-8" src="./assets/images/icon_ventilated_seats.webp" alt="">
                                        <div class="text-sm text-center">
                                            Ulëse me ftohje
                                        </div>
                                    </div>

                                    <!-- Leather Seats -->
                                    <div class="flex flex-col  items-center justify-center gap-1 ">
                                        <img class="h-8 w-8" src="./assets/images/icon_leather.webp" alt="">
                                        <div class="text-sm text-center">
                                            Ulëse me lëkure
                                        </div>
                                    </div>
                                    
                                    <div class="col-span-5  flex items-center justify-center">
                                        <button onclick="openOptionsModal()" data-modal-target="options-modal" data-modal-toggle="options-modal" class="items-center justify-center bg-white outline-0 hover:bg-gray-100 rounded-xl py-2 px-3 shadow-md border border-gray-300 text-sm">
                                            Shiko të gjitha
                                        </button>
                                        </div>
                         </div>
  <div class="bg-white glow-text rounded-2xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-4">Kontakto për Veturen</h2>
                    <p class="mb-6 text-black opacity-90">Jeni të interesuar për këtë veturë? Na kontaktoni tani për më shumë informacion.</p>
                    
                    <div class="space-y-2">
                        <button onclick="openContactModal()" class="w-full bg-green-600 hover:bg-green-700 text-white py-2 px-3 rounded-xl font-bold flex items-center justify-center transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" class="h-8 w-8"><path fill="#ffffff" d="M476.9 161.1C435 119.1 379.2 96 319.9 96C197.5 96 97.9 195.6 97.9 318C97.9 357.1 108.1 395.3 127.5 429L96 544L213.7 513.1C246.1 530.8 282.6 540.1 319.8 540.1L319.9 540.1C442.2 540.1 544 440.5 544 318.1C544 258.8 518.8 203.1 476.9 161.1zM319.9 502.7C286.7 502.7 254.2 493.8 225.9 477L219.2 473L149.4 491.3L168 423.2L163.6 416.2C145.1 386.8 135.4 352.9 135.4 318C135.4 216.3 218.2 133.5 320 133.5C369.3 133.5 415.6 152.7 450.4 187.6C485.2 222.5 506.6 268.8 506.5 318.1C506.5 419.9 421.6 502.7 319.9 502.7zM421.1 364.5C415.6 361.7 388.3 348.3 383.2 346.5C378.1 344.6 374.4 343.7 370.7 349.3C367 354.9 356.4 367.3 353.1 371.1C349.9 374.8 346.6 375.3 341.1 372.5C308.5 356.2 287.1 343.4 265.6 306.5C259.9 296.7 271.3 297.4 281.9 276.2C283.7 272.5 282.8 269.3 281.4 266.5C280 263.7 268.9 236.4 264.3 225.3C259.8 214.5 255.2 216 251.8 215.8C248.6 215.6 244.9 215.6 241.2 215.6C237.5 215.6 231.5 217 226.4 222.5C221.3 228.1 207 241.5 207 268.8C207 296.1 226.9 322.5 229.6 326.2C232.4 329.9 268.7 385.9 324.4 410C359.6 425.2 373.4 426.5 391 423.9C401.7 422.3 423.8 410.5 428.4 397.5C433 384.5 433 373.4 431.6 371.1C430.3 368.6 426.6 367.2 421.1 364.5z"/></svg>
                        Kontakto në WhatsApp
                        </button>
                    </div>
                </div>

        

            </div>

            <div class="space-y-8 ">
                 <div class="accordion border b-gray-900 rounded-lg ">
                        <div class="gold-border-visible backdrop-blur-lg overflow-hidden  accordion-header  flex justify-between items-center cursor-pointer p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-all">
                            <h3 class="font-bold  text-lg">Çfarë përfshihet në çmim?</h3>
                            <svg class="accordion-icon w-5 h-5 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>
                        <div class="accordion-content   ">
                            <ul class="mt-4 space-y-3 text-gray-900">
                                <li class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Kontrolli dhe inspektimi i veturës në Kore
                                </li>
                                <li class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Inspektimi i veturës
                                </li>
                                <li class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Blerja e veturës në Kore
                                </li>
                                <li class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Transporti deri te porti në Kore
                                </li>
                                <li class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Ç'regjistrimi dhe eksporti në Kore
                                </li>
                                <li class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Taksat e portit në Kore
                                </li>
                                <li class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Transporti detar nga Korea në Durrës
                                </li>
                                <li class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                   Taksat për lirimin e veturës nga porti në Durrës
                                </li>
                                <li class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                   Pagesa e shpedicionit në Durrës
                                </li>
                                <li class="flex items-center gap-3">
                                    <svg class="w-5 h-5 text-green-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Transporti tokësor Durrës - Prishtinë
                                </li>
                            </ul>
                        </div>
                 </div>
             
                
                <div class="bg-black rounded-2xl shadow-lg p-6">
                    <h2 class="text-white text-2xl font-bold mb-6 flex items-center gap-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                        Të Dhënat Teknike
                    </h2>
                    <div class="grid grid-cols-1 md:grid-cols-2  gap-6">
                        <div class="bg-gray-50 rounded-xl p-4 text-center hover:bg-white transition-all">
                            <div class="font-semibold text-gray-700">Viti i Prodhimit</div>
                            <div class="font-bold glow-text text-lg"><?= (new DateTime($car['date_of_produce']))->format('Y') ?></div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 text-center hover:bg-white transition-all">
                            <div class="font-semibold text-gray-700">Kilometrazha</div>
                            <div class="font-bold glow-text text-lg"><?= number_format($car['km'], 0, '.', ',') ?> km</div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 text-center hover:bg-white transition-all">
                            <div class="font-semibold text-gray-700">Karburanti</div>
                            <div class="font-bold glow-text text-lg"><?= translateFuel($car['fuel']) ?></div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 text-center hover:bg-white transition-all">
                          
                            <div class="font-semibold text-gray-700">Motorri</div>
                            <div class="font-bold glow-text text-lg"><?= $car['engine_cc'] ?> cc</div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 text-center hover:bg-white transition-all">
                            <div class="font-semibold text-gray-700">Ulese</div>
                            <div class="font-bold glow-text text-lg"><?= $car['seats'] ?></div>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 text-center hover:bg-white transition-all">
                                
                            <div class="font-semibold text-gray-700">Ngjyra</div>
                            <div class="font-bold glow-text text-lg"><?= translateColor($car['color'] ?? 'N/A') ?></div>
                        </div>
                    </div>
                </div>
               <?php if(!empty($car['accidents_history']) || !empty($car['accidents']) || !empty($car['accidentHistory'])): ?>
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-6 flex items-center gap-3 text-red-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                        Historiku i Aksidenteve
                    </h2>
                    
                    <?php
                    $accidents_data = $car['accidents_history'] ?? $car['accidents'] ?? $car['accidentHistory'] ?? [];
                    $exchange_rate = 0.00070;
                    ?>
                    
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-black text-white">
                                <tr>
                                    <th class="p-3 text-left font-semibold">Data</th>
                                    <th class="p-3 text-left font-semibold">Shuma e Sigurimit</th>
                                    <th class="p-3 text-left font-semibold">Punëdore</th>
                                    <th class="p-3 text-left font-semibold">Ngjyrosja</th>
                                    <th class="p-3 text-left font-semibold">Pjesët</th>
                                    <th class="p-3 text-left font-semibold">Totali</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($accidents_data as $accident): 
                                    $insurance_eur = isset($accident['insuranceBenefit']) ? $accident['insuranceBenefit'] * $exchange_rate : 0;
                                    $labor_eur = isset($accident['laborCost']) ? $accident['laborCost'] * $exchange_rate : 0;
                                    $painting_eur = isset($accident['paintingCost']) ? $accident['paintingCost'] * $exchange_rate : 0;
                                    $parts_eur = isset($accident['partCost']) ? $accident['partCost'] * $exchange_rate : 0;
                                    $total_eur = $insurance_eur + $labor_eur + $painting_eur + $parts_eur;
                                ?>
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="p-3"><?= !empty($accident['date']) ? date('d.m.Y', strtotime($accident['date'])) : '-' ?></td>
                                        <td class="p-3">
                                            <?= $insurance_eur > 0 ? number_format($insurance_eur, 0, '.', ',') . ' €' : '-' ?>
                                        </td>
                                        <td class="p-3">
                                            <?= $labor_eur > 0 ? number_format($labor_eur, 0, '.', ',') . ' €' : '-' ?>
                                        </td>
                                        <td class="p-3">
                                            <?= $painting_eur > 0 ? number_format($painting_eur, 0, '.', ',') . ' €' : '-' ?>
                                        </td>
                                        <td class="p-3">
                                            <?= $parts_eur > 0 ? number_format($parts_eur, 0, '.', ',') . ' €' : '-' ?>
                                        </td>
                                        <td class="p-3 font-semibold text-red-600">
                                            <?= $total_eur > 0 ? number_format($total_eur, 0, '.', ',') . ' €' : '-' ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php else: ?>
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h2 class="text-2xl font-bold mb-6 flex items-center gap-3 text-green-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Historiku i Aksidenteve
                    </h2>
                    <p class="text-gray-600 text-center py-4">Kjo veturë nuk ka aksidente të regjistruara</p>
                </div>
          <?php endif; ?>
               

 
              

   

              
                        <div id="optionsModal" class="modal">
                            <div class="modal-content bg-white rounded-2xl p-6 max-w-4xl w-full mx-4 max-h-[80vh] overflow-y-auto fade-in">
                                <button onclick="closeOptionsModal()" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 z-10">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>

                                <h3 class="text-2xl font-bold mb-6">Të gjitha Opsionet e Veturës</h3>

                                <div class="space-y-6">
                                   
                                    <div>
                                        <h3 class="text-lg font-bold glow-text mb-3">Siguri</h3>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Mbrojtja e bllokimit të frenave (ABS)
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Anti-rrëshqitje (TCS)
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Airbag (anësor)
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Airbag (Ulëse Shoferi)
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Airbag (perde)
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Pajisje Kontrolli e Stabilitetit (ESC)
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Senzorë Parkimi (Përpara, Prapa)
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Senzor Presioni Gomash (TPMS)
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Kamera pasme
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Frenë Elektronike e Parkimit (EPB)
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <h3 class="text-lg font-bold glow-text mb-3">Jashte/Brenda</h3>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Rrota alumini
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Tavan panoramik
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Pasqyrë anësore e palosshme elektrike
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Pasqyrë ECM
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Mbajtëse çatie
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Dritë Përpara (HID, LED)
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Bagazh elektrik
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Drita Automatike
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Senzorë Shiu
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <h3 class="text-lg font-bold glow-text mb-3">Uleset</h3>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Ulëse me Lëkurë
                                                </span>
                                            </div>
                                        </div>
                                    </div>

                                    <div>
                                        <h3 class="text-lg font-bold glow-text mb-3">Komoditet/Media</h3>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Lexues CD
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Monitor AV për Ulëset e Përparme
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Navigacion
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Kyçje elektrike e dyerve
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Dritare elektrike
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Drejtkëll elektrik
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Kyçje pa tela e dyerve
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Kondicionim automatik
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Kontroll i largët i timonit
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Çelës inteligjent
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Terminal USB
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Hi-pass
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Shifte me Panele
                                                </span>
                                            </div>
                                            <div class="flex items-center bg-gray-100 rounded-xl px-3 py-2 gap-1">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="min-h-4 min-w-4 max-h-4 max-w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                    <path d="M18 6 7 17l-5-5"></path>
                                                    <path d="m22 10-7.5 7.5L13 16"></path>
                                                </svg>
                                                <span class="font-semibold text-sm text-gray-800">
                                                    Bluetooth
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-6">
                                    <button onclick="closeOptionsModal()" class="w-full bg-red-600 hover:bg-red-700 text-white py-3 px-4 rounded-xl font-semibold transition-all">
                                        Mbyll
                                    </button>
                                </div>
                            </div>
                    </div>
                </div>

            <?php
                $optionMappings = [
                    'sunroof' => ['Sunroof', 'Tavan panoramik'],
                    'led_lights' => ['Headlamp (HID, LED)', 'Drita LED'],
                    'parking_sensors' => ['Parking detection sensor (Front, Rear)', 'Senzora parkimi'],
                    'parking_camera' => ['Rear camera', 'Kamere parkimi'],
                    'Smart key' => ['Smart key', 'Celes i menqur'],
                    'Automatic air conditioning' => ['Automatic air conditioning', 'Kondicioner'],
                    'navigation' => ['Navigation', 'Navigacion'],
                    'Heated seat (Front seat, Rear seat)' => ['Heated seat (Front seat, Rear seat)', 'Ulese me ngrohje'],
                    'ventilated_seats' => ['Ventilated seats (Driver seat)', 'Ventilated seats (rear seats)', 'Ulese me ftohje'],
                    'leather_seats' => ['Leather seat', 'Ulese me lekure']
                ];

                function isOptionAvailable($optionKey, $carOptions, $mappings) {
                    if (!isset($mappings[$optionKey])) {
                        return false;
                    }
                    
                    foreach ($mappings[$optionKey] as $apiOptionName) {
                        if (in_array($apiOptionName, $carOptions)) {
                            return true;
                        }
                    }
                    return false;
                }
            ?>

               


                    
     </div>

        <?php if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true): ?>
                <div class="bg-white rounded-2xl shadow-lg p-6">
                    <h3 class="font-bold text-lg mb-4">Veprime të Shpejta</h3>
                    <div class="space-y-3">
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 px-4 rounded-lg font-semibold flex items-center justify-center gap-2 transition-all">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                            </svg>
                            Gjenero Postim
                        </button>
                        <a href="https://fem.encar.com/cars/detail/<?= $car['car_id'] ?>" target="_blank" class="block w-full bg-gray-600 hover:bg-gray-700 text-white py-3 px-4 rounded-lg font-semibold flex items-center justify-center gap-2 transition-all text-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                            </svg>
                            Shiko në Encar
                        </a>
                    </div>
                </div>
        <?php endif; ?>
            </div>
        </div>
    </div>



    <div class="sticky-bottom md:hidden bg-white border-t border-gray-200 px-4 py-3">
        <div class="flex justify-between items-center">
            <div>
                <div class="text-lg font-bold text-red-600"><?= number_format($car['price_eur_with_fee'], 0, '.', ',') ?> €</div>
                <div class="text-xs text-gray-500">Deri në Durrës</div>
            </div>
            <button onclick="openContactModal()" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl font-bold flex items-center gap-2 transition-all">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Kontakto
            </button>
        </div>
    </div>

    <?php include_once('./components/footer.php'); ?>

   <div id="contactModal" class="modal">
        <div class="modal-content bg-white rounded-2xl p-6 max-w-md w-full mx-4">
            <button onclick="closeContactModal()" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 z-10">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
            
            <h3 class="text-xl font-bold mb-6">Zgjidhni Mënyrën e Kontaktit</h3>
            
            <div class="contact-options space-y-4">
                <div class="contact-option p-4 border-2 border-gray-200 rounded-xl hover:border-green-500 cursor-pointer transition-all" data-type="whatsapp1">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893c0-6.554-5.335-11.89-11.889-11.89z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="font-semibold">WhatsApp 1</div>
                            <div class="text-sm text-gray-600">+383 45 510 920</div>
                            <div class="text-xs text-gray-500">Kontakt i shpejtë dhe i drejtpërdrejtë</div>
                        </div>
                    </div>
                </div>
                
                <div class="contact-option p-4 border-2 border-gray-200 rounded-xl hover:border-green-500 cursor-pointer transition-all" data-type="whatsapp2">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893c0-6.554-5.335-11.89-11.889-11.89z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="font-semibold">WhatsApp 2</div>
                            <div class="text-sm text-gray-600">+383 49 247 494</div>
                            <div class="text-xs text-gray-500">Kontakt i shpejtë dhe i drejtpërdrejtë</div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="mt-6 space-y-3">
                <button id="confirmContact" class="w-full bg-red-600 hover:bg-red-700 text-white py-3 px-4 rounded-xl font-semibold transition-all">
                    Vazhdo
                </button>
                <button onclick="closeContactModal()" class="w-full bg-gray-200 hover:bg-gray-300 text-gray-700 py-3 px-4 rounded-xl font-semibold transition-all">
                    Anulo
                </button>
            </div>
        </div>
    </div>
 

 

<script>
             function openOptionsModal() {
            const modal = document.getElementById('optionsModal');
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeOptionsModal() {
            const modal = document.getElementById('optionsModal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        document.addEventListener('click', function(event) {
            const modal = document.getElementById('optionsModal');
            if (event.target === modal) {
                closeOptionsModal();
            }
        });

        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeOptionsModal();
            }
        });
        let currentSlide = 0;
        const carousel = document.getElementById('carousel');
        const slides = document.querySelectorAll('#carousel > div');
        const dots = document.querySelectorAll('.carousel-dot');
        
        function updateCarousel() {
            carousel.scrollTo({
                left: slides[currentSlide].offsetLeft,
                behavior: 'smooth'
            });
            
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentSlide);
            });
        }
        
        document.getElementById('next').addEventListener('click', () => {
            currentSlide = (currentSlide + 1) % slides.length;
            updateCarousel();
        });
        
        document.getElementById('prev').addEventListener('click', () => {
            currentSlide = (currentSlide - 1 + slides.length) % slides.length;
            updateCarousel();
        });
        
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentSlide = index;
                updateCarousel();
            });
        });
        
        document.querySelectorAll('.accordion-header').forEach(header => {
            header.addEventListener('click', () => {
                const accordion = header.parentElement;
                accordion.classList.toggle('active');
            });
        });
        
        window.addEventListener('scroll', () => {
            const stickyBar = document.querySelector('.sticky-bottom');
            if (window.scrollY > 100) {
                stickyBar.classList.add('visible');
            } else {
                stickyBar.classList.remove('visible');
            }
        });
        
        let selectedContactType = '';
        
        function openContactModal() {
            document.getElementById('contactModal').classList.add('active');
            selectedContactType = '';
            document.querySelectorAll('.contact-option').forEach(option => {
                option.classList.remove('border-green-500', 'bg-green-50');
            });
        }
        
        function closeContactModal() {
            document.getElementById('contactModal').classList.remove('active');
        }
        
        document.querySelectorAll('.contact-option').forEach(option => {
            option.addEventListener('click', function() {
                const type = this.getAttribute('data-type');
                selectedContactType = type;
                
                document.querySelectorAll('.contact-option').forEach(opt => {
                    opt.classList.remove('border-green-500', 'bg-green-50');
                });
                
                this.classList.add('border-green-500', 'bg-green-50');
            });
        });
        
        document.getElementById('confirmContact').addEventListener('click', function() {
            if (!selectedContactType) {
                alert('Ju lutem zgjidhni një mënyrë kontakti');
                return;
            }
            
            let phoneNumber = '';
            if (selectedContactType === 'whatsapp1') {
                phoneNumber = '38345510920';
            } else if (selectedContactType === 'whatsapp2') {
                phoneNumber = '38349247494';
            }
            
            const message = "Pershendetje, jam i interesuar ne kete veture: <?= $current_url ?>";
            window.open(`https://wa.me/${phoneNumber}?text=${encodeURIComponent(message)}`, '_blank');
            
            closeContactModal();
        });
        
        function openOptionsModal() {
            document.getElementById('optionsModal').classList.add('active');
        }
        
        function closeOptionsModal() {
            document.getElementById('optionsModal').classList.remove('active');
        }
        
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    if (this.id === 'contactModal') {
                        closeContactModal();
                    } else if (this.id === 'optionsModal') {
                        closeOptionsModal();
                    }
                }
            });
        });
     
            let images = <?php echo json_encode($car['images']); ?>;
            let currentIndex = 0;


            function openFullscreen() {
                currentIndex = 0; 
                document.getElementById("modalImage").src = images[currentIndex];
                document.getElementById("imageModal").classList.remove("hidden");
            }


            function closeModal() {
                document.getElementById("imageModal").classList.add("hidden");
            }


            function nextImage() {
                currentIndex = (currentIndex + 1) % images.length;
                document.getElementById("modalImage").src = images[currentIndex];
            }


            function prevImage() {
                currentIndex = (currentIndex - 1 + images.length) % images.length;
                document.getElementById("modalImage").src = images[currentIndex];
            }


            document.getElementById("imageModal").addEventListener("click", function(e) {
                if (e.target === this) closeModal();
            });
</script>


  
</body>
</html>
