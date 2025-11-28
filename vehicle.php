<?php
session_start();

// Get car_id from URL parameter
$car_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($car_id <= 0) {
    die("Car ID is missing or invalid.");
}



// API endpoint
$api_url = "https://encar-api.site/api/v1/cars/{$car_id}";
$api_key = "GOX1d71pmEdydRctioXunqWsKSODNftB"; // <-- put your actual API key here

// Initialize cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

// Set headers including x-api-key
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "x-api-key: $api_key",
    "Accept: application/json"
]);

// Execute request
$response = curl_exec($ch);

// Check for errors
if (curl_errno($ch)) {
    die('cURL error: ' . curl_error($ch));
}

curl_close($ch);

// Decode JSON response
$data = json_decode($response, true);

if (!$data['success'] || empty($data['data'])) {
    die("Car details not found.");
}

$car = $data['data'];
?>

<!DOCTYPE html>
<html lang="sq">
<head>
    <?php include_once('./components/head.php') ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script> 

</head>
<body class="bg-gray-100">
    <main>
        <?php include_once('./components/header.php') ?>

        <section class="p-3 md:p-0 mt-24 md:mt-32 md:mt-48 mb-32">

            <div class="max-w-6xl mx-auto">

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="lg:col-span-2">
                        <div class="bg-white p-3 md:p-5 rounded-2xl shadow-xl">
                            <div data-hs-carousel='{ "loadingClasses": "opacity-0", "dotsItemClasses": "hs-carousel-active:bg-blue-700 hs-carousel-active:border-blue-700 size-3 border border-gray-400 rounded-full cursor-pointer " }' class="relative">
                                <div class="hs-carousel relative aspect-video overflow-hidden w-full bg-white rounded-lg">
                                    <div class="hs-carousel-body absolute top-0 bottom-0 start-0 flex flex-nowrap transition-transform duration-700 opacity-0">
                                        <?php foreach ($car['images'] as $img): ?>
                                            <div class="hs-carousel-slide">
                                                <img class="w-full h-full object-cover" src="<?= htmlspecialchars($img) ?>">
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                </div>
                                <!-- Arrows --> 
                                <button type="button" class="hs-carousel-prev absolute top-1/2 start-2 -translate-y-1/2 size-10 flex items-center justify-center bg-white border rounded-full shadow hover:bg-gray-100">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="m15 18-6-6 6-6"/>
                                    </svg>
                                </button>
                                <button type="button" class="hs-carousel-next absolute top-1/2 end-2 -translate-y-1/2 size-10 flex items-center justify-center bg-white border rounded-full shadow hover:bg-gray-100">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="m9 18 6-6-6-6"/>
                                    </svg>
                                </button>
                                <div class="hs-carousel-info inline-flex justify-center px-3 py-1 absolute bottom-3 left-1/2 -translate-x-1/2 bg-white rounded-lg text-sm"> <span class="hs-carousel-info-current me-1">0</span> / <span class="hs-carousel-info-total ms-1">0</span> </div>
                            </div>
                        </div>
                        
                    </div>
                    <div class="flex flex-col bg-white p-4 md:p-5 rounded-2xl shadow-xl h-full">
                        <h1 class="text-2xl md:text-4xl font-extrabold tracking-tight">
                             <?= htmlspecialchars($car['manufacturer_name'] . ' ' . $car['model_name'] . ' ' . $car['badge']) ?>
                        </h1>
                        <div class="my-3 md:my-6">
                            <div class="text-2xl md:text-3xl font-extrabold tracking-tight">
                                <?= number_format($car['price_eur_with_fee'], 0, '.', ',') ?> &euro;
                            </div>
                            <div class="-mt-1">
                                Deri ne Durres
                            </div>
                        </div>
                        <div>
                            <h3 class="font-bold">Ne cmim perfshihen:</h3>
                            <ul class="list-disc list-inside text-sm">
                                <li>Kontrolli dhe inspektimi i veturës në Kore</li>
                                <li>Organizimi i blerjes së veturës në Kore</li>
                                <li>Ç’regjistrimi dhe procedurat e eksportit në Kore</li>
                                <li>Pagesa e taksave të portit në Kore</li>
                                <li>Transporti i veturës deri te porti në Kore</li>
                                <li>Sjellja me transport detar nga Koreja deri në portin e Durrësit (Ro-Ro)</li>
                            </ul>
                        </div>
                        <?php
                            $current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

                            $message = "Pershendetje%2C+jam+i+interesuar+ne+kete+veture+" . urlencode($current_url);

                            $whatsapp_url = "https://wa.me/38649528990?text=" . $message;
                        ?>
                        <a
                            class="mt-3 md:mt-auto py-3 px-4 w-full flex items-center justify-center gap-x-2 text-sm font-medium rounded-xl border border-transparent bg-red-600 text-white hover:bg-red-700 focus:outline-hidden focus:bg-red-700 disabled:opacity-50 disabled:pointer-events-none"
                            type="button" 
                            href="<?= $whatsapp_url ?>" target="_blank"
                        >
                                Kontakto per veturen
                                <svg class="w-4 h-4 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path fill="currentColor" fill-rule="evenodd" d="M12 4a8 8 0 0 0-6.895 12.06l.569.718-.697 2.359 2.32-.648.379.243A8 8 0 1 0 12 4ZM2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10a9.96 9.96 0 0 1-5.016-1.347l-4.948 1.382 1.426-4.829-.006-.007-.033-.055A9.958 9.958 0 0 1 2 12Z" clip-rule="evenodd"></path>
                                    <path fill="currentColor" d="M16.735 13.492c-.038-.018-1.497-.736-1.756-.83a1.008 1.008 0 0 0-.34-.075c-.196 0-.362.098-.49.291-.146.217-.587.732-.723.886-.018.02-.042.045-.057.045-.013 0-.239-.093-.307-.123-1.564-.68-2.751-2.313-2.914-2.589-.023-.04-.024-.057-.024-.057.005-.021.058-.074.085-.101.08-.079.166-.182.249-.283l.117-.14c.121-.14.175-.25.237-.375l.033-.066a.68.68 0 0 0-.02-.64c-.034-.069-.65-1.555-.715-1.711-.158-.377-.366-.552-.655-.552-.027 0 0 0-.112.005-.137.005-.883.104-1.213.311-.35.22-.94.924-.94 2.16 0 1.112.705 2.162 1.008 2.561l.041.06c1.161 1.695 2.608 2.951 4.074 3.537 1.412.564 2.081.63 2.461.63.16 0 .288-.013.4-.024l.072-.007c.488-.043 1.56-.599 1.804-1.276.192-.534.243-1.117.115-1.329-.088-.144-.239-.216-.43-.308Z"></path>
                                </svg>
                        </a>

                        <?php

                            if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && isset($_SESSION['api_key'])): 
                        ?>
                        <div class="hs-accordion-group">
                            <div class="hs-accordion" id="hs-basic-with-title-and-arrow-stretched-heading-two">
                                <button class="hs-accordion-toggle hs-accordion-active:text-blue-600 mt-1 inline-flex items-center justify-between gap-x-3 w-full font-semibold text-start text-gray-800 hover:text-gray-500 rounded-lg disabled:opacity-50 disabled:pointer-events-none" aria-expanded="false" aria-controls="hs-basic-with-title-and-arrow-stretched-collapse-two">
                                    Info
                                    <svg class="hs-accordion-active:hidden block size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m6 9 6 6 6-6"></path>
                                    </svg>
                                    <svg class="hs-accordion-active:block hidden size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m18 15-6-6-6 6"></path>
                                    </svg>
                                </button>


                                <div id="hs-basic-with-title-and-arrow-stretched-collapse-two" class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300" role="region" aria-labelledby="hs-basic-with-title-and-arrow-stretched-heading-two">
                                    <button
                                        id="makeAdButton"
                                        class="mt-3 py-3 px-4 w-full flex items-center justify-center gap-x-2 text-sm font-medium rounded-xl border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none"
                                        type="button"
                                    >
                                        Gjenero postim
                                        <svg class="w-4 h-4 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 15v2a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3v-2m-8 1V4m0 12-4-4m4 4 4-4"/>
                                        </svg>
                                    </button>


                                        
                                    <a href="https://fem.encar.com/cars/detail/<?= $car['car_id'] ?>" target="_blank">
                                        <button
                                            id="makeAdButton"
                                            class="mt-3 py-3 px-4 w-full flex items-center justify-center gap-x-2 text-sm font-medium rounded-xl border border-transparent bg-gray-200 text-white hover:bg-gray-300 focus:outline-hidden focus:bg-gray-300 disabled:opacity-50 disabled:pointer-events-none"
                                            type="button"
                                            >
                                            <img class="h-4" src="https://daoift3qrrnil.cloudfront.net/employment_companies/images/000/038/970/original/logo_encar.png?1684500070" alt="">
                                        </button>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="lg:col-span-2">
                        <div class="bg-white p-3 md:p-5 rounded-2xl shadow-xl mt-4">
                            <h2 class="text-xl md:text-2xl font-extrabold tracking-tight mb-4">
                                Te dhenat teknike
                            </h2>
                            <div class="grid grid-cols-2">
                                <div class="font-bold border-b border-r p-2">Lenda djegese</div>
                                <div class="border-b p-2">
                                    <?php
                                        switch ($car['fuel']) {
                                            case 'gasoline': echo 'Benzine'; break;
                                            case 'diesel': echo 'Dizel'; break;
                                            case 'gas': echo 'Gaz'; break;
                                            case 'hybrid': echo 'Hibrid'; break;
                                            case 'electric': echo 'Elektrik'; break;
                                            default: echo htmlspecialchars($car['fuel']);
                                        }
                                    ?>
                                </div>
                                <div class="font-bold border-b border-r p-2">Motorri</div>
                                <div class="border-b p-2"><?= $car['engine_cc'] ?> cc</div>
                                <div class="font-bold border-b border-r p-2">Data e prodhimit</div>
                                <div class="border-b p-2"><?= (new DateTime($car['date_of_produce']))->format('d.m.Y') ?></div>
                                <div class="font-bold border-b border-r p-2">Ulese</div>
                                <div class="border-b p-2"><?= $car['seats'] ?></div>
                                <div class="font-bold border-r p-2">Kilometrazha</div>
                                <div class="p-2"><?= $car['km'] ?> KM</div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white p-5 rounded-2xl shadow-xl mt-4 relative">
                        <h2 class="text-xl md:text-2xl font-extrabold tracking-tight mb-4">
                            Opsionet e veturës
                        </h2>

                        <!-- Container for options -->
                       <div id="options-container" class="text-sm overflow-hidden max-h-[200px] transition-all duration-500 ease-in-out relative">
                            <?php foreach($car['options'] as $option): ?>
                                <div class="flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M18 6 7 17l-5-5"/>
                                        <path d="m22 10-7.5 7.5L13 16"/>
                                    </svg>
                                    <?= match($option) {
                                        'Brake lock protection (ABS)' => 'Mbrojtja e bllokimit të frenave (ABS)',
                                        'Electronically controlled suspension (ECS)' => 'Suspension i kontrolluar elektronikisht (ECS)',
                                        'CD player' => 'Lexues CD',
                                        'Front seat AV monitor' => 'Monitor AV për ulëset e përparme',
                                        'Navigation' => 'Navigacion',
                                        'Power door lock' => 'Kyçje elektrike e dyerve',
                                        'Power Windows' => 'Dritare elektrike',
                                        'Power steering wheel' => 'Drejtkëll elektrik',
                                        'Sunroof' => 'Tavan panoramik',
                                        'Leather seat' => 'Uleza prej lëkure',
                                        'Wireless door lock' => 'Kyçje pa tela e dyerve',
                                        'Aluminum wheels' => 'Rrota alumini',
                                        'Anti-slip (TCS)' => 'Anti-shkarkim (TCS)',
                                        'Airbag (side)' => 'Airbag (anësor)',
                                        'Automatic air conditioning' => 'Kondicionim automatik',
                                        'Electric folding side mirror' => 'Pasqyrë anësore e palosshme elektrike',
                                        'Airbag (Driver seat)' => 'Airbag (ulëse shoferi)',
                                        'ECM rearview mirror' => 'Pasqyrë ECM pasqyrimi',
                                        'Steering wheel remote control' => 'Kontroll i largët i timonit',
                                        'Parking detection sensor (Front, Rear)' => 'Sensor për parkim (parë, pas)',
                                        'Tire Pressure Sensor (TPMS)' => 'Sensor presioni gomash (TPMS)',
                                        'Electric seat (Driver seat)' => 'Uleze elektrike (shoferi)',
                                        'Rear seat AV monitor' => 'Monitor AV për ulëset e pasme',
                                        'Body posture control device (ESC)' => 'Pajisje kontrolli e pozicionit të trupit (ESC)',
                                        'Airbag (curtain)' => 'Airbag (perde)',
                                        'Smart key' => 'Çelës inteligjent',
                                        'Rear camera' => 'Kamera pasme',
                                        'Power electric trunk' => 'Bagazh elektrik',
                                        'Roof rack' => 'Mbajtëse çatie',
                                        'Heated seat (Front seat, Rear seat)' => 'Uleze të ngrohura (parë, pas)',
                                        'AUX terminal' => 'Terminal AUX',
                                        'USB terminal' => 'Terminal USB',
                                        'Hi pass' => 'Hi-pass',
                                        'Headlamp (HID, LED)' => 'Dritë përpara (HID, LED)',
                                        'Ventilated seats (Driver seat)' => 'Uleze të ventiluar (shoferi)',
                                        'Memory seat (Driver seat)' => 'Uleze me memorje (shoferi)',
                                        'Cruise control (General, Adaptive)' => 'Kontroll i shpejtësisë (i përgjithshëm, adaptiv)',
                                        'Ghost door closing' => 'Mbyllje e heshtur e dyerve',
                                        'Rain sensor' => 'Sensor shiu',
                                        'Heated steering wheel' => 'Timon i ngrohur',
                                        'Electric adjustable steering wheel' => 'Timon i rregullueshëm elektrik',
                                        'Paddle shift' => 'Shifte me panele',
                                        'Rear alarm system' => 'Sistem alarmi pasmë',
                                        '360-degree Around View' => 'Pamje 360 gradë',
                                        'Lane Departure Alert System (LDWS)' => 'Sistem paralajmërimi largimi nga shina (LDWS)',
                                        'Electric seat (rear seat)' => 'Uleze elektrike (pasmë)',
                                        'Ventilated seats (rear seats)' => 'Uleze të ventiluar (pasmë)',
                                        'Massage seat' => 'Uleze masazhi',
                                        'Curtains/blinds (Rear seat, Rear)' => 'Perde / blindë (pasmë)',
                                        'Electronic parking brake (EPB)' => 'Fren parkimi elektronik (EPB)',
                                        'Head-up display (HUD)' => 'Ekran Head-up (HUD)',
                                        'Bluetooth' => 'Bluetooth',
                                        'Auto Light' => 'Dritë automatike',
                                        default => $option
                                    } ?>
                                </div>
                            <?php endforeach; ?>
                        </div>


                        <!-- White fade overlay -->
                        <div id="fade-overlay" class="rounded-2xl pointer-events-none absolute h-9 bottom-7 left-0 right-0 h-24 bg-gradient-to-t from-white to-transparent" style="--tw-gradient-to: #ffffff61;"></div>

                        <!-- Toggle text -->
                        <div id="toggle-text" class="absolute bottom-5 mt-2 text-red-600 font-bold cursor-pointer">
                            <span class="text-shadow-lg">
                                Shiko të gjitha
                            </span>
                        </div>
                    </div>

                </div>
            
            </div>
        </section>


        <?php include_once('./components/footer.php') ?>
    </main>

    <!-- Ad Modal -->
    <div id="adModal" class="hidden fixed inset-0 bg-black bg-opacity-75 flex items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl p-6 max-w-2xl w-full">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold">Postimi i Gjeneruar</h3>
                <button id="closeModal" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div class="flex flex-col items-center">
                <canvas id="adCanvas" width="1000" height="1000" class="w-full h-auto border border-gray-300 rounded-lg mb-4"></canvas>
                <button id="downloadAd" class="py-2 px-6 bg-red-600 text-white rounded-lg hover:bg-red-700">
                    Shkarko Postimin
                </button>
            </div>
        </div>
    </div>

    <script>
    $(document).ready(function() {
        $('select').niceSelect();
    });

    </script>
    <script>
        const container = document.getElementById("options-container");
        const toggleText = document.getElementById("toggle-text");
        const fade = document.getElementById("fade-overlay");

        let expanded = false;

        toggleText.addEventListener("click", () => {
            expanded = !expanded;
            if (expanded) {
                container.style.maxHeight = container.scrollHeight + "px";
                toggleText.textContent = "Mbyll";
                fade.style.display = "none";
                toggleText.style.position = "relative";
                toggleText.style.bottom = "0px";
            } else {
                container.style.maxHeight = "200px";
                toggleText.textContent = "Shiko të gjitha";
                fade.style.display = "block";
                toggleText.style.position = "absolute";
                toggleText.style.bottom = "20px";
            }
        });

        // Initially hide extra options visually
        container.style.maxHeight = "200px";
    </script>

    <script>
