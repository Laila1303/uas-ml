<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkyPredict — Prediksi Harga Tiket Pesawat</title>
    <style>
        :root {
            --blue-primary: #0194f3;
            --blue-dark: #0066c4;
            --blue-soft: #eaf6ff;
            --orange-cta: #ff5e1f;
            --orange-hover: #e44b10;
            --text-dark: #172331;
            --text-muted: #5a6a7e;
            --border: #d7e6f4;
            --bg: #f1f6fb;
            --white: #ffffff;
        }

        * {
            box-sizing: border-box;
            font-family: "Segoe UI", -apple-system, BlinkMacSystemFont, Roboto, Arial, sans-serif;
        }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text-dark);
            min-height: 100vh;
            padding-bottom: 52px;
        }

        .navbar {
            background: rgba(0, 102, 196, 0.96);
            backdrop-filter: blur(8px);
            position: sticky;
            top: 0;
            z-index: 60;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
        }

        .navbar-inner {
            max-width: 960px;
            margin: 0 auto;
            padding: 14px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--white);
            text-decoration: none;
            font-weight: 800;
            font-size: 20px;
            letter-spacing: 0.2px;
        }

        .brand-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-icon svg {
            width: 20px;
            height: 20px;
            fill: var(--white);
        }

        .nav-right {
            font-size: 13px;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.9);
        }

        .hero {
            background: linear-gradient(135deg, #0058ad 0%, #0188e6 55%, #2bb5ff 100%);
            color: var(--white);
            padding: 38px 20px 104px;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: "";
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.14) 0%, rgba(255, 255, 255, 0) 70%);
            top: -140px;
            right: -90px;
            pointer-events: none;
        }

        .hero::after {
            content: "";
            position: absolute;
            left: 0;
            right: 0;
            bottom: -1px;
            height: 38px;
            background: var(--bg);
            clip-path: ellipse(65% 100% at 50% 100%);
        }

        .hero-inner {
            max-width: 960px;
            margin: 0 auto;
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            margin: 0 0 10px;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -0.3px;
        }

        .hero p {
            margin: 0;
            font-size: 15.5px;
            color: rgba(255, 255, 255, 0.92);
            max-width: 610px;
            line-height: 1.55;
        }

        .container {
            max-width: 960px;
            margin: -72px auto 0;
            padding: 0 20px;
            position: relative;
            z-index: 5;
        }

        .card {
            background: var(--white);
            border-radius: 18px;
            box-shadow: 0 14px 36px rgba(0, 86, 158, 0.12);
            border: 1px solid #e1edf8;
            overflow: visible;
        }

        .card-header {
            padding: 16px 26px;
            background: linear-gradient(90deg, #ecf7ff 0%, #f7fbff 100%);
            border-bottom: 1px solid var(--border);
            border-radius: 18px 18px 0 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
        }

        .card-header-title {
            display: flex;
            align-items: center;
            gap: 9px;
            color: var(--blue-dark);
            font-weight: 700;
            font-size: 15.5px;
        }

        .card-header-title svg {
            width: 20px;
            height: 20px;
            fill: var(--blue-primary);
        }

        .card-header-hint {
            font-size: 12.5px;
            color: var(--text-muted);
        }

        .card-body {
            padding: 26px;
        }

        .error {
            margin-bottom: 18px;
            padding: 12px 16px;
            border-radius: 10px;
            border: 1px solid #f5c2c7;
            background: #fff5f5;
            color: #b42318;
            font-size: 14px;
            line-height: 1.5;
        }

        /* Trip Type Toggle (Sekali Jalan / Pulang-Pergi) */
        .trip-toggle-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 18px;
        }

        .trip-pills {
            display: inline-flex;
            background: #eef5fb;
            border: 1px solid #d7e6f4;
            border-radius: 999px;
            padding: 4px;
            gap: 4px;
        }

        .trip-pill {
            border: none;
            background: transparent;
            color: var(--text-muted);
            font-size: 13px;
            font-weight: 700;
            padding: 7px 16px;
            border-radius: 999px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .trip-pill.active {
            background: var(--blue-primary);
            color: var(--white);
            box-shadow: 0 3px 10px rgba(1, 148, 243, 0.28);
        }

        .popular-bar {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 7px;
        }

        .popular-label {
            font-size: 12px;
            font-weight: 700;
            color: var(--text-muted);
        }

        .chip-route {
            border: 1px solid #cce3f6;
            background: #f5fbff;
            color: var(--blue-dark);
            font-size: 12px;
            font-weight: 600;
            padding: 5px 11px;
            border-radius: 999px;
            cursor: pointer;
            transition: all 0.15s ease;
        }

        .chip-route:hover {
            background: var(--blue-primary);
            border-color: var(--blue-primary);
            color: var(--white);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px 20px;
        }

        .field-full {
            grid-column: 1 / -1;
        }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: #344054;
            margin-bottom: 6px;
        }

        .field select,
        .field input {
            width: 100%;
            height: 46px;
            padding: 0 13px;
            border: 1.5px solid #cbd9e6;
            border-radius: 11px;
            font-size: 14px;
            color: var(--text-dark);
            background: var(--white);
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
            outline: none;
        }

        .field select:focus,
        .field input:focus {
            border-color: var(--blue-primary);
            box-shadow: 0 0 0 3px rgba(1, 148, 243, 0.16);
        }

        /* Route Row with Reverse Button */
        .route-row {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .route-picker {
            position: relative;
            flex: 1;
        }

        .route-icon-left {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 15px;
            color: var(--blue-primary);
            pointer-events: none;
        }

        .route-search-input {
            padding-left: 38px !important;
            padding-right: 34px !important;
            font-weight: 600;
        }

        .route-arrow {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 11px;
            pointer-events: none;
        }

        .btn-swap {
            height: 46px;
            padding: 0 14px;
            border-radius: 11px;
            border: 1.5px solid var(--blue-primary);
            background: var(--blue-soft);
            color: var(--blue-dark);
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.15s ease;
        }

        .btn-swap:hover {
            background: var(--blue-primary);
            color: var(--white);
        }

        .btn-swap.swapped {
            background: var(--blue-dark);
            border-color: var(--blue-dark);
            color: var(--white);
        }

        .route-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: var(--white);
            border: 1.5px solid #b5d7f4;
            border-radius: 13px;
            box-shadow: 0 14px 32px rgba(0, 74, 143, 0.18);
            max-height: 300px;
            overflow-y: auto;
            z-index: 50;
        }

        .route-dropdown.open {
            display: block;
        }

        .route-option {
            padding: 11px 15px;
            cursor: pointer;
            border-bottom: 1px solid #f0f5fa;
            transition: background 0.12s ease;
        }

        .route-option:last-child {
            border-bottom: none;
        }

        .route-option:hover,
        .route-option.active {
            background: var(--blue-soft);
        }

        .route-option-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--blue-dark);
        }

        .route-option-sub {
            font-size: 12.5px;
            color: var(--text-muted);
            margin-top: 2px;
        }

        .route-empty {
            padding: 14px 15px;
            font-size: 13px;
            color: var(--text-muted);
            text-align: center;
        }

        .actions {
            margin-top: 24px;
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            align-items: center;
        }

        .btn-submit {
            flex: 1;
            min-width: 210px;
            background: linear-gradient(135deg, #ff6c2b 0%, #ff5412 100%);
            color: var(--white);
            border: none;
            border-radius: 11px;
            padding: 14px 28px;
            font-size: 15.5px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 8px 18px rgba(255, 94, 31, 0.28);
            transition: transform 0.12s ease, box-shadow 0.15s ease;
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 22px rgba(255, 94, 31, 0.35);
        }

        .btn-reset {
            background: var(--white);
            color: var(--blue-dark);
            border: 1.5px solid var(--blue-primary);
            border-radius: 11px;
            padding: 13px 22px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            text-align: center;
            transition: background 0.15s ease;
        }

        .btn-reset:hover {
            background: var(--blue-soft);
        }

        /* Boarding Pass Result Card */
        .result-card {
            margin-top: 24px;
            background: var(--white);
            border-radius: 18px;
            box-shadow: 0 14px 36px rgba(0, 86, 158, 0.12);
            border: 1px solid #d5e8fa;
            overflow: hidden;
            position: relative;
        }

        .result-top {
            padding: 24px 26px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            background: linear-gradient(180deg, #f5fbff 0%, #ffffff 100%);
            border-bottom: 2px dashed #cfe2f4;
            position: relative;
        }

        .result-top::before,
        .result-top::after {
            content: "";
            position: absolute;
            bottom: -11px;
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: var(--bg);
            border: 1px solid #d5e8fa;
        }

        .result-top::before { left: -11px; }
        .result-top::after { right: -11px; }

        .route-info {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .airline-row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .airline-name {
            font-size: 17px;
            font-weight: 800;
            color: var(--text-dark);
        }

        .pill {
            font-size: 12px;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 999px;
            background: var(--blue-soft);
            color: var(--blue-dark);
        }

        .pill-gray {
            background: #eef2f6;
            color: #475467;
        }

        .pill-orange {
            background: #fff0e9;
            color: #d9430b;
        }

        .route-visual {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 24px;
            font-weight: 800;
            color: var(--blue-dark);
        }

        .route-line {
            width: 74px;
            height: 2px;
            background: var(--blue-primary);
            position: relative;
        }

        .route-line::after {
            content: "✈";
            position: absolute;
            top: -11px;
            left: 50%;
            transform: translateX(-50%);
            font-size: 15px;
            color: var(--blue-primary);
            background: #fbfdff;
            padding: 0 5px;
        }

        .route-line.pp::after {
            content: "⇄";
            font-weight: 800;
            font-size: 16px;
            top: -12px;
        }

        .route-full-name {
            font-size: 13px;
            color: var(--text-muted);
            line-height: 1.4;
        }

        .price-box {
            text-align: right;
            flex-shrink: 0;
        }

        .price-label {
            font-size: 11.5px;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .price-value {
            font-size: 32px;
            font-weight: 800;
            color: var(--orange-cta);
            margin: 3px 0;
        }

        .price-sub {
            font-size: 12.5px;
            color: var(--blue-dark);
            font-weight: 600;
            margin-bottom: 3px;
        }

        .price-range {
            font-size: 12.5px;
            color: var(--text-muted);
        }

        .price-range strong {
            color: var(--text-dark);
        }

        .result-details {
            padding: 20px 26px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
        }

        .detail-item span {
            display: block;
            font-size: 12px;
            color: var(--text-muted);
            margin-bottom: 3px;
        }

        .detail-item strong {
            font-size: 14.5px;
            color: var(--text-dark);
        }

        .result-footer {
            padding: 13px 26px;
            background: var(--blue-soft);
            border-top: 1px solid var(--border);
            font-size: 13px;
            color: var(--blue-dark);
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            gap: 8px;
        }

        .highlights {
            margin-top: 22px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
        }

        .highlight-box {
            background: var(--white);
            border: 1px solid #e1edf8;
            border-radius: 14px;
            padding: 16px 18px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
            box-shadow: 0 4px 14px rgba(0, 86, 158, 0.05);
        }

        .highlight-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--blue-soft);
            color: var(--blue-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            flex-shrink: 0;
        }

        .highlight-box strong {
            display: block;
            font-size: 14px;
            margin-bottom: 2px;
        }

        .highlight-box span {
            font-size: 12.5px;
            color: var(--text-muted);
            line-height: 1.4;
        }

        .footer-note {
            max-width: 960px;
            margin: 26px auto 0;
            padding: 0 20px;
            text-align: center;
            font-size: 12.5px;
            color: var(--text-muted);
        }

        @media (max-width: 760px) {
            .highlights { grid-template-columns: 1fr; }
            .result-details { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 640px) {
            .hero { padding: 28px 18px 94px; }
            .hero h1 { font-size: 24px; }
            .hero p { font-size: 14px; }
            .container { padding: 0 14px; }
            .card-body { padding: 18px; }
            .card-header { padding: 14px 18px; }
            .grid { grid-template-columns: 1fr; }
            .nav-right { display: none; }
            .route-row { flex-direction: column; align-items: stretch; }
            .btn-swap { justify-content: center; }
            .result-top {
                flex-direction: column;
                align-items: flex-start;
                padding: 20px 18px;
            }
            .price-box { text-align: left; }
            .price-value { font-size: 26px; }
            .result-details { padding: 16px 18px; }
            .result-footer { padding: 12px 18px; }
            .btn-submit, .btn-reset { width: 100%; }
        }
    </style>
</head>
<body>

@php
    $daftarRute = [
        'CGK-SUB' => [
            'asal' => 'Jakarta (CGK)', 'tujuan' => 'Surabaya (SUB)',
            'asal_b' => 'Bandara Soekarno-Hatta', 'tujuan_b' => 'Bandara Juanda',
        ],
        'CGK-YIA' => [
            'asal' => 'Jakarta (CGK)', 'tujuan' => 'Yogyakarta (YIA)',
            'asal_b' => 'Bandara Soekarno-Hatta', 'tujuan_b' => 'Bandara Internasional Yogyakarta',
        ],
        'CGK-DPS' => [
            'asal' => 'Jakarta (CGK)', 'tujuan' => 'Denpasar / Bali (DPS)',
            'asal_b' => 'Bandara Soekarno-Hatta', 'tujuan_b' => 'Bandara I Gusti Ngurah Rai',
        ],
        'CGK-PLM' => [
            'asal' => 'Jakarta (CGK)', 'tujuan' => 'Palembang (PLM)',
            'asal_b' => 'Bandara Soekarno-Hatta', 'tujuan_b' => 'Bandara Sultan Mahmud Badaruddin II',
        ],
        'CGK-PKU' => [
            'asal' => 'Jakarta (CGK)', 'tujuan' => 'Pekanbaru (PKU)',
            'asal_b' => 'Bandara Soekarno-Hatta', 'tujuan_b' => 'Bandara Sultan Syarif Kasim II',
        ],
        'CGK-BTH' => [
            'asal' => 'Jakarta (CGK)', 'tujuan' => 'Batam (BTH)',
            'asal_b' => 'Bandara Soekarno-Hatta', 'tujuan_b' => 'Bandara Hang Nadim',
        ],
        'CGK-PDG' => [
            'asal' => 'Jakarta (CGK)', 'tujuan' => 'Padang (PDG)',
            'asal_b' => 'Bandara Soekarno-Hatta', 'tujuan_b' => 'Bandara Minangkabau',
        ],
        'KNO-CGK' => [
            'asal' => 'Medan (KNO)', 'tujuan' => 'Jakarta (CGK)',
            'asal_b' => 'Bandara Kualanamu', 'tujuan_b' => 'Bandara Soekarno-Hatta',
        ],
        'BTJ-CGK' => [
            'asal' => 'Banda Aceh (BTJ)', 'tujuan' => 'Jakarta (CGK)',
            'asal_b' => 'Bandara Sultan Iskandar Muda', 'tujuan_b' => 'Bandara Soekarno-Hatta',
        ],
        'CGK-BPN' => [
            'asal' => 'Jakarta (CGK)', 'tujuan' => 'Balikpapan (BPN)',
            'asal_b' => 'Bandara Soekarno-Hatta', 'tujuan_b' => 'Bandara Sepinggan',
        ],
        'CGK-PNK' => [
            'asal' => 'Jakarta (CGK)', 'tujuan' => 'Pontianak (PNK)',
            'asal_b' => 'Bandara Soekarno-Hatta', 'tujuan_b' => 'Bandara Supadio',
        ],
        'CGK-LOP' => [
            'asal' => 'Jakarta (CGK)', 'tujuan' => 'Lombok (LOP)',
            'asal_b' => 'Bandara Soekarno-Hatta', 'tujuan_b' => 'Bandara Zainuddin Abdul Madjid',
        ],
        'CGK-UPG' => [
            'asal' => 'Jakarta (CGK)', 'tujuan' => 'Makassar (UPG)',
            'asal_b' => 'Bandara Soekarno-Hatta', 'tujuan_b' => 'Bandara Sultan Hasanuddin',
        ],
        'CGK-MDC' => [
            'asal' => 'Jakarta (CGK)', 'tujuan' => 'Manado (MDC)',
            'asal_b' => 'Bandara Soekarno-Hatta', 'tujuan_b' => 'Bandara Sam Ratulangi',
        ],
        'KNO-SUB' => [
            'asal' => 'Medan (KNO)', 'tujuan' => 'Surabaya (SUB)',
            'asal_b' => 'Bandara Kualanamu', 'tujuan_b' => 'Bandara Juanda',
        ],
    ];

    $labelWaktu = [
        'Pagi'  => 'Pagi (05:00 – 10:59)',
        'Siang' => 'Siang (11:00 – 14:59)',
        'Sore'  => 'Sore (15:00 – 18:59)',
        'Malam' => 'Malam (19:00 – 23:59)',
    ];

    $ruteTerpilih = old('rute', $input['rute'] ?? 'CGK-SUB');
    if (!isset($daftarRute[$ruteTerpilih])) {
        $ruteTerpilih = 'CGK-SUB';
    }

    $jenisPerjalanan = old('jenis_perjalanan', request('jenis_perjalanan', 'sekali_jalan'));
    $isPP = $jenisPerjalanan === 'pp';
    $balikArah = old('balik_arah', request('balik_arah', '0')) === '1';

    $curInfo = $daftarRute[$ruteTerpilih];
    $curLabel = $balikArah
        ? $curInfo['tujuan'] . ' → ' . $curInfo['asal']
        : $curInfo['asal'] . ' → ' . $curInfo['tujuan'];
@endphp

<nav class="navbar">
    <div class="navbar-inner">
        <a href="{{ route('prediksi.index') }}" class="brand">
            <span class="brand-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
                </svg>
            </span>
            <span>SkyPredict</span>
        </a>
        <span class="nav-right">Estimasi Tiket Domestik Indonesia</span>
    </div>
</nav>

<header class="hero">
    <div class="hero-inner">
        <h1>Prediksi Harga Tiket Pesawat</h1>
        <p>Cek perkiraan tarif penerbangan sekali jalan maupun pulang-pergi (PP) secara cepat berdasarkan maskapai, rute bandara, kelas kabin, dan waktu pemesanan.</p>
    </div>
</header>

<main class="container">
    <section class="card">
        <div class="card-header">
            <div class="card-header-title">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M21 16v-2l-8-5V3.5a1.5 1.5 0 0 0-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/>
                </svg>
                <span>Cari Estimasi Penerbangan</span>
            </div>
            <span class="card-header-hint">15 rute dua arah &bull; 6 maskapai domestik</span>
        </div>

        <div class="card-body">
            @if ($errors->any())
                <div class="error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <div class="trip-toggle-row">
                <div class="trip-pills">
                    <button type="button" class="trip-pill {{ !$isPP ? 'active' : '' }}" data-trip="sekali_jalan">Sekali Jalan</button>
                    <button type="button" class="trip-pill {{ $isPP ? 'active' : '' }}" data-trip="pp">Pulang-Pergi (PP)</button>
                </div>

                <div class="popular-bar">
                    <span class="popular-label">Populer:</span>
                    <button type="button" class="chip-route" data-code="CGK-DPS" data-swap="0">Jakarta → Bali</button>
                    <button type="button" class="chip-route" data-code="CGK-PDG" data-swap="1">Padang → Jakarta</button>
                    <button type="button" class="chip-route" data-code="BTJ-CGK" data-swap="0">Banda Aceh → Jakarta</button>
                </div>
            </div>

            <form action="{{ route('prediksi.proses') }}" method="POST" id="formPrediksi">
                @csrf
                <input type="hidden" id="durasi_jam" name="durasi_jam" value="{{ old('durasi_jam', $input['durasi_jam'] ?? '1.5') }}">
                <input type="hidden" id="jenis_perjalanan" name="jenis_perjalanan" value="{{ $jenisPerjalanan }}">
                <input type="hidden" id="balik_arah" name="balik_arah" value="{{ $balikArah ? '1' : '0' }}">

                <div class="grid">
                    <div class="field field-full">
                        <label for="rute_search">Rute Penerbangan (ketik nama kota, kode, atau nama bandara)</label>
                        <div class="route-row">
                            <div class="route-picker" id="routePicker">
                                <span class="route-icon-left">✈</span>
                                <input type="hidden" id="rute" name="rute" value="{{ $ruteTerpilih }}" required>
                                <input
                                    type="text"
                                    id="rute_search"
                                    class="route-search-input"
                                    value="{{ $curLabel }}"
                                    placeholder="Contoh: Padang, Minangkabau, Medan, Bali, Aceh, Makassar..."
                                    autocomplete="off"
                                >
                                <span class="route-arrow">▼</span>

                                <div class="route-dropdown" id="routeDropdown">
                                    @foreach ($daftarRute as $kode => $info)
                                        <div
                                            class="route-option {{ $ruteTerpilih === $kode ? 'active' : '' }}"
                                            data-code="{{ $kode }}"
                                            data-asal="{{ $info['asal'] }}"
                                            data-tujuan="{{ $info['tujuan'] }}"
                                            data-asal-b="{{ $info['asal_b'] }}"
                                            data-tujuan-b="{{ $info['tujuan_b'] }}"
                                            data-search="{{ strtolower($kode . ' ' . $info['asal'] . ' ' . $info['tujuan'] . ' ' . $info['asal_b'] . ' ' . $info['tujuan_b']) }}"
                                        >
                                            <div class="route-option-title">{{ $info['asal'] }} → {{ $info['tujuan'] }}</div>
                                            <div class="route-option-sub">{{ $info['asal_b'] }} → {{ $info['tujuan_b'] }}</div>
                                        </div>
                                    @endforeach
                                    <div class="route-empty" id="routeEmpty" style="display: none;">
                                        Rute tidak ditemukan. Coba ketik nama kota atau bandara lain.
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="btn-swap {{ $balikArah ? 'swapped' : '' }}" id="btnSwap" title="Balik arah keberangkatan & tujuan">
                                <span>⇄</span> Balik Arah
                            </button>
                        </div>
                    </div>

                    <div class="field">
                        <label for="maskapai">Maskapai</label>
                        <select id="maskapai" name="maskapai" required>
                            @foreach (['Garuda Indonesia', 'Batik Air', 'Sriwijaya Air', 'Citilink', 'Super Air Jet', 'Lion Air'] as $item)
                                <option value="{{ $item }}" {{ old('maskapai', $input['maskapai'] ?? '') === $item ? 'selected' : '' }}>
                                    {{ $item }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="kelas">Kelas Penerbangan</label>
                        <select id="kelas" name="kelas" required>
                            @foreach (['Ekonomi', 'Bisnis'] as $item)
                                <option value="{{ $item }}" {{ old('kelas', $input['kelas'] ?? '') === $item ? 'selected' : '' }}>
                                    {{ $item }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="waktu_keberangkatan">Jam Keberangkatan</label>
                        <select id="waktu_keberangkatan" name="waktu_keberangkatan" required>
                            @foreach ($labelWaktu as $val => $text)
                                <option value="{{ $val }}" {{ old('waktu_keberangkatan', $input['waktu_keberangkatan'] ?? '') === $val ? 'selected' : '' }}>
                                    {{ $text }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="hari_keberangkatan">Hari Keberangkatan</label>
                        <select id="hari_keberangkatan" name="hari_keberangkatan" required>
                            @foreach (['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $item)
                                <option value="{{ $item }}" {{ old('hari_keberangkatan', $input['hari_keberangkatan'] ?? '') === $item ? 'selected' : '' }}>
                                    {{ $item }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="transit">Status Transit</label>
                        <select id="transit" name="transit" required>
                            @foreach (['Langsung', '1 Transit'] as $item)
                                <option value="{{ $item }}" {{ old('transit', $input['transit'] ?? '') === $item ? 'selected' : '' }}>
                                    {{ $item }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="field">
                        <label for="waktu_pemesanan_hari">Waktu Pemesanan (Hari Sebelum Berangkat: 1–60)</label>
                        <input
                            type="number"
                            min="1"
                            max="60"
                            id="waktu_pemesanan_hari"
                            name="waktu_pemesanan_hari"
                            value="{{ old('waktu_pemesanan_hari', $input['waktu_pemesanan_hari'] ?? '14') }}"
                            required
                        >
                    </div>
                </div>

                <div class="actions">
                    <button type="submit" class="btn-submit" id="btnSubmit">
                        {{ $isPP ? 'Prediksi Harga Pulang-Pergi' : 'Prediksi Harga Tiket' }}
                    </button>
                    <a href="{{ route('prediksi.index') }}" class="btn-reset">Reset</a>
                </div>
            </form>
        </div>
    </section>

    @isset($hasil)
        @php
            $ruteParts = explode('-', $input['rute']);
            $asalKode = $ruteParts[0] ?? $input['rute'];
            $tujuanKode = $ruteParts[1] ?? '';
            $infoRute = $daftarRute[$input['rute']] ?? null;

            if ($balikArah) {
                $tempKode = $asalKode;
                $asalKode = $tujuanKode;
                $tujuanKode = $tempKode;
            }

            $detailRuteTampil = '';
            if ($infoRute) {
                $detailRuteTampil = $balikArah
                    ? $infoRute['tujuan_b'] . ' → ' . $infoRute['asal_b']
                    : $infoRute['asal_b'] . ' → ' . $infoRute['tujuan_b'];
            }

            $pengali = $isPP ? 2 : 1;
            $hargaTampil = $hasil['harga'] * $pengali;
            $bawahTampil = $hasil['batas_bawah'] * $pengali;
            $atasTampil = $hasil['batas_atas'] * $pengali;
        @endphp

        <section class="result-card">
            <div class="result-top">
                <div class="route-info">
                    <div class="airline-row">
                        <span class="airline-name">{{ $input['maskapai'] }}</span>
                        <span class="pill">{{ $input['kelas'] }}</span>
                        <span class="pill pill-gray">{{ $input['transit'] }}</span>
                        <span class="pill {{ $isPP ? 'pill-orange' : 'pill-gray' }}">
                            {{ $isPP ? 'Pulang-Pergi (PP)' : 'Sekali Jalan' }}
                        </span>
                    </div>
                    <div class="route-visual">
                        <span>{{ $asalKode }}</span>
                        <span class="route-line {{ $isPP ? 'pp' : '' }}"></span>
                        <span>{{ $tujuanKode }}</span>
                    </div>
                    @if ($detailRuteTampil)
                        <div class="route-full-name">{{ $detailRuteTampil }}</div>
                    @endif
                </div>

                <div class="price-box">
                    <div class="price-label">{{ $isPP ? 'Estimasi Total PP' : 'Estimasi Harga Tiket' }}</div>
                    <div class="price-value">Rp {{ number_format($hargaTampil, 0, ',', '.') }}</div>
                    @if ($isPP)
                        <div class="price-sub">Sekitar Rp {{ number_format($hasil['harga'], 0, ',', '.') }} / sekali jalan</div>
                    @endif
                    <div class="price-range">
                        Rentang wajar:
                        <strong>Rp {{ number_format($bawahTampil, 0, ',', '.') }}</strong>
                        –
                        <strong>Rp {{ number_format($atasTampil, 0, ',', '.') }}</strong>
                    </div>
                </div>
            </div>

            <div class="result-details">
                <div class="detail-item">
                    <span>Hari Keberangkatan</span>
                    <strong>{{ $input['hari_keberangkatan'] }}</strong>
                </div>
                <div class="detail-item">
                    <span>Jam Keberangkatan</span>
                    <strong>{{ $labelWaktu[$input['waktu_keberangkatan']] ?? $input['waktu_keberangkatan'] }}</strong>
                </div>
                <div class="detail-item">
                    <span>Estimasi Durasi</span>
                    <strong>~{{ $input['durasi_jam'] }} Jam</strong>
                </div>
                <div class="detail-item">
                    <span>Waktu Pemesanan</span>
                    <strong>H-{{ $input['waktu_pemesanan_hari'] }}</strong>
                </div>
            </div>

            <div class="result-footer">
                <span><strong>Akurasi Model (R²):</strong> {{ number_format($hasil['r2'], 4, ',', '.') }}</span>
                <span><strong>MAE Data Uji:</strong> Rp {{ number_format($hasil['mae'], 0, ',', '.') }}</span>
            </div>
        </section>
    @endisset

    <section class="highlights">
        <div class="highlight-box">
            <div class="highlight-icon">⇄</div>
            <div>
                <strong>Dua Arah &amp; PP</strong>
                <span>Bisa balik arah rute ke Jakarta maupun hitung estimasi pulang-pergi.</span>
            </div>
        </div>
        <div class="highlight-box">
            <div class="highlight-icon">⚡</div>
            <div>
                <strong>Durasi Otomatis</strong>
                <span>Lama terbang dihitung otomatis berdasarkan rute dan status transit.</span>
            </div>
        </div>
        <div class="highlight-box">
            <div class="highlight-icon">📊</div>
            <div>
                <strong>Berbasis Data Historis</strong>
                <span>Dihitung dari dataset 300 penerbangan domestik Indonesia.</span>
            </div>
        </div>
    </section>
</main>

<div class="footer-note">
    Tugas Final Machine Learning &bull; Prediksi Harga Tiket Pesawat Berbasis Web
</div>

<script>
    const baseDurations = {
        'CGK-SUB': 1.5, 'CGK-YIA': 1.2, 'CGK-DPS': 1.9,
        'CGK-PLM': 1.1, 'CGK-PKU': 1.7, 'CGK-BTH': 1.8,
        'CGK-PDG': 1.9, 'KNO-CGK': 2.3, 'BTJ-CGK': 2.8,
        'CGK-BPN': 2.1, 'CGK-PNK': 1.6, 'CGK-LOP': 2.0,
        'CGK-UPG': 2.5, 'CGK-MDC': 3.4, 'KNO-SUB': 2.6
    };

    const picker = document.getElementById('routePicker');
    const searchInput = document.getElementById('rute_search');
    const hiddenInput = document.getElementById('rute');
    const swapInput = document.getElementById('balik_arah');
    const swapBtn = document.getElementById('btnSwap');
    const tripInput = document.getElementById('jenis_perjalanan');
    const tripPills = Array.from(document.querySelectorAll('.trip-pill'));
    const submitBtn = document.getElementById('btnSubmit');
    const durasiInput = document.getElementById('durasi_jam');
    const transitSelect = document.getElementById('transit');
    const dropdown = document.getElementById('routeDropdown');
    const options = Array.from(dropdown.querySelectorAll('.route-option'));
    const emptyMsg = document.getElementById('routeEmpty');
    const chips = Array.from(document.querySelectorAll('.chip-route'));

    function getOptionLabel(opt, isSwapped) {
        return isSwapped
            ? `${opt.dataset.tujuan} → ${opt.dataset.asal}`
            : `${opt.dataset.asal} → ${opt.dataset.tujuan}`;
    }

    function getOptionSub(opt, isSwapped) {
        return isSwapped
            ? `${opt.dataset.tujuanB} → ${opt.dataset.asalB}`
            : `${opt.dataset.asalB} → ${opt.dataset.tujuanB}`;
    }

    function refreshRouteLabels() {
        const isSwapped = swapInput.value === '1';
        swapBtn.classList.toggle('swapped', isSwapped);
        options.forEach(opt => {
            opt.querySelector('.route-option-title').textContent = getOptionLabel(opt, isSwapped);
            opt.querySelector('.route-option-sub').textContent = getOptionSub(opt, isSwapped);
        });
        const selected = options.find(o => o.dataset.code === hiddenInput.value);
        if (selected) {
            searchInput.value = getOptionLabel(selected, isSwapped);
        }
    }

    function updateDuration() {
        const base = baseDurations[hiddenInput.value] || 2.0;
        const extra = transitSelect.value === '1 Transit' ? 1.6 : 0;
        durasiInput.value = (base + extra).toFixed(1);
    }

    function selectRoute(code, forceSwap = null) {
        const target = options.find(o => o.dataset.code === code);
        if (!target) return;
        if (forceSwap !== null) {
            swapInput.value = forceSwap ? '1' : '0';
        }
        hiddenInput.value = target.dataset.code;
        options.forEach(o => o.classList.remove('active'));
        target.classList.add('active');
        dropdown.classList.remove('open');
        refreshRouteLabels();
        updateDuration();
    }

    function filterOptions(keyword) {
        const q = keyword.trim().toLowerCase();
        let found = 0;
        options.forEach(opt => {
            const match = !q || opt.dataset.search.includes(q);
            opt.style.display = match ? 'block' : 'none';
            if (match) found++;
        });
        emptyMsg.style.display = found === 0 ? 'block' : 'none';
    }

    tripPills.forEach(pill => {
        pill.addEventListener('click', () => {
            const mode = pill.dataset.trip;
            tripInput.value = mode;
            tripPills.forEach(p => p.classList.remove('active'));
            pill.classList.add('active');
            submitBtn.textContent = mode === 'pp' ? 'Prediksi Harga Pulang-Pergi' : 'Prediksi Harga Tiket';
        });
    });

    swapBtn.addEventListener('click', () => {
        swapInput.value = swapInput.value === '1' ? '0' : '1';
        refreshRouteLabels();
    });

    searchInput.addEventListener('focus', () => {
        searchInput.select();
        filterOptions('');
        dropdown.classList.add('open');
    });

    searchInput.addEventListener('input', () => {
        filterOptions(searchInput.value);
        dropdown.classList.add('open');
    });

    options.forEach(opt => {
        opt.addEventListener('click', () => selectRoute(opt.dataset.code));
    });

    chips.forEach(chip => {
        chip.addEventListener('click', () => selectRoute(chip.dataset.code, chip.dataset.swap === '1'));
    });

    transitSelect.addEventListener('change', updateDuration);

    document.addEventListener('click', (e) => {
        if (!picker.contains(e.target)) {
            dropdown.classList.remove('open');
            refreshRouteLabels();
        }
    });

    refreshRouteLabels();
    updateDuration();
</script>

</body>
</html>
