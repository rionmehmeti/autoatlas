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
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Inter', sans-serif;
            background: #0a0a0a;
            color: #ffffff;
            overflow-x: hidden;
        }

        /* Custom Gold Colors */
        .bg-gold-500 { background-color: #d4af37; }
        .text-gold-500 { color: #d4af37; }
        .text-gold-400 { color: #e5c158; }
        .border-gold-500 { border-color: #d4af37; }
        .bg-dark-900 { background-color: #0a0a0a; }
        .bg-dark-800 { background-color: #1a1a1a; }

        /* Header Spacing */
        .main-content {
            margin-top: 100px;
            padding: 0 1rem;
        }

        /* Page Header */
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
            animation: fadeInUp 0.8s ease-out;
        }

        .page-title {
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 900;
            color: #d4af37;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }

        .page-divider {
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, transparent, #d4af37, transparent);
            margin: 0 auto 1rem;
            border-radius: 2px;
        }

        .results-count {
            font-size: 1.125rem;
            color: rgba(255,255,255,0.7);
            font-weight: 500;
        }

        .results-count span {
            color: #d4af37;
            font-weight: 700;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Search Container */
        .search-container {
            background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 24px;
            padding: 2.5rem 2rem;
            margin-bottom: 3rem;
            box-shadow: 
                0 20px 60px rgba(0,0,0,0.6),
                0 0 60px rgba(212, 175, 55, 0.1);
            position: relative;
            overflow: visible;
            animation: fadeInUp 0.8s ease-out 0.2s both;
            z-index: 100;
        }

        .search-container::before {
            content: '';
            position: absolute;
            inset: -2px;
            background: linear-gradient(45deg, #d4af37, transparent, #d4af37, transparent, #d4af37);
            background-size: 400% 400%;
            border-radius: 24px;
            z-index: -1;
            opacity: 0;
            transition: opacity 0.4s;
            animation: gradientShift 10s ease infinite;
        }

        .search-container:hover::before {
            opacity: 0.4;
        }

        @keyframes gradientShift {
            0%, 100% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
        }

        .search-header {
            text-align: center;
            margin-bottom: 2rem;
        }

        .search-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #d4af37;
            margin-bottom: 0.5rem;
        }

        .search-subtitle {
            color: rgba(255,255,255,0.6);
            font-size: 0.95rem;
        }

        /* Form Styling */
        label {
            display: block;
            color: #d4af37;
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        /* Form wrapper needs to handle overflow */
        .search-container form {
            position: relative;
            z-index: 10;
        }

        .search-container form > div {
            position: relative;
            z-index: auto;
        }

        .nice-select {
            background: rgba(26, 26, 26, 0.8);
            border: 1.5px solid rgba(212, 175, 55, 0.25);
            border-radius: 12px;
            color: #fff;
            height: 48px;
            line-height: 46px;
            padding: 0 1rem;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.3);
            width: 100%;
            position: relative;
        }

        .nice-select:hover,
        .nice-select:focus {
            border-color: #d4af37;
            background: rgba(26, 26, 26, 0.95);
            box-shadow: 0 0 25px rgba(212, 175, 55, 0.25);
            transform: translateY(-2px);
        }

        .nice-select.open {
            border-color: #d4af37;
            z-index: 9999;
        }

        .nice-select .list {
            background: #1a1a1a;
            border: 1.5px solid rgba(212, 175, 55, 0.3);
            border-radius: 12px;
            box-shadow: 0 15px 50px rgba(0,0,0,0.7);
            max-height: 16rem;
            overflow-y: auto;
            z-index: 10000;
        }

        .nice-select .option {
            color: rgba(255,255,255,0.8);
            padding: 0.3em 0.9rem;
            transition: all 0.2s;
        }

        .nice-select .option:hover {
            background: rgba(212, 175, 55, 0.15);
            color: #d4af37;
            padding-left: 1.25rem;
        }

        .nice-select .option.selected {
            background: rgba(212, 175, 55, 0.2);
            color: #d4af37;
            font-weight: 600;
        }

        .nice-select:after {
            border-color: #d4af37;
        }

        /* Premium Button */
        .btn-premium {
            background: linear-gradient(135deg, #d4af37 0%, #f6e2b3 50%, #d4af37 100%);
            background-size: 200% auto;
            color: #000;
            font-weight: 700;
            padding: 0.75rem 2rem;
            border-radius: 12px;
            border: none;
            transition: all 0.4s ease;
            box-shadow: 0 6px 25px rgba(212, 175, 55, 0.4);
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85rem;
            width: 100%;
            height: 48px;
        }

        .btn-premium:hover {
            background-position: right center;
            transform: translateY(-3px);
            box-shadow: 0 10px 35px rgba(212, 175, 55, 0.6);
        }

        .btn-reset {
            background: rgba(239, 68, 68, 0.2);
            border: 1.5px solid rgba(239, 68, 68, 0.4);
            color: #ef4444;
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 12px;
            transition: all 0.3s ease;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.85rem;
            width: 100%;
            height: 48px;
        }

        .btn-reset:hover {
            background: rgba(239, 68, 68, 0.3);
            border-color: #ef4444;
            transform: translateY(-2px);
        }

        /* Results Grid */
        .results-section {
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }

        .car-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .car-card {
            background: linear-gradient(135deg, rgba(26, 26, 26, 0.9) 0%, rgba(13, 13, 13, 0.9) 100%);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 20px;
            overflow: hidden;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            position: relative;
        }

        .car-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at top right, rgba(212, 175, 55, 0.1), transparent 70%);
            opacity: 0;
            transition: opacity 0.5s;
            pointer-events: none;
        }

        .car-card:hover {
            transform: translateY(-10px);
            border-color: rgba(212, 175, 55, 0.6);
            box-shadow: 0 20px 60px rgba(0,0,0,0.5), 0 0 50px rgba(212, 175, 55, 0.2);
        }

        .car-card:hover::before {
            opacity: 1;
        }

        .car-image {
            position: relative;
            width: 100%;
            aspect-ratio: 16/10;
            overflow: hidden;
            background: #0d0d0d;
        }

        .car-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s ease;
        }

        .car-card:hover .car-image img {
            transform: scale(1.1);
        }

        .car-content {
            padding: 1.75rem 1.5rem;
        }

        .car-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 1.25rem;
            line-height: 1.3;
            min-height: 3.25rem;
            transition: color 0.3s;
        }

        .car-card:hover .car-title {
            color: #d4af37;
        }

        .car-specs {
            display: flex;
            flex-direction: column;
            gap: 0.875rem;
            margin-bottom: 1.25rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
        }

        .spec-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: rgba(255,255,255,0.8);
            font-size: 0.95rem;
        }

        .spec-icon {
            width: 20px;
            height: 20px;
            color: #d4af37;
            flex-shrink: 0;
        }

        .car-price {
            display: flex;
            flex-direction: column;
            gap: 0.25rem;
        }

        .price-amount {
            font-size: 1.75rem;
            font-weight: 900;
            color: #d4af37;
            letter-spacing: -0.02em;
        }

        .price-note {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.5);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }

        .empty-icon {
            width: 120px;
            height: 120px;
            margin: 0 auto 2rem;
            color: rgba(212, 175, 55, 0.3);
        }

        .empty-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: rgba(255,255,255,0.9);
            margin-bottom: 0.75rem;
        }

        .empty-subtitle {
            font-size: 1.125rem;
            color: rgba(255,255,255,0.5);
            margin-bottom: 2rem;
        }

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
            padding: 2rem 0;
            flex-wrap: wrap;
        }

        .page-btn {
            min-width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(26, 26, 26, 0.8);
            border: 1.5px solid rgba(212, 175, 55, 0.25);
            border-radius: 12px;
            color: rgba(255,255,255,0.8);
            font-weight: 600;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
        }

        .page-btn:hover:not(.disabled):not(.active) {
            border-color: #d4af37;
            background: rgba(26, 26, 26, 0.95);
            color: #d4af37;
            transform: translateY(-2px);
        }

        .page-btn.active {
            background: linear-gradient(135deg, #d4af37 0%, #f6e2b3 100%);
            border-color: #d4af37;
            color: #000;
            font-weight: 800;
        }

        .page-btn.disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }

        .page-dots {
            color: rgba(255,255,255,0.4);
            padding: 0 0.5rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-content {
                margin-top: 80px;
            }

            .search-container {
                padding: 2rem 1.5rem;
            }

            .car-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .page-title {
                font-size: 1.75rem;
            }
        }

        @media (max-width: 480px) {
            .search-container {
                padding: 1.5rem 1rem;
            }

            .car-content {
                padding: 1.5rem 1.25rem;
            }
        }
    </style>