document.addEventListener('DOMContentLoaded', function() {
    const makeAdButton = document.getElementById('makeAdButton');
    const adModal = document.getElementById('adModal');
    const closeModal = document.getElementById('closeModal');
    const downloadButton = document.getElementById('downloadAd');
    const canvas = document.getElementById('adCanvas');
    const ctx = canvas.getContext('2d');
    
    // Car data from PHP
    const carData = {
        name: "<?= htmlspecialchars($car['manufacturer_name'] . ' ' . $car['model_name'] . ' ' . $car['badge']) ?>",
        price: "<?= number_format($car['price_eur_with_fee'], 0, '.', ',') ?> €",
        year: "<?= (new DateTime($car['date_of_produce']))->format('Y') ?>",
        kilometers: "<?= number_format($car['km'], 0, '.', ',') ?> km",
        image: "<?= !empty($car['images']) ? htmlspecialchars($car['images'][0]) : '' ?>"
    };
    
    // Try to load Manrope font, fallback to system fonts if failed
    const font = new FontFace('Manrope', 'url(https://fonts.gstatic.com/s/manrope/v15/3Jn5SD_-hyaxU7MEI0saaEndgOME.woff2)');
    let fontLoaded = false;
    
    // Load the font
    font.load().then(function(loadedFont) {
        document.fonts.add(loadedFont);
        fontLoaded = true;
    }).catch(function(error) {
        console.log('Font loading failed, using fallback: ' + error);
        fontLoaded = false;
    });
    
    // Preload the logo image
    const logoImg = new Image();
    logoImg.src = './assets/images/logo_png.png';
    
    // Show modal
    makeAdButton.addEventListener('click', function() {
        generateAd();
        adModal.classList.remove('hidden');
    });
    
    // Hide modal
    closeModal.addEventListener('click', function() {
        adModal.classList.add('hidden');
    });
    
    // Download ad
    downloadButton.addEventListener('click', function() {
        const link = document.createElement('a');
        link.download = 'reklama-' + carData.name.replace(/\s+/g, '-').toLowerCase() + '.png';
        link.href = canvas.toDataURL('image/png');
        link.click();
    });
    
    // Function to load image with proxy fallback
    function loadImageWithProxy(imageUrl) {
        return new Promise((resolve, reject) => {
            const img = new Image();
            img.crossOrigin = 'Anonymous';
            
            // First try direct loading
            img.onload = function() {
                resolve(img);
            };
            
            img.onerror = function() {
                // If direct loading fails, try with proxy
                const proxyImg = new Image();
                proxyImg.crossOrigin = 'Anonymous';
                
                proxyImg.onload = function() {
                    resolve(proxyImg);
                };
                
                proxyImg.onerror = function() {
                    // If proxy also fails, resolve with null to continue without image
                    resolve(null);
                };
                
                // Use proxy URL
                proxyImg.src = `./image-proxy.php?url=${encodeURIComponent(imageUrl)}`;
            };
            
            img.src = imageUrl;
        });
    }
    
    // Generate the ad
    async function generateAd() {
        // Clear canvas
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        
        // Create background
        ctx.fillStyle = '#f8fafc';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        // Add gradient overlay
        const gradient = ctx.createLinearGradient(0, 0, canvas.width, canvas.height);
        gradient.addColorStop(0, 'rgba(239, 68, 68, 0.1)');
        gradient.addColorStop(1, 'rgba(59, 130, 246, 0.1)');
        ctx.fillStyle = gradient;
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        // Draw logo at the top
        const logoWidth = 200;
        const logoHeight = 80;
        const logoX = (canvas.width - logoWidth) / 2;
        const logoY = 30;
        
        // Draw logo
        ctx.drawImage(logoImg, logoX, logoY, logoWidth, logoHeight);
        
        // Load and draw car image
        try {
            const img = await loadImageWithProxy(carData.image);
            
            if (img) {
                // Draw image with aspect ratio maintained
                const aspectRatio = img.width / img.height;
                const imgWidth = canvas.width * 0.9;
                const imgHeight = imgWidth / aspectRatio;
                const x = (canvas.width - imgWidth) / 2;
                const y = 140; // Position below the logo
                
                // Add white background for image
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(x - 10, y - 10, imgWidth + 20, imgHeight + 20);
                
                // Draw image
                ctx.drawImage(img, x, y, imgWidth, imgHeight);
            }
            
        } catch (error) {
            console.log('Failed to load car image:', error);
        }
        
        // Add content
        addContent();
    }
    
    function addContent() {
        // Set font - use Manrope if loaded, otherwise fallback to system fonts
        const fontFamily = fontLoaded ? '"Manrope", sans-serif' : 'Arial, Helvetica, sans-serif';
        
        ctx.font = `bold 50px ${fontFamily}`;
        ctx.textAlign = 'center';
        
        // Add car name
        ctx.fillStyle = '#1f2937';
        
        // Split car name if too long
        const maxWidth = canvas.width * 0.4;
        let carName = carData.name;
        
       
            ctx.font = 'bold 40px "Manrope", sans-serif';
            ctx.fillText(carName, canvas.width / 2, canvas.height * 0.73);
        
        
        // Add price
        ctx.fillStyle = '#dc2626';
        ctx.font = 'bold 40px "Manrope", sans-serif';
        ctx.fillText(carData.price, canvas.width / 2, canvas.height * 0.8);

        ctx.fillStyle = '#4b5563';
        ctx.font = '23px "Manrope", sans-serif';
        ctx.fillText(`Deri ne Durres`, canvas.width / 2, canvas.height * 0.83);
        
        // Add year and kilometers
        ctx.fillStyle = '#4b5563';
        ctx.font = '30px "Manrope", sans-serif';
        ctx.fillText(`Viti: ${carData.year} | Kilometrazhi: ${carData.kilometers}`, canvas.width / 2, canvas.height * 0.89);
        
        // Add contact info at the bottom
        ctx.fillStyle = '#1e40af';
        ctx.font = '25px "Manrope", sans-serif';
        ctx.fillText('Kontakto: +383 49 528 990', canvas.width / 2, canvas.height * 0.95);
    }
});
</script>
    
</body>
</html>