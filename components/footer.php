<footer class="bg-black text-white">

    <div class="max-w-7xl mx-auto px-6 py-12">
   
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1">
                <div class="flex flex-col items-start">
                
                    <div class="mb-8">
                        <img src="assets/images/logo.png" alt="Auto Atlas Logo" class="h-24 w-auto">
                    </div>
                    
                   
                    <div class="space-y-4">
                     
                        <div class="flex items-center">
                            <div class="bg-gray-800 p-2 rounded-full mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #d4af37;">
                                    <path d="M14 6h8"/><path d="m18 2 4 4-4 4"/>
                                    <path d="M13.832 16.568a1 1 0 0 0 1.213-.303l.355-.465A2 2 0 0 1 17 15h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2A18 18 0 0 1 2 4a2 2 0 0 1 2-2h3a2 2 0 0 1 2 2v3a2 2 0 0 1-.8 1.6l-.468.351a1 1 0 0 0-.292 1.233 14 14 0 0 0 6.392 6.384"/>
                                </svg>
                            </div>
                            <span class="text-gray-300">+383 48 702 207</span>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="bg-gray-800 p-2 rounded-full mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #d4af37;">
                                    <rect width="20" height="20" x="2" y="2" rx="5" ry="5"/>
                                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/>
                                    <line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>
                                </svg>
                            </div>
                            <span class="text-gray-300">autoatlas.ks</span>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="bg-gray-800 p-2 rounded-full mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #d4af37;">
                                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                                </svg>
                            </div>
                            <span class="text-gray-300">Auto Atlas</span>
                        </div>
                        
                        <div class="flex items-center">
                            <div class="bg-gray-800 p-2 rounded-full mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="color: #d4af37;">
                                    <path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/>
                                    <circle cx="12" cy="10" r="3"/>
                                </svg>
                            </div>
                            <span class="text-gray-300">Magj. Rahovec-Xërxe, Kosovë</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="lg:col-span-1">
                <h3 class="text-xl font-bold mb-6 text-white border-b pb-2" style="border-color: rgba(212, 175, 55, 0.3); color: #d4af37;">Veturat Tona Premium</h3>
                <div class="space-y-3">
                    <?php
                    $featuredVehicles = [
                        "Mercedes-Benz" => "search.php?brand=Mercedes-Benz",
                        "BMW" => "search.php?brand=BMW", 
                        "Audi" => "search.php?brand=Audi",
                        "Porsche" => "search.php?brand=Porsche",
                        "Land Rover" => "search.php?brand=Land Rover"
                    ];
                    
                    foreach ($featuredVehicles as $vehicle => $link) {
                        echo '
                        <a href="' . $link . '" class="block">
                            <div class="flex items-center bg-black p-3 rounded-lg hover:bg-[#d4af37]/10 transition-colors cursor-pointer border border-gray-800 hover:border-[#d4af37]/50">
                                <div class="h-8 w-8 rounded flex items-center justify-center mr-3" style="background-color: #d4af37;">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-sm text-white">' . $vehicle . '</h4>
                                </div>
                            </div>
                        </a>';
                    }
                    ?>
                    
                    <button onclick="openVehicleModal()" class="w-full flex items-center justify-center bg-black p-3 rounded-lg hover:bg-[#d4af37]/10 transition-colors cursor-pointer border border-gray-800 hover:border-[#d4af37]/50 text-[#d4af37] hover:text-[#b8941f]">
                        <div class="h-8 w-8 rounded flex items-center justify-center mr-3 border border-[#d4af37]">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                        </div>
                        <span class="font-medium text-sm">Shiko të gjitha markat</span>
                    </button>
                </div>
            </div>
            
            <div class="lg:col-span-1">
                <h3 class="text-xl font-bold mb-6 text-white border-b pb-2" style="border-color: rgba(212, 175, 55, 0.3); color: #d4af37;">Na Vizitoni</h3>
                
                <div class="mb-6">
                    <h4 class="font-semibold mb-3" style="color: #d4af37;">Orari i Punës</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-300">E Hënë - E Premte</span>
                            <span class="font-medium">08:00 - 20:00</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-300">E Shtunë</span>
                            <span class="font-medium">09:00 - 18:00</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-300">E Dielë</span>
                            <span class="font-medium" style="color: #d4af37;">E Mbyllur</span>
                        </div>
                    </div>
                </div>
                
                <div class="rounded-xl overflow-hidden shadow-lg">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2938.123456789012!2d20.6222021!3d42.3717603!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1353a30a17d654d9%3A0x65298ad93e8bc55a!2sAuto%20Atlas!5e0!3m2!1sen!2s!4v1700000000000!5m2!1sen!2s" 
                        width="100%" 
                        height="200" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>
                </div>
                
                <div class="mt-6">
                    <a href="https://wa.me/38348702207?text=Përshëndetje!%20Dëshiroja%20të%20kisha%20më%20shumë%20informacion%20për%20veturat%20tuaja." target="_blank" class="block w-full">
                        <button class="text-black font-bold py-3 px-6 rounded-lg transition-colors w-full flex items-center justify-center hover:bg-[#b8941f]" style="background-color: #d4af37;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/>
                            </svg>
                            Na Kontaktoni
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </div>
    
   <div class=" bg-yellow-500/50 py-3 ">
        <div class="w-full max-w-6xl mx-auto flex flex-col gap-5 md:gap-0 md:flex-row justify-between py-3 p-5 md:p-0 md:text-left text-center ">
            <div>
                &copy; 2025 <? getenv('APP_NAME') ?>. Te gjitha te drejtat e rezervuara.
            </div>
            <a href="https://korniza.net/" target="_blank" class="hover:border-b-2">
                <div class="flex items-center gap-2 justify-center md:justify-start border-t md:border-t-0 pt-4 md:pt-0">
                    <div>
                        Zhvilluar nga 
                    </div>
                    <img src="https://korniza.net/assets/imgs/logo/logo.png" class="h-4" alt="">
                </div>
            </a>
        </div>
    </div>
