
<?php
session_start();

$car_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($car_id <= 0) die("Car ID is missing or invalid.");

$api_url = "https://encar-api.site/api/v2/cars/{$car_id}";
$api_key = "ollmzkhaY0tRQq30s3ldPmXIYQnmOe6h";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ["x-api-key: $api_key", "Accept: application/json"]);
$response = curl_exec($ch);
if (curl_errno($ch)) die('cURL error: ' . curl_error($ch));
curl_close($ch);

$data = json_decode($response, true);
if (!$data['success'] || empty($data['data'])) die("Car details not found.");
$car = $data['data'];

$current_url = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";

function translateFuel($fuel) {
    $map = ['gasoline'=>'Benzinë','diesel'=>'Naftë','hybrid'=>'Hibrid','electric'=>'Elektrik','gas'=>'Gaz'];
    return $map[$fuel] ?? ucfirst($fuel);
}

function translateColor($color) {
    $map = ['white'=>'E bardhë','black'=>'E zezë','silver'=>'Argjendte','gray'=>'Gri','red'=>'E kuqe','blue'=>'E kalter','green'=>'Gjelber','yellow'=>'E verdhë','brown'=>'Kafe'];
    return $map[$color] ?? ucfirst($color);
}

function translateOption($option) {
    return match($option) {
        'Brake lock protection (ABS)' => 'Sistemi i bllokimit të frenave (ABS)',
        'Electronically controlled suspension (ECS)' => 'Amortizerë të kontrolluar elektronikisht (ECS)',
        'CD player' => 'Lexues CD',
        'Front seat AV monitor' => 'Monitor AV për Ulëset e Përparme',
        'Navigation' => 'Navigacion',
        'Power door lock' => 'Mbyllje elektrike e dyerve',
        'Power Windows' => 'Dritare elektrike',
        'Power steering wheel' => 'Sistem Elektrik i Timonit',
        'Sunroof' => 'Tavan panoramik',
        'Leather seat' => 'Ulëse me Lëkurë',
        'Wireless door lock' => 'Mbyllja Elektrike e Dyerve',
        'Aluminum wheels' => 'Fellne alumini',
        'Anti-slip (TCS)' => 'Anti-rrëshqitje (TCS)',
        'Airbag (side)' => 'Airbag (anësor)',
        'Automatic air conditioning' => 'Kondicioner automatik',
        'Electric folding side mirror' => 'Pasqyrë anësore elektrike',
        'Airbag (Driver seat)' => 'Airbag (Ulësja e  Shoferit)',
        'ECM rearview mirror' => 'Pasqyrë ECM',
        'Steering wheel remote control' => 'Kontroll nga larg i timonit',
        'Parking detection sensor (Front, Rear)' => 'Senzorë Parkimi (Përpara, Prapa)',
        'Tire Pressure Sensor (TPMS)' => 'Senzor Presioni Gomash (TPMS)',
        'Electric seat (Driver seat)' => 'Ulëse Elektrike (Ulëse e Shoferit)',
        'Rear seat AV monitor' => 'Monitor AV për Ulëset e Pasme',
        'Body posture control device (ESC)' => 'Pajisje Kontrolli e Stabilitetit (ESC)',
        'Airbag (curtain)' => 'Airbag (perde)',
        'Smart key' => 'Çelës inteligjent',
        'Rear camera' => 'Kamera e pasme',
        'Power electric trunk' => 'Bagazh elektrik',
        'Roof rack' => 'Mbajtëse çatie',
        'Heated seat (Front seat, Rear seat)' => 'Ulëse me Ngrohje (Përpara, Prapa)',
        'AUX terminal' => 'Terminal AUX',
        'USB terminal' => 'Terminal USB',
        'Hi pass' => 'Hi-pass',
        'Headlamp (HID, LED)' => 'Dritë Përpara (HID, LED)',
        'Ventilated seats (Driver seat)' => 'Ulëse me Ftohje (Përpara)',
        'Memory seat (Driver seat)' => 'Ulëse me Memorie (Ulëse e Shoferit)',
        'Cruise control (General, Adaptive)' => 'Kontroll Automatik i Shpejtësisë (Adaptiv)',
        'Ghost door closing' => 'Mbyllje automatike e dyerve',
        'Rain sensor' => 'Senzorë Shiu',
        'Heated steering wheel' => 'Timon me Ngrohje',
        'Electric adjustable steering wheel' => 'Timon i rregullueshëm elektrik',
        'Paddle shift' => 'Shifte me Panele',
        'Rear alarm system' => 'Sistem Alarmi',
        '360-degree Around View' => 'Pamje 360 Gradë',
        'Lane Departure Alert System (LDWS)' => 'Sistem Paralajmërimi Largimi nga Korsia (LDWS)',
        'Electric seat (rear seat)' => 'Ulëse Elektrike (Prapa)',
        'Ventilated seats (rear seats)' => 'Ulëse me Ftohje (Prapa)',
        'Massage seat' => 'Ulëse me Masazh',
        'Curtains/blinds (Rear seat, Rear)' => 'Perde/Grila (Ulëset Prapa)',
        'Electronic parking brake (EPB)' => 'Frenë Elektronike e Parkimit (EPB)',
        'Head-up display (HUD)' => 'Ekran i Projektuar në Xham (HUD)',
        'Bluetooth' => 'Bluetooth',
        'Auto Light' => 'Drita Automatike',
        default => $option
    };
}


$roundedPrice = round($car['price_eur_with_fee'], -1);


