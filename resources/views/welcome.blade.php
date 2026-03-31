<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koperasi ASNKS - Portal Utama</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
            min-height: 100vh;
            margin: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .blob-1 { position: absolute; top: 5%; left: 10%; width: 350px; height: 350px; background: #3b82f6; border-radius: 50%; filter: blur(90px); opacity: 0.5; animation: float 7s infinite alternate; }
        .blob-2 { position: absolute; bottom: 5%; right: 10%; width: 450px; height: 450px; background: #60a5fa; border-radius: 50%; filter: blur(120px); opacity: 0.4; animation: float 9s infinite alternate-reverse; }
        
        @keyframes float {
            0% { transform: translateY(0px) translateX(0px) scale(1); }
            100% { transform: translateY(40px) translateX(-20px) scale(1.1); }
        }
        @keyframes pulse-btn {
            0% { box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.3); }
            70% { box-shadow: 0 0 0 15px rgba(255, 255, 255, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 255, 255, 0); }
        }
        .login-btn {
            animation: pulse-btn 2.5s infinite;
        }
    </style>
</head>
<body class="relative overflow-hidden text-white">

    <div class="blob-1"></div>
    <div class="blob-2"></div>

    <div class="relative z-10 w-full max-w-4xl px-4 py-8">
        <div class="glass-card rounded-[2.5rem] p-10 md:p-16 text-center shadow-2xl transition-all duration-700 hover:scale-[1.01] border-t border-l border-white/20">
            
            <div class="mb-10 flex justify-center">
                <div class="h-28 w-28 rounded-full bg-gradient-to-br from-white/20 to-white/5 p-5 shadow-[inset_0_2px_15px_rgba(255,255,255,0.2),0_10px_20px_rgba(0,0,0,0.3)] flex items-center justify-center backdrop-blur-md border border-white/30">
                    <svg class="w-14 h-14 text-white drop-shadow-md" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                </div>
            </div>

            <h1 class="text-5xl md:text-7xl font-extrabold tracking-tight mb-6 drop-shadow-lg text-transparent bg-clip-text bg-gradient-to-r from-white to-blue-200">
                Koperasi ASNKS
            </h1>
            
            <p class="text-lg md:text-2xl text-blue-100/80 max-w-2xl mx-auto mb-14 font-medium leading-relaxed drop-shadow-sm">
                Sistem informasi terpadu untuk pengelolaan Simpanan, Pinjaman, dan Hasil Usaha demi kesejahteraan bersama secara transparan.
            </p>

            <a href="{{ url('/portal') }}" class="group login-btn inline-flex items-center justify-center px-10 py-5 text-xl font-bold text-slate-900 bg-white rounded-full hover:bg-blue-50 transition-all duration-300 transform hover:-translate-y-1 shadow-[0_15px_30px_-5px_rgba(0,0,0,0.5)] focus:outline-none focus:ring-4 focus:ring-blue-300/50">
                <span>Masuk ke Portal Koperasi</span>
                <svg class="w-6 h-6 ml-3 text-blue-600 group-hover:translate-x-1.5 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
            
            <div class="mt-16 pt-8 border-t border-white/10 text-sm md:text-base text-blue-200/60 font-medium tracking-wide">
                &copy; {{ date('Y') }} Koperasi ASNKS. Hak Cipta Dilindungi.
            </div>
        </div>
    </div>

</body>
</html>