</head>
<body>
    <main>
        <?php include_once('./components/header.php') ?> 
       
        <div class="main-content">
            <div style="max-width: 1400px; margin: 0 auto;">
                <!-- Page Header -->
                <div class="page-header">
                    <h1 class="page-title">Rezultatet e Kërkimit</h1>
                    <div class="page-divider"></div>
                    <?php if($meta && isset($meta['total'])): ?>
                    <p class="results-count">
                        U gjetën <span><?= number_format($meta['total']) ?></span> rezultate
                    </p>
                    <?php endif; ?>
                </div>

                <!-- Search Filters -->
                <div class="search-container">
                    <div class="search-header">
                        <h2 class="search-title">Filtrat e Kërkimit</h2>
                        <p class="search-subtitle">Përdor filtrat për të rafinuar rezultatet</p>
                    </div>

                    <form action="search.php" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
                        <div>
                            <label for="brand">Marka</label>
                            <select id="brand" name="brand">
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

                        <div>
                            <label for="model">Modeli</label>
                            <select id="model" name="model">
                                <option value="">Zgjidh Modelin</option>
                            </select>
                        </div>

                        <div>
                            <label for="engine">Motorri (cc)</label>
                            <select id="engine" name="engine">
                                <option value="">Të gjitha</option>
                                <option value="less_1000" <?= ($engine == 'less_1000') ? 'selected' : '' ?>>< 1000cc</option>
                                <option value="1000_1499" <?= ($engine == '1000_1499') ? 'selected' : '' ?>>1000 - 1499cc</option>
                                <option value="1500_2000" <?= ($engine == '1500_2000') ? 'selected' : '' ?>>1500 - 2000cc</option>
                                <option value="2001_2499" <?= ($engine == '2001_2499') ? 'selected' : '' ?>>2001 - 2499cc</option>
                                <option value="2500_2999" <?= ($engine == '2500_2999') ? 'selected' : '' ?>>2500 - 2999cc</option>
                                <option value="more_3000" <?= ($engine == 'more_3000') ? 'selected' : '' ?>>3000cc+</option>
                            </select>
                        </div>

                        <div>
                            <label for="fuel">Karburanti</label>
                            <select id="fuel" name="fuel">
                                <option value="">Të gjitha</option>
                                <option value="gasoline" <?= ($fuel == 'gasoline') ? 'selected' : '' ?>>Benzinë</option>
                                <option value="diesel" <?= ($fuel == 'diesel') ? 'selected' : '' ?>>Dizel</option>
                                <option value="gas" <?= ($fuel == 'gas') ? 'selected' : '' ?>>Gaz</option>
                                <option value="hybrid" <?= ($fuel == 'hybrid') ? 'selected' : '' ?>>Hibrid</option>
                                <option value="electric" <?= ($fuel == 'electric') ? 'selected' : '' ?>>Elektrik</option>
                            </select>
                        </div>

                        <div>
                            <label for="from_year">Viti nga</label>
                            <select id="from_year" name="from_year">
                                <option value="">Viti nga</option>
                                <?php for($y=2015;$y<=2025;$y++): ?>
                                    <option value="<?= $y ?>" <?= ($from_year == $y) ? 'selected' : '' ?>><?= $y ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div>
                            <label for="to_year">Viti deri</label>
                            <select id="to_year" name="to_year">
                                <option value="">Viti deri</option>
                                <?php for($y=2015;$y<=2025;$y++): ?>
                                    <option value="<?= $y ?>" <?= ($to_year == $y) ? 'selected' : '' ?>><?= $y ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div>
                            <label for="from_km">KM nga</label>
                            <select id="from_km" name="from_km">
                                <option value="">KM nga</option>
                                <?php
                                $kmRanges = [0, 10000, 20000, 30000, 50000, 75000, 100000, 150000, 200000, 250000, 300000];
                                foreach($kmRanges as $km): ?>
                                    <option value="<?= $km ?>" <?= ($from_km == $km) ? 'selected' : '' ?>><?= number_format($km) ?> KM</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label for="to_km">KM deri</label>
                            <select id="to_km" name="to_km">
                                <option value="">KM deri</option>
                                <?php foreach($kmRanges as $km): ?>
                                    <option value="<?= $km ?>" <?= ($to_km == $km) ? 'selected' : '' ?>><?= number_format($km) ?> KM</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label for="from_price">Çmimi nga</label>
                            <select id="from_price" name="from_price">
                                <option value="">Çmimi nga</option>
                                <?php
                                    $priceRanges = [5000, 10000, 15000, 20000, 25000, 30000, 35000, 40000, 50000, 60000, 70000, 80000, 90000, 100000];
                                    foreach($priceRanges as $price): ?>
                                        <option value="<?= $price ?>" <?= ($from_price == $price) ? 'selected' : '' ?>><?= number_format($price) ?> €</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div>
                            <label for="to_price">Çmimi deri</label>
                            <select id="to_price" name="to_price">
                                <option value="">Çmimi deri</option>
                                <?php foreach($priceRanges as $price): ?>
                                    <option value="<?= $price ?>" <?= ($to_price == $price) ? 'selected' : '' ?>><?= number_format($price) ?> €</option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div style="display: flex; align-items: flex-end;">
                            <button type="submit" class="btn-premium">
                                <span style="display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                        <path d="m21 21-4.34-4.34"/>
                                        <circle cx="11" cy="11" r="8"/>
                                    </svg>
                                    Kërko
                                </span>
                            </button>
                        </div>

                        <?php if(!empty(array_filter($currentParams))): ?>
                        <div style="display: flex; align-items: flex-end;">
                            <a href="search.php" class="btn-reset" style="display: flex; align-items: center; justify-content: center; gap: 0.5rem; text-decoration: none;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Fshi Filterat
                            </a>
                        </div>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Results Section -->
                <div class="results-section">
                    <?php if(!empty($cars['data'])): ?>
                    <div class="car-grid" id="results">
                        <?php foreach($cars['data'] as $car): ?>
                        <a href="vehicle.php?id=<?= $car['car_id'] ?>" class="car-card" style="text-decoration: none; color: inherit;">
                            <div class="car-image">
                                <?php if(!empty($car['images'][0])): ?>
                                    <img src="<?= htmlspecialchars($car['images'][0]) ?>" 
                                         alt="<?= htmlspecialchars($car['manufacturer_name'] . ' ' . $car['model_name'] . ' ' . $car['badge']) ?>"
                                         onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAwIiBoZWlnaHQ9IjMwMCIgdmlld0JveD0iMCAwIDQwMCAzMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSI0MDAiIGhlaWdodD0iMzAwIiBmaWxsPSIjRjNGNEY2Ii8+CjxwYXRoIGQ9Ik0yMDAgMTUwTDE3NSAxNzVMMTUwIDE1MEwxNzUgMTI1TDIwMCAxNTBaTTI1MCAxNzVMMjI1IDE1MEwyNTAgMTI1TDI3NSAxNTBMMjUwIDE3NVoiIGZpbGw9IiM5Q0EzQTYiLz4KPC9zdmc+'">
                                <?php else: ?>
                                    <div style="width: 100%; height: 100%; background: rgba(212, 175, 55, 0.1); display: flex; align-items: center; justify-content: center;">
                                        <span style="color: rgba(255,255,255,0.3); font-size: 0.95rem;">Nuk ka foto</span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="car-content">
                                <h3 class="car-title">
                                    <?= htmlspecialchars($car['manufacturer_name'] . ' ' . $car['model_name'] . ' ' . $car['badge']) ?>
                                </h3>
                                
                                <div class="car-specs">
                                    <div class="spec-item">
                                        <svg class="spec-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M8 2v4"/>
                                            <path d="M16 2v4"/>
                                            <rect width="18" height="18" x="3" y="4" rx="2"/>
                                            <path d="M3 10h18"/>
                                        </svg>
                                        <span><?= $car['year'] ?></span>
                                    </div>
                                    
                                    <div class="spec-item">
                                        <svg class="spec-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M15.6 2.7a10 10 0 1 0 5.7 5.7"/>
                                            <circle cx="12" cy="12" r="2"/>
                                            <path d="M13.4 10.6 19 5"/>
                                        </svg>
                                        <span><?= number_format($car['km']) ?> KM</span>
                                    </div>
                                    
                                    <div class="spec-item">
                                        <svg class="spec-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <line x1="3" x2="15" y1="22" y2="22"/>
                                            <line x1="4" x2="14" y1="9" y2="9"/>
                                            <path d="M14 22V4a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v18"/>
                                            <path d="M14 13h2a2 2 0 0 1 2 2v2a2 2 0 0 0 2 2a2 2 0 0 0 2-2V9.83a2 2 0 0 0-.59-1.42L18 5"/>
                                        </svg>
                                        <span>
                                            <?php
                                                switch ($car['fuel']) {
                                                    case 'gasoline': echo 'Benzinë'; break;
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
                                
                                <div class="car-price">
                                    <div class="price-amount">
                                        
                                        <?= number_format(round($car['price_eur_with_fee'], -1), 0, '.', ',') ?> €
                                    </div>
                                    <div class="price-note">Deri në Durrës</div>
                                </div>
                            </div>
                        </a>
                        <?php endforeach; ?>
                    </div>

                    <!-- Pagination -->
                    <?php if($meta && $meta['last_page'] > 1): ?>
                    <nav class="pagination">
                        <!-- Previous Button -->
                        <?php if($meta['current_page'] > 1): ?>
                        <a href="<?= getPaginationUrl($meta['current_page'] - 1, $currentParams) ?>" class="page-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="m15 18-6-6 6-6"/>
                            </svg>
                        </a>
                        <?php else: ?>
                        <span class="page-btn disabled">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="m15 18-6-6 6-6"/>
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
                            <a href="<?= getPaginationUrl(1, $currentParams) ?>" class="page-btn">1</a>
                            <?php if($startPage > 2): ?>
                                <span class="page-dots">...</span>
                            <?php endif; ?>
                        <?php endif; ?>

                        <?php for($p = $startPage; $p <= $endPage; $p++): ?>
                            <?php if($p == $currentPage): ?>
                                <span class="page-btn active"><?= $p ?></span>
                            <?php else: ?>
                                <a href="<?= getPaginationUrl($p, $currentParams) ?>" class="page-btn"><?= $p ?></a>
                            <?php endif; ?>
                        <?php endfor; ?>

                        <?php if($endPage < $lastPage): ?>
                            <?php if($endPage < $lastPage - 1): ?>
                                <span class="page-dots">...</span>
                            <?php endif; ?>
                            <a href="<?= getPaginationUrl($lastPage, $currentParams) ?>" class="page-btn"><?= $lastPage ?></a>
                        <?php endif; ?>

                        <!-- Next Button -->
                        <?php if($meta['current_page'] < $meta['last_page']): ?>
                        <a href="<?= getPaginationUrl($meta['current_page'] + 1, $currentParams) ?>" class="page-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </a>
                        <?php else: ?>
                        <span class="page-btn disabled">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="m9 18 6-6-6-6"/>
                            </svg>
                        </span>
                        <?php endif; ?>
                    </nav>
                    <?php endif; ?>

                    <?php else: ?>
                    <!-- Empty State -->
                    <div class="empty-state">
                        <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h2 class="empty-title">Nuk u gjet asnjë makinë</h2>
                        <p class="empty-subtitle">Provoni të modifikoni filterat e kërkimit</p>
                        <a href="search.php" class="btn-premium" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.75rem; width: auto; padding: 1rem 2.5rem; text-decoration: none;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Fshi Filterat
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php include_once('./components/footer.php') ?> 
    </main>

    <script>
        $(document).ready(function() {
            $('select').niceSelect();
            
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
            $dropdown.empty().append(`<option value="">${message}</option>`);
            $dropdown.niceSelect('update');
        }

        function loadModels(brandId, preselectedModel = null) {
            showLoadingOption('#model', '🔄');
            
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