// Part positions mapping
$partPositions = [
    // Outside parts
    'P011' => ['position' => 'outside', 'top' => '25%', 'left' => '47%'],   // hood
    'P021' => ['position' => 'outside', 'top' => '29%', 'left' => '15%'],   // front fender left
    'P022' => ['position' => 'outside', 'top' => '29%', 'right' => '15%'],  // front fender right
    'P031' => ['position' => 'outside', 'top' => '44%', 'left' => '10%'],    // front door left
    'P032' => ['position' => 'outside', 'top' => '44%', 'right' => '10%'],   // front door right
    'P033' => ['position' => 'outside', 'top' => '61%', 'left' => '10%'],    // rear door left
    'P034' => ['position' => 'outside', 'top' => '61%', 'right' => '10%'],   // rear door right
    'P041' => ['position' => 'outside', 'top' => '90%', 'left' => '46%'],   // trunk
    'P051' => ['position' => 'outside', 'top' => '10%', 'left' => '47%'],   // radiator support
    'P061' => ['position' => 'outside', 'top' => '79%', 'left' => '16%'],   // quarter panel left
    'P062' => ['position' => 'outside', 'top' => '79%', 'right' => '16%'],  // quarter panel right
    'P071' => ['position' => 'outside', 'top' => '67%', 'left' => '47%'],    // roof panel
    'P081' => ['position' => 'outside', 'top' => '50%', 'left' => '4%'],    // side room panel left
    'P082' => ['position' => 'outside', 'top' => '50%', 'right' => '4%'],   // side room panel right
    
    // Inside parts
    'P091' => ['position' => 'inside', 'top' => '15%', 'left' => '47%'],    // front panel
    'P101' => ['position' => 'inside', 'top' => '37%', 'left' => '47%'],    // cross member
    'P111' => ['position' => 'inside', 'top' => '23%', 'left' => '35%'],    // inside panel left
    'P112' => ['position' => 'inside', 'top' => '23%', 'right' => '35%'],   // inside panel right
    'P121' => ['position' => 'inside', 'top' => '27%', 'left' => '40.5%'],    // front side member left
    'P122' => ['position' => 'inside', 'top' => '27%', 'right' => '40.5%'],   // front side member right
    'P123' => ['position' => 'inside', 'top' => '83%', 'left' => '39.3%'],    // rear side member left
    'P124' => ['position' => 'inside', 'top' => '83%', 'right' => '39.3%'],   // rear side member right
    'P131' => ['position' => 'inside', 'top' => '32.7%', 'left' => '35%'],    // front wheelhouse left
    'P132' => ['position' => 'inside', 'top' => '32.7%', 'right' => '35%'],   // front wheelhouse right
    'P133' => ['position' => 'inside', 'top' => '81%', 'left' => '34%'],    // rear wheelhouse left
    'P134' => ['position' => 'inside', 'top' => '81%', 'right' => '34%'],   // rear wheelhouse right
    'P141' => ['position' => 'inside', 'top' => '45%', 'left' => '26%'],    // filler panel front left
    'P142' => ['position' => 'inside', 'top' => '55%', 'left' => '23%'],    // filler panel middle left
    'P144' => ['position' => 'inside', 'top' => '45%', 'right' => '26%'],   // filler panel front right
    'P145' => ['position' => 'inside', 'top' => '55%', 'right' => '23%'],   // filler panel middle right
    'P146' => ['position' => 'inside', 'top' => '70%', 'right' => '26%'],   // filler panel back right
    'P171' => ['position' => 'inside', 'top' => '83%', 'left' => '47%'],    // trunk floor
    'P181' => ['position' => 'inside', 'top' => '90%', 'left' => '47%'],    // rear panel
    'P191' => ['position' => 'inside', 'top' => '75%', 'left' => '46.5%'],    // package tray
];

// Albanian translations
$partTitles = [
    'P011' => 'Hauba',
    'P021' => 'Krilla para (e majta)',
    'P022' => 'Krilla para (e djathta)',
    'P031' => 'Dera para (e majta)',
    'P032' => 'Dera para (e djathta)',
    'P033' => 'Dera prapa (e majta)',
    'P034' => 'Dera prapa (e djathta)',
    'P041' => 'Bagazhi',
    'P051' => 'Radiatori (Grilli)',
    'P061' => 'Krilla prapa (e majta)',
    'P062' => 'Krilla prapa (e djathta)',
    'P071' => 'Tavani',
    'P081' => 'Anesorja e majte',
    'P082' => 'Anesorja e djathte',
    'P091' => 'Paneli para',
    'P101' => 'Traversa',
    'P111' => 'Paneli i brendshem (i majte)',
    'P112' => 'Paneli i brendshem (i djathte)',
    'P121' => 'Anesorja e brendshme (e majta)',
    'P122' => 'Anesorja e brendshme (e djathta)',
    'P123' => 'Anesorja e brendshme prapa (e majta)',
    'P124' => 'Anesorja e brendshme prapa (e djathta)',
    'P131' => 'Harku i rrotes para (i majte)',
    'P132' => 'Harku i rrotes para (i djathte)',
    'P133' => 'Harku i rrotes prapa (i majte)',
    'P134' => 'Harku i rrotes prapa (i djathte)',
    'P141' => 'Paneli para (i majte)',
    'P142' => 'Paneli i mesit (i majte)',
    'P144' => 'Paneli para (i djathte)',
    'P145' => 'Paneli i mesit (i djathte)',
    'P146' => 'Paneli prapa (i djathte)',
    'P171' => 'Pjesa e poshtme e bagazhit',
    'P181' => 'Paneli prapa',
    'P191' => 'Trau Paketues',
];

$statusTranslations = [
    'Exchange' => 'Nderrim',
    'Sheet metal/welding' => 'E Ngjyrosur',
    'Corrosion' => 'Korrozion',
    'Scratches' => 'Gervishtje',
    'Irregularities' => 'Parregullsi',
    'impairment' => 'Demtim',
];

// Status colors and letters
$statusConfig = [
    'Exchange (replacement)' => ['color' => '#ef4444', 'letter' => 'N'],
    '援 먰솚 (援 먯 먯)'      => ['color' => '#ef4444', 'letter' => 'N'],
    'Sheet metal/welding' => ['color' => '#60a5fa', 'letter' => 'N'],
    'Sheet Metal/Welding' => ['color' => '#60a5fa', 'letter' => 'N'],
    '� 먭툑/�⑹젒'  => ['color' => '#60a5fa', 'letter' => 'N'],
    'Corrosion' => ['color' => '#b45309', 'letter' => 'K'],
    'Scratches' => ['color' => '#374151', 'letter' => 'G'],
    'Irregularities' => ['color' => '#14532d', 'letter' => 'P'],
    'impairment' => ['color' => '#9a3412', 'letter' => 'D'],
];

