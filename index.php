<!DOCTYPE html>
<html lang="sq">
<head>
    <?php include_once('./components/head.php') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script> 
    <style>
        .loading-spinner {
            border: 2px solid #f3f3f3;
            border-top: 2px solid #dc2626;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
            display: inline-block;
            margin-right: 8px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        .loading-text {
            color: #666;
            font-style: italic;
        }
        .nice-select .list {
            max-height: 16rem;
            width: 100%;
            overflow-y: auto;
        }
    </style>

</head>
<body class="bg-gray-100">
    <main>
        <section
            class="relative w-full h-[70vh] bg-cover bg-center  "
            style="background-image: url('./assets/images/bmw_image.jpg')"
        >
            <div class="absolute inset-0 bg-gradient-to-b from-black/100 via-black/40 to-black/10"></div>

            <?php include_once('./components/header.php') ?>

            <div class="relative z-10 flex flex-col items-center justify-center text-center pb-32 md:pb-0 h-full px-4">
                
                <h2 class="text-3xl md:text-5xl font-extrabold text-white ">
                    Zgjedhni veturën tuaj të preferuar <br>
                    me ofertën më të mirë në treg!
                </h2>
            </div>
        </section>

        <section class="p-5 md:p-0">
            <div class="w-full max-w-6xl mx-auto bg-white rounded-2xl p-8 shadow-xl -mt-64 md:-mt-24 relative z-20">
               <form action="search.php" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-5">

                    <div class="">
                        <label for="brand" class="font-semibold">Marka</label>
                        <select class="w-full mt-1 max-h-64" id="brand" name="brand">
                            <option value="">Zgjidh Marken</option>
                            <option value="Audi">Audi</option>
                            <option value="Volkswagen">Volkswagen</option>
                            <option value="BMW">BMW</option>
                            <option value="Mercedes-Benz">Mercedes Benz</option>
                            <option value="Porsche">Porsche</option>
                            <option value="Land Rover">Land Rover</option>
                            <option value="Peugeot">Peugeot</option>
                            <option value="Maserati">Maserati</option>
                            <option value="Bentley">Bentley</option>
                            <option value="Ferrari">Ferrari</option>
                            <option value="Lamborghini">Lamborghini</option>
                            <option value="Volvo">Volvo</option>
                            <option value="Hyundai">Hyundai</option>
                            <option value="Suzuki">Suzuki</option>
                            <option value="Renault Samsung">Renault Samsung</option>
                            <option value="Ford">Ford</option>
                            <option value="MINI">Mini Cooper</option>
                            <option value="Land-Rover">Land-Rover</option>
                            <option value="Kia">Kia</option>
                        </select>
                    </div>

                    <div>
                        <label for="model" class="font-semibold">Modeli</label>
                        <select class="w-full mt-1" id="model" name="model" disabled>
                            <option value="">Zgjidh Modelin</option>
                        </select>
                    </div>
                

                    <div>
                        <label for="fuel" class="font-semibold">Karburanti</label>
                        <select class="w-full mt-1" id="fuel" name="fuel">
                            <option value="">Zgjidh Karburantin</option>
                            <option value="diesel">Dizel</option>
                            <option value="gasoline">Benzin</option>
                            <option value="electric">Elektrik</option>
                            <option value="hybrid">Hibrid</option>
                            <option value="lpg">LPG</option>
                        </select>
                    </div>

                    <div>
                        <label for="from_year" class="font-semibold">Viti nga</label>
                        <select class="w-full mt-1" id="from_year" name="from_year">
                            <option value="">Viti nga</option>
                            <option value="2015">2015</option>
                            <option value="2016">2016</option>
                            <option value="2017">2017</option>
                            <option value="2018">2018</option>
                            <option value="2019">2019</option>
                            <option value="2020">2020</option>
                            <option value="2021">2021</option>
                            <option value="2022">2022</option>
                            <option value="2023">2023</option>
                            <option value="2024">2024</option>
                            <option value="2025">2025</option>
                        </select>
                    </div>

                    <div>
                        <label for="to_year" class="font-semibold">Viti deri</label>
                        <select class="w-full mt-1" id="to_year" name="to_year">
                            <option value="">Viti deri</option>
                            <option value="2015">2015</option>
                            <option value="2016">2016</option>
                            <option value="2017">2017</option>
                            <option value="2018">2018</option>
                            <option value="2019">2019</option>
                            <option value="2020">2020</option>
                            <option value="2021">2021</option>
                            <option value="2022">2022</option>
                            <option value="2023">2023</option>
                            <option value="2024">2024</option>
                            <option value="2025">2025</option>
                        </select>
                    </div>

                    <div>
                        <label for="to_km" class="font-semibold">KM nga</label>
                        <select class="w-full mt-1" id="from_km" name="from_km">
                            <option value="">KM deri</option>
                            <option value="10000">10,000 KM</option>
                            <option value="20000">20,000 KM</option>
                            <option value="30000">30,000 KM</option>
                            <option value="50000">50,000 KM</option>
                            <option value="75000">75,000 KM</option>
                            <option value="100000">100,000 KM</option>
                            <option value="150000">150,000 KM</option>
                            <option value="200000">200,000 KM</option>
                            <option value="250000">250,000 KM</option>
                            <option value="300000">300,000 KM</option>
                        </select>
                    </div>
                    
                    <div>
                        <label for="to_km" class="font-semibold">KM deri</label>
                        <select class="w-full mt-1" id="to_km" name="to_km">
                            <option value="">KM deri</option>
                            <option value="10000">10,000 KM</option>
                            <option value="20000">20,000 KM</option>
                            <option value="30000">30,000 KM</option>
                            <option value="50000">50,000 KM</option>
                            <option value="75000">75,000 KM</option>
                            <option value="100000">100,000 KM</option>
                            <option value="150000">150,000 KM</option>
                            <option value="200000">200,000 KM</option>
                            <option value="250000">250,000 KM</option>
                            <option value="300000">300,000 KM</option>
                        </select>
                    </div>

                    <div class="w-full sm:col-span-2 md:col-span-1">
                        <label for="" class="hidden md:block opacity-0">-</label>
                        <button type="submit" class="mt-1 py-2.5 px-4 w-full inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-red-700 text-white hover:bg-red-800 focus:outline-hidden focus:bg-red-800 disabled:opacity-50 disabled:pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search"><path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/></svg>
                            Kerko
                        </button>
                    </div>

                </form>
            </div>
        </section>

        <section class="p-5 md:p-0">
            <div class="bg-white rounded-2xl shadow-xl max-w-6xl mx-auto my-24 p-8">
                <h2 class="font-bold text-2xl md:text-3xl text-red-800">Veturat ne Stock</h2>
                <div class="grid grid-cols-2 md:grid-cols-6 md:divide-x mt-8 content-center gap-3 md:gap-0">
                    <div class="flex justify-center py-2">
                        <img class="aspect-square object-contain h-24 " src="./assets/images/logo_audi.png" alt="Audi Logo">
                    </div>
                    <div class="flex justify-center py-2">
                        <img class="aspect-square object-contain h-24 " src="./assets/images/logo_bmw.png" alt="BMW Logo">
                    </div>
                    <div class="flex justify-center py-2">
                        <img class="aspect-square object-contain h-24 " src="./assets/images/logo_vw.png" alt="Volkswagen Logo">
                    </div>
                    <div class="flex justify-center py-2">
                        <img class="aspect-square object-contain h-24 " src="./assets/images/logo_mercedes.png" alt="Mercedes Logo">
                    </div>
                    <div class="flex justify-center py-2">
                        <img class="aspect-square object-contain h-24 " src="./assets/images/logo_porsche.webp" alt="Porsche Logo">
                    </div>
                    <div class="flex justify-center py-2">
                        <img class="aspect-square object-contain h-24 " src="./assets/images/logo_landrover.png" alt="Land Rover Logo">
                    </div>

                </div>
            </div>
    
        </section>

        <section class="p-5 md:p-0" id="proceduraEBlerjes">
            <div class="bg-white rounded-2xl shadow-xl max-w-6xl mx-auto my-24 p-4 md:p-8">
                <h2 class="font-bold text-2xl md:text-3xl text-red-800">Procedura e blerjes</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 mt-5">
                    <div class="text-center p-2 md:p-5 pb-5 md:pb-2 border-r-0 md:border-r border-b">
                        <h4 class="text-xl font-bold pb-3">Gjeni Veturen</h4>
                        <p>Zgjedhni veturën tuaj në katalog.</p>
                    </div>
                    <div class="text-center p-2 md:p-5 py-5 md:py-2 md:border-r border-b">
                        <h4 class="text-xl font-bold pb-3">Na kontaktoni për detaje</h4>
                        <p>Pas zgjedhjes së veturës na kontaktoni në telefon (+383 49 528 990) apo rrjete sociale.</p>
                    </div>
                    <div class="text-center p-2 md:p-5 py-5 md:py-2 border-b">
                        <h4 class="text-xl font-bold pb-3">Inspektimi i veturës</h4>
                        <p>Inspektimi i detajuar bëhet nga ekipet profesionale në Kore.</p>
                    </div>
                    <div class="text-center p-2 md:p-5 py-5 md:py-2 md:border-r border-b md:border-b-0">
                        <h4 class="text-xl font-bold pb-3">Marrëveshja dhe garancioni</h4>
                        <p>Garancionet (Kilometra, motor, ndërrues të shpejtësive, aksidente të mëdha, zhytje në ujë) dhe detaje tjera të cekura në marrëveshje.</p>
                    </div>
                    <div class="text-center p-2 md:p-5 py-5 md:py-2 border-b md:border-b-0 border-r-0 md:border-r">
                        <h4 class="text-xl font-bold pb-3">Porosia e veturës</h4>
                        <p>Pas marrëveshjes bëhet pagesa e faturës përmes bankës.</p>
                    </div>
                    <div class="text-center p-2 md:p-5 py-5 md:py-2 ">
                        <h4 class="text-xl font-bold pb-3">Dorëzimi i veturës</h4>
                        <p>Vetura dorëzohet sipas detajeve të cekura në marrëveshjen me klientin.</p>
                    </div>
                </div>
            </div>

        </section>

        <section class="p-5 md:p-0" id="rrethNesh">
            <div class="bg-white rounded-2xl shadow-xl max-w-6xl mx-auto my-24 p-8">
                <h2 class="font-bold text-2xl md:text-3xl text-red-800">Rreth nesh</h2>

                <p class="mt-5">
                    <span class="font-bold">Auto Atlas</span> është kompani e specializuar në importimin e veturave të përzgjedhura nga Korea e Jugut për tregjet e Kosovës dhe Shqipërisë. Ne besojmë se çdo klient meriton një veturë në gjendje të shkëlqyer — prandaj procesi ynë fillon me inspektime profesionale dhe të detajuara në vend, të kryera nga ekipet profesionale në Kore.
                </p>
                <p class="mt-5">
                    Ne dallojmë për <span class="font-bold">transparencë, korrektësi dhe çmime konkurruese</span> — synimi ynë është të ofrojmë veturën më të mirë me çmimin më të mirë . Për çdo pyetje, inspektim të personalizuar ose ofertë, ekipi ynë është gjithmonë i gatshëm t’ju ndihmojë. Kontaktoni Auto Atlas për të gjetur makinën tuaj të preferuar.
                </p>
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
        
        function loadModels(brandId, brandText) {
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
                            $modelSelect.append(`<option value="${model}">${model}</option>`);
                        });
                        
                        $modelSelect.prop('disabled', false);
                        $modelSelect.niceSelect('update');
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

        $(document).ready(function() {
            
        function refreshYearOptions(changedId) {
            const from = parseInt($('#from_year').val());
            const to   = parseInt($('#to_year').val());

            // Reset all options first
            $('#to_year option, #from_year option').prop('disabled', false);

            // Disable To options that are smaller than From
            if (!isNaN(from)) {
            $('#to_year option').each(function() {
                const v = parseInt($(this).val());
                if (!isNaN(v) && v < from) $(this).prop('disabled', true);
            });
            }

            // Disable From options that are greater than To
            if (!isNaN(to)) {
            $('#from_year option').each(function() {
                const v = parseInt($(this).val());
                if (!isNaN(v) && v > to) $(this).prop('disabled', true);
            });
            }

            // If both selected and conflict exists, clear the opposite field (keep the one user just changed)
            if (!isNaN(from) && !isNaN(to) && to < from) {
            if (changedId === 'from_year') {
                $('#to_year').val('');
            } else {
                $('#from_year').val('');
            }
            }

            // Update nice-select UI
            $('#to_year').niceSelect('update');
            $('#from_year').niceSelect('update');
        }

        function refreshKmOptions(changedId) {
            const from = parseInt($('#from_km').val());
            const to   = parseInt($('#to_km').val());

            $('#to_km option, #from_km option').prop('disabled', false);

            if (!isNaN(from)) {
            $('#to_km option').each(function() {
                const v = parseInt($(this).val());
                if (!isNaN(v) && v < from) $(this).prop('disabled', true);
            });
            }

            if (!isNaN(to)) {
            $('#from_km option').each(function() {
                const v = parseInt($(this).val());
                if (!isNaN(v) && v > to) $(this).prop('disabled', true);
            });
            }

            if (!isNaN(from) && !isNaN(to) && to < from) {
            if (changedId === 'from_km') {
                $('#to_km').val('');
            } else {
                $('#from_km').val('');
            }
            }

            $('#to_km').niceSelect('update');
            $('#from_km').niceSelect('update');
        }

        // Bind handlers
        $('#from_year, #to_year').on('change', function(){ refreshYearOptions(this.id); });
        $('#from_km, #to_km').on('change', function(){ refreshKmOptions(this.id); });

        // Initial pass (in case page loads with preselected values)
        refreshYearOptions();
        refreshKmOptions();
        });


    </script>

    
    
</body>
</html>