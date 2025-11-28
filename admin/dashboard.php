<?php
// config.php and everything in one file
session_start();

// Load environment variables function
function loadEnv($filePath) {
    if (!file_exists($filePath)) {
        die('.env file not found at: ' . $filePath);
    }
    
    $lines = file($filePath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0 || strpos($line, '=') === false) {
            continue;
        }
        
        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value);
        
        if ((str_starts_with($value, '"') && str_ends_with($value, '"')) || 
            (str_starts_with($value, "'") && str_ends_with($value, "'"))) {
            $value = substr($value, 1, -1);
        }
        
        putenv("$key=$value");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

// Load .env file
$rootDir = dirname(__DIR__);
$envFile = $rootDir . '/.env';
loadEnv($envFile);

// Define constants
define('APP_NAME', getenv('APP_NAME') ?: 'Auto Atlas');
define('API_ENDPOINT', getenv('API_ENDPOINT') ?: 'http://127.0.0.1:8000/api/v1/');

// Check authentication
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true || !isset($_SESSION['api_key'])) {
    header('Location: login.php');
    exit;
}

$apiKey = $_SESSION['api_key'];
$fees = [];
$error = '';
$success = '';
$exchangeRate = null;
$exchangeRateError = '';



// Fetch exchange rate from API
function fetchExchangeRate() {
    global $apiKey;
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, API_ENDPOINT . 'exrate');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
        'X-API-Key: ' . $apiKey
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response && $httpCode === 200) {
        $data = json_decode($response, true);
        if ($data['success'] && isset($data['rate'])) {
            return $data['rate'];
        }
    }
    return null;
}

// Fetch fees from API
function fetchFees() {
    global $apiKey;
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, API_ENDPOINT . 'fees');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
        'X-API-Key: ' . $apiKey
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($response && $httpCode === 200) {
        $data = json_decode($response, true);
        if ($data['success'] && isset($data['data'])) {
            return $data['data'];
        }
    }
    return [];
}

function fetchRequests() {
    global $apiKey;
    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, API_ENDPOINT . 'stats');
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
        'X-API-Key: ' . $apiKey
    ]);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($response === false) {
        echo "Curl error: $curlError\n";
        return [];
    }

    $data = json_decode($response, true);

    if ($data && isset($data['success']) && $data['success']) {
        // Return the relevant data
        return [
            'user' => $data['user'] ?? [],
            'usage' => $data['usage'] ?? []
        ];
    }

    return [];
}



// Handle all POST requests
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update fee
    if (isset($_POST['update_fee'])) {
        $feeId = $_POST['fee_id'];
        $amount = $_POST['amount'];
        
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, API_ENDPOINT . 'fees/' . $feeId);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PUT');
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['amount' => (float)$amount]));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
            'X-API-Key: ' . $apiKey
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            $success = 'Fee updated successfully!';
        } else {
            $error = 'Failed to update fee';
        }
    }
    
    // Delete fee
    elseif (isset($_POST['delete_fee'])) {
        $feeId = $_POST['fee_id'];
        
        $ch = curl_init();
        
        curl_setopt($ch, CURLOPT_URL, API_ENDPOINT . 'fees/' . $feeId);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            'Accept: application/json',
            'X-API-Key: ' . $apiKey
        ]);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode === 200) {
            $success = 'Fee deleted successfully!';
        } else {
            $error = 'Failed to delete fee';
        }
    }
    
    // Add new fee
    elseif (isset($_POST['add_fee'])) {
        $range = $_POST['range'];
        $amount = $_POST['amount'];
        
        // Validate range format
        if (!preg_match('/^\d+-\d+$/', $range)) {
            $error = 'Range must be in format: number-number (e.g., 6500-8000)';
        } else {
            $ch = curl_init();
            
            curl_setopt($ch, CURLOPT_URL, API_ENDPOINT . 'fees');
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
                'range' => $range,
                'amount' => (float)$amount
            ]));
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Content-Type: application/json',
                'Accept: application/json',
                'X-API-Key: ' . $apiKey
            ]);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            
            if ($httpCode === 201 || $httpCode === 200) {
                $success = 'U ndryshua me sukses';
            } else {
                $error = 'Failed to add fee';
            }
        }
    }
}

// Fetch fees data
$fees = fetchFees();
$fetchRequests = fetchRequests();

