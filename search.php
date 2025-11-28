<?php

$brand      = isset($_GET['brand']) ? $_GET['brand'] : null;
$model      = isset($_GET['model']) ? $_GET['model'] : null;
$engine     = isset($_GET['engine']) ? $_GET['engine'] : null;
$fuel       = isset($_GET['fuel']) ? $_GET['fuel'] : null;
$from_year  = isset($_GET['from_year']) ? $_GET['from_year'] : null;
$to_year    = isset($_GET['to_year']) ? $_GET['to_year'] : null;
$from_km    = isset($_GET['from_km']) ? $_GET['from_km'] : null;
$to_km      = isset($_GET['to_km']) ? $_GET['to_km'] : null;
$from_price = isset($_GET['from_price']) ? $_GET['from_price'] : null;
$to_price   = isset($_GET['to_price']) ? $_GET['to_price'] : null;
$engine_cc  = isset($_GET['engine_cc']) ? $_GET['engine_cc'] : null;
$page       = isset($_GET['page']) ? (int)$_GET['page'] : 1;


$api_params = [];

if ($brand)      $api_params['manufacturer'] = $brand;
if ($model)      $api_params['model'] = $model;
if ($fuel)       $api_params['fuel'] = $fuel;
if ($from_year)  $api_params['year_from'] = (int)$from_year;
if ($to_year)    $api_params['year_to'] = (int)$to_year;
if ($from_price) $api_params['price_from'] = (float)$from_price;
if ($to_price)   $api_params['price_to'] = (float)$to_price;
if ($from_km)    $api_params['km_from'] = (int)$from_km;
if ($to_km)      $api_params['km_to'] = (int)$to_km;

if ($engine) {
    switch($engine) {
        case 'less_1000': $api_params['engine_from'] = 0; $api_params['engine_to'] = 999; break;
        case '1000_1499': $api_params['engine_from'] = 1000; $api_params['engine_to'] = 1499; break;
        case '1500_2000': $api_params['engine_from'] = 1500; $api_params['engine_to'] = 2000; break;
        case '2001_2499': $api_params['engine_from'] = 2001; $api_params['engine_to'] = 2499; break;
        case '2500_2999': $api_params['engine_from'] = 2500; $api_params['engine_to'] = 2999; break;
        case 'more_3000': $api_params['engine_from'] = 3000; break;
    }
}

$api_params['per_page'] = 30;
$api_params['page'] = $page;

$api_url = "https://encar-api.site/api/v1/cars?" . http_build_query($api_params);

$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "X-API-Key: ollmzkhaY0tRQq30s3ldPmXIYQnmOe6h"
]);

$response = curl_exec($ch);

if(curl_errno($ch)) {
    $cars = ['data' => []];
    $meta = null;
    $error = curl_error($ch);
} else {
    $data = json_decode($response, true);
    $cars = $data ?? ['data' => []];
    $meta = $data['meta'] ?? null;
}

curl_close($ch);

function getPaginationUrl($targetPage, $currentParams) {
    $params = $currentParams;
    $params['page'] = $targetPage;
    return 'search.php?' . http_build_query(array_filter($params));
}

$currentParams = [
    'brand' => $brand,
    'model' => $model,
    'engine' => $engine,
    'fuel' => $fuel,
    'from_year' => $from_year,
    'to_year' => $to_year,
    'from_km' => $from_km,
    'to_km' => $to_km,
    'from_price' => $from_price,
    'to_price' => $to_price,
    'engine_cc' => $engine_cc
];
?>

<!DOCTYPE html> 
<html lang="sq">
<head>
    <?php include_once('./components/head.php') ?> 
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> 
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script> 
    <style>
        .gold{
            border-color:#d4af37;
        }
        .text-gold{
            color:#d4af37;
        }
        .hover-gold:hover {
            border-color: #d4af37 !important;
            box-shadow: 0 10px 25px -5px rgba(212, 175, 55, 0.3), 0 5px 10px -5px rgba(212, 175, 55, 0.2) !important;
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .loading-text {
            color: #6b7280;
            font-style: italic;
        }
        .car-card {
            transition: all 0.3s ease;
        }
        .car-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body class="bg-gray-100">
    <main>
        <?php include_once('./components/header.php') ?> 
       
        <section class="p-5 md:p-0 mt-24 md:mt-32">
            <div class="max-w-7xl mx-auto">
                <h1 class="text-3xl md:text-4xl font-bold text-center text-gray-900 mb-2">Rezultatet e kërkimit</h1>
                
                <?php if($meta && isset($meta['total'])): ?>
                <div class="text-center text-gold mb-8">
                    <p class="text-lg"><?= number_format($meta['total']) ?> rezultate të gjetura</p>
                </div>
                <?php endif; ?>

                <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 pb-5">
                   <!-- Filters Sidebar -->
                   <div class="lg:col-span-1 bg-white shadow-xl rounded-2xl p-6 self-start sticky top-24">
                      <div class="flex justify-between items-center mb-4">
                         <h3 class="font-bold text-xl text-gold">Filterat e Kërkimit</h3>
                         <?php if(!empty(array_filter($currentParams))): ?>
                        <?php endif; ?>
                      </div>
                      <form action="search.php" method="GET" class="space-y-4">
                         <!-- Brand Selection -->
                         <div>
                            <label for="brand" class="block font-semibold text-gray-700 mb-2">Marka</label> 
                            <select class="w-full" id="brand" name="brand">
                               <option value="">Zgjidh Markën</option>
                               <option value="Audi" <?= ($brand == 'Audi') ? 'selected' : '' ?>>Audi</option>
                               <option value="Volkswagen" <?= ($brand == 'Volkswagen') ? 'selected' : '' ?>>Volkswagen</option>
                               <option value="BMW" <?= ($brand == 'BMW') ? 'selected' : '' ?>>BMW</option>
                               <option value="Mercedes-Benz" <?= ($brand == 'Mercedes-Benz') ? 'selected' : '' ?>>Mercedes Benz</option>
                               <option value="Porsche" <?= ($brand == 'Porsche') ? 'selected' : '' ?>>Porsche</option>
                               <option value="Land Rover" <?= ($brand == 'Land Rover') ? 'selected' : '' ?>>Land Rover</option>
                               <option value="Peugeot" <?= ($brand == 'Peugeot') ? 'selected' : '' ?>>Peugeot</option>
                               <option value="Maserati" <?= ($brand == 'Maserati') ? 'selected' : '' ?>>Maserati</option>
                               <option value="Bentley" <?= ($brand == 'Bentley') ? 'selected' : '' ?>>Bentley</option>
                               <option value="Ferrari" <?= ($brand == 'Ferrari') ? 'selected' : '' ?>>Ferrari</option>
                               <option value="Lamborghini" <?= ($brand == 'Lamborghini') ? 'selected' : '' ?>>Lamborghini</option>
                               <option value="Volvo" <?= ($brand == 'Volvo') ? 'selected' : '' ?>>Volvo</option>
                               <option value="Hyundai" <?= ($brand == 'Hyundai') ? 'selected' : '' ?>>Hyundai</option>
                               <option value="Suzuki" <?= ($brand == 'Suzuki') ? 'selected' : '' ?>>Suzuki</option>
                               <option value="Opel" <?= ($brand == 'Opel') ? 'selected' : '' ?>>Opel</option>
                               <option value="Seat" <?= ($brand == 'Seat') ? 'selected' : '' ?>>Seat</option>
                               <option value="Renault" <?= ($brand == 'Renault') ? 'selected' : '' ?>>Renault</option>
                               <option value="Ford" <?= ($brand == 'Ford') ? 'selected' : '' ?>>Ford</option>
                               <option value="MINI" <?= ($brand == 'MINI') ? 'selected' : '' ?>>Mini Cooper</option>
                            </select>
                         </div>

                         <!-- Model Selection -->
                         <div>
                            <label for="model" class="block font-semibold text-gray-700 mb-2">Modeli</label> 
                            <select class="w-full" id="model" name="model">
                               <option value="">Zgjidh Modelin</option>
                            </select>
                         </div>

                         <!-- Engine Selection -->
                         <div>
                            <label for="engine" class="block font-semibold text-gray-700 mb-2">Motorri (cc)</label> 
                            <select class="w-full" id="engine" name="engine">
                               <option value="">Të gjitha</option>
                               <option value="less_1000" <?= ($engine == 'less_1000') ? 'selected' : '' ?>>Më pak se 1000cc</option>
                               <option value="1000_1499" <?= ($engine == '1000_1499') ? 'selected' : '' ?>>1000 - 1499cc</option>
                               <option value="1500_2000" <?= ($engine == '1500_2000') ? 'selected' : '' ?>>1500 - 2000cc</option>
                               <option value="2001_2499" <?= ($engine == '2001_2499') ? 'selected' : '' ?>>2001 - 2499cc</option>
                               <option value="2500_2999" <?= ($engine == '2500_2999') ? 'selected' : '' ?>>2500 - 2999cc</option>
                               <option value="more_3000" <?= ($engine == 'more_3000') ? 'selected' : '' ?>>3000cc+</option>
                            </select>
                         </div>

                         <!-- Fuel Selection -->
                         <div>
                            <label for="fuel" class="block font-semibold text-gray-700 mb-2">Lloji i Karburantit</label> 
                            <select class="w-full" id="fuel" name="fuel">
                               <option value="">Të gjitha</option>
                               <option value="gasoline" <?= ($fuel == 'gasoline') ? 'selected' : '' ?>>Benzinë</option>
                               <option value="diesel" <?= ($fuel == 'diesel') ? 'selected' : '' ?>>Dizel</option>
                               <option value="gas" <?= ($fuel == 'gas') ? 'selected' : '' ?>>Gaz</option>
                               <option value="hybrid" <?= ($fuel == 'hybrid') ? 'selected' : '' ?>>Hibrid</option>
                               <option value="electric" <?= ($fuel == 'electric') ? 'selected' : '' ?>>Elektrik</option>
                            </select>
                         </div>
                           <div class="grid grid-cols-2 gap-3">.</div>
                         <!-- Year Range -->
                         <div class="grid grid-cols-2 gap-3">
                            <div>
                               <label for="from_year" class="block font-semibold text-gray-700 mb-2">Viti nga</label> 
                               <select class="w-full" id="from_year" name="from_year">
                                  <option value="">Viti nga</option>
                                  <?php for($y=2015;$y<=2025;$y++): ?>
                                     <option value="<?= $y ?>" <?= ($from_year == $y) ? 'selected' : '' ?>><?= $y ?></option>
                                  <?php endfor; ?>
                               </select>
                            </div>
                            <div>
                               <label for="to_year" class="block font-semibold text-gray-700 mb-2">Viti deri</label> 
                               <select class="w-full" id="to_year" name="to_year">
                                  <option value="">Viti deri</option>
                                  <?php for($y=2015;$y<=2025;$y++): ?>
                                     <option value="<?= $y ?>" <?= ($to_year == $y) ? 'selected' : '' ?>><?= $y ?></option>
                                  <?php endfor; ?>
                               </select>
                            </div>
                         </div>

                         <!-- KM Range -->
                         <div class="grid grid-cols-2 gap-3">
                            <div>
                               <label for="from_km" class="block font-semibold text-gray-700 mb-2">KM nga</label> 
                               <select class="w-full" id="from_km" name="from_km">
                                  <option value="">KM nga</option>
                                  <?php
                                  $kmRanges = [0, 10000, 20000, 30000, 50000, 75000, 100000, 150000, 200000, 250000, 300000];
                                  foreach($kmRanges as $km): ?>
                                     <option value="<?= $km ?>" <?= ($from_km == $km) ? 'selected' : '' ?>><?= number_format($km) ?> KM</option>
                                  <?php endforeach; ?>
                               </select>
                            </div>
                            <div>
                               <label for="to_km" class="block font-semibold text-gray-700 mb-2">KM deri</label> 
                               <select class="w-full" id="to_km" name="to_km">
                                  <option value="">KM deri</option>
                                  <?php foreach($kmRanges as $km): ?>
                                     <option value="<?= $km ?>" <?= ($to_km == $km) ? 'selected' : '' ?>><?= number_format($km) ?> KM</option>
                                  <?php endforeach; ?>
                               </select>
                            </div>
                         </div>

                         <!-- Price Range -->
                         <div class="grid grid-cols-2 gap-3">
                            <div>
                               <label for="from_price" class="block font-semibold text-gray-700 mb-2">Çmimi nga</label> 
                               <select class="w-full" id="from_price" name="from_price">
                                  <option value="">Çmimi nga</option>
                                  <?php
                                     $priceRanges = [5000, 10000, 15000, 20000, 25000, 30000, 35000, 40000, 50000, 60000, 70000, 80000, 90000, 100000];
                                     foreach($priceRanges as $price): ?>
                                        <option value="<?= $price ?>" <?= ($from_price == $price) ? 'selected' : '' ?>><?= number_format($price) ?> €</option>
                                  <?php endforeach; ?>
                               </select>
                            </div>
                            <div>
                               <label for="to_price" class="block font-semibold text-gray-700 mb-2">Çmimi deri</label> 
                               <select class="w-full" id="to_price" name="to_price">
                                  <option value="">Çmimi deri</option>
                                  <?php foreach($priceRanges as $price): ?>
                                     <option value="<?= $price ?>" <?= ($to_price == $price) ? 'selected' : '' ?>><?= number_format($price) ?> €</option>
                                  <?php endforeach; ?>
                               </select>
                            </div>
                         </div>

                         <!-- Search Button -->
                         <div>
                            <button type="submit" class="w-full py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-red-600 text-white hover:bg-red-700 focus:outline-hidden focus:bg-red-700 transition-colors duration-200">
                               <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                  <path d="m21 21-4.34-4.34"/>
                                  <circle cx="11" cy="11" r="8"/>
                               </svg>
                               Kërko 
                            </button>
                         </div>
                      </form>
                   </div>

                   <!-- Results Section -->
                   <div class="lg:col-span-3">
                      <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4" id="results">
                         <?php if(!empty($cars['data'])): ?>
                            <?php foreach($cars['data'] as $car): ?>
                            <a href="vehicle.php?id=<?= $car['car_id'] ?>" class="block car-card">
                               <div class="bg-white p-4 rounded-2xl shadow-md h-full border border-gray-100 hover-gold">
                                
                                  <div class="mb-4 rounded-xl overflow-hidden"> 
                                     <?php if(!empty($car['images'][0])): ?>
                                        <img class="w-full aspect-video object-cover transition-transform duration-300 hover:scale-105" 
                                             src="<?= htmlspecialchars($car['images'][0]) ?>" 
                                             alt="<?= htmlspecialchars($car['manufacturer_name'] . ' ' . $car['model_name'] . ' ' . $car['badge']) ?>"
                                             onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjMwMCIgdmlld0JveD0iMCAwIDQwMCAzMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI0MDAiIGhlaWdodD0iMzAwIiBmaWxsPSIjRjNGNEY2Ii8+CjxwYXRoIGQ9Ik0yMDAgMTUwTDE3NSAxNzVMMTUwIDE1MEwxNzUgMTI1TDIwMCAxNTBaTTI1MCAxNzVMMjI1IDE1MEwyNTAgMTI1TDI3NSAxNTBMMjUwIDE3NVoiIGZpbGw9IiM5Q0EzQTYiLz4KPC9zdmc+'">
                                     <?php else: ?>
                                        <div class="w-full aspect-video bg-gray-200 flex items-center justify-center rounded-xl">
                                           <span class="text-gray-500 text-sm">Nuk ka foto</span>
                                        </div>
                                     <?php endif; ?>
                                  </div>
                                  <h1 class="text-xl font-bold text-gold mb-3 line-clamp-2 h-14">
                                     <?= htmlspecialchars($car['manufacturer_name'] . ' ' . $car['model_name'] . ' ' . $car['badge']) ?>
                                  </h1>
                                  
                                  <div class="space-y-2 mb-4">
                                     <div class="flex items-center gap-2 text-gray-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                           <path d="M8 2v4"/>
                                           <path d="M16 2v4"/>
                                           <rect width="18" height="18" x="3" y="4" rx="2"/>
                                           <path d="M3 10h18"/>
                                        </svg>
                                        <span class="font-medium text-gray-700"><?= $car['year'] ?></span>
                                     </div>
                                     
                                     <div class="flex items-center gap-2 text-gray-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                           <path d="M15.6 2.7a10 10 0 1 0 5.7 5.7"/>
                                           <circle cx="12" cy="12" r="2"/>
                                           <path d="M13.4 10.6 19 5"/>
                                        </svg>
                                        <span class="font-medium text-gray-700"><?= number_format($car['km']) ?> KM</span>
                                     </div>
                                     
                                     <div class="flex items-center gap-2 text-gray-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                           <line x1="3" x2="15" y1="22" y2="22"/>
                                           <line x1="4" x2="14" y1="9" y2="9"/>
                                           <path d="M14 22V4a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v18"/>
                                           <path d="M14 13h2a2 2 0 0 1 2 2v2a2 2 0 0 0 2 2a2 2 0 0 0 2-2V9.83a2 2 0 0 0-.59-1.42L18 5"/>
                                        </svg>
                                        <span class="font-medium text-gray-700">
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
                                        </span>
                                     </div>
                                  </div>
                                  
                                  <!-- Çmimi -->
                                  <div class="flex flex-col items-start border-t border-gray-200 pt-3">
                                     <h3 class="text-xl font-bold text-gold"><?= number_format($car['price_eur_with_fee'], 0, '.', ',') ?> €</h3>
                                     <p class="text-sm text-gray-500 mt-1">Deri në Durrës</p>
                                  </div>
                               </div>
                            </a>
                            <?php endforeach; ?>

                            <!-- Pagination -->
                            <?php if($meta && $meta['last_page'] > 1): ?>
                            <div class="col-span-1 md:col-span-2 xl:col-span-3">
                               <nav class="flex items-center justify-center mt-12" aria-label="Pagination">
                                  <div class="flex items-center -space-x-px">
                                     <!-- Previous Button -->
                                     <?php if($meta['current_page'] > 1): ?>
                                     <a href="<?= getPaginationUrl($meta['current_page'] - 1, $currentParams) ?>" class="min-h-10 min-w-10 py-2 px-3 inline-flex justify-center items-center gap-x-1.5 text-sm first:rounded-s-lg last:rounded-e-lg border border-gray-300 text-gray-700 hover:bg-red-50 hover:border-red-300 focus:outline-hidden focus:bg-red-50 transition-colors" aria-label="Previous">
                                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                           <path d="m15 18-6-6 6-6"></path>
                                        </svg>
                                     </a>
                                     <?php else: ?>
                                     <span class="min-h-10 min-w-10 py-2 px-3 inline-flex justify-center items-center gap-x-1.5 text-sm first:rounded-s-lg last:rounded-e-lg border border-gray-300 text-gray-400 cursor-not-allowed">
                                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                           <path d="m15 18-6-6 6-6"></path>
                                        </svg>
                                     </span>
                                     <?php endif; ?>

                                     <!-- Page Numbers -->
                                     <?php
                                     $currentPage = $meta['current_page'];
                                     $lastPage = $meta['last_page'];
                                     $startPage = max(1, $currentPage - 2);
                                     $endPage = min($lastPage, $currentPage + 2);
                                     
                                     if($startPage > 1): ?>
                                        <a href="<?= getPaginationUrl(1, $currentParams) ?>" class="min-h-10 min-w-10 flex justify-center items-center border border-gray-300 text-gray-700 hover:bg-red-50 hover:border-red-300 py-2 px-3 text-sm focus:outline-hidden focus:bg-red-50 transition-colors">1</a>
                                        <?php if($startPage > 2): ?>
                                           <span class="min-h-10 min-w-10 flex justify-center items-center border border-gray-300 text-gray-400 py-2 px-3 text-sm">...</span>
                                        <?php endif; ?>
                                     <?php endif; ?>

                                     <?php for($p = $startPage; $p <= $endPage; $p++): ?>
                                        <?php if($p == $currentPage): ?>
                                           <span class="min-h-10 min-w-10 flex justify-center items-center bg-red-600 text-white border border-red-600 py-2 px-3 text-sm font-medium transition-colors" aria-current="page"><?= $p ?></span>
                                        <?php else: ?>
                                           <a href="<?= getPaginationUrl($p, $currentParams) ?>" class="min-h-10 min-w-10 flex justify-center items-center border border-gray-300 text-gray-700 hover:bg-red-50 hover:border-red-300 py-2 px-3 text-sm focus:outline-hidden focus:bg-red-50 transition-colors"><?= $p ?></a>
                                        <?php endif; ?>
                                     <?php endfor; ?>

                                     <?php if($endPage < $lastPage): ?>
                                        <?php if($endPage < $lastPage - 1): ?>
                                           <span class="min-h-10 min-w-10 flex justify-center items-center border border-gray-300 text-gray-400 py-2 px-3 text-sm">...</span>
                                        <?php endif; ?>
                                        <a href="<?= getPaginationUrl($lastPage, $currentParams) ?>" class="min-h-10 min-w-10 flex justify-center items-center border border-gray-300 text-gray-700 hover:bg-red-50 hover:border-red-300 py-2 px-3 text-sm focus:outline-hidden focus:bg-red-50 transition-colors"><?= $lastPage ?></a>
                                     <?php endif; ?>

                                     <!-- Next Button -->
                                     <?php if($meta['current_page'] < $meta['last_page']): ?>
                                     <a href="<?= getPaginationUrl($meta['current_page'] + 1, $currentParams) ?>" class="min-h-10 min-w-10 py-2 px-3 inline-flex justify-center items-center gap-x-1.5 text-sm first:rounded-s-lg last:rounded-e-lg border border-gray-300 text-gray-700 hover:bg-red-50 hover:border-red-300 focus:outline-hidden focus:bg-red-50 transition-colors" aria-label="Next">
                                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                           <path d="m9 18 6-6-6-6"></path>
                                        </svg>
                                     </a>
                                     <?php else: ?>
                                     <span class="min-h-10 min-w-10 py-2 px-3 inline-flex justify-center items-center gap-x-1.5 text-sm first:rounded-s-lg last:rounded-e-lg border border-gray-300 text-gray-400 cursor-not-allowed">
                                        <svg class="shrink-0 size-4" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                           <path d="m9 18 6-6-6-6"></path>
                                        </svg>
                                     </span>
                                     <?php endif; ?>
                                  </div>
                               </nav>
                            </div>
                            <?php endif; ?>

                         <?php else: ?>
                            <div class="col-span-1 md:col-span-2 xl:col-span-3 text-center py-16">
                               <div class="text-gray-400 mb-6">
                                  <svg class="w-24 h-24 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                  </svg>
                               </div>
                               <p class="text-gray-500 text-xl font-medium mb-2">Nuk u gjet asnjë makinë</p>
                               <p class="text-gray-400 mb-6">Provoni të modifikoni filterat e kërkimit</p>
                               <a href="search.php" class="inline-flex items-center px-6 py-3 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition-colors duration-200">
                                  <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                  </svg>
                                  Fshi Filterat
                               </a>
                            </div>
                         <?php endif; ?>      
                      </div>
                   </div>
                </div>
            </div>
         </section>
         <?php include_once('./components/footer.php') ?> 
      </main>

      <script>
         $(document).ready(function() {
     
            $('select').niceSelect();
            
            $('.nice-select .list').addClass('max-h-64 overflow-y-auto');

            const selectedBrand = $('#brand').val();
            const selectedModel = '<?= $model ?>';
            
            if (selectedBrand) {
               loadModels(selectedBrand, selectedModel);
            }
            
            $('#brand').on('change', function() {
               const brandId = $(this).val();
               resetDropdown('#model', 'Zgjidh Modelin', true);
               
               if (brandId) {
                  loadModels(brandId);
               }
            });

            $('#from_year, #to_year').on('change', validateYearDropdowns);
            $('#from_price, #to_price').on('change', validatePriceDropdowns);
            $('#from_km, #to_km').on('change', validateKmDropdowns);
            
            validateYearDropdowns();
            validatePriceDropdowns();
            validateKmDropdowns();
         });

         function resetDropdown(selector, placeholder, disabled = false) {
            const $dropdown = $(selector);
            $dropdown.empty().append(`<option value="">${placeholder}</option>`);
            $dropdown.prop('disabled', disabled);
            $dropdown.niceSelect('update');
         }

         function showLoadingOption(selector, message) {
            const $dropdown = $(selector);
            $dropdown.empty().append(`<option value="" class="loading-text">${message}</option>`);
            $dropdown.niceSelect('update');
         }

         function loadModels(brandId, preselectedModel = null) {
            showLoadingOption('#model', '🔄 Duke ngarkuar modelet...');
            
            $.ajax({
               url: 'get_models.php',
               type: 'GET',
               data: { brand: brandId },
               dataType: 'json',
               timeout: 10000,
               success: function(response) {
                  if (response.success && response.data && Array.isArray(response.data)) {
                     const $modelSelect = $('#model');
                     $modelSelect.empty().append('<option value="">Zgjidh Modelin</option>');
                     
                     response.data.forEach(function(model) {
                        const isSelected = preselectedModel && model === preselectedModel ? 'selected' : '';
                        $modelSelect.append(`<option value="${model}" ${isSelected}>${model}</option>`);
                     });
                     
                     $modelSelect.prop('disabled', false);
                     $modelSelect.niceSelect('update');
                  } else {
                     handleError('#model', 'Gabim në ngarkimin e modeleve');
                  }
               },
               error: function(xhr, status, error) {
                  handleError('#model', 'Gabim në lidhje për modelet');
               }
            });
         }

         function handleError(selector, message) {
            const $dropdown = $(selector);
            $dropdown.empty().append(`<option value="">${message}</option>`);
            $dropdown.prop('disabled', true);
            $dropdown.niceSelect('update');
         }

         function validateYearDropdowns() {
            const fromYear = parseInt($('#from_year').val()) || 0;
            const toYear = parseInt($('#to_year').val()) || 0;
            
            $('#to_year option').each(function() {
               const optionYear = parseInt($(this).val()) || 0;
               if (optionYear > 0) {
                  const shouldDisable = fromYear > 0 && optionYear < fromYear;
                  $(this).prop('disabled', shouldDisable);
                  if (shouldDisable && $(this).is(':selected')) {
                     $('#to_year').val('');
                  }
               }
            });
            
            $('#from_year option').each(function() {
               const optionYear = parseInt($(this).val()) || 0;
               if (optionYear > 0) {
                  const shouldDisable = toYear > 0 && optionYear > toYear;
                  $(this).prop('disabled', shouldDisable);
                  if (shouldDisable && $(this).is(':selected')) {
                     $('#from_year').val('');
                  }
               }
            });
            
            $('#from_year, #to_year').niceSelect('update');
         }

         function validatePriceDropdowns() {
            const fromPrice = parseInt($('#from_price').val()) || 0;
            const toPrice = parseInt($('#to_price').val()) || 0;
            
            $('#to_price option').each(function() {
               const optionPrice = parseInt($(this).val()) || 0;
               if (optionPrice > 0) {
                  const shouldDisable = fromPrice > 0 && optionPrice < fromPrice;
                  $(this).prop('disabled', shouldDisable);
                  if (shouldDisable && $(this).is(':selected')) {
                     $('#to_price').val('');
                  }
               }
            });
            
            $('#from_price option').each(function() {
               const optionPrice = parseInt($(this).val()) || 0;
               if (optionPrice > 0) {
                  const shouldDisable = toPrice > 0 && optionPrice > toPrice;
                  $(this).prop('disabled', shouldDisable);
                  if (shouldDisable && $(this).is(':selected')) {
                     $('#from_price').val('');
                  }
               }
            });
            
            $('#from_price, #to_price').niceSelect('update');
         }

         function validateKmDropdowns() {
            const fromKm = parseInt($('#from_km').val()) || 0;
            const toKm = parseInt($('#to_km').val()) || 0;
            
            $('#to_km option').each(function() {
               const optionKm = parseInt($(this).val()) || 0;
               if (optionKm >= 0) {
                  const shouldDisable = fromKm > 0 && optionKm < fromKm && optionKm > 0;
                  $(this).prop('disabled', shouldDisable);
                  if (shouldDisable && $(this).is(':selected')) {
                     $('#to_km').val('');
                  }
               }
            });
            
            $('#from_km option').each(function() {
               const optionKm = parseInt($(this).val()) || 0;
               if (optionKm >= 0) {
                  const shouldDisable = toKm > 0 && optionKm > toKm;
                  $(this).prop('disabled', shouldDisable);
                  if (shouldDisable && $(this).is(':selected')) {
                     $('#from_km').val('');
                  }
               }
            });
            
            $('#from_km, #to_km').niceSelect('update');
         }
      </script>

      <?php if (!empty($_GET)): ?>
      <script>
          window.onload = function() {
              if (window.innerWidth < 768) {
                  document.getElementById("results")?.scrollIntoView({behavior: "smooth"});
              }
          }
      </script>
      <?php endif; ?>

   </body>
</html>