<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ovqat Dastavka Qilish</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #3b82f6;
            --primary-rgb: 59, 130, 246;
            --primary-hover: #2563eb;
            --accent: #06b6d4;
            --accent-rgb: 6, 182, 212;
            
            --bg-gradient: radial-gradient(circle at 50% 0%, #0c152b 0%, #030712 100%);
            
            --card-bg: rgba(13, 20, 38, 0.65);
            --card-border: rgba(59, 130, 246, 0.15);
            --card-border-hover: rgba(59, 130, 246, 0.3);
            
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
            --text-dark: #64748b;
            
            --input-bg: rgba(7, 10, 19, 0.4);
            --input-border: rgba(148, 163, 184, 0.12);
            --input-border-hover: rgba(59, 130, 246, 0.3);
            --input-focus-shadow: rgba(59, 130, 246, 0.25);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg-gradient);
            color: var(--text-main);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Ambient neon glows */
        body::before, body::after {
            content: '';
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            filter: blur(120px);
            z-index: -1;
            opacity: 0.3;
            pointer-events: none;
        }

        body::before {
            background: var(--primary);
            top: 10%;
            left: 10%;
            animation: float-slow 15s infinite alternate ease-in-out;
        }

        body::after {
            background: var(--accent);
            bottom: 10%;
            right: 10%;
            animation: float-slow 20s infinite alternate-reverse ease-in-out;
        }

        @keyframes float-slow {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(60px, 40px) scale(1.15); }
        }

        fieldset {
            border: 1px solid var(--card-border);
            border-radius: 24px;
            padding: 40px;
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.6),
                        inset 0 1px 1px rgba(255, 255, 255, 0.05);
            max-width: 480px;
            width: 100%;
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
        }

        fieldset:hover {
            border-color: var(--card-border-hover);
            box-shadow: 0 30px 60px -10px rgba(0, 0, 0, 0.7),
                        0 0 30px rgba(var(--primary-rgb), 0.15),
                        inset 0 1px 1px rgba(255, 255, 255, 0.08);
            transform: translateY(-4px);
        }

        legend {
            font-size: 0.75rem;
            font-weight: 700;
            color: #60a5fa;
            padding: 6px 16px;
            background: rgba(var(--primary-rgb), 0.1);
            border: 1px solid rgba(var(--primary-rgb), 0.2);
            border-radius: 100px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin: 0 auto;
            text-align: center;
            box-shadow: 0 4px 12px rgba(var(--primary-rgb), 0.15);
            backdrop-filter: blur(5px);
        }

        .form-header {
            text-align: center;
            margin-bottom: 28px;
            margin-top: 15px;
        }

        .form-title {
            font-size: 1.85rem;
            font-weight: 700;
            background: linear-gradient(135deg, #ffffff 30%, #93c5fd 70%, #22d3ee 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 8px;
            letter-spacing: -0.5px;
        }

        .form-subtitle {
            font-size: 0.9rem;
            color: var(--text-muted);
            line-height: 1.4;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-muted);
            transition: color 0.3s ease;
            padding-left: 2px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            width: 100%;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            color: var(--text-dark);
            pointer-events: none;
            transition: all 0.3s ease;
        }

        input {
            width: 100%;
            padding: 14px 16px 14px 48px;
            font-family: inherit;
            font-size: 0.95rem;
            color: #ffffff;
            background: var(--input-bg);
            border: 1px solid var(--input-border);
            border-radius: 12px;
            outline: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        input::placeholder {
            color: var(--text-dark);
            opacity: 0.8;
        }

        input:hover {
            border-color: var(--input-border-hover);
            background: rgba(15, 23, 42, 0.8);
        }

        input:focus {
            border-color: var(--primary);
            background: rgba(7, 10, 19, 0.9);
            box-shadow: 0 0 0 4px var(--input-focus-shadow),
                        0 0 20px rgba(var(--primary-rgb), 0.1);
        }

        .input-group:focus-within label {
            color: #60a5fa;
        }

        .input-group:focus-within .input-icon {
            color: var(--primary);
            filter: drop-shadow(0 0 4px rgba(var(--primary-rgb), 0.4));
            transform: scale(1.05);
        }

        button[type="submit"] {
            margin-top: 12px;
            padding: 16px 24px;
            font-family: inherit;
            font-size: 1rem;
            font-weight: 700;
            color: #ffffff;
            background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%);
            border: none;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 8px 24px rgba(var(--primary-rgb), 0.3),
                        0 2px 6px rgba(var(--accent-rgb), 0.2);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }

        button[type="submit"]::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: 0.5s;
        }

        button[type="submit"]:hover::before {
            left: 100%;
        }

        button[type="submit"]:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 30px rgba(var(--primary-rgb), 0.45),
                        0 4px 12px rgba(var(--accent-rgb), 0.3);
        }

        button[type="submit"]:active {
            transform: translateY(1px);
            box-shadow: 0 4px 12px rgba(var(--primary-rgb), 0.25);
        }

        .btn-icon {
            transition: transform 0.3s ease;
        }

        button[type="submit"]:hover .btn-icon {
            transform: translateX(4px) translateY(-2px) scale(1.1);
        }
    </style>
</head>
<body>
    <fieldset>
        <legend>Dastavka Xizmati</legend>
        <div class="form-header">
            <h2 class="form-title">Taom Buyurtmasi</h2>
            <p class="form-subtitle">Yetkazib berish xizmati tezkor va ishonchli</p>
        </div>
        <form action="./tgbot.php" method="POST">
            <div class="input-group">
                <label for="ism">Ism</label>
                <div class="input-wrapper">
                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    <input type="text" id="ism" name="ism" placeholder="Ismingizni kiriting" required>
                </div>
            </div>
            
            <div class="input-group">
                <label for="raqam">Raqam</label>
                <div class="input-wrapper">
                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                    <input type="text" id="raqam" name="raqam" placeholder="Telefon raqamingiz" required>
                </div>
            </div>
            
            <div class="input-group">
                <label for="ovqat">Ovqat</label>
                <div class="input-wrapper">
                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2v0a5 5 0 0 0-5 5v8c0 1.1.9 2 2 2h3a2 2 0 0 0 2-2z"/><path d="M18 22v-3"/></svg>
                    <input type="text" id="ovqat" name="ovqat" placeholder="Qaysi taomni buyurtma qilasiz?" required>
                </div>
            </div>
            
            <div class="input-group">
                <label for="manzil">Manzil</label>
                <div class="input-wrapper">
                    <svg class="input-icon" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                    <input type="text" id="manzil" name="manzil" placeholder="Yetkazib berish manzili" required>
                </div>
            </div>
 
            <button type="submit">
                <span>Yuborish</span>
                <svg class="btn-icon" xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
            </button>
        </form>
    </fieldset>
</body>
</html>