<!DOCTYPE html>
<html lang="sq">
<head>
    <?php include_once('./components/head.php') ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/css/nice-select.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-nice-select/1.1.0/js/jquery.nice-select.min.js"></script> 
    <style>
          
            .bg-gold-500 { background-color: #d4af37; }
            .bg-gold-600 { background-color: #b8941f; }
            .text-gold-500 { color: #d4af37; }
            .text-gold-400 { color: #e5c158; }
            .bg-dark-800 { background-color: #1a1a1a; }
            .bg-dark-700 { background-color: #2d2d2d; }
            .bg-dark-600 { background-color: #3d3d3d; }
            .from-gold-500 { --tw-gradient-from: #d4af37; --tw-gradient-to: rgb(212 175 55 / 0); --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to); }
            .to-gold-600 { --tw-gradient-to: #b8941f; }
         
            .btn-luxury {
                background-color: #d4af37;
                color: #000000;
                border: none;
                font-weight: bold;
                transition: all 0.3s ease;
            }

            .btn-luxury:hover {
                background-color: #c19b2a;
                transform: translateY(-2px);
                box-shadow: 0 4px 12px rgba(212, 175, 55, 0.4);
            }
                .icon-circle-luxury {
                width: 80px;
                height: 80px;
                background-color: #d4af37;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                position: relative;
                transition: all 0.3s ease;
                box-shadow: 0 4px 12px rgba(212, 175, 55, 0.3);
            }

            .process-step-connected:hover .icon-circle-luxury {
                transform: scale(1.1);
                box-shadow: 0 6px 20px rgba(212, 175, 55, 0.5);
            }

            .process-step-connected {
                padding: 1.5rem;
                transition: all 0.3s ease;
            }

            .process-step-connected:hover {
                transform: translateY(-5px);
            }
     .gold-gradient {
            background: linear-gradient(135deg, #e5c38f, #d4af37, #f6e2b3);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
             border-radius: 50px;
        }
        
        .gold-border-visible{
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
        .gold{
            background-color: #d4af37;
        }
        .glow-text {
            text-shadow: 0 0 30px rgba(212, 175, 55, 0.5);
            color: #d4af37;
        }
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
            class="relative w-full h-[70vh] bg-cover bg-center"
            style="background-image: url('./assets/images/bmw_image.jpg')"
        >
            <div class="absolute inset-0 bg-gradient-to-b from-black/100 via-black/40 to-black/10"></div>

            <?php include_once('./components/header.php') ?>

            <div class="relative z-10 flex flex-col items-center justify-center text-center pb-32 md:pb-0 h-full px-4">
                
                <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-4">
                    Vetura të importuara nga Korea e Jugut 
               </h2>
               <p class="text-xl md:text-3xl font-extrabold text-white">
                Rezervo një veturë direkt nga Korea e Jugut përmes AutoSallonit tonë
                </p>
            </div>
        </section>

        <section class="p-5 md:p-0">
            <div class="w-full max-w-6xl mx-auto bg-black rounded-2xl p-8 shadow-xl -mt-64 md:-mt-24 relative z-20">
               <form action="search.php" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 md:gap-5">

                    <div>
                        <label for="brand" class="font-semibold text-white ">Marka</label>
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
                        <label for="model" class="font-semibold text-white ">Modeli</label>
                        <select class="w-full mt-1" id="model" name="model" disabled>
                            <option value="">Zgjidh Modelin</option>
                        </select>
                    </div>
                

                    <div>
                        <label for="fuel" class="font-semibold text-white ">Karburanti</label>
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
                        <label for="from_year" class="font-semibold text-white ">Viti nga</label>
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
                        <label for="to_year" class="font-semibold text-white ">Viti deri</label>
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
                        <label for="from_km" class="font-semibold text-white ">KM nga</label> <!-- Korrigjuar label -->
                        <select class="w-full mt-1" id="from_km" name="from_km">
                            <option value="">KM nga</option> <!-- Korrigjuar placeholder -->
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
                        <label for="to_km" class="font-semibold text-white ">KM deri</label>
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

                    <div > 
                        <label for="" class="hidden md:block opacity-0">-</label>
                        <button type="submit" class="mt-1 py-2.5 px-4 w-full inline-flex justify-center items-center gap-x-2 text-sm font-medium glow-text gold-border-visible gold-gradient   rounded-lg border  text-white hover:gold  focus:gold disabled:opacity-50 disabled:pointer-events-none">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="m21 21-4.34-4.34"/>
                                <circle cx="11" cy="11" r="8"/>
                            </svg>
                            Kerko
                        </button>
                    </div>

                </form>
            </div>
        </section>

        <section class="p-5 md:p-0 mt-16">
            <div class="luxury-card max-w-6xl mx-auto p-8">
                <h2 class="text-2xl md:text-3xl font-bold text-luxury-gold mb-2 text-center">SI PUNON</h2>
                <p class="glow-text opacity-80 mb-12 text-center">Procesi i thjeshtë dhe i sigurt për të blerë veturën tuaj të ëndrrave</p>

                <div class="relative">
                    <div class="hidden md:block absolute top-24 left-0 right-0 h-0.5 bg-gray-800 z-0"></div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 relative z-10">
                      
                        <div class="process-step-connected group text-center">
                            <div class="icon-circle-luxury mx-auto mb-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-black">
                                    <path d="m21 21-4.34-4.34"/>
                                    <circle cx="11" cy="11" r="8"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-black mb-3 group-hover:text-luxury-gold transition-colors">Zgjedh një veturë</h3>
                            <p class="text-black opacity-80">Shfleto koleksionin tonë premium të makinave të disponueshme</p>
                        </div>

                        <div class="process-step-connected group text-center">
                            <div class="icon-circle-luxury mx-auto mb-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-black">
                                    <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8"/>
                                    <path d="M7 14h.01"/>
                                    <path d="M17 14h.01"/>
                                    <rect width="18" height="8" x="3" y="10" rx="2"/>
                                    <path d="M5 18v2"/>
                                    <path d="M19 18v2"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-black mb-3 group-hover:text-luxury-gold transition-colors">Vendos porosinë</h3>
                            <p class="text-black opacity-80">Dërgo porosinë tënde përmes faqes sonë të internetit</p>
                        </div>

                        <div class="process-step-connected group text-center">
                            <div class="icon-circle-luxury mx-auto mb-6">
                                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" class="text-black">
                                    <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/>
                                    <path d="M15 18H9"/>
                                    <path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/>
                                    <circle cx="17" cy="18" r="2"/>
                                    <circle cx="7" cy="18" r="2"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-black mb-3 group-hover:text-luxury-gold transition-colors">Merr dorëzimin</h3>
                            <p class="text-black opacity-80">Ne kujdesemi për transportin deri sa makina të arrijë tek ty</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="p-5 md:p-0 mt-16">
                    <div class="max-w-4xl mx-auto p-1 rounded-2xl bg-gradient-to-r from-luxury-gold to-yellow-600">
                        <div class="bg-luxury-dark rounded-xl p-6">
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                <div>
                                    <h3 class="text-xl md:text-2xl font-bold text-black">Porosit veturën tënde <span class="text-luxury-gold">sot!</span></h3>
                                </div>
                                <button class="btn-luxury py-3 px-8 rounded-lg text-base font-semibold whitespace-nowrap flex items-center gap-x-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M5 12h14"/>
                                        <path d="m12 5 7 7-7 7"/>
                                    </svg>
                                    Fillo Tani
                                </button>
                            </div>
                        </div>
                    </div>
        </section>
       

        <section class="py-16 px-4 sm:px-6 lg:px-8 " id="rrethNesh">
            <div class="max-w-7xl mx-auto">

                <div class="text-center mb-16">
                    <h2 class="text-4xl md:text-5xl font-bold text-gold-500 mb-4">
                        RRETH NESH
                    </h2>
                    <div class="w-24 h-1 bg-gradient-to-r from-gold-500 to-gold-300 mx-auto rounded-full"></div>
                </div>
                <div class="bg-dark-800 rounded-3xl shadow-2xl p-8 md:p-12 border border-gray-800">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                
                        <div class="space-y-8">
                        
                            <div class="space-y-6">
                                <p class="text-gray-300 text-lg leading-relaxed">
                                    <span class="font-bold text-gold-500 text-xl">Auto Atlas</span> është kompani e specializuar në importimin e veturave të përzgjedhura nga Korea e Jugut për tregjet e Kosovës dhe Shqipërisë. Ne besojmë se çdo klient meriton një veturë në gjendje të shkëlqyer — prandaj procesi ynë fillon me inspektime profesionale dhe të detajuara në vend, të kryera nga ekipet profesionale në Kore.
                                </p>
                                
                                <p class="text-gray-300 text-lg leading-relaxed">
                                    Ne dallojmë për <span class="font-bold text-gold-500">transparencë, korrektësi dhe çmime konkurruese</span> — synimi ynë është të ofrojmë veturën më të mirë me çmimin më të mirë. Për çdo pyetje, inspektim të personalizuar ose ofertë, ekipi ynë është gjithmonë i gatshëm t'ju ndihmojë.
                                </p>
                            </div>

                            <div class="grid grid-cols-3 gap-6 pt-6 border-t border-gray-700">
                                <div class="text-center group hover:transform hover:scale-105 transition-all duration-300">
                                    <div class="text-3xl font-bold text-gold-500 mb-2 group-hover:text-gold-400 transition-colors">100+</div>
                                    <div class="text-gray-400 text-sm font-medium">Veturë të Importuara</div>
                                </div>
                                <div class="text-center group hover:transform hover:scale-105 transition-all duration-300">
                                    <div class="text-3xl font-bold text-gold-500 mb-2 group-hover:text-gold-400 transition-colors">98%</div>
                                    <div class="text-gray-400 text-sm font-medium">Klientë të Kënaqur</div>
                                </div>
                                <div class="text-center group hover:transform hover:scale-105 transition-all duration-300">
                                    <div class="text-3xl font-bold text-gold-500 mb-2 group-hover:text-gold-400 transition-colors">5+</div>
                                    <div class="text-gray-400 text-sm font-medium">Vjet Eksperiencë</div>
                                </div>
                            </div>
                            <div class="pt-6">
                                <button class="bg-gradient-to-r from-gold-500 to-gold-600 hover:from-gold-600 hover:to-gold-700 text-black font-bold py-4 px-8 rounded-xl transition-all duration-300 transform hover:scale-105 shadow-lg hover:shadow-xl flex items-center gap-3 group">
                                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7l7 7-7 7"/>
                                    </svg>
                                    Na Kontaktoni Tani
                                </button>
                            </div>
                        </div>

                        <div class="relative">
                            <div class="relative bg-gradient-to-br from-gold-500 via-gold-600 to-yellow-700 rounded-2xl p-8 h-80 flex items-center justify-center shadow-2xl">
                            
                                <div class="text-black text-center">
                                    <svg class="w-20 h-20 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                    </svg>
                                    <h3 class="text-2xl font-bold text-black">Premium Import</h3>
                                    <p class="text-black/80 text-sm mt-2">Direct from South Korea</p>
                                </div>
                                
                            
                                <div class="absolute -top-3 -left-3 bg-white/10 backdrop-blur-sm rounded-lg p-3 border border-white/20">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <div class="absolute -bottom-3 -right-3 bg-white/10 backdrop-blur-sm rounded-lg p-3 border border-white/20">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                            </div>
                            
                            <div class="absolute -bottom-4 -right-4 bg-gold-500 text-black font-bold py-3 px-6 rounded-xl shadow-lg transform rotate-3 hover:rotate-0 transition-transform duration-300">
                                <span class="flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Cilësi e Garantuar
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-16 pt-12 border-t border-gray-700">
                
                        <div class="group text-center p-6 rounded-2xl bg-dark-700 hover:bg-dark-600 transition-all duration-300 hover:transform hover:scale-105 border border-gray-800 hover:border-gold-500/30">
                            <div class="w-16 h-16 bg-gradient-to-br from-gold-500 to-gold-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                                <svg class="w-8 h-8 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <h4 class="font-bold text-white text-xl mb-3 group-hover:text-gold-400 transition-colors">Siguri dhe Besueshmëri</h4>
                            <p class="text-gray-400 leading-relaxed">Garantojmë cilësinë dhe origjinën e çdo veture me inspektime të detajuara</p>
                        </div>
                        
                        <div class="group text-center p-6 rounded-2xl bg-dark-700 hover:bg-dark-600 transition-all duration-300 hover:transform hover:scale-105 border border-gray-800 hover:border-gold-500/30">
                            <div class="w-16 h-16 bg-gradient-to-br from-gold-500 to-gold-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                                <svg class="w-8 h-8 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
                                </svg>
                            </div>
                            <h4 class="font-bold text-white text-xl mb-3 group-hover:text-gold-400 transition-colors">Transparencë e Plotë</h4>
                            <p class="text-gray-400 leading-relaxed">Të gjitha detajet e veturës janë të qarta dhe të dokumentuara plotësisht</p>
                        </div>
                        
                        <div class="group text-center p-6 rounded-2xl bg-dark-700 hover:bg-dark-600 transition-all duration-300 hover:transform hover:scale-105 border border-gray-800 hover:border-gold-500/30">
                            <div class="w-16 h-16 bg-gradient-to-br from-gold-500 to-gold-600 rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                                <svg class="w-8 h-8 text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/>
                                </svg>
                            </div>
                            <h4 class="font-bold text-white text-xl mb-3 group-hover:text-gold-400 transition-colors">Cilësi Premium</h4>
                            <p class="text-gray-400 leading-relaxed">Vetura të zgjedhura me kujdes dhe të inspektuara nga ekspertët tanë</p>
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

            $('#brand').on('change', function() {
                const brandId = $(this).val();
                const brandText = $(this).find('option:selected').text();

                resetDropdown('#model', 'Zgjidh Modelin', true);
                
                if (brandId) {
                    loadModels(brandId, brandText);
                } else {
               
                    $('#model').prop('disabled', true).niceSelect('update');
                }
            });

            refreshYearOptions();
            refreshKmOptions();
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

        function refreshYearOptions(changedId) {
            const from = parseInt($('#from_year').val());
            const to   = parseInt($('#to_year').val());

          
            $('#to_year option, #from_year option').prop('disabled', false);

           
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

            if (!isNaN(from) && !isNaN(to) && to < from) {
                if (changedId === 'from_year') {
                    $('#to_year').val('');
                } else {
                    $('#from_year').val('');
                }
            }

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

        $('#from_year, #to_year').on('change', function(){ refreshYearOptions(this.id); });
        $('#from_km, #to_km').on('change', function(){ refreshKmOptions(this.id); });
    </script>
</body>
</html>