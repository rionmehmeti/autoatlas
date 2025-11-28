<?php
// --- 1. Get search parameters from URL ---
$brand      = isset($_GET['brand']) ? $_GET['brand'] : null;
$model      = isset($_GET['model']) ? $_GET['model'] : null;
$engine     = isset($_GET['engine']) ? $_GET['engine'] : null;
$fuel       = isset($_GET['fuel']) ? $_GET['fuel'] : null; // Added fuel filter
$from_year  = isset($_GET['from_year']) ? $_GET['from_year'] : null;
$to_year    = isset($_GET['to_year']) ? $_GET['to_year'] : null;
$from_km    = isset($_GET['from_km']) ? $_GET['from_km'] : null;
$to_km      = isset($_GET['to_km']) ? $_GET['to_km'] : null;
$from_price = isset($_GET['from_price']) ? $_GET['from_price'] : null;
$to_price   = isset($_GET['to_price']) ? $_GET['to_price'] : null;
$engine_cc  = isset($_GET['engine_cc']) ? $_GET['engine_cc'] : null;
$page       = isset($_GET['page']) ? (int)$_GET['page'] : 1;

// --- 2. Map form parameters to API parameters ---
$api_params = [];

if ($brand)      $api_params['manufacturer'] = $brand;
if ($model)      $api_params['model'] = $model;
if ($fuel)       $api_params['fuel'] = $fuel; // Added fuel to API params
if ($from_year)  $api_params['year_from'] = (int)$from_year;
if ($to_year)    $api_params['year_to'] = (int)$to_year;
if ($from_price) $api_params['price_from'] = (float)$from_price;
if ($to_price)   $api_params['price_to'] = (float)$to_price;
if ($from_km)    $api_params['km_from'] = (int)$from_km;
if ($to_km)      $api_params['km_to'] = (int)$to_km;

// Engine mapping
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

// Optional defaults
$api_params['per_page'] = 30;
$api_params['page'] = $page;

// --- 3. Make API request ---
$api_url = "https://encar-api.site/api/v1/cars?" . http_build_query($api_params);

$ch = curl_init($api_url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "X-API-Key: GOX1d71pmEdydRctioXunqWsKSODNftB"
]);

$response = curl_exec($ch);

if(curl_errno($ch)) {
    $cars = [];
    $meta = null;
} else {
    $data = json_decode($response, true);
    $cars = $data;
    $meta = isset($data['meta']) ? $data['meta'] : null;
}

curl_close($ch);

// Function to generate pagination URL
function getPaginationUrl($targetPage, $currentParams) {
    $params = $currentParams;
    $params['page'] = $targetPage;
    return 'search.php?' . http_build_query(array_filter($params));
}

