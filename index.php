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
        .bg-gold-600 { background-color: #b8941f; }
        .text-gold-500 { color: #d4af37; }
        .text-gold-400 { color: #e5c158; }
        .text-gold-300 { color: #f6e2b3; }
        .border-gold-500 { border-color: #d4af37; }
        .bg-dark-900 { background-color: #0a0a0a; }
        .bg-dark-800 { background-color: #1a1a1a; }
        .bg-dark-700 { background-color: #2d2d2d; }
        .bg-dark-600 { background-color: #3d3d3d; }

        /* Hero Section */
        .hero-section {
            position: relative;
            width: 100%;
            min-height: 100vh;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            display: flex;
            flex-direction: column;
        }

        .hero-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(
                180deg,
                rgba(0,0,0,0.95) 0%,
                rgba(0,0,0,0.85) 20%,
                rgba(0,0,0,0.6) 50%,
                rgba(0,0,0,0.4) 70%,
                rgba(0,0,0,0.2) 100%
            );
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 10;
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 2rem 1rem;
            margin-top: 80px;
        }

        .hero-title {
            font-size: clamp(2rem, 5vw, 4.5rem);
            font-weight: 900;
            line-height: 1.1;
            margin-bottom: 1.5rem;
            text-shadow: 0 4px 30px rgba(0,0,0,0.7);
            animation: fadeInUp 1s ease-out;
            letter-spacing: -0.02em;
        }

        .hero-subtitle {
            font-size: clamp(1.1rem, 2.5vw, 1.75rem);
            font-weight: 300;
            margin-bottom: 2.5rem;
            color: rgba(255,255,255,0.9);
            max-width: 800px;
            animation: fadeInUp 1s ease-out 0.2s both;
        }

        .hero-cta {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
            animation: fadeInUp 1s ease-out 0.4s both;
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

        /* Scroll Indicator */
        .scroll-indicator {
            position: absolute;
            bottom: 2rem;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateX(-50%) translateY(0); }
            40% { transform: translateX(-50%) translateY(-10px); }
            60% { transform: translateX(-50%) translateY(-5px); }
        }

        .scroll-icon {
            width: 28px;
            height: 48px;
            border: 2px solid #d4af37;
            border-radius: 20px;
            display: flex;
            justify-content: center;
            padding-top: 8px;
        }

        .scroll-dot {
            width: 4px;
            height: 8px;
            background: #d4af37;
            border-radius: 2px;
            animation: scrollDot 2s infinite;
        }

        @keyframes scrollDot {
            0%, 100% { transform: translateY(0); opacity: 1; }
            50% { transform: translateY(20px); opacity: 0.3; }
        }

        /* Premium Search Container */
        .search-container {
            position: relative;
            background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 24px;
            padding: 3rem 2.5rem;
            box-shadow: 
                0 20px 60px rgba(0,0,0,0.6),
                0 0 60px rgba(212, 175, 55, 0.1),
                inset 0 1px 0 rgba(255,255,255,0.05);
            backdrop-filter: blur(20px);
            margin-top: -120px;
            z-index: 20;
            transition: all 0.4s ease;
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
            margin-bottom: 2.5rem;
        }

        .search-title {
            font-size: clamp(1.75rem, 3vw, 2.5rem);
            font-weight: 800;
            color: #d4af37;
            margin-bottom: 0.75rem;
            letter-spacing: -0.02em;
        }

        .search-subtitle {
            color: rgba(255,255,255,0.6);
            font-size: 1rem;
        }

        /* Premium Form Styling */
        label {
            display: block;
            color: #d4af37;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        /* Nice Select Premium Styling */
        .nice-select {
            background: rgba(26, 26, 26, 0.8);
            border: 1.5px solid rgba(212, 175, 55, 0.25);
            border-radius: 12px;
            color: #fff;
            height: 52px;
            line-height: 50px;
            padding: 0 1.25rem;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.3);
            position: relative;
            z-index: 1;
            width: 100%;
        }

        .nice-select:hover,
        .nice-select:focus {
            border-color: #d4af37;
            background: rgba(26, 26, 26, 0.95);
            box-shadow: 
                0 0 25px rgba(212, 175, 55, 0.25),
                inset 0 2px 4px rgba(0,0,0,0.3);
            transform: translateY(-2px);
        }

        .nice-select.open {
            border-color: #d4af37;
            background: rgba(26, 26, 26, 0.95);
            box-shadow: 
                0 0 25px rgba(212, 175, 55, 0.25),
                inset 0 2px 4px rgba(0,0,0,0.3);
            transform: translateY(-2px);
            z-index: 1000;
        }

        .nice-select .current {
            color: #fff;
            font-weight: 500;
        }

        .nice-select .list {
            background: #1a1a1a;
            border: 1.5px solid rgba(212, 175, 55, 0.3);
            border-radius: 12px;
            box-shadow: 0 15px 50px rgba(0,0,0,0.7);
            max-height: 16rem;
            overflow-y: auto;
            margin-top: 8px;
        }

        .nice-select .list::-webkit-scrollbar {
            width: 8px;
        }

        .nice-select .list::-webkit-scrollbar-track {
            background: #0d0d0d;
            border-radius: 4px;
        }

        .nice-select .list::-webkit-scrollbar-thumb {
            background: #d4af37;
            border-radius: 4px;
        }

        .nice-select .option {
            color: rgba(255,255,255,0.8);
            padding: 0.75rem 1.25rem;
            transition: all 0.2s;
            font-weight: 500;
        }

        .nice-select .option:hover {
            background: rgba(212, 175, 55, 0.15);
            color: #d4af37;
            padding-left: 1.5rem;
        }

        .nice-select .option.selected {
            background: rgba(212, 175, 55, 0.2);
            color: #d4af37;
            font-weight: 600;
        }

        .nice-select .option.disabled {
            opacity: 0.3;
            cursor: not-allowed;
        }

        .nice-select:after {
            border-color: #d4af37;
            right: 1.25rem;
            width: 8px;
            height: 8px;
        }

        /* Premium Button */
        .btn-premium {
            background: linear-gradient(135deg, #d4af37 0%, #f6e2b3 50%, #d4af37 100%);
            background-size: 200% auto;
            color: #000;
            font-weight: 700;
            padding: 0.875rem 2rem;
            border-radius: 12px;
            border: none;
            transition: all 0.4s ease;
            box-shadow: 
                0 6px 25px rgba(212, 175, 55, 0.4),
                inset 0 1px 0 rgba(255,255,255,0.3);
            position: relative;
            overflow: hidden;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.9rem;
        }

        .btn-premium::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
            transition: left 0.6s;
        }

        .btn-premium:hover {
            background-position: right center;
            transform: translateY(-3px);
            box-shadow: 
                0 10px 35px rgba(212, 175, 55, 0.6),
                inset 0 1px 0 rgba(255,255,255,0.3);
        }

        .btn-premium:hover::before {
            left: 100%;
        }

        .btn-premium:active {
            transform: translateY(-1px);
        }

        /* Process Section */
        .process-section {
            background: linear-gradient(180deg, #0a0a0a 0%, #1a1a1a 100%);
            padding: 6rem 1rem;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title {
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 900;
            color: #d4af37;
            margin-bottom: 1rem;
            letter-spacing: -0.02em;
        }

        .section-divider {
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, transparent, #d4af37, transparent);
            margin: 0 auto 1rem;
            border-radius: 2px;
        }

        .section-subtitle {
            color: rgba(255,255,255,0.6);
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .process-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
            gap: 2.5rem;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
        }

        .process-card {
            background: linear-gradient(135deg, rgba(26, 26, 26, 0.9) 0%, rgba(13, 13, 13, 0.9) 100%);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 24px;
            padding: 2.5rem 2rem;
            text-align: center;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
        }

        .process-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle at top right, rgba(212, 175, 55, 0.1), transparent 70%);
            opacity: 0;
            transition: opacity 0.5s;
        }

        .process-card:hover {
            transform: translateY(-15px) scale(1.03);
            border-color: rgba(212, 175, 55, 0.6);
            box-shadow: 
                0 25px 70px rgba(0,0,0,0.4),
                0 0 50px rgba(212, 175, 55, 0.2);
        }

        .process-card:hover::before {
            opacity: 1;
        }

        .process-icon {
            width: 110px;
            height: 110px;
            background: linear-gradient(135deg, #d4af37 0%, #f6e2b3 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 
                0 10px 40px rgba(212, 175, 55, 0.4),
                inset 0 2px 8px rgba(255,255,255,0.3);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        .process-icon::after {
            content: '';
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            border: 2px solid rgba(212, 175, 55, 0.3);
            animation: pulse 3s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
                opacity: 1;
            }
            50% {
                transform: scale(1.15);
                opacity: 0.3;
            }
        }

        .process-card:hover .process-icon {
            transform: scale(1.2) rotate(10deg);
            box-shadow: 
                0 15px 50px rgba(212, 175, 55, 0.6),
                inset 0 2px 8px rgba(255,255,255,0.3);
        }

        .process-step-badge {
            display: inline-block;
            background: rgba(212, 175, 55, 0.2);
            color: #d4af37;
            padding: 0.5rem 1.25rem;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1.25rem;
            border: 1px solid rgba(212, 175, 55, 0.3);
        }

        .process-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #ffffff;
            margin-bottom: 1rem;
            transition: color 0.3s;
        }

        .process-card:hover .process-title {
            color: #d4af37;
        }

        .process-description {
            color: rgba(255,255,255,0.7);
            line-height: 1.7;
            font-size: 1rem;
        }

        /* CTA Section */
        .cta-section {
            margin: 6rem auto;
            max-width: 1100px;
            padding: 0 1rem;
        }

        .cta-container {
            position: relative;
            background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%);
            border-radius: 28px;
            padding: 3.5rem 3rem;
            overflow: hidden;
            box-shadow: 0 20px 70px rgba(0,0,0,0.5);
        }

        .cta-container::before {
            content: '';
            position: absolute;
            inset: -3px;
            background: linear-gradient(45deg, #d4af37, #f6e2b3, #d4af37, #f6e2b3);
            background-size: 400% 400%;
            border-radius: 28px;
            z-index: -1;
            animation: gradientShift 4s ease infinite;
        }

        .cta-glow {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 400px;
            height: 400px;
            background: radial-gradient(circle, rgba(212, 175, 55, 0.25), transparent 70%);
            filter: blur(80px);
            animation: glowPulse 4s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes glowPulse {
            0%, 100% {
                opacity: 0.4;
                transform: translate(-50%, -50%) scale(1);
            }
            50% {
                opacity: 0.7;
                transform: translate(-50%, -50%) scale(1.3);
            }
        }

        .cta-content {
            position: relative;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .cta-text h3 {
            font-size: clamp(1.75rem, 3vw, 2.75rem);
            font-weight: 900;
            color: #fff;
            margin-bottom: 0.5rem;
        }

        .cta-text .highlight {
            color: #d4af37;
        }

        .cta-text p {
            color: rgba(255,255,255,0.7);
            font-size: 1.15rem;
        }

        .btn-cta {
            background: linear-gradient(135deg, #d4af37 0%, #f6e2b3 100%);
            color: #000;
            font-weight: 800;
            padding: 1.25rem 3rem;
            border-radius: 14px;
            border: none;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.4s ease;
            box-shadow: 0 8px 30px rgba(212, 175, 55, 0.5);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            white-space: nowrap;
        }

        .btn-cta:hover {
            transform: translateY(-4px) scale(1.05);
            box-shadow: 0 12px 40px rgba(212, 175, 55, 0.7);
        }

        /* Fade In Animation */
        .fade-in {
            opacity: 0;
            transform: translateY(40px);
            transition: all 1s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-content {
                margin-top: 60px;
            }

            .search-container {
                padding: 2rem 1.5rem;
                margin-top: -80px;
                border-radius: 20px;
            }

            .process-section {
                padding: 4rem 1rem;
            }

            .process-grid {
                gap: 2rem;
            }

            .cta-container {
                padding: 2.5rem 2rem;
            }

            .cta-content {
                flex-direction: column;
                text-align: center;
            }

            .btn-cta {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .search-container {
                padding: 1.5rem 1rem;
            }

            .nice-select {
                height: 48px;
                line-height: 46px;
            }

            .process-icon {
                width: 90px;
                height: 90px;
            }
        }
    </style>
</head>
<body>
    <main>
        <!-- Hero Section -->
        <section class="hero-section" style="background-image: url('./assets/images/auto_atlas_banner.jpg')">
            <div class="hero-overlay"></div>
            
            <?php include_once('./components/header.php') ?>

            <div class="hero-content " >
                <h1 class="hero-title" style="text-transform: uppercase;">
                    Vetura të importuara nga<br>
                    <span class="text-gold-500">Korea e Jugut</span>
                </h1>
                <p class="hero-subtitle">
                    Rezervo një veturë direkt nga Korea e Jugut përmes AutoSallonit tonë 
                </p>
                <div class="hero-cta">
                    <button class="btn-premium" style="padding: 1.25rem 3rem; font-size: 1rem;">
                        <span style="display: flex; align-items: center; gap: 0.75rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                            Eksploro Vetura
                        </span>
                    </button>
                </div>
            </div>

            <div class="scroll-indicator">
                <div class="scroll-icon">
                    <div class="scroll-dot"></div>
                </div>
            </div>
        </section>

        <!-- Search Section -->
        <section style="padding: 0 1.25rem; position: relative;">
            <div style="max-width: 1400px; margin: 0 auto;">
                <div class="search-container">
                    <div class="search-header">
                        <h2 class="search-title text-4xl" style="text-transform: uppercase;">Gjej Veturën Tënde Ideale</h2>
                        <p class="search-subtitle">Përdor filtrat për të gjetur veturën perfekte që plotëson nevojat tuaja</p>
                    </div>

                    <form action="search.php" method="GET" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem;">
                        <div>
                            <label for="brand">Marka</label>
                            <select id="brand" name="brand">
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
                            <label for="model">Modeli</label>
                            <select id="model" name="model" disabled>
                                <option value="">Zgjidh Modelin</option>
                            </select>
                        </div>

                        <div>
                            <label for="fuel">Karburanti</label>
                            <select id="fuel" name="fuel">
                                <option value="">Zgjidh Karburantin</option>
                                <option value="diesel">Dizel</option>
                                <option value="gasoline">Benzin</option>
                                <option value="electric">Elektrik</option>
                                <option value="hybrid">Hibrid</option>
                                <option value="lpg">LPG</option>
                            </select>
                        </div>

                        <div>
                            <label for="from_year">Viti nga</label>
                            <select id="from_year" name="from_year">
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
                            <label for="to_year">Viti deri</label>
                            <select id="to_year" name="to_year">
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
                            <label for="from_km">KM nga</label>
                            <select id="from_km" name="from_km">
                                <option value="">KM nga</option>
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
                            <label for="to_km">KM deri</label>
                            <select id="to_km" name="to_km">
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

                        <div style="display: flex; align-items: flex-end;">
                            <button type="submit" class="btn-premium" style="width: 100%; height: 52px; display: flex; align-items: center; justify-content: center; gap: 0.5rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                    <path d="m21 21-4.34-4.34"/>
                                    <circle cx="11" cy="11" r="8"/>
                                </svg>
                                Kerko
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </section>

        <!-- Process Section -->
        <section class="process-section fade-in">
            <div style="max-width: 1400px; margin: 0 auto; padding: 0 1rem;">
                <div class="section-header">
                    <h2 class="section-title">PROCESI I BLERJES</h2>
                    <div class="section-divider"></div>
                    <p class="section-subtitle">
                        Procesi i thjeshtë dhe i sigurt për të blerë veturën tuaj të ëndrrave
                    </p>
                </div>

                <div class="process-grid">
                    <div class="process-card">
                        <div class="process-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m21 21-4.34-4.34"/>
                                <circle cx="11" cy="11" r="8"/>
                            </svg>
                        </div>
                        <span class="process-step-badge">HAPI 1</span>
                        <h3 class="process-title">Zgjidh veturën</h3>
                        <p class="process-description">
                            Shfleto koleksionin tonë premium të makinave të disponueshme dhe gjej veturën perfekte që plotëson të gjitha nevojat tuaja
                        </p>
                    </div>

                    <div class="process-card">
                        <div class="process-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m21 8-2 2-1.5-3.7A2 2 0 0 0 15.646 5H8.4a2 2 0 0 0-1.903 1.257L5 10 3 8"/>
                                <path d="M7 14h.01"/>
                                <path d="M17 14h.01"/>
                                <rect width="18" height="8" x="3" y="10" rx="2"/>
                                <path d="M5 18v2"/>
                                <path d="M19 18v2"/>
                            </svg>
                        </div>
                        <span class="process-step-badge">HAPI 2</span>
                        <h3 class="process-title">Merr Raportin</h3>
                        <p class="process-description">
                            Agjentët tanë ne Kore të Jugut e bëjnë inspektimin e detajuar të veturës dhe ju dërgojmë një raport të plotë me foto dhe video
                        </p>
                    </div>

                    <div class="process-card">
                        <div class="process-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50"  viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-scroll-text-icon lucide-scroll-text"><path d="M15 12h-5"/><path d="M15 8h-5"/><path d="M19 17V5a2 2 0 0 0-2-2H4"/><path d="M8 21h12a2 2 0 0 0 2-2v-1a1 1 0 0 0-1-1H11a1 1 0 0 0-1 1v1a2 2 0 1 1-4 0V5a2 2 0 1 0-4 0v2a1 1 0 0 0 1 1h3"/></svg>
                        </div>
                        <span class="process-step-badge">HAPI 3</span>
                        <h3 class="process-title">Kontrata dhe pagesa</h3>
                        <p class="process-description">
                            Nëse klienti vendos për veturën, ne përgatisim kontratën dhe fillojmë procesin e pagesës dhe dokumentacionit
                        </p>
                    </div>

                    <div class="process-card">
                        <div class="process-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/>
                                <path d="M15 18H9"/>
                                <path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/>
                                <circle cx="17" cy="18" r="2"/>
                                <circle cx="7" cy="18" r="2"/>
                            </svg>
                        </div>
                        <span class="process-step-badge">HAPI 4</span>
                        <h3 class="process-title">Dorëzimi i veturës</h3>
                        <p class="process-description">
                            Pas procesit të transportit që zgjat rreth 33 ditë, makina juaj arrinë në terminal doganor
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section class="cta-section fade-in">
            <div class="cta-container">
                <div class="cta-glow"></div>
                <div class="cta-content">
                    <div class="cta-text">
                        <h3>Porosit veturën tënde <span class="highlight">sot!</span></h3>
                        <p>Fillo udhëtimin drejt veturës së ëndrrave tua</p>
                    </div>
                    <button class="btn-cta">
                        <span style="display: flex; align-items: center; gap: 0.75rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                                <path d="M5 12h14M12 5l7 7-7 7"/>
                            </svg>
                            Fillo Tani
                        </span>
                    </button>
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section class="fade-in" style="padding: 6rem 1rem; background: linear-gradient(180deg, #0a0a0a 0%, #1a1a1a 100%);" id="rrethNesh">
            <div style="max-width: 1400px; margin: 0 auto;">
                <div class="section-header">
                    <h2 class="section-title">RRETH NESH</h2>
                    <div class="section-divider"></div>
                </div>
                
                <div class="bg-dark-800 p-5 md:p-7" style="border-radius: 28px; box-shadow: 0 20px 70px rgba(0,0,0,0.5); border: 1px solid rgba(128,128,128,0.2);">
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; align-items: center;">
                        <div style="display: flex; flex-direction: column; gap: 2rem;">
                            <div style="display: flex; flex-direction: column; gap: 1.5rem;">
                                <p style="color: #d1d5db; font-size: 1.125rem; line-height: 1.8;">
                                    <span style="font-weight: 700; color: #d4af37; font-size: 1.25rem;">Auto Atlas</span> është kompani e specializuar në importimin e veturave të përzgjedhura nga Korea e Jugut për tregjet e Kosovës dhe Shqipërisë. Ne besojmë se çdo klient meriton një veturë në gjendje të shkëlqyer — prandaj procesi ynë fillon me inspektime profesionale dhe të detajuara në vend, të kryera nga ekipet profesionale në Kore.
                                </p>
                                
                                <p style="color: #d1d5db; font-size: 1.125rem; line-height: 1.8;">
                                    Ne dallojmë për <span style="font-weight: 700; color: #d4af37;">transparencë, korrektësi dhe çmime konkurruese</span> — synimi ynë është të ofrojmë veturën më të mirë me çmimin më të mirë. Për çdo pyetje, inspektim të personalizuar ose ofertë, ekipi ynë është gjithmonë i gatshëm t'ju ndihmojë.
                                </p>
                            </div>

                            <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; padding-top: 1.5rem; border-top: 1px solid rgba(128,128,128,0.3);">
                                <div style="text-align: center; transition: all 0.3s;">
                                    <div class="text-3xl md:text-5xl" style="font-weight: 800; color: #d4af37; margin-bottom: 0.5rem;">500+</div>
                                    <div style="color: #9ca3af; font-size: 0.875rem; font-weight: 500;">Vetura të Importuara</div>
                                </div>
                                <div style="text-align: center; transition: all 0.3s;">
                                    <div class="text-3xl md:text-5xl"  style="font-weight: 800; color: #d4af37; margin-bottom: 0.5rem;">98%</div>
                                    <div style="color: #9ca3af; font-size: 0.875rem; font-weight: 500;">Klientë të Kënaqur</div>
                                </div>
                                <div style="text-align: center; transition: all 0.3s;">
                                    <div class="text-3xl md:text-5xl"  style="font-weight: 800; color: #d4af37; margin-bottom: 0.5rem;">5+</div>
                                    <div style="color: #9ca3af; font-size: 0.875rem; font-weight: 500;">Vjet Eksperiencë</div>
                                </div>
                            </div>

                            <div style="padding-top: 1.5rem;">
                                <button class="btn-premium" style="padding: 1.25rem 2.5rem; font-size: 1rem;">
                                    <span style="display: flex; align-items: center; gap: 0.75rem;">
                                        <svg style="width: 20px; height: 20px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14m-7-7l7 7-7 7"/>
                                        </svg>
                                        Na Kontaktoni Tani
                                    </span>
                                </button>
                            </div>
                        </div>

                        <div style="position: relative;">
                            <div style="position: relative; background: linear-gradient(135deg, #d4af37 0%, #f6e2b3 100%); border-radius: 20px; padding: 3rem; min-height: 320px; display: flex; align-items: center; justify-content: center; box-shadow: 0 20px 60px rgba(212,175,55,0.4);">
                                <div style="text-align: center;">
                                    <svg style="width: 80px; height: 80px; margin: 0 auto 1.5rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                    </svg>
                                    <h3 style="font-size: 2rem; font-weight: 800; color: #000; margin-bottom: 0.5rem;">Import cilësor</h3>
                                    <p style="color: rgba(0,0,0,0.7); font-size: 1rem;">Direkt nga Korea Jugore</p>
                                </div>
                                
                                <div style="position: absolute; top: -12px; left: -12px; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border-radius: 12px; padding: 0.75rem; border: 1px solid rgba(255,255,255,0.2);">
                                    <svg style="width: 24px; height: 24px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                </div>
                                <div style="position: absolute; bottom: -12px; right: -12px; background: rgba(255,255,255,0.15); backdrop-filter: blur(10px); border-radius: 12px; padding: 0.75rem; border: 1px solid rgba(255,255,255,0.2);">
                                    <svg style="width: 24px; height: 24px; color: white;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                            </div>
                            
                            <div style="position: absolute; bottom: -20px; right: -20px; background: #d4af37; color: #000; font-weight: 700; padding: 1rem 1.5rem; border-radius: 14px; box-shadow: 0 10px 30px rgba(212,175,55,0.5); transform: rotate(3deg); transition: transform 0.3s;">
                                <span style="display: flex; align-items: center; gap: 0.5rem;">
                                    <svg style="width: 16px; height: 16px;" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Cilësi e Garantuar
                                </span>
                            </div>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem; margin-top: 4rem; padding-top: 3rem; border-top: 1px solid rgba(128,128,128,0.3);">
                        <div style="text-align: center; padding: 2rem 1.5rem; border-radius: 20px; background: linear-gradient(135deg, rgba(26, 26, 26, 0.9) 0%, rgba(13, 13, 13, 0.9) 100%); border: 1px solid rgba(128,128,128,0.2); transition: all 0.4s;">
                            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #d4af37 0%, #f6e2b3 100%); border-radius: 18px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; box-shadow: 0 8px 25px rgba(212,175,55,0.4);">
                                <svg style="width: 32px; height: 32px; color: #000;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <h4 style="font-weight: 700; color: white; font-size: 1.25rem; margin-bottom: 0.75rem;">Siguri dhe Besueshmëri</h4>
                            <p style="color: #9ca3af; line-height: 1.7;">Garantojmë cilësinë dhe origjinën e çdo veture me inspektime të detajuara</p>
                        </div>
                        
                        <div style="text-align: center; padding: 2rem 1.5rem; border-radius: 20px; background: linear-gradient(135deg, rgba(26, 26, 26, 0.9) 0%, rgba(13, 13, 13, 0.9) 100%); border: 1px solid rgba(128,128,128,0.2); transition: all 0.4s;">
                            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #d4af37 0%, #f6e2b3 100%); border-radius: 18px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; box-shadow: 0 8px 25px rgba(212,175,55,0.4);">
                                <svg style="width: 32px; height: 32px; color: #000;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
                                </svg>
                            </div>
                            <h4 style="font-weight: 700; color: white; font-size: 1.25rem; margin-bottom: 0.75rem;">Transparencë e Plotë</h4>
                            <p style="color: #9ca3af; line-height: 1.7;">Të gjitha detajet e veturës janë të qarta dhe të dokumentuara plotësisht</p>
                        </div>
                        
                        <div style="text-align: center; padding: 2rem 1.5rem; border-radius: 20px; background: linear-gradient(135deg, rgba(26, 26, 26, 0.9) 0%, rgba(13, 13, 13, 0.9) 100%); border: 1px solid rgba(128,128,128,0.2); transition: all 0.4s;">
                            <div style="width: 70px; height: 70px; background: linear-gradient(135deg, #d4af37 0%, #f6e2b3 100%); border-radius: 18px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; box-shadow: 0 8px 25px rgba(212,175,55,0.4);">
                                <svg style="width: 32px; height: 32px; color: #000;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z"/>
                                </svg>
                            </div>
                            <h4 style="font-weight: 700; color: white; font-size: 1.25rem; margin-bottom: 0.75rem;">Cilësi e garantuar</h4>
                            <p style="color: #9ca3af; line-height: 1.7;">Vetura të zgjedhura me kujdes dhe të inspektuara nga ekspertët tanë</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="fade-in" style="padding: 6rem 1rem; background: linear-gradient(180deg, #1a1a1a 0%, #0a0a0a 100%);">
    <div style="max-width: 1100px; margin: 0 auto;">
        <div class="section-header">
            <h2 class="section-title">KALKULATORI I DOGANËS</h2>
            <div class="section-divider"></div>
            <p class="section-subtitle">
                Llogarit koston doganës për veturën tënde
            </p>
        </div>

        <div style="background: linear-gradient(135deg, #1a1a1a 0%, #0d0d0d 100%); border: 1px solid rgba(212, 175, 55, 0.2); border-radius: 28px; padding: 3rem 2.5rem; box-shadow: 0 20px 60px rgba(0,0,0,0.6); position: relative; overflow: hidden;">
            <!-- Animated Background Glow -->
            <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 500px; height: 500px; background: radial-gradient(circle, rgba(212, 175, 55, 0.15), transparent 70%); filter: blur(100px); animation: glowPulse 4s ease-in-out infinite; pointer-events: none;"></div>

            <div style="position: relative; z-index: 10;">
                <form id="customsForm" style="display: grid; gap: 2rem;">
                    <!-- Input Fields Grid -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 2rem;">
                        <!-- Car Price -->
                        <div>
                            <label for="carPrice" style="display: block; color: #d4af37; font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.75rem;">
                                <span style="display: flex; align-items: center; gap: 0.5rem;">
                                    <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Çmimi i Veturës (EUR)
                                </span>
                            </label>
                            <div style="position: relative;">
                                <input 
                                    type="number" 
                                    id="carPrice" 
                                    placeholder="Sheno çmimin" 
                                    min="0"
                                    step="100"
                                    style="width: 100%; background: rgba(26, 26, 26, 0.8); border: 1.5px solid rgba(212, 175, 55, 0.25); border-radius: 12px; color: #fff; height: 56px; padding: 0 1.25rem; font-size: 1rem; transition: all 0.3s ease; box-shadow: inset 0 2px 4px rgba(0,0,0,0.3);"
                                    onfocus="this.style.borderColor='#d4af37'; this.style.boxShadow='0 0 25px rgba(212, 175, 55, 0.25), inset 0 2px 4px rgba(0,0,0,0.3)'; this.style.transform='translateY(-2px)'"
                                    onblur="this.style.borderColor='rgba(212, 175, 55, 0.25)'; this.style.boxShadow='inset 0 2px 4px rgba(0,0,0,0.3)'; this.style.transform='translateY(0)'"
                                >
                                <span style="position: absolute; right: 1.25rem; top: 50%; transform: translateY(-50%); color: #d4af37; font-weight: 600; pointer-events: none;">€</span>
                            </div>
                        </div>


                        <!-- Year -->
                        <div>
                            <label for="year" style="display: block; color: #d4af37; font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.75rem;">
                                <span style="display: flex; align-items: center; gap: 0.5rem;">
                                    <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    Viti i Prodhimit
                                </span>
                            </label>
                            <select 
                                id="year"
                                style="width: 100%; background: rgba(26, 26, 26, 0.8); border: 1.5px solid rgba(212, 175, 55, 0.25); border-radius: 12px; color: #fff; height: 56px; padding: 0 1.25rem; font-size: 1rem; transition: all 0.3s ease; box-shadow: inset 0 2px 4px rgba(0,0,0,0.3); cursor: pointer;"
                                onfocus="this.style.borderColor='#d4af37'; this.style.boxShadow='0 0 25px rgba(212, 175, 55, 0.25), inset 0 2px 4px rgba(0,0,0,0.3)'; this.style.transform='translateY(-2px)'"
                                onblur="this.style.borderColor='rgba(212, 175, 55, 0.25)'; this.style.boxShadow='inset 0 2px 4px rgba(0,0,0,0.3)'; this.style.transform='translateY(0)'"
                            >
                                <option value="">Zgjidh vitin</option>
                                <option value="new">I Ri (0 vjet)</option>
                                <option value="2024">2024</option>
                                <option value="2023">2023</option>
                                <option value="2022">2022</option>
                                <option value="2021">2021</option>
                                <option value="2020">2020</option>
                                <option value="2019">2019</option>
                                <option value="2018">2018</option>
                                <option value="2017">2017</option>
                                <option value="2016">2016</option>
                                <option value="2015">2015</option>
                                <option value="2014">2014</option>
                                <option value="2013">2013</option>
                                <option value="2012">2012</option>
                                <option value="2011">2011</option>
                                <option value="2010">2010</option>
                            </select>
                        </div>

                        <!-- Engine CC -->
                        <div>
                            <label for="engineCC" style="display: block; color: #d4af37; font-weight: 600; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.75rem;">
                                <span style="display: flex; align-items: center; gap: 0.5rem;">
                                    <svg style="width: 18px; height: 18px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                    </svg>
                                    Kapaciteti i Motorit (CC)
                                </span>
                            </label>
                            <div style="position: relative;">
                                <input 
                                    type="number" 
                                    id="engineCC" 
                                    placeholder="Sheno CC" 
                                    min="0"
                                    step="100"
                                    style="width: 100%; background: rgba(26, 26, 26, 0.8); border: 1.5px solid rgba(212, 175, 55, 0.25); border-radius: 12px; color: #fff; height: 56px; padding: 0 1.25rem; font-size: 1rem; transition: all 0.3s ease; box-shadow: inset 0 2px 4px rgba(0,0,0,0.3);"
                                    onfocus="this.style.borderColor='#d4af37'; this.style.boxShadow='0 0 25px rgba(212, 175, 55, 0.25), inset 0 2px 4px rgba(0,0,0,0.3)'; this.style.transform='translateY(-2px)'"
                                    onblur="this.style.borderColor='rgba(212, 175, 55, 0.25)'; this.style.boxShadow='inset 0 2px 4px rgba(0,0,0,0.3)'; this.style.transform='translateY(0)'"
                                >
                                <span style="position: absolute; right: 1.25rem; top: 50%; transform: translateY(-50%); color: #d4af37; font-weight: 600; pointer-events: none;">cc</span>
                            </div>
                        </div>



                    </div>

                    <!-- Result Display -->
                    <div style="background: linear-gradient(135deg, rgba(212, 175, 55, 0.1) 0%, rgba(212, 175, 55, 0.05) 100%); border: 2px solid rgba(212, 175, 55, 0.3); border-radius: 20px; padding: 2.5rem; text-align: center; position: relative; overflow: hidden;">
                        <div style="position: absolute; top: -50%; right: -50%; width: 200px; height: 200px; background: radial-gradient(circle, rgba(212, 175, 55, 0.2), transparent 70%); filter: blur(60px);"></div>
                        
                        <div style="position: relative; z-index: 10;">
                            <label style="display: block; color: rgba(212, 175, 55, 0.8); font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 1rem;">
                                Totali i Taksave Doganore
                            </label>
                            <div style="display: flex; align-items: center; justify-content: center; gap: 1rem; margin-bottom: 1rem;">
                                
                                <input 
                                    type="text" 
                                    id="doganaOutput" 
                                    value="0 €" 
                                    readonly
                                    style="background: transparent; border: none; color: #d4af37; font-size: clamp(2rem, 5vw, 3.5rem); font-weight: 900; text-align: center; width: auto; text-shadow: 0 4px 20px rgba(212, 175, 55, 0.5);"
                                >
                            </div>
                            <p style="color: rgba(255,255,255,0.6); font-size: 0.9rem; line-height: 1.6;">
                                Ky është një vlerësim përafërt i taksave doganore.<br>
                                Kontaktoni për një llogaritje të saktë.
                            </p>
                        </div>
                    </div>

                    <!-- Info Cards -->
                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-top: 1rem;">
                        <div style="background: rgba(26, 26, 26, 0.6); border: 1px solid rgba(212, 175, 55, 0.15); border-radius: 16px; padding: 1.5rem; text-align: center; transition: all 0.3s;" onmouseover="this.style.background='rgba(212, 175, 55, 0.05)'; this.style.borderColor='rgba(212, 175, 55, 0.3)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.background='rgba(26, 26, 26, 0.6)'; this.style.borderColor='rgba(212, 175, 55, 0.15)'; this.style.transform='translateY(0)'">
                            <div style="width: 50px; height: 50px; background: rgba(212, 175, 55, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                                <svg style="width: 24px; height: 24px; color: #d4af37;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <h4 style="color: #d4af37; font-weight: 700; font-size: 0.9rem; margin-bottom: 0.5rem;">TAKSA 10%</h4>
                            <p style="color: rgba(255,255,255,0.6); font-size: 0.85rem;">Mbi çmimin e veturës</p>
                        </div>

                        <div style="background: rgba(26, 26, 26, 0.6); border: 1px solid rgba(212, 175, 55, 0.15); border-radius: 16px; padding: 1.5rem; text-align: center; transition: all 0.3s;" onmouseover="this.style.background='rgba(212, 175, 55, 0.05)'; this.style.borderColor='rgba(212, 175, 55, 0.3)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.background='rgba(26, 26, 26, 0.6)'; this.style.borderColor='rgba(212, 175, 55, 0.15)'; this.style.transform='translateY(0)'">
                            <div style="width: 50px; height: 50px; background: rgba(212, 175, 55, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                                <svg style="width: 24px; height: 24px; color: #d4af37;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <h4 style="color: #d4af37; font-weight: 700; font-size: 0.9rem; margin-bottom: 0.5rem;">AKCIZA</h4>
                            <p style="color: rgba(255,255,255,0.6); font-size: 0.85rem;">Bazuar në CC dhe vit</p>
                        </div>

                        <div style="background: rgba(26, 26, 26, 0.6); border: 1px solid rgba(212, 175, 55, 0.15); border-radius: 16px; padding: 1.5rem; text-align: center; transition: all 0.3s;" onmouseover="this.style.background='rgba(212, 175, 55, 0.05)'; this.style.borderColor='rgba(212, 175, 55, 0.3)'; this.style.transform='translateY(-5px)'" onmouseout="this.style.background='rgba(26, 26, 26, 0.6)'; this.style.borderColor='rgba(212, 175, 55, 0.15)'; this.style.transform='translateY(0)'">
                            <div style="width: 50px; height: 50px; background: rgba(212, 175, 55, 0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                                <svg style="width: 24px; height: 24px; color: #d4af37;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h4 style="color: #d4af37; font-weight: 700; font-size: 0.9rem; margin-bottom: 0.5rem;">TVSH 18%</h4>
                            <p style="color: rgba(255,255,255,0.6); font-size: 0.85rem;">Mbi total (çmim+taksë+akcizë)</p>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

        <?php include_once('./components/footer.php') ?>
    </main>

    <script>
        $(document).ready(function() {
            // Initialize nice-select
            $('select').niceSelect();

            // Scroll animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -80px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));

            // Brand change handler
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

            // Initialize year and km validation
            refreshYearOptions();
            refreshKmOptions();

            // Year and KM change handlers
            $('#from_year, #to_year').on('change', function(){ refreshYearOptions(this.id); });
            $('#from_km, #to_km').on('change', function(){ refreshKmOptions(this.id); });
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
        
        function loadModels(brandId, brandText) {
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
                            $modelSelect.append(`<option value="${model}">${model}</option>`);
                        });
                        
                        $modelSelect.prop('disabled', false);
                        $modelSelect.niceSelect('update');
                    } else {
                        handleError('#model', 'Gabim në ngarkimin e modeleve');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Models API Error:', { status, error, responseText: xhr.responseText });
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
            const to = parseInt($('#to_year').val());

            $('#to_year option, #from_year option').prop('disabled', false);

            if (!isNaN(from)) {
                $('#to_year option').each(function() {
                    const v = parseInt($(this).val());
                    if (!isNaN(v) && v < from) $(this).prop('disabled', true);
                });
            }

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
            const to = parseInt($('#to_km').val());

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
    </script>

<script>
    function calculateDuty() {
        const carPrice = parseFloat(document.getElementById("carPrice").value) || 0;
        const engineCC = parseInt(document.getElementById("engineCC").value) || 0;
        const yearVal = document.getElementById("year").value;
        const currentYear = new Date().getFullYear();
        const outputField = document.getElementById("doganaOutput");

        // Show 0 if any field is empty or invalid
        if (!carPrice || !engineCC || !yearVal) {
            outputField.value = "0 €";
            return;
        }

        // 1. Tax (10% of car price)
        const tax = carPrice * 0.1;

        // 2. Calculate vehicle age
        let years = 0;
        if (yearVal === "new") {
            years = 0;
        } else {
            const yearNum = parseInt(yearVal);
            if (!isNaN(yearNum)) {
                years = currentYear - yearNum;
                // Ensure years is not negative
                if (years < 0) years = 0;
            }
        }

        // 3. Akciza (based on CC and age)
        let akciza = 0;
        if (engineCC <= 1999) {
            if (years === 0) akciza = 0;
            else if (years >= 1 && years <= 8) akciza = 400;
            else if (years === 9) akciza = 600;
            else if (years >= 10) akciza = 700;
        } else if (engineCC >= 2000 && engineCC <= 2999) {
            if (years === 0) akciza = 300;
            else if (years >= 1 && years <= 8) akciza = 400;
            else if (years === 9) akciza = 600;
            else if (years >= 10) akciza = 800;
        } else if (engineCC >= 3000) {
            if (years === 0) akciza = 800;
            else if (years >= 1 && years <= 8) akciza = 1000;
            else if (years === 9) akciza = 1500;
            else if (years >= 10) akciza = 1800;
        }

        // 4. TVSH (18% of total: car price + tax + akciza)
        const tvsh = (carPrice + tax + akciza) * 0.18;

        // 5. Total customs duty
        const customsDuty = tax + akciza + tvsh;

        // 6. Final total (you can add registration/insurance fees here if needed)
        const staticFee = 0;
        const total = customsDuty + staticFee;

        // Update output with formatted number
        try {
            outputField.value = total.toLocaleString("de-DE", {
                minimumFractionDigits: 0,
                maximumFractionDigits: 0
            }) + " €";
        } catch (e) {
            // Fallback if locale formatting fails
            outputField.value = Math.round(total).toLocaleString() + " €";
        }
    }

    // Initialize calculator when DOM is ready
    function initCalculator() {
        const carPriceInput = document.getElementById("carPrice");
        const engineCCInput = document.getElementById("engineCC");
        const yearSelect = document.getElementById("year");

        if (!carPriceInput || !engineCCInput || !yearSelect) {
            console.error("Calculator inputs not found");
            return;
        }

        // Add multiple event listeners to ensure calculation triggers
        carPriceInput.addEventListener("input", calculateDuty);
        carPriceInput.addEventListener("change", calculateDuty);
        carPriceInput.addEventListener("keyup", calculateDuty);
        
        engineCCInput.addEventListener("input", calculateDuty);
        engineCCInput.addEventListener("change", calculateDuty);
        engineCCInput.addEventListener("keyup", calculateDuty);
        
        yearSelect.addEventListener("change", calculateDuty);
        yearSelect.addEventListener("input", calculateDuty);

        // Initial calculation on page load
        calculateDuty();
    }

    // Run initialization when DOM is fully loaded
    if (document.readyState === "loading") {
        document.addEventListener("DOMContentLoaded", initCalculator);
    } else {
        // DOM already loaded
        initCalculator();
    }
</script>


</body>
</html>