// Fetch exchange rate
$exchangeRate = fetchExchangeRate();
if ($exchangeRate === null) {
    $exchangeRateError = 'Could not fetch exchange rate';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars(APP_NAME) ?> | Fees Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: "Manrope", sans-serif !important;
        }
    </style>

    <script>
        // Auto-hide messages after 5 seconds
        setTimeout(function() {
            const messages = document.querySelectorAll('.alert-message');
            messages.forEach(msg => {
                msg.style.display = 'none';
            });
        }, 5000);
    </script>
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <!-- Header -->
        <div class="flex justify-between items-center bg-white rounded-lg shadow-lg p-6 mb-6">
            <h1 class="text-3xl font-extrabold text-gray-800"><?= htmlspecialchars(APP_NAME) ?></h1>
            <a href="/">
                <div>
                    <img class="h-24" src="../assets/images/logo_png.png">
                </div>
            </a>
        </div>

        <!-- Messages -->
        <?php if ($error): ?>
            <div class="alert-message bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
        
        <?php if ($success): ?>
            <div class="alert-message bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <!-- Fees Management -->
        <div class="bg-white rounded-lg shadow-lg p-6 mt-5 mb-5">

            <div class="mt-3 p-3 bg-blue-50 rounded-lg">
                <p class="text-3xl font-extrabold text-blue-800">
                    <?= htmlspecialchars($fetchRequests['usage']['requests_made'] ?? 0) ?>
                </p>
                <span>Total vetura te shikuara</span>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Tarifat</h2>
            
            <!-- Existing Fees -->
            <div class="flex flex-col border rounded-lg mt-4 shadow bg-white mb-6">
                <h3 class="text-lg font-semibold bg-gray-50 p-4 border-b">Tarifat ekzistuese</h3>
                
                <?php if (empty($fees)): ?>
                    <div class="p-4 text-center text-gray-500">
                        S'ka tarifa ekzistuese
                    </div>
                <?php else: ?>
                    <?php foreach ($fees as $fee): ?>
                        <form method="POST" action="" class="fee-form">
                            <input type="hidden" name="fee_id" value="<?= $fee['id'] ?>">
                            
                            <div class="p-4 flex flex-col sm:flex-row justify-between items-center gap-4">
                                <div class="font-semibold flex-1 text-lg">
                                    <?= htmlspecialchars($fee['range']) ?> €
                                </div>
                                
                                <div class="flex items-center justify-end gap-2 flex-1 flex-wrap">
                                    <div class="flex items-center">
                                        <input type="number" 
                                            name="amount" 
                                            step="0.01" 
                                            min="0"
                                            value="<?= htmlspecialchars($fee['amount']) ?>"
                                            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-l-lg focus:ring-blue-500 focus:border-blue-500 block w-32 p-2.5"
                                            required>
                                        <div class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-r-lg focus:ring-blue-500 focus:border-blue-500 block w-fit p-2.5">
                                            €
                                        </div>
                                    </div>
                                    
                                    <button type="submit" 
                                            name="update_fee"
                                            class="py-2 px-4 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-none">
                                        Ndrysho
                                    </button>
                                    
                                    <button type="submit" 
                                            name="delete_fee"
                                            class="py-2 px-4 text-sm font-medium rounded-lg border border-transparent bg-red-600 text-white hover:bg-red-700 focus:outline-none"
                                            onclick="return confirm('Are you sure you want to delete the fee range <?= htmlspecialchars($fee['range']) ?>?')">
                                        Fshij
                                    </button>
                                </div>
                            </div>
                            
                            <?php if ($fee !== end($fees)): ?>
                                <div class="w-full h-px bg-gray-300"></div>
                            <?php endif; ?>
                        </form>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- Add New Fee -->
            <div class="p-4 border rounded-lg shadow bg-white">
                <h3 class="text-lg font-semibold text-gray-800 mb-3">Shto tarife te re</h3>
                <form method="POST" action="">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Hapesira (formati p.sh, 6500-8000)</label>
                            <input type="text" 
                                name="range" 
                                pattern="\d+-\d+"
                                title="Format: numer-numer (e.g., 6500-8000)"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                required>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Vlera (€)</label>
                            <div class="flex">
                                <input type="number" 
                                       name="amount" 
                                       step="0.01" 
                                       min="0"
                                       class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-l-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                                       placeholder=""
                                       required>
                                <div class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-r-lg focus:ring-blue-500 focus:border-blue-500 block w-fit p-2.5">
                                    €
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <button type="submit" 
                                    name="add_fee"
                                    class="w-full py-2.5 px-4 text-sm font-medium rounded-lg border border-transparent bg-gray-600 text-white hover:bg-gray-700 focus:outline-none">
                                Shto
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6 mt-5">
            <h2 class="text-2xl font-bold text-gray-800 mb-4">Kursi i këmbimit</h2>

            <div class="mt-3 p-3 bg-blue-50 rounded-lg">
                <?php if ($exchangeRate !== null): ?>
                    <p class="text-sm text-blue-800">
                        <strong>Aktualisht:</strong> 1 KRW = <?= htmlspecialchars($exchangeRate) ?> €
                    </p>
                <?php else: ?>
                    <p class="text-sm text-red-800">
                        <strong>Gabim:</strong> <?= htmlspecialchars($exchangeRateError) ?>
                    </p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Logout Button -->
        <div class="mt-6 text-center">
            <form method="POST" action="logout.php" class="inline-block">
                <button type="submit" 
                        class="py-2 px-4 text-sm font-medium rounded-lg border border-transparent bg-gray-600 text-white hover:bg-gray-700 focus:outline-none">
                    Logout
                </button>
            </form>
        </div>
    </div>
</body>
</html>