// Get current parameters for pagination links
$currentParams = [
    'brand' => $brand,
    'model' => $model,
    'engine' => $engine,
    'fuel' => $fuel, // Added fuel to pagination params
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
   </head>
   <body class="bg-gray-100">
      <main>
         <?php include_once('./components/header.php') ?> 
         <h1 class="text-3xl font-bold text-center my-0 md:my-4 mt-32 md:mt-48">Rezultatet e kerkimit</h1>
         
         <?php if($meta): ?>
         <div class="text-center text-gray-600 ">
            <p> <?= number_format($meta['total']) ?> rezultate</p>
         </div>
         <?php endif; ?>

         <section class="p-5 md:p-0">
            <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-7 my-8 md:my-24 md:gap-5">
               <div class="col-span-2 bg-white shadow-xl rounded-2xl p-5 self-start">
                  <h3 class="font-semibold text-xl">Filterat e Kerkimit</h3>
                  <form action="search.php" method="GET" class="grid grid-cols-1 gap-1 md:gap-2 mt-3">
                     <!-- Brand Selection -->
                     <div>
                        <label for="brand" class="font-semibold">Marka</label> 
                        <select class="w-full mt-1 max-h-64" id="brand" name="brand">
                           <option value="">Zgjidh Marken</option>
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
                        <label for="model" class="font-semibold">Modeli</label> 
                        <select class="w-full mt-1" id="model" name="model">
                           <option value="">Zgjidh Modelin</option>
                        </select>
                     </div>

                     <!-- Engine Selection -->
                     <div>
                        <label for="engine" class="font-semibold">Motorri (cc)</label> 
                        <select class="w-full mt-1" id="engine" name="engine">
                           <option value="">Te gjitha</option>
                           <option value="less_1000" <?= ($engine == 'less_1000') ? 'selected' : '' ?>>Me pak se 1000cc</option>
                           <option value="1000_1499" <?= ($engine == '1000_1499') ? 'selected' : '' ?>>1000 - 1499cc</option>
                           <option value="1500_2000" <?= ($engine == '1500_2000') ? 'selected' : '' ?>>1500 - 2000cc</option>
                           <option value="2001_2499" <?= ($engine == '2001_2499') ? 'selected' : '' ?>>2001 - 2499cc</option>
                           <option value="2500_2999" <?= ($engine == '2500_2999') ? 'selected' : '' ?>>2500 - 2999cc</option>
                           <option value="more_3000" <?= ($engine == 'more_3000') ? 'selected' : '' ?>>3000cc+</option>
                        </select>
                     </div>

                     <!-- Fuel Selection -->
                     <div>
                        <label for="fuel" class="font-semibold">Lloji i Karburantit</label> 
                        <select class="w-full mt-1" id="fuel" name="fuel">
                           <option value="">Te gjitha</option>
                           <option value="gasoline" <?= ($fuel == 'gasoline') ? 'selected' : '' ?>>Benzinë</option>
                           <option value="diesel" <?= ($fuel == 'diesel') ? 'selected' : '' ?>>Dizel</option>
                           <option value="gas" <?= ($fuel == 'gas') ? 'selected' : '' ?>>Gaz</option>
                           <option value="hybrid" <?= ($fuel == 'hybrid') ? 'selected' : '' ?>>Hibrid</option>
                           <option value="electric" <?= ($fuel == 'electric') ? 'selected' : '' ?>>Elektrik</option>
                        </select>
                     </div>

                     <!-- Year Range -->
                     <div>
                        <label for="from_year" class="font-semibold">Viti nga</label> 
                        <select class="w-full mt-1" id="from_year" name="from_year">
                           <option value="">Viti nga</option>
                           <?php for($y=2015;$y<=2025;$y++): ?>
                              <option value="<?= $y ?>" <?= ($from_year == $y) ? 'selected' : '' ?>><?= $y ?></option>
                           <?php endfor; ?>
                        </select>
                     </div>
                     <div>
                        <label for="to_year" class="font-semibold">Viti deri</label> 
                        <select class="w-full mt-1" id="to_year" name="to_year">
                           <option value="">Viti deri</option>
                           <?php for($y=2015;$y<=2025;$y++): ?>
                              <option value="<?= $y ?>" <?= ($to_year == $y) ? 'selected' : '' ?>><?= $y ?></option>
                           <?php endfor; ?>
                        </select>
                     </div>

                     <!-- KM Range -->
                     <div>
                        <label for="from_km" class="font-semibold">KM nga</label> 
                        <select class="w-full mt-1" id="from_km" name="from_km">
                           <option value="">KM nga</option>
                           <?php
                           $kmRanges = [0, 10000, 20000, 30000, 50000, 75000, 100000, 150000, 200000, 250000, 300000];
                           foreach($kmRanges as $km): ?>
                              <option value="<?= $km ?>" <?= ($from_km == $km) ? 'selected' : '' ?>><?= number_format($km) ?> KM</option>
                           <?php endforeach; ?>
                        </select>
                     </div>
                     <div>
                        <label for="to_km" class="font-semibold">KM deri</label> 
                        <select class="w-full mt-1" id="to_km" name="to_km">
                           <option value="">KM deri</option>
                           <?php foreach($kmRanges as $km): ?>
                              <option value="<?= $km ?>" <?= ($to_km == $km) ? 'selected' : '' ?>><?= number_format($km) ?> KM</option>
                           <?php endforeach; ?>
                        </select>
                     </div>

                     <!-- Price Range -->
                     <div>
                        <label for="from_price" class="font-semibold">Cmimi nga</label> 
                        <select class="w-full mt-1" id="from_price" name="from_price">
                           <option value="">Cmimi nga</option>
                           <?php
                              $priceRanges = [5000, 10000, 15000, 20000, 25000, 30000, 35000, 40000, 50000, 60000, 70000, 80000, 90000, 100000];
                              foreach($priceRanges as $price): ?>
                                 <option value="<?= $price ?>" <?= ($from_price == $price) ? 'selected' : '' ?>><?= number_format($price) ?> €</option>
                           <?php endforeach; ?>
                        </select>
                     </div>
                     <div>
                        <label for="to_price" class="font-semibold">Cmimi deri</label> 
                        <select class="w-full mt-1" id="to_price" name="to_price">
                           <option value="">Cmimi deri</option>
                           <?php foreach($priceRanges as $price): ?>
                              <option value="<?= $price ?>" <?= ($to_price == $price) ? 'selected' : '' ?>><?= number_format($price) ?> €</option>
                           <?php endforeach; ?>
                        </select>
                     </div>

                     <!-- Search Button -->
                     <div class="w-full sm:col-span-2 md:col-span-1">
                        <button type="submit" class="mt-1 py-2.5 px-4 w-full inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-red-700 text-white hover:bg-red-800 focus:outline-hidden focus:bg-red-800 disabled:opacity-50 disabled:pointer-events-none">
                           <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                              <path d="m21 21-4.34-4.34"/>
                              <circle cx="11" cy="11" r="8"/>
                           </svg>
                           Kerko 
                        </button>
                     </div>
                  </form>
               </div>

               <!-- Results Section -->
               <div class="col-span-5 mt-5 md:mt-0 flex flex-col gap-3" id="results">
                    <?php if(!empty($cars['data'])): ?>
                        <?php foreach($cars['data'] as $car): ?>
                        <a href="vehicle.php?id=<?= $car['car_id'] ?>" >
                            <div class="grid grid-cols-3 grid-rows-3 bg-white p-3 rounded-2xl shadow-md text-center gap-2 md:gap-0">
                                <div class="col-span-4 md:col-span-1 col-span-1 row-span-3"> 
                                    <img class="rounded-xl h-full w-full aspect-video object-cover" src="<?= $car['images'][0] ?>" alt="<?= $car['manufacturer_name'] . ' ' . $car['model_name'] . ' ' . $car['badge'] ?>"> 
                                </div>
                                <h1 class="tracking-tight text-left col-span-3 md:col-span-2 flex items-center md:pl-5 text-2xl md:text-3xl font-extrabold">
                                    <?= $car['manufacturer_name'] . ' ' . $car['model_name'] . ' ' . $car['badge'] ?>
                                </h1>
                                <div class="flex items-center pl-0 md:pl-5 row-span-2 col-start-1 col-end-3 md:col-start-auto md:col-end-auto">
                                    <div class="text-left flex flex-col justify-between w-full text-gray-600">
                                    <div class="flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M8 2v4"/>
                                            <path d="M16 2v4"/>
                                            <rect width="18" height="18" x="3" y="4" rx="2"/>
                                            <path d="M3 10h18"/>
                                            <path d="M8 14h.01"/>
                                            <path d="M12 14h.01"/>
                                            <path d="M16 14h.01"/>
                                            <path d="M8 18h.01"/>
                                            <path d="M12 18h.01"/>
                                            <path d="M16 18h.01"/>
                                        </svg>
                                        <div class="font-semibold"> <?= $car['year'] ?> </div>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M15.6 2.7a10 10 0 1 0 5.7 5.7"/>
                                            <circle cx="12" cy="12" r="2"/>
                                            <path d="M13.4 10.6 19 5"/>
                                        </svg>
                                        <div class="font-semibold"><?= number_format($car['km']) ?> KM </div>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <line x1="3" x2="15" y1="22" y2="22"/>
                                            <line x1="4" x2="14" y1="9" y2="9"/>
                                            <path d="M14 22V4a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v18"/>
                                            <path d="M14 13h2a2 2 0 0 1 2 2v2a2 2 0 0 0 2 2a2 2 0 0 0 2-2V9.83a2 2 0 0 0-.59-1.42L18 5"/>
                                        </svg>
                                       <div class="font-semibold"> 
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
                                    </div>
                                    </div>
                                </div>
                                <div class=" flex flex-col justify-center items-end row-span-2 col-start-3 col-end-4 md:col-start-auto md:col-end-auto">
                                    <h3 class="text-2xl md:text-3xl font-extrabold tracking-tighter"><?= number_format($car['price_eur_with_fee'], 0, '.', ',') ?> &euro;</h3>
                                    <p class="-mt-2 md:-mt-1 text-sm">Deri ne Durres</p>
                                </div>
                            </div>
                        </a>
                        <?php endforeach; ?>

                        <!-- Pagination -->
                        <?php if($meta && $meta['last_page'] > 1): ?>
                        <nav class="flex items-center justify-center mt-8" aria-label="Pagination">
                            <div class="flex items-center -space-x-px">
                                <!-- Previous Button -->
                                <?php if($meta['current_page'] > 1): ?>
                                <a href="<?= getPaginationUrl($meta['current_page'] - 1, $currentParams) ?>" class="min-h-9.5 min-w-9.5 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm first:rounded-s-lg last:rounded-e-lg border border-gray-200 text-gray-800 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100" aria-label="Previous">
                                    <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m15 18-6-6 6-6"></path>
                                    </svg>
                                </a>
                                <?php else: ?>
                                <span class="min-h-9.5 min-w-9.5 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm first:rounded-s-lg last:rounded-e-lg border border-gray-200 text-gray-400 cursor-not-allowed">
                                    <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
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
                                
                                // Show first page if we're not showing it
                                if($startPage > 1): ?>
                                    <a href="<?= getPaginationUrl(1, $currentParams) ?>" class="min-h-9.5 min-w-9.5 flex justify-center items-center border border-gray-200 text-gray-800 hover:bg-gray-100 py-2 px-3 text-sm focus:outline-hidden focus:bg-gray-100">1</a>
                                    <?php if($startPage > 2): ?>
                                        <span class="min-h-9.5 min-w-9.5 flex justify-center items-center border border-gray-200 text-gray-400 py-2 px-3 text-sm">...</span>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <?php for($p = $startPage; $p <= $endPage; $p++): ?>
                                    <?php if($p == $currentPage): ?>
                                        <span class="min-h-9.5 min-w-9.5 flex justify-center items-center bg-red-600 text-white border border-red-600 py-2 px-3 text-sm font-medium" aria-current="page"><?= $p ?></span>
                                    <?php else: ?>
                                        <a href="<?= getPaginationUrl($p, $currentParams) ?>" class="min-h-9.5 min-w-9.5 flex justify-center items-center border border-gray-200 text-gray-800 hover:bg-gray-100 py-2 px-3 text-sm focus:outline-hidden focus:bg-gray-100"><?= $p ?></a>
                                    <?php endif; ?>
                                <?php endfor; ?>

                                <!-- Show last page if we're not showing it -->
                                <?php if($endPage < $lastPage): ?>
                                    <?php if($endPage < $lastPage - 1): ?>
                                        <span class="min-h-9.5 min-w-9.5 flex justify-center items-center border border-gray-200 text-gray-400 py-2 px-3 text-sm">...</span>
                                    <?php endif; ?>
                                    <a href="<?= getPaginationUrl($lastPage, $currentParams) ?>" class="min-h-9.5 min-w-9.5 flex justify-center items-center border border-gray-200 text-gray-800 hover:bg-gray-100 py-2 px-3 text-sm focus:outline-hidden focus:bg-gray-100"><?= $lastPage ?></a>
                                <?php endif; ?>

                                <!-- Next Button -->
                                <?php if($meta['current_page'] < $meta['last_page']): ?>
                                <a href="<?= getPaginationUrl($meta['current_page'] + 1, $currentParams) ?>" class="min-h-9.5 min-w-9.5 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm first:rounded-s-lg last:rounded-e-lg border border-gray-200 text-gray-800 hover:bg-gray-100 focus:outline-hidden focus:bg-gray-100" aria-label="Next">
                                    <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m9 18 6-6-6-6"></path>
                                    </svg>
                                </a>
                                <?php else: ?>
                                <span class="min-h-9.5 min-w-9.5 py-2 px-2.5 inline-flex justify-center items-center gap-x-1.5 text-sm first:rounded-s-lg last:rounded-e-lg border border-gray-200 text-gray-400 cursor-not-allowed">
                                    <svg class="shrink-0 size-3.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m9 18 6-6-6-6"></path>
                                    </svg>
                                </span>
                                <?php endif; ?>
                            </div>
                        </nav>
                        <?php endif; ?>

                    <?php else: ?>
                        <p class="text-center text-gray-500 mt-5">Nuk u gjet asnjë makinë me këto kritere.</p>
                    <?php endif; ?>      
               </div>
            </div>
         </section>
         <?php include_once('./components/footer.php') ?> 
      </main>
      <script>
         $(document).ready(function() {
            // Initialize nice select
            $('select').niceSelect();
            
            $('.list').addClass('max-h-64 w-full').css('overflow-y', 'auto');
            $('.nice-select .list')
               .addClass('max-h-64 w-full')
               .css('overflow-y', 'auto');

            // Auto-populate models on page load if brand is already selected
            const selectedBrand = $('#brand').val();
            const selectedModel = '<?= $model ?>'; // Get the selected model from PHP
            
            if (selectedBrand) {
               loadModels(selectedBrand, $('#brand').find('option:selected').text(), selectedModel);
            }
            
            // Handle brand selection change
            $('#brand').on('change', function() {
               const brandId = $(this).val();
               const brandText = $(this).find('option:selected').text();

               resetDropdown('#model', 'Zgjidh Modelin', true);
               $('.list').addClass('max-h-64 w-full').css('overflow-y', 'auto');
               
               if (brandId) {
                     loadModels(brandId, brandText);
                     $('.list').addClass('max-h-64 w-full').css('overflow-y', 'auto');
               } else {
                     // Disable dropdowns if no brand is selected
                     $('#model').prop('disabled', true).niceSelect('update');
               }
            });

            // Initialize validation functions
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

         function loadModels(brandId, brandText, preselectedModel = null) {
            showLoadingOption('#model', '🔄 Duke ngarkuar modelet...');
            
            $.ajax({
               url: 'get_models.php',
               type: 'GET',
               data: { brand: brandId },
               dataType: 'json',
               timeout: 10000,
               success: function(response) {
                     console.log('Models Response:', response); 
                     
                     if (response.success && response.data && Array.isArray(response.data)) {
                        const $modelSelect = $('#model');
                        $modelSelect.empty().append('<option value="">Zgjidh Modelin</option>');
                        
                        // Add models to dropdown
                        response.data.forEach(function(model) {
                           const isSelected = preselectedModel && model === preselectedModel ? 'selected' : '';
                           $modelSelect.append(`<option value="${model}" ${isSelected}>${model}</option>`);
                        });
                        
                        $modelSelect.prop('disabled', false);
                        $modelSelect.niceSelect('update');
                        
                        // Update the styling after loading
                        $('.list').addClass('max-h-64 w-full').css('overflow-y', 'auto');
                     } else {
                        console.error('Invalid models response:', response);
                        handleError('#model', 'Gabim në ngarkimin e modeleve');
                     }
               },
               error: function(xhr, status, error) {
                     console.error('Models API Error:', {
                        status: status,
                        error: error,
                        responseText: xhr.responseText,
                        statusCode: xhr.status
                     });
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
            
            // Update to_year options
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
            
            // Update from_year options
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
            
            // Refresh dropdowns
            $('#from_year, #to_year').niceSelect('update');
         }

         function validatePriceDropdowns() {
            const fromPrice = parseInt($('#from_price').val()) || 0;
            const toPrice = parseInt($('#to_price').val()) || 0;
            
            // Update to_price options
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
            
            // Update from_price options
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
            
            // Refresh dropdowns
            $('#from_price, #to_price').niceSelect('update');
         }

         function validateKmDropdowns() {
            const fromKm = parseInt($('#from_km').val()) || 0;
            const toKm = parseInt($('#to_km').val()) || 0;
            
            // Update to_km options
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
            
            // Update from_km options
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
            
            // Refresh dropdowns
            $('#from_km, #to_km').niceSelect('update');
         }


      </script>
        <?php if (!empty($_GET)): ?>
            <script>
                window.onload = function() {
                    if (window.innerWidth < 787) {
                        document.getElementById("results")?.scrollIntoView({behavior: "smooth"});
                    }
                }
            </script>
        <?php endif; ?>

   </body>
</html>