?>
<!DOCTYPE html>
<html lang="sq">
<head>
    <?php include_once('./components/head.php'); ?>
    <meta name="description" content="<?= htmlspecialchars($car['manufacturer_name'].' '.$car['model_name'].' '.$car['badge']) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0, user-scalable=yes">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flowbite@3.1.2/dist/flowbite.min.js"></script>

    <style>
        *{margin:0;padding:0;box-sizing:border-box}
        body{font-family:'Manrope',-apple-system,BlinkMacSystemFont,'Segoe UI',sans-serif;background:#0a0a0a;color:#fff;overflow-x:hidden;-webkit-font-smoothing:antialiased}
        .main-content{margin-top:100px;padding:0 1rem 6rem;max-width:1400px;margin-left:auto;margin-right:auto}
        
        @keyframes fadeInUp{from{opacity:0;transform:translateY(30px)}to{opacity:1;transform:translateY(0)}}
        
        .vehicle-header{background:linear-gradient(135deg,#1a1a1a 0%,#0d0d0d 100%);border:1px solid rgba(212,175,55,0.2);border-radius:24px;padding:2rem;margin-bottom:2rem;box-shadow:0 20px 60px rgba(0,0,0,0.6);animation:fadeInUp 0.8s ease-out}
        .vehicle-title{font-size:clamp(1.5rem,4vw,2.5rem);font-weight:900;margin-bottom:1rem;letter-spacing:-0.02em;line-height:1.2}
        .vehicle-price-section{display:flex;flex-direction:column;gap:0.75rem;padding:1.5rem;background:rgba(212,175,55,0.05);border:1.5px solid rgba(212,175,55,0.3);border-radius:16px;margin-top:1rem}
        .vehicle-price{font-size:clamp(1.75rem,5vw,3rem);font-weight:900;color:#d4af37;text-shadow:0 0 30px rgba(212,175,55,0.5)}
        .vehicle-price-note{font-size:0.85rem;color:rgba(255,255,255,0.6);line-height:1.5}
        
        .gallery-section{background:linear-gradient(135deg,#1a1a1a 0%,#0d0d0d 100%);border:1px solid rgba(212,175,55,0.2);border-radius:24px;overflow:hidden;margin-bottom:2rem;box-shadow:0 20px 60px rgba(0,0,0,0.6);animation:fadeInUp 0.8s ease-out 0.1s both;position:relative;touch-action:pan-x}
        .carousel{scroll-behavior:smooth;scrollbar-width:none;display:flex;overflow-x:auto;scroll-snap-type:x mandatory;-webkit-overflow-scrolling:touch}
        .carousel::-webkit-scrollbar{display:none}
        .carousel-slide{flex-shrink:0;width:100%;aspect-ratio:16/10;background:#0d0d0d;scroll-snap-align:start;scroll-snap-stop:always}
        .carousel-slide img{width:100%;height:100%;object-fit:cover;pointer-events:none;user-select:none;-webkit-user-select:none}
        .carousel-controls{position:absolute;top:50%;transform:translateY(-50%);width:100%;display:flex;justify-content:space-between;padding:0 1rem;pointer-events:none;z-index:5}
        .carousel-btn{width:44px;height:44px;background:rgba(26,26,26,0.95);border:1.5px solid rgba(212,175,55,0.3);border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;transition:all 0.3s ease;backdrop-filter:blur(10px);pointer-events:all;touch-action:manipulation}
        .carousel-btn:active{transform:scale(0.95)}
        .carousel-btn:hover{background:rgba(212,175,55,0.2);border-color:#d4af37;transform:scale(1.05)}
        .carousel-dots{position:absolute;bottom:1rem;left:50%;transform:translateX(-50%);display:flex;gap:0.5rem;z-index:10;padding:0.5rem 1rem;background:rgba(0,0,0,0.3);border-radius:20px;backdrop-filter:blur(5px)}
        .carousel-dot{width:10px;height:10px;border-radius:50%;background:rgba(255,255,255,0.3);cursor:pointer;transition:all 0.3s;touch-action:manipulation}
        .carousel-dot.active{background:#d4af37;width:24px;border-radius:5px}
        .fullscreen-btn{position:absolute;bottom:1rem;right:1rem;background:rgba(26,26,26,0.95);border:1.5px solid rgba(212,175,55,0.3);color:#d4af37;padding:0.75rem;border-radius:12px;cursor:pointer;transition:all 0.3s;z-index:10;touch-action:manipulation}
        .fullscreen-btn:active{transform:scale(0.95)}
        .fullscreen-btn:hover{background:rgba(212,175,55,0.2);border-color:#d4af37}
        
        .content-grid{display:grid;grid-template-columns:1fr 380px;gap:2rem;margin-bottom:2rem}
        @media(max-width:1024px){.content-grid{grid-template-columns:1fr}}
        
        .content-card{background:linear-gradient(135deg,#1a1a1a 0%,#0d0d0d 100%);border:1px solid rgba(212,175,55,0.2);border-radius:24px;padding:2rem;box-shadow:0 20px 60px rgba(0,0,0,0.6);animation:fadeInUp 0.8s ease-out 0.2s both}
        .card-title{font-size:1.35rem;font-weight:800;color:#d4af37;margin-bottom:1.5rem;display:flex;align-items:center;gap:0.75rem}
        
        .features-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(140px,1fr));gap:1rem;margin-bottom:1.5rem}
        .feature-item{display:flex;align-items:center;gap:0.5rem;padding:0.75rem;background:rgba(212,175,55,0.05);border:1px solid rgba(212,175,55,0.15);border-radius:12px;font-size:0.85rem;transition:all 0.3s}
        .feature-item:active{transform:scale(0.98)}
        .feature-item:hover{background:rgba(212,175,55,0.1);border-color:rgba(212,175,55,0.3);transform:translateY(-2px)}
        
        .show-all-btn{background:rgba(212,175,55,0.1);border:1.5px solid rgba(212,175,55,0.3);color:#d4af37;padding:0.875rem 1.5rem;border-radius:12px;cursor:pointer;font-weight:600;transition:all 0.3s;width:100%;font-size:0.9rem;touch-action:manipulation}
        .show-all-btn:active{transform:scale(0.98)}
        .show-all-btn:hover{background:rgba(212,175,55,0.2);border-color:#d4af37}
        
        .specs-grid{display:grid;grid-template-columns:repeat(2,1fr);gap:1rem}
        .spec-box{background:rgba(212,175,55,0.05);border:1px solid rgba(212,175,55,0.15);border-radius:16px;padding:1.25rem;text-align:center;transition:all 0.3s}
        .spec-box:active{transform:scale(0.98)}
        .spec-box:hover{background:rgba(212,175,55,0.1);border-color:rgba(212,175,55,0.3);transform:translateY(-2px)}
        .spec-label{font-size:0.8rem;color:rgba(255,255,255,0.6);margin-bottom:0.5rem;font-weight:600}
        .spec-value{font-size:1.1rem;font-weight:800;color:#d4af37;word-break:break-word}
        
        .contact-card{background:linear-gradient(135deg,rgba(16,185,129,0.1) 0%,rgba(5,150,105,0.05) 100%);border:1.5px solid rgba(16,185,129,0.3);border-radius:20px;padding:2rem;animation:fadeInUp 0.8s ease-out 0.3s both}
        .contact-title{font-size:1.35rem;font-weight:800;color:#10b981;margin-bottom:1rem}
        .whatsapp-btn{background:linear-gradient(135deg,#10b981 0%,#059669 100%);color:#fff;padding:1rem;border-radius:16px;border:none;cursor:pointer;font-weight:700;width:100%;display:flex;align-items:center;justify-content:center;gap:0.75rem;transition:all 0.3s;box-shadow:0 6px 25px rgba(16,185,129,0.4);touch-action:manipulation;text-decoration:none}
        .whatsapp-btn:active{transform:scale(0.98)}
        .whatsapp-btn:hover{transform:translateY(-3px);box-shadow:0 10px 35px rgba(16,185,129,0.6)}
        
        .accordion{border:1px solid rgba(212,175,55,0.2);border-radius:20px;overflow:hidden;margin-bottom:1.5rem;animation:fadeInUp 0.8s ease-out 0.4s both}
        .accordion-header{background:linear-gradient(135deg,#1a1a1a 0%,#0d0d0d 100%);padding:1.5rem;cursor:pointer;display:flex;justify-content:space-between;align-items:center;transition:all 0.3s;touch-action:manipulation}
        .accordion-header:active{background:rgba(212,175,55,0.08)}
        .accordion-header:hover{background:rgba(212,175,55,0.05)}
        .accordion-title{font-weight:700;font-size:1.05rem;color:#d4af37}
        .accordion-icon{width:24px;height:24px;color:#d4af37;transition:transform 0.3s}
        .accordion.active .accordion-icon{transform:rotate(180deg)}
        .accordion-content{max-height:0;overflow:hidden;transition:max-height 0.4s;background:rgba(26,26,26,0.5)}
        .accordion.active .accordion-content{max-height:800px}
        .included-item{display:flex;align-items:center;gap:1rem;padding:0.875rem;margin-bottom:0.75rem;background:rgba(212,175,55,0.05);border-radius:12px;transition:all 0.3s}
        .included-item:hover{background:rgba(212,175,55,0.1);transform:translateX(5px)}
        
        .accident-table{width:100%;border-collapse:separate;border-spacing:0;border-radius:16px;border:1px solid rgba(212,175,55,0.2);overflow:hidden}
        .accident-table thead{background:linear-gradient(135deg,#1a1a1a 0%,#0d0d0d 100%)}
        .accident-table th{padding:0.875rem 0.5rem;text-align:left;font-weight:700;color:#d4af37;font-size:0.8rem;white-space:nowrap}
        .accident-table td{padding:0.875rem 0.5rem;border-top:1px solid rgba(212,175,55,0.1);font-size:0.8rem;white-space:nowrap}
        .accident-table tbody tr{transition:all 0.3s}
        .accident-table tbody tr:hover{background:rgba(212,175,55,0.05)}
        
        .modal{position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.95);display:flex;align-items:center;justify-content:center;z-index:9999;opacity:0;visibility:hidden;transition:all 0.3s}
        .modal.active{opacity:1;visibility:visible}
        .modal-content{background:linear-gradient(135deg,#1a1a1a 0%,#0d0d0d 100%);border:1.5px solid rgba(212,175,55,0.3);border-radius:24px;padding:2rem;max-width:90%;max-height:85vh;width:100%;margin:1rem;transform:scale(0.9);transition:transform 0.3s;overflow-y:auto;position:relative;-webkit-overflow-scrolling:touch}
        .modal.active .modal-content{transform:scale(1)}
        .modal-close{position:absolute;top:1rem;right:1rem;width:40px;height:40px;background:rgba(239,68,68,0.2);border:1.5px solid rgba(239,68,68,0.4);border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#ef4444;transition:all 0.3s;z-index:10;touch-action:manipulation}
        .modal-close:active{transform:scale(0.95)}
        .modal-close:hover{background:rgba(239,68,68,0.3);transform:rotate(90deg)}
        
        .sticky-bottom{position:fixed;bottom:0;left:0;right:0;background:linear-gradient(135deg,#1a1a1a 0%,#0d0d0d 100%);border-top:1.5px solid rgba(212,175,55,0.3);padding:1rem;transform:translateY(100%);transition:transform 0.3s;z-index:100;box-shadow:0 -10px 30px rgba(0,0,0,0.5)}
        .sticky-bottom.visible{transform:translateY(0)}
        .sticky-content{display:flex;justify-content:space-between;align-items:center;max-width:1400px;margin:0 auto;gap:1rem}
        .sticky-price-info{flex:1;min-width:0}
        .sticky-price{font-size:1.15rem;font-weight:900;color:#d4af37;white-space:nowrap}
        .sticky-note{font-size:0.75rem;color:rgba(255,255,255,0.5);margin-top:0.25rem}
        .sticky-btn{background:linear-gradient(135deg,#10b981,#059669);color:#fff;padding:0.875rem 1.5rem;border-radius:12px;border:none;cursor:pointer;font-weight:700;display:flex;align-items:center;gap:0.5rem;white-space:nowrap;text-decoration:none;touch-action:manipulation}
        .sticky-btn:active{transform:scale(0.98)}
        
        .image-modal-content{position:relative;width:100vw;height:100vh;display:flex;align-items:center;justify-content:center;padding:1rem}
        .image-modal-content img{max-width:100%;max-height:100%;object-fit:contain;border-radius:16px;touch-action:pan-x pan-y}
        .image-nav-btn{position:absolute;top:50%;transform:translateY(-50%);width:48px;height:48px;background:rgba(26,26,26,0.95);border:1.5px solid rgba(212,175,55,0.3);border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;color:#d4af37;font-size:2rem;transition:all 0.3s;backdrop-filter:blur(10px);touch-action:manipulation}
        .image-nav-btn.prev{left:1rem}
        .image-nav-btn.next{right:1rem}
        .image-nav-btn:active{transform:translateY(-50%) scale(0.95)}
        
        @media(max-width:768px){
            .main-content{margin-top:80px;padding:0 0.75rem 7rem}
            .vehicle-header,.gallery-section,.content-card{border-radius:16px;padding:1.25rem}
            .vehicle-price-section{padding:1rem}
            .specs-grid{grid-template-columns:1fr;gap:0.875rem}
            .features-grid{grid-template-columns:repeat(auto-fill,minmax(120px,1fr));gap:0.75rem}
            .feature-item{font-size:0.8rem;padding:0.625rem}
            .spec-box{padding:1rem}
            .spec-value{font-size:1rem}
            .card-title{font-size:1.2rem}
            .accordion-title{font-size:0.95rem}
            .accident-table{font-size:0.75rem}
            .accident-table th,.accident-table td{padding:0.625rem 0.375rem;font-size:0.7rem}
            .carousel-btn{width:40px;height:40px}
            .carousel-dots{gap:0.375rem;padding:0.375rem 0.75rem}
            .carousel-dot{width:8px;height:8px}
            .carousel-dot.active{width:20px}
            .sticky-price{font-size:1rem}
            .sticky-btn{padding:0.75rem 1.25rem;font-size:0.9rem}
            .modal-content{padding:1.5rem;margin:0.5rem;border-radius:16px}
            .image-nav-btn{width:44px;height:44px}
        }
        
        @media(max-width:480px){
            .sticky-content{flex-direction:column;align-items:stretch;gap:0.75rem}
            .sticky-btn{width:100%}
            .vehicle-price-section{flex-direction:column;gap:0.5rem}
        }
    </style>


<style>
    .car-container {
        position: relative;
        width: 100%;
        max-width: 400px;
        margin: 0 auto;
    }
    
    .car-image {
        width: 100%;
        display: block;
        border-radius: 12px;
    }
    
    .marker {
        position: absolute;
        width: 24px;
        height: 24px;
        color: white;
        font-weight: bold;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        cursor: pointer;
        font-size: 11px;
        z-index: 10;
        border: 2px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        transition: all 0.3s ease;
    }
    
    .marker:hover {
        transform: scale(1.2);
        z-index: 20;
    }
    
    /* Tooltip */
    .marker::after {
        content: attr(data-tooltip);
        position: absolute;
        bottom: 130%;
        left: 50%;
        transform: translateX(-50%) scale(0.9);
        background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%);
        color: white;
        font-size: 11px;
        padding: 6px 10px;
        border-radius: 8px;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transition: all 0.3s ease;
        z-index: 1000;
        max-width: 200px;
        font-weight: 600;
        border: 1px solid rgba(212, 175, 55, 0.3);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.5);
    }
    
    .marker::before {
        content: "";
        position: absolute;
        bottom: 120%;
        left: 50%;
        transform: translateX(-50%);
        border-width: 5px;
        border-style: solid;
        border-color: #1a1a1a transparent transparent transparent;
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .marker:hover::after,
    .marker:hover::before {
        opacity: 1;
        transform: translateX(-50%) scale(1);
    }
    
    /* Condition Modal Overlay */
    .condition-modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.92);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s ease;
        overflow-y: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    .condition-modal-overlay.active {
        opacity: 1;
        visibility: visible;
    }
    
    .condition-modal-content {
        background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%);
        border: 1.5px solid rgba(212, 175, 55, 0.3);
        border-radius: 24px;
        max-width: 1000px;
        width: 100%;
        max-height: 90vh;
        overflow-y: auto;
        position: relative;
        transform: scale(0.9) translateY(20px);
        transition: transform 0.3s ease;
        box-shadow: 0 25px 70px rgba(0, 0, 0, 0.7), 0 0 60px rgba(212, 175, 55, 0.1);
    }
    
    .condition-modal-overlay.active .condition-modal-content {
        transform: scale(1) translateY(0);
    }
    
    /* Modal Header */
    .condition-modal-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.5rem 2rem;
        border-bottom: 1px solid rgba(212, 175, 55, 0.2);
        position: sticky;
        top: 0;
        background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%);
        z-index: 10;
        border-radius: 24px 24px 0 0;
    }
    
    .condition-modal-title {
        font-size: 1.75rem;
        font-weight: 800;
        color: #d4af37;
        margin: 0;
        letter-spacing: -0.02em;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .condition-modal-close {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: 1.5px solid rgba(239, 68, 68, 0.3);
        background: rgba(239, 68, 68, 0.1);
        color: #ef4444;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
        flex-shrink: 0;
    }
    
    .condition-modal-close:hover {
        background: rgba(239, 68, 68, 0.2);
        border-color: #ef4444;
        transform: rotate(90deg);
    }
    
    /* Modal Body */
    .condition-modal-body {
        padding: 2rem;
    }
    
    /* Car Sketches Grid */
    .sketches-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 2rem;
        margin-bottom: 2rem;
    }
    
    .sketch-card {
        background: rgba(26, 26, 26, 0.6);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 20px;
        padding: 1.5rem;
        transition: all 0.3s ease;
    }
    
    .sketch-card:hover {
        border-color: rgba(212, 175, 55, 0.4);
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.4);
        transform: translateY(-5px);
    }
    
    .sketch-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #d4af37;
        margin: 0 0 1rem 0;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .sketch-image-wrapper {
        background: rgba(13, 13, 13, 0.8);
        border: 1px solid rgba(212, 175, 55, 0.15);
        border-radius: 16px;
        padding: 1rem;
        box-shadow: inset 0 2px 8px rgba(0, 0, 0, 0.3);
    }
    
    /* Divider */
    .condition-divider {
        height: 2px;
        background: linear-gradient(90deg, transparent, rgba(212, 175, 55, 0.3), transparent);
        margin: 2rem 0;
    }
    
    /* Legend */
    .legend-container {
        background: rgba(26, 26, 26, 0.6);
        border: 1px solid rgba(212, 175, 55, 0.2);
        border-radius: 20px;
        padding: 2rem;
    }
    
    .legend-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: #d4af37;
        margin: 0 0 1.5rem 0;
        text-align: center;
        text-transform: uppercase;
        letter-spacing: 1.5px;
    }
    
    .legend-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
        gap: 1rem;
    }
    
    .legend-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem;
        background: rgba(13, 13, 13, 0.6);
        border: 1px solid rgba(212, 175, 55, 0.15);
        border-radius: 12px;
        transition: all 0.3s ease;
    }
    
    .legend-item:hover {
        background: rgba(212, 175, 55, 0.05);
        border-color: rgba(212, 175, 55, 0.3);
        transform: translateX(5px);
    }
    
    .legend-badge {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        color: white;
        font-weight: 700;
        font-size: 0.875rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border: 2px solid rgba(255, 255, 255, 0.2);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
    }
    
    .legend-text {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.9rem;
        font-weight: 600;
    }
    
    /* Custom Scrollbar */
    .condition-modal-content::-webkit-scrollbar {
        width: 10px;
    }
    
    .condition-modal-content::-webkit-scrollbar-track {
        background: rgba(13, 13, 13, 0.5);
        border-radius: 0 24px 24px 0;
    }
    
    .condition-modal-content::-webkit-scrollbar-thumb {
        background: rgba(212, 175, 55, 0.5);
        border-radius: 5px;
    }
    
    .condition-modal-content::-webkit-scrollbar-thumb:hover {
        background: #d4af37;
    }
    
    /* Responsive Design */
    @media (max-width: 768px) {
        .condition-modal-content {
            border-radius: 20px;
            max-height: 95vh;
        }
        
        .condition-modal-header {
            padding: 1.25rem 1.5rem;
            border-radius: 20px 20px 0 0;
        }
        
        .condition-modal-title {
            font-size: 1.35rem;
        }
        
        .condition-modal-body {
            padding: 1.5rem;
        }
        
        .sketches-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        
        .sketch-card {
            padding: 1.25rem;
        }
        
        .car-container {
            max-width: 100%;
        }
        
        .legend-container {
            padding: 1.5rem;
        }
        
        .legend-grid {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }
        
        .marker {
            width: 20px;
            height: 20px;
            font-size: 10px;
        }
    }
    
    @media (max-width: 480px) {
        .condition-modal-overlay {
            padding: 0.5rem;
        }
        
        .condition-modal-content {
            border-radius: 16px;
        }
        
        .condition-modal-header {
            padding: 1rem;
            border-radius: 16px 16px 0 0;
        }
        
        .condition-modal-title {
            font-size: 1.125rem;
        }
        
        .condition-modal-close {
            width: 36px;
            height: 36px;
        }
        
        .condition-modal-body {
            padding: 1rem;
        }
    }
</style>

</head>
<body>
    <?php include_once('./components/header.php'); ?>

    <div class="main-content">
        <div class="vehicle-header">
            <h1 class="vehicle-title"><?= htmlspecialchars($car['manufacturer_name'].' '.$car['model_name'].' '.$car['badge']) ?></h1>
            <div class="vehicle-price-section">
                <div class="vehicle-price"><?= number_format($roundedPrice,0,'.',',') ?> €</div>
                <div class="vehicle-price-note"><strong>Deri në Durrës</strong> <i>(+350€ deri në Kosovë)</i></div>
            </div>
        </div>

        <div class="gallery-section">
            <div id="carousel" class="carousel">
                <?php foreach($car['images'] as $i=>$img): ?>
                    <div class="carousel-slide"><img src="<?= htmlspecialchars($img) ?>" alt="Car <?= $i+1 ?>" draggable="false"></div>
                <?php endforeach; ?>
            </div>
            <div class="carousel-controls">
                <button id="prev" class="carousel-btn" aria-label="Previous image">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                </button>
                <button id="next" class="carousel-btn" aria-label="Next image">
                    <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
            <div class="carousel-dots">
                <?php foreach($car['images'] as $i=>$img): ?>
                    <div class="carousel-dot <?= $i===0?'active':'' ?>" data-index="<?= $i ?>"></div>
                <?php endforeach; ?>
            </div>
            <button onclick="openFullscreen()" class="fullscreen-btn" aria-label="View fullscreen">
                <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 3H5a2 2 0 0 0-2 2v3m18 0V5a2 2 0 0 0-2-2h-3m0 18h3a2 2 0 0 0 2-2v-3M3 16v3a2 2 0 0 0 2 2h3"/></svg>
            </button>
        </div>

        <div class="content-grid">
            <div style="display:flex;flex-direction:column;gap:2rem">
                <div class="content-card">
                    <h2 class="card-title">
                        <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Karakteristikat
                    </h2>
                    <div class="features-grid">
                        <?php foreach(array_slice($car['options'],0,10) as $opt): ?>
                            <div class="feature-item">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                <span><?= htmlspecialchars(translateOption($opt)) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button onclick="openOptionsModal()" class="show-all-btn">Shiko të gjitha opsionet</button>
                </div>

                <?php
                    $message = "Pershendetje%2C+interesohem+ne+veturen+" . urlencode($current_url);
                    $whatsapp_url = "https://wa.me/38348702207?text=" . $message;
                ?>

                <a href="<?= $whatsapp_url ?>" class="contact-card" target="_blank">
                    <h2 class="contact-title">Kontakto për Veturen</h2>
                    <p style="color:rgba(255,255,255,0.7);margin-bottom:1.5rem">Jeni të interesuar për këtë veturë? Na kontaktoni tani.</p>
                    <div class="whatsapp-btn">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.9 11.9 0 00-3.48-8.413z"/></svg>
                        Kontakto në WhatsApp
                    </div>
                </a>

                <?php if(!empty($car['accidents_history'])||!empty($car['accidents'])): ?>
                <div class="content-card">
                    <div class="flex justify-between items-center">
                        <h2 class="card-title" style="color:#ef4444">
                            <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            Historiku i Aksidenteve
                        </h2>



                    </div>



                    <div style="overflow-x:auto;-webkit-overflow-scrolling:touch">
                        <table class="accident-table">
                            <thead><tr><th>Data</th><th>Sigurimi</th><th>Punëdore</th><th>Ngjyrosja</th><th>Pjesët</th><th>Total</th></tr></thead>
                            <tbody>
                                <?php $ex=0.00070; foreach(($car['accidents_history']??$car['accidents']??[]) as $a):
                                    $ins=($a['insuranceBenefit']??0)*$ex;
                                    $lab=($a['laborCost']??0)*$ex;
                                    $pnt=($a['paintingCost']??0)*$ex;
                                    $prt=($a['partCost']??0)*$ex;
                                    $tot=$ins+$lab+$pnt+$prt; ?>
                                    <tr>
                                        <td><?= !empty($a['date'])?date('d.m.Y',strtotime($a['date'])):'-' ?></td>
                                        <td><?= $ins>0?number_format($ins,0,'.',',').' €':'-' ?></td>
                                        <td><?= $lab>0?number_format($lab,0,'.',',').' €':'-' ?></td>
                                        <td><?= $pnt>0?number_format($pnt,0,'.',',').' €':'-' ?></td>
                                        <td><?= $prt>0?number_format($prt,0,'.',',').' €':'-' ?></td>
                                        <td style="color:#ef4444;font-weight:700;font-size:1rem;"><?= $tot>0?number_format($tot,0,'.',',').' €':'-' ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <?php else: ?>
                <div class="content-card">
                    <h2 class="card-title" style="color:#10b981">
                        <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Historiku i Aksidenteve
                    </h2>
                    <p style="text-align:center;padding:1rem;color:rgba(255,255,255,0.6)">Kjo veturë nuk ka aksidente të regjistruara</p>
                </div>
                <?php endif; ?>
            </div>

            <div style="display:flex;flex-direction:column;gap:2rem">
                <div class="accordion">
                    <div class="accordion-header" onclick="this.parentElement.classList.toggle('active')">
                        <h3 class="accordion-title">Çfarë përfshihet në çmim?</h3>
                        <svg class="accordion-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </div>
                    <div class="accordion-content">
                        <div style="padding:1.5rem">
                            <?php $items=['Inspektimi në Kore','Blerja në Kore','Çregjistrimi në Kore','Transporti në portin Incheon','Taksat e portit Incheon','Transporti detar (Ro-Ro)','Transporti Durrës-Prishtinë (+350€)'];
                            foreach($items as $it): ?>
                                <div class="included-item">
                                    <svg width="20" height="20" fill="none" stroke="#10b981" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                    <span><?= $it ?></span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="content-card">
                    <h2 class="card-title">
                        <svg width="28" height="28" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                        Të Dhënat e Makinës
                    </h2>
                    <div class="specs-grid">
                        <div class="spec-box"><div class="spec-label">Viti</div><div class="spec-value"><?= (new DateTime($car['date_of_produce']))->format('Y') ?></div></div>
                        <div class="spec-box"><div class="spec-label">Kilometrazha</div><div class="spec-value"><?= number_format($car['km']) ?></div></div>
                        <div class="spec-box"><div class="spec-label">Karburanti</div><div class="spec-value"><?= translateFuel($car['fuel']) ?></div></div>
                        <div class="spec-box"><div class="spec-label">Motorri</div><div class="spec-value"><?= $car['engine_cc'] ?> cc</div></div>
                        <div class="spec-box"><div class="spec-label">Ulëse</div><div class="spec-value"><?= $car['seats'] ?></div></div>
                        <div class="spec-box"><div class="spec-label">Ngjyra</div><div class="spec-value"><?= translateColor($car['color']??'N/A') ?></div></div>
                    </div>
                </div>


                        
                <div id="static-modal" data-modal-backdrop="static" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
                    <div class="relative p-4 w-full max-w-3xl max-h-full">
                        <!-- Modal content -->
                        <div class="relative bg-white rounded-lg shadow-sm ">
                            <!-- Modal header -->
                            <div class="flex items-center justify-between p-4 md:p-5 border-b rounded-t border-gray-200">
                                <h3 class="text-xl font-semibold text-gray-900 ">
                                    Gjendja e vetures
                                </h3>
                                <button type="button" class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ms-auto inline-flex justify-center items-center " data-modal-hide="static-modal">
                                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                                    </svg>
                                    <span class="sr-only">Close modal</span>
                                </button>
                            </div>
                            <!-- Modal body -->
                            <div class="p-4 md:p-5 space-y-4">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <!-- Outside car sketch -->
                                    <div class="car-container mx-auto">
                                        <h4 class="text-center font-semibold text-gray-700 mb-2">Jashte</h4>
                                        <img class="car-image" src="./assets/images/car_sketch_front.png" alt="Car Outside" id="outsideCarImage">
                                    </div>
                                    <!-- Inside car sketch -->
                                    <div class="car-container mx-auto">
                                        <h4 class="text-center font-semibold text-gray-700 mb-2">Brenda</h4>
                                        <img class="car-image" src="./assets/images/car_sketch_back.png" alt="Car Inside" id="insideCarImage">
                                    </div>
                                    

                                </div>
                                <div class="w-full h-px bg-gray-300"></div>
                                <div class="flex justify-center gap-3 flex-wrap">
                                    <div class="flex gap-1 items-center">
                                        <div style="border: 2px solid rgba(255, 255, 255, 0.3); box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);" class="flex justify-center items-center rounded-full bg-red-500 h-6 w-6 text-xs text-white font-bold">
                                            N
                                        </div>
                                        <div class="text-black">
                                            Nderrim
                                        </div>
                                    </div>
                                    <div class="flex gap-1 items-center">
                                        <div style="border: 2px solid rgba(255, 255, 255, 0.3); box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);" class="flex justify-center items-center rounded-full bg-blue-400 h-6 w-6 text-xs text-white font-bold">
                                            N
                                        </div>
                                        <div class="text-black">
                                            Ngjyrosur
                                        </div>
                                    </div>
                                    <div class="flex gap-1 items-center">
                                        <div style="border: 2px solid rgba(255, 255, 255, 0.3); box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);" class="flex justify-center items-center rounded-full bg-yellow-700 h-6 w-6 text-xs text-white font-bold">
                                            K
                                        </div>
                                        <div class="text-black">
                                            Korrozion
                                        </div>
                                    </div>
                                    <div class="flex gap-1 items-center">
                                        <div class="flex justify-center items-center rounded-full bg-slate-700 h-6 w-6 text-xs text-white font-bold">
                                            G
                                        </div>
                                        <div class="text-black">
                                            Gervishtje
                                        </div>
                                    </div>
                                    <div class="flex gap-1 items-center">
                                        <div style="border: 2px solid rgba(255, 255, 255, 0.3); box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);" class="flex justify-center items-center rounded-full bg-green-900 h-6 w-6 text-xs text-white font-bold">
                                            P
                                        </div>
                                        <div class="text-black">
                                            Parregullsi
                                        </div>
                                    </div>
                                    <div class="flex gap-1 items-center">
                                        <div style="border: 2px solid rgba(255, 255, 255, 0.3); box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);" class="flex justify-center items-center rounded-full bg-orange-900 h-6 w-6 text-xs text-white font-bold">
                                            D
                                        </div>
                                        <div class="text-black">
                                            Demtim
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                


                <button type="button" class="w-full py-2 bg-red-800 text-white rounded-xl font-semibold hover:bg-red-900 transition" data-modal-target="static-modal" data-modal-toggle="static-modal">
                    <div class="flex items-center justify-center gap-2">
                        
                        <svg class="w-5 h-5 text-white" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 14v2.2l1.6 1"/><path d="M16 4h2a2 2 0 0 1 2 2v.832"/><path d="M8 4H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h2"/><circle cx="16" cy="16" r="6"/><rect x="8" y="2" width="8" height="4" rx="1"/></svg>
                        <div>
                            Raporti
                        </div>
                    </div>
                </button>



            </div>
        </div>
    </div>

    <a href="<?= $whatsapp_url ?>" class="sticky-bottom" target="_blank">
        <div class="sticky-content">
            <div class="sticky-price-info">

                <div class="sticky-price">
                    <?= number_format($roundedPrice, 0, '.', ',') ?> €
                </div>

                <div class="sticky-note">Deri në Durrës <i>(+350€ deri në Kosovë)</i></div>
            </div>
            <div class="sticky-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.9 11.9 0 00-3.48-8.413z"/></svg>
                Kontakto
            </div>
        </div>
    </a>

    <div id="optionsModal" class="modal">
        <div class="modal-content" style="max-width:900px">
            <button onclick="closeOptionsModal()" class="modal-close">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
            <h3 style="font-size:1.75rem;font-weight:800;margin-bottom:2rem;color:#d4af37">Të gjitha Opsionet</h3>
            <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(250px,1fr));gap:1rem">
                <?php foreach($car['options'] as $opt): ?>
                    <div style="display:flex;align-items:center;gap:0.75rem;padding:1rem;background:rgba(212,175,55,0.05);border:1px solid rgba(212,175,55,0.15);border-radius:12px">
                        <svg width="20" height="20" fill="none" stroke="#d4af37" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        <span><?= htmlspecialchars(translateOption($opt)) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <div id="imageModal" class="modal">
        <button onclick="closeImageModal()" class="modal-close">
            <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
        <div class="image-modal-content">
            <img id="modalImage" src="" alt="Car image">
            <button onclick="prevImage()" class="image-nav-btn prev" aria-label="Previous image">‹</button>
            <button onclick="nextImage()" class="image-nav-btn next" aria-label="Next image">›</button>
        </div>
    </div>

    <?php include_once('./components/footer.php'); ?>

    <script>
        let currentSlide = 0;
        const images = <?= json_encode($car['images']) ?>;
        const carousel = document.getElementById('carousel');
        const slides = carousel.querySelectorAll('.carousel-slide');
        const dots = document.querySelectorAll('.carousel-dot');
        
        // Update carousel position
        function updateCarousel(smooth = true) {
            const targetSlide = slides[currentSlide];
            if (targetSlide) {
                carousel.scrollTo({
                    left: targetSlide.offsetLeft,
                    behavior: smooth ? 'smooth' : 'auto'
                });
            }
            updateDots();
        }
        
        // Update dots
        function updateDots() {
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentSlide);
            });
        }
        
        // Previous button
        document.getElementById('prev').addEventListener('click', (e) => {
            e.preventDefault();
            currentSlide = (currentSlide - 1 + slides.length) % slides.length;
            updateCarousel();
        });
        
        // Next button
        document.getElementById('next').addEventListener('click', (e) => {
            e.preventDefault();
            currentSlide = (currentSlide + 1) % slides.length;
            updateCarousel();
        });
        
        // Dot click
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentSlide = index;
                updateCarousel();
            });
        });
        
        // Detect scroll position for swipe gestures
        let scrollTimeout;
        carousel.addEventListener('scroll', () => {
            clearTimeout(scrollTimeout);
            scrollTimeout = setTimeout(() => {
                const scrollLeft = carousel.scrollLeft;
                const slideWidth = slides[0].offsetWidth;
                const newIndex = Math.round(scrollLeft / slideWidth);
                if (newIndex !== currentSlide && newIndex >= 0 && newIndex < slides.length) {
                    currentSlide = newIndex;
                    updateDots();
                }
            }, 100);
        });
        
        // Touch swipe support
        let touchStartX = 0;
        let touchEndX = 0;
        
        carousel.addEventListener('touchstart', (e) => {
            touchStartX = e.changedTouches[0].screenX;
        }, { passive: true });
        
        carousel.addEventListener('touchend', (e) => {
            touchEndX = e.changedTouches[0].screenX;
            handleSwipe();
        }, { passive: true });
        
        function handleSwipe() {
            const swipeThreshold = 50;
            const diff = touchStartX - touchEndX;
            
            if (Math.abs(diff) > swipeThreshold) {
                if (diff > 0) {
                    // Swipe left - next
                    currentSlide = (currentSlide + 1) % slides.length;
                } else {
                    // Swipe right - previous
                    currentSlide = (currentSlide - 1 + slides.length) % slides.length;
                }
                updateCarousel();
            }
        }
        
        // Modal functions
        function openOptionsModal() {
            document.getElementById('optionsModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeOptionsModal() {
            document.getElementById('optionsModal').classList.remove('active');
            document.body.style.overflow = '';
        }
        
        // Fullscreen image gallery
        let imgIndex = 0;
        
        function openFullscreen() {
            imgIndex = currentSlide;
            document.getElementById('modalImage').src = images[imgIndex];
            document.getElementById('imageModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }
        
        function closeImageModal() {
            document.getElementById('imageModal').classList.remove('active');
            document.body.style.overflow = '';
        }
        
        function nextImage() {
            imgIndex = (imgIndex + 1) % images.length;
            document.getElementById('modalImage').src = images[imgIndex];
        }
        
        function prevImage() {
            imgIndex = (imgIndex - 1 + images.length) % images.length;
            document.getElementById('modalImage').src = images[imgIndex];
        }
        
        // Sticky bottom bar
        window.addEventListener('scroll', () => {
            const stickyBar = document.querySelector('.sticky-bottom');
            if (window.scrollY > 100) {
                stickyBar.classList.add('visible');
            } else {
                stickyBar.classList.remove('visible');
            }
        });
        
        // Close modals on background click
        document.querySelectorAll('.modal').forEach(modal => {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    modal.classList.remove('active');
                    document.body.style.overflow = '';
                }
            });
        });
        
        // Keyboard navigation for image modal
        document.addEventListener('keydown', (e) => {
            const imageModal = document.getElementById('imageModal');
            if (imageModal.classList.contains('active')) {
                if (e.key === 'ArrowLeft') prevImage();
                if (e.key === 'ArrowRight') nextImage();
                if (e.key === 'Escape') closeImageModal();
            }
        });
        
        // Initialize
        updateDots();
    </script>


<script>
        document.addEventListener('DOMContentLoaded', function() {
            const makeAdButton = document.getElementById('makeAdButton');
            const adModal = document.getElementById('adModal');
            const closeModal = document.getElementById('closeModal');
            const downloadButton = document.getElementById('downloadAd');
            const canvas = document.getElementById('adCanvas');
            
            // Car data from PHP
            const carData = {
                name: "<?= htmlspecialchars($car['manufacturer_name'] . ' ' . $car['model_name'] . ' ' . $car['badge']) ?>",
                price: "<?= number_format($car['price_eur_with_fee'], 0, '.', ',') ?> €",
                year: "<?= (new DateTime($car['date_of_produce']))->format('Y') ?>",
                kilometers: "<?= number_format($car['km'], 0, '.', ',') ?> km",
                image: "<?= !empty($car['images']) ? htmlspecialchars($car['images'][0]) : '' ?>"
            };
            
            // Car inspection data and configuration from PHP
            const outerInspection = <?= json_encode($car['outer_inspection'] ?? []) ?>;
            const partPositions = <?= json_encode($partPositions) ?>;
            const partTitles = <?= json_encode($partTitles) ?>;
            const statusTranslations = <?= json_encode($statusTranslations) ?>;
            const statusConfig = <?= json_encode($statusConfig) ?>;
            
            // Initialize car inspection markers when DOM is loaded
            initCarInspection();
            
            function initCarInspection() {
                const outsideContainer = document.querySelector('#outsideCarImage').parentElement;
                const insideContainer = document.querySelector('#insideCarImage').parentElement;
                
                // Clear any existing markers
                outsideContainer.querySelectorAll('.marker').forEach(marker => marker.remove());
                insideContainer.querySelectorAll('.marker').forEach(marker => marker.remove());
                
                // Add markers for each inspection item
                outerInspection.forEach(item => {
                    const partCode = item.type.code;
                    const position = partPositions[partCode];
                    
                    if (!position) return; // Skip if position not defined
                    
                    const marker = document.createElement('div');
                    marker.classList.add('marker');
                    
                    // Get status and set color/letter
                    const statusType = item.statusTypes[0]?.title || 'Unknown';
                    const config = statusConfig[statusType] || { color: '#666666', letter: '?' };
                    
                    marker.style.backgroundColor = config.color;
                    marker.innerText = config.letter;
                    
                    // Set position based on configuration
                    if (position.top) marker.style.top = position.top;
                    if (position.bottom) marker.style.bottom = position.bottom;
                    if (position.left) marker.style.left = position.left;
                    if (position.right) marker.style.right = position.right;
                    
                    // Create tooltip with Albanian translations
                    const partTitle = partTitles[partCode] || item.type.title;
                    const statusTitle = statusTranslations[statusType] || statusType;
                    marker.setAttribute('data-tooltip', `${partTitle} `);
                    
                    // Add to appropriate container
                    if (position.position === 'inside') {
                        insideContainer.appendChild(marker);
                    } else {
                        outsideContainer.appendChild(marker);
                    }
                });
            }
        
        });
    </script>

</body>
</html>