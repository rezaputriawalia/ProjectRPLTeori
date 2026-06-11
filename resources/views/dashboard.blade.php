<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIGAP Perawat - Dashboard Utama</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-[#F3EFE9] text-gray-800 antialiased overflow-hidden">

    <div class="flex h-screen w-screen overflow-hidden">

        <aside class="w-64 bg-[#FAF8F5] border-r border-[#E5E0D8] flex flex-col justify-between p-5 shrink-0">
            <div>
                <div class="mb-8 pl-1">
                    <h1 class="text-xl font-bold text-[#3A6B56] tracking-tight">SIGAP Perawat</h1>
                    <p class="text-[11px] text-gray-400 font-medium tracking-wide">Rumah Sakit Jiwa</p>
                </div>

                <nav class="space-y-1">
                    <a href="#" class="flex items-center space-x-3 bg-[#E5ECE9] text-[#3A6B56] px-4 py-2.5 rounded-xl font-bold text-xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2H6a2 2 0 01-2-2v-4zM14 16a2 2 0 012-2h2a2 2 0 012 2v4a2 2 0 01-2 2h-2a2 2 0 01-2-2v-4z"></path></svg>
                        <span>Beranda</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 text-gray-500 hover:bg-gray-50 px-4 py-2.5 rounded-xl font-semibold text-xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                        <span>Registrasi Pasien Baru</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 text-gray-500 hover:bg-gray-50 px-4 py-2.5 rounded-xl font-semibold text-xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
                        <span>Data Pasien</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 text-gray-500 hover:bg-gray-50 px-4 py-2.5 rounded-xl font-semibold text-xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span>Jadwal Visite</span>
                    </a>
                    <a href="#" class="flex items-center space-x-3 text-gray-500 hover:bg-gray-50 px-4 py-2.5 rounded-xl font-semibold text-xs transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span>CPPT</span>
                    </a>
                </nav>
            </div>

            <button class="w-full bg-[#3A6B56] hover:bg-[#2B5241] text-white py-3 px-4 rounded-xl font-bold text-xs flex items-center justify-center space-x-2 transition shadow-sm cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
                <span>Pendaftaran Baru</span>
            </button>
        </aside>

        <div class="flex-1 flex flex-col h-full overflow-hidden">
            
            <div class="flex-1 flex overflow-hidden">
                
                <main class="flex-1 p-6 overflow-y-auto">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h2 class="text-xl font-bold text-gray-800 tracking-tight">Dashboard Utama</h2>
                            <p class="text-[11px] text-gray-400 font-medium mt-0.5">Selamat datang kembali, <span class="font-bold text-gray-600">{{ Auth::user()->name ?? 'Ayu Lestari' }}</span>. Berikut ringkasan hari ini di Bangsal Anggrek.</p>
                        </div>
                        <div class="bg-[#FAF8F5] text-amber-800 text-[11px] font-bold px-3 py-1.5 rounded-xl flex items-center space-x-1.5 border border-[#E5E0D8]">
                            <svg class="w-3.5 h-3.5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                            <span>Senin, 24 Mei 2024</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div class="bg-[#FAF8F5] p-4 rounded-2xl border border-[#E5E0D8] flex justify-between items-start">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Total Pasien di Bangsal</p>
                                <h3 class="text-3xl font-black text-gray-800 mt-1">24</h3>
                                <p class="text-[10px] text-gray-400 mt-2 flex items-center">
                                    <svg class="w-3 h-3 mr-1 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                                    2 pasien baru masuk hari ini
                                </p>
                            </div>
                            <div class="p-2 bg-[#E5ECE9] rounded-xl text-[#3A6B56]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                        </div>
                        <div class="bg-[#FAF8F5] p-4 rounded-2xl border border-[#E5E0D8] flex justify-between items-start">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Pasien Hari Ini</p>
                                <h3 class="text-3xl font-black text-gray-800 mt-1">08</h3>
                                <p class="text-[10px] text-amber-600 font-semibold mt-2 flex items-center">
                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    4 menunggu observasi
                                </p>
                            </div>
                            <div class="p-2 bg-amber-50 rounded-xl text-amber-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m2.828-9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>
                            </div>
                        </div>
                        <div class="bg-[#FAF8F5] p-4 rounded-2xl border border-[#E5E0D8] flex justify-between items-start">
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider">Monitoring Selesai</p>
                                <h3 class="text-3xl font-black text-gray-800 mt-1">12</h3>
                                <p class="text-[10px] text-gray-400 mt-2 flex items-center">
                                    <svg class="w-3 h-3 mr-1 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    50% dari total target hari ini
                                </p>
                            </div>
                            <div class="p-2 bg-emerald-50 rounded-xl text-[#3A6B56]">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#FAF8F5] rounded-2xl border border-[#E5E0D8] shadow-sm overflow-hidden">
                        <div class="p-4 flex justify-between items-center border-b border-[#E5E0D8]">
                            <div>
                                <h4 class="text-sm font-bold text-gray-800">Daftar Pasien di Bangsal Anggrek</h4>
                                <p class="text-[10px] text-gray-400 font-medium mt-0.5">Manajemen pemantauan kondisi pasien rawat inap.</p>
                            </div>
                            <div class="flex items-center space-x-1.5">
                                <button class="flex items-center space-x-1 border border-[#E5E0D8] text-gray-600 px-2.5 py-1.5 rounded-xl text-[11px] font-bold bg-white hover:bg-gray-50 transition cursor-pointer">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 13.293A1 1 0 013 12.586V4z"></path></svg>
                                    <span>Filter</span>
                                </button>
                                <button class="flex items-center space-x-1 border border-[#E5E0D8] text-gray-600 px-2.5 py-1.5 rounded-xl text-[11px] font-bold bg-white hover:bg-gray-50 transition cursor-pointer">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                                    <span>Export</span>
                                </button>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="text-gray-400 uppercase text-[9px] font-bold tracking-wider border-b border-[#E5E0D8] bg-[#FAF8F5]">
                                        <th class="py-3 px-4">No. RM</th>
                                        <th class="py-3 px-4">Nama Pasien</th>
                                        <th class="py-3 px-4">Status</th>
                                        <th class="py-3 px-4">Tgl Masuk</th>
                                        <th class="py-3 px-4">Dokter</th>
                                        <th class="py-3 px-4 text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E5E0D8]/60 text-xs bg-white">
                                    <tr class="hover:bg-[#FCFAF7] transition">
                                        <td class="py-3 px-4 font-bold text-[#3A6B56]">#RM-240101</td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center space-x-2.5">
                                                <div class="w-7 h-7 bg-[#E5ECE9] text-[#3A6B56] rounded-full flex items-center justify-center font-bold text-[10px]">AS</div>
                                                <div>
                                                    <p class="font-bold text-gray-800">Ahmad Subarjo</p>
                                                    <p class="text-[10px] text-gray-400">Laki-laki, 45 Thn</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="px-2 py-0.5 text-[9px] font-bold bg-rose-50 text-rose-600 rounded-full border border-rose-100">● Kritis</span>
                                        </td>
                                        <td class="py-3 px-4 text-gray-500">20 Mei 2024</td>
                                        <td class="py-3 px-4 text-gray-600 font-medium">dr. Siska Pratama, Sp.KJ</td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center justify-center space-x-1">
                                                <button class="bg-[#3A6B56] hover:bg-[#2B5241] text-white px-2.5 py-1.5 rounded-lg font-bold text-[11px] transition flex items-center cursor-pointer"><svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>Monitor</button>
                                                <button class="border border-[#E5E0D8] bg-white text-gray-600 hover:bg-gray-50 px-2.5 py-1.5 rounded-lg font-bold text-[11px] transition flex items-center cursor-pointer"><svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>CPPT</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-[#FCFAF7] transition">
                                        <td class="py-3 px-4 font-bold text-[#3A6B56]">#RM-240105</td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center space-x-2.5">
                                                <div class="w-7 h-7 bg-amber-100 text-amber-700 rounded-full flex items-center justify-center font-bold text-[10px]">BR</div>
                                                <div>
                                                    <p class="font-bold text-gray-800">Budi Rahardjo</p>
                                                    <p class="text-[10px] text-gray-400">Laki-laki, 32 Thn</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="px-2 py-0.5 text-[9px] font-bold bg-emerald-50 text-emerald-600 rounded-full border border-emerald-100">● Stabil</span>
                                        </td>
                                        <td class="py-3 px-4 text-gray-500">22 Mei 2024</td>
                                        <td class="py-3 px-4 text-gray-600 font-medium">dr. Hendra Setiawan</td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center justify-center space-x-1">
                                                <button class="bg-[#3A6B56] hover:bg-[#2B5241] text-white px-2.5 py-1.5 rounded-lg font-bold text-[11px] transition flex items-center cursor-pointer"><svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>Monitor</button>
                                                <button class="border border-[#E5E0D8] bg-white text-gray-600 hover:bg-gray-50 px-2.5 py-1.5 rounded-lg font-bold text-[11px] transition flex items-center cursor-pointer"><svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>CPPT</button>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="hover:bg-[#FCFAF7] transition">
                                        <td class="py-3 px-4 font-bold text-[#3A6B56]">#RM-240112</td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center space-x-2.5">
                                                <div class="w-7 h-7 bg-orange-100 text-orange-700 rounded-full flex items-center justify-center font-bold text-[10px]">SM</div>
                                                <div>
                                                    <p class="font-bold text-gray-800">Siti Maryam</p>
                                                    <p class="text-[10px] text-gray-400">Perempuan, 28 Thn</p>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <span class="px-2 py-0.5 text-[9px] font-bold bg-amber-50 text-amber-700 rounded-full border border-amber-100">● Observasi</span>
                                        </td>
                                        <td class="py-3 px-4 text-gray-500">23 Mei 2024</td>
                                        <td class="py-3 px-4 text-gray-600 font-medium">dr. Siska Pratama, Sp.KJ</td>
                                        <td class="py-3 px-4">
                                            <div class="flex items-center justify-center space-x-1">
                                                <button class="bg-[#3A6B56] hover:bg-[#2B5241] text-white px-2.5 py-1.5 rounded-lg font-bold text-[11px] transition flex items-center cursor-pointer"><svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>Monitor</button>
                                                <button class="border border-[#E5E0D8] bg-white text-gray-600 hover:bg-gray-50 px-2.5 py-1.5 rounded-lg font-bold text-[11px] transition flex items-center cursor-pointer"><svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>CPPT</button>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="p-3.5 bg-[#FAF8F5] border-t border-[#E5E0D8] flex justify-between items-center text-[10px] text-gray-400 font-bold">
                            <div>Menampilkan 1-4 dari 24 pasien</div>
                            <div class="flex items-center space-x-1">
                                <button class="p-1 rounded-lg hover:bg-gray-100 transition"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg></button>
                                <button class="px-2 py-0.5 bg-[#3A6B56] text-white rounded-md">1</button>
                                <button class="px-2 py-0.5 hover:bg-gray-200 rounded-md transition">2</button>
                                <button class="px-2 py-0.5 hover:bg-gray-200 rounded-md transition">3</button>
                                <button class="p-1 rounded-lg hover:bg-gray-100 transition"><svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg></button>
                            </div>
                        </div>
                    </div>
                </main>

                <aside class="w-64 bg-[#FAF8F5] border-l border-[#E5E0D8] p-5 flex flex-col justify-between shrink-0 hidden lg:flex">
                    <div>
                        <h4 class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-4">Aktivitas Terbaru</h4>
                        <div class="space-y-4">
                            <div class="flex space-x-2.5 items-start">
                                <div class="w-1.5 h-1.5 rounded-full bg-[#3A6B56] mt-1.5 shrink-0"></div>
                                <div>
                                    <p class="text-xs font-bold text-gray-700 leading-tight">Update CPPT Pasien #RM-240105</p>
                                    <p class="text-[10px] text-gray-400 mt-0.5">10 menit yang lalu</p>
                                </div>
                            </div>
                            <div class="flex space-x-2.5 items-start">
                                <div class="w-1.5 h-1.5 rounded-full bg-amber-500 mt-1.5 shrink-0"></div>
                                <div>
                                    <p class="text-xs font-bold text-gray-700 leading-tight">Pemberian Obat Bangsal Anggrek</p>
                                    <p class="text-[10px] text-gray-400 mt-0.5">1 jam yang lalu</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-[#FCFAF7] border border-[#E5E0D8] p-4 rounded-2xl mt-auto shadow-2xs">
                        <div class="flex items-center space-x-1.5 text-[#3A6B56] mb-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                            <h5 class="text-[10px] font-bold uppercase tracking-wider">Informasi Shift</h5>
                        </div>
                        <p class="text-[11px] text-gray-500 leading-relaxed font-medium">Anda berada pada shift <span class="font-bold text-gray-700">Pagi (07:00 - 14:00)</span>. Pastikan semua observasi TTV dilakukan sebelum serah terima shift siang.</p>
                    </div>
                </aside>

            </div>

            <footer class="h-14 bg-[#FAF8F5] border-t border-[#E5E0D8] px-6 flex justify-between items-center shrink-0 z-10">
                <div class="relative w-72">
                    <input type="text" placeholder="Cari berdasarkan No. RM..." class="w-full bg-[#FCFAF7] text-xs pl-9 pr-4 py-2 rounded-xl border border-[#E5E0D8] focus:outline-none focus:ring-1 focus:ring-[#3A6B56] focus:border-[#3A6B56] placeholder-gray-400 font-semibold">
                    <svg class="w-3.5 h-3.5 text-gray-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>

                <div class="flex items-center space-x-4">
                    <div class="flex space-x-2">
                        <button class="text-gray-400 hover:text-gray-600 p-1 rounded-lg transition relative cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg><span class="w-1.5 h-1.5 bg-rose-500 rounded-full absolute top-1 right-1"></span></button>
                        <button class="text-gray-400 hover:text-gray-600 p-1 rounded-lg transition cursor-pointer"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg></button>
                    </div>
                    
                    <div class="relative flex items-center space-x-2 border-l pl-4 border-[#E5E0D8] h-8" id="profile-container">
                        <div class="text-right">
                            <p class="text-xs font-bold text-gray-700">{{ Auth::user()->name ?? 'Sr. Melati Aminah' }}</p>
                            <p class="text-[9px] text-gray-400 font-bold">Perawat Pelaksana</p>
                        </div>
                        
                        <button onclick="toggleLogoutMenu()" class="w-7 h-7 rounded-full bg-gray-200 overflow-hidden border border-[#E5E0D8] hover:border-[#3A6B56] transition cursor-pointer focus:outline-none">
                            <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=100" alt="avatar" class="w-full h-full object-cover">
                        </button>

                        <div id="logout-menu" class="hidden absolute bottom-12 right-0 w-36 bg-white border border-[#E5E0D8] rounded-xl shadow-lg py-1 z-50">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-xs font-bold text-rose-600 hover:bg-rose-50 flex items-center space-x-2 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                                    <span>Keluar Sistem</span>
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </footer>

        </div>
    </div>

    <script>
        function toggleLogoutMenu() {
            const menu = document.getElementById('logout-menu');
            menu.classList.toggle('hidden');
        }

        // Otomatis menutup pop-up jika pengguna mengklik area luar profil
        window.addEventListener('click', function(e) {
            const container = document.getElementById('profile-container');
            const menu = document.getElementById('logout-menu');
            if (container && !container.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>

</body>
</html>