</footer>

<div id="vehicleModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-gray-900 rounded-lg p-6 max-w-md w-full mx-4 border border-[#d4af37]">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-xl font-bold text-[#d4af37]">Zgjidhni Markën</h3>
            <button onclick="closeVehicleModal()" class="text-gray-400 hover:text-white">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        
        <div class="space-y-2 max-h-96 overflow-y-auto">
            <?php
            $allVehicles = [
                "Audi", "Volkswagen", "BMW", "Mercedes-Benz", "Porsche", 
                "Land Rover", "Peugeot", "Maserati", "Bentley", "Ferrari",
                "Lamborghini", "Volvo", "Hyundai", "Suzuki", "Renault Samsung",
                "Ford", "MINI", "Land-Rover", "Kia"
            ];
            
            foreach ($allVehicles as $vehicle) {
                echo '
                <a href="search.php?brand=' . urlencode($vehicle) . '" class="block">
                    <div class="flex items-center bg-black p-3 rounded-lg hover:bg-[#d4af37]/10 transition-colors cursor-pointer border border-gray-800 hover:border-[#d4af37]/50">
                        <div class="h-8 w-8 rounded flex items-center justify-center mr-3" style="background-color: #d4af37;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-black" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-medium text-sm text-white">' . $vehicle . '</h4>
                        </div>
                    </div>
                </a>';
            }
            ?>
        </div>
    </div>
</div>

<script>
function openVehicleModal() {
    document.getElementById('vehicleModal').classList.remove('hidden');
}

function closeVehicleModal() {
    document.getElementById('vehicleModal').classList.add('hidden');
}

document.getElementById('vehicleModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeVehicleModal();
    }
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeVehicleModal();
    }
});
</script>