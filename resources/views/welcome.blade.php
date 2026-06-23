<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Halaman Pembuka - Praktikum 3</title> 
        <link rel="preconnect" href="https://fonts.googleapis.com"> 
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> 
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&dis play=swap" rel="stylesheet">
        <style>         
body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; 
background-color: #f8fafc; background-image: radial-gradient(#cbd5e1 2px, transparent 
2px); background-size: 30px 30px; color: #1f2937; display: flex; align-items: center; 
justify-content: center; height: 100vh; margin: 0; text-align: center; }       
.pesan { background: linear-gradient(135deg, #f0f9ff 0%, #ffffff 100%); 
padding: 3.5rem; border: 1px solid #bae6fd; border-top: 5px solid #3b82f6; border
radius: 1.5rem; box-shadow: 0 20px 25px -5px rgba(59, 130, 246, 0.1), 0 8px 10px -6px 
rgba(59, 130, 246, 0.05); max-width: 550px; width: 90%; }          
.badge { display: inline-block; background-color: #ecfdf5; color: 
#059669; padding: 0.5rem 1rem; border-radius: 2rem; font-weight: 600; font-size: 
0.95rem; margin-bottom: 2rem; border: 1px solid #a7f3d0; }        
h1 { color: #0f172a; font-size: 2.8rem; margin: 0 0 0.5rem; font-weight: 
800; letter-spacing: -0.025em; }
h2 { color: #475569; font-size: 1.3rem; font-weight: 600; margin-bottom: 
2rem; border-bottom: 2px solid #e0f2fe; padding-bottom: 1.5rem; } 
p { color: #334155; line-height: 1.7; font-size: 1.1rem; margin-bottom: 
1.5rem; }         
.footer-text { margin-top: 2rem; color: #94a3b8; font-size: 0.95rem; 
font-style: italic; }    
        </style> 
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] flex p-6 lg:p-8 items-center lg:justify-center min-h-screen flex-col">     
        <div class="pesan">
            <div class="badge">🎉 Berhasil Instal Laravel 12</div> 
                <h1>Praktikum 3</h1> 
                <h2>Pengembangan Aplikasi Berbasis Web</h2> 
                <p>Halo, Selamat Datang Mahasiswa!</p> 
                <p>Gunakan waktu praktikum hari ini sebagai ruang untuk berkreasi dan mengeksplorasi hal baru. Tetap semangat, teliti, dan jangan ragu berdiskusi.</p> 
                <div class="footer-text">"Semoga kegiatan belajar hari ini berjalan lancar dan menyenangkan!"</div>
            </div>
        </div>
    </body>
</html>
