<div class="bg-white h-16 w-full"></div>
<!-- Hero -->
<section id="hero" class="bg-gradient-to-b from-sky-100 to-white text-gray-800">
    <div class="max-w-7xl mx-auto px-6 py-20 flex flex-col md:flex-row items-center justify-between">
        <div class="md:w-1/2 space-y-6 text-center md:text-left">
            <h1 class="text-4xl md:text-5xl font-extrabold text-sky-700 leading-tight animate-fade-in">
                Selamat Datang di <span class="text-sky-500">SISTA</span>
            </h1>
            <p class="text-lg text-gray-600 animate-fade-in-delay">
                Sistem Informasi Manajemen Tugas Akhir yang membantu mahasiswa, dosen, dan admin dalam proses bimbingan,
                penilaian, dan pengelolaan data tugas akhir secara efisien.
            </p>
            <div class="pt-4 animate-fade-in-delay2">
                <a href="<?= base_url('auth/login'); ?>"
                    class="bg-sky-500 hover:bg-sky-600 text-white font-medium py-3 px-6 rounded-full shadow-md transition-all duration-300 hover:shadow-lg">
                    Mulai Sekarang
                </a>
            </div>
        </div>
        <div class="md:w-1/2 mt-10 md:mt-0 flex justify-center">
            <img src="<?= base_url('assets/img/ilustrasi.svg'); ?>" alt="Ilustrasi SISTA"
                class="w-80 md:w-96 drop-shadow-lg animate-float" />
        </div>
    </div>
</section>

<!-- Fitur -->
<section id="fitur" class="bg-white py-28">
    <div class="max-w-6xl mx-auto px-6">
        <h2 class="text-3xl font-bold text-center text-sky-700 mb-12">Fitur Unggulan</h2>
        <div class="grid md:grid-cols-3 gap-10">
            <div class="p-8 bg-sky-50 rounded-2xl shadow hover:shadow-lg transition-all duration-300">
                <h3 class="text-xl font-semibold text-sky-600 mb-3">Manajemen Tugas Akhir</h3>
                <p class="text-gray-600">Pantau seluruh proses Tugas Akhir mulai dari pendaftaran, pembimbingan, hingga
                    sidang akhir dengan mudah.</p>
            </div>
            <div class="p-8 bg-sky-50 rounded-2xl shadow hover:shadow-lg transition-all duration-300">
                <h3 class="text-xl font-semibold text-sky-600 mb-3">Bimbingan Online</h3>
                <p class="text-gray-600">Fasilitas komunikasi antara dosen pembimbing dan mahasiswa tanpa
                    batasan waktu dan tempat.</p>
            </div>
            <div class="p-8 bg-sky-50 rounded-2xl shadow hover:shadow-lg transition-all duration-300">
                <h3 class="text-xl font-semibold text-sky-600 mb-3">Penilaian Langsung</h3>
                <p class="text-gray-600">Nilai mahasiswa dapat dilihat langsung dan di entry langsung melalui sista.</p>
            </div>
        </div>
    </div>
</section>

<!-- Tentang -->
<section id="tentang" class="bg-sky-50 py-20">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-sky-700 mb-6 animate-fade-in">
            Apa Itu <span class="text-sky-500">SISTA?</span>
        </h2>
        <p class="text-gray-600 text-lg leading-relaxed max-w-3xl mx-auto animate-fade-in-delay">
            <span class="font-semibold text-sky-600">SISTA (Sistem Informasi Manajemen Tugas Akhir)</span>
            adalah platform digital yang dirancang untuk membantu pengelolaan seluruh proses Tugas Akhir di lingkungan
            kampus —
            mulai dari pendaftaran, pembimbingan, penilaian, hingga rekapitulasi hasil akhir.
            Dengan sistem yang modern, terintegrasi, dan mudah digunakan, SISTA hadir untuk meningkatkan efisiensi dan
            transparansi akademik.
        </p>
    </div>
    <div class="max-w-5xl mx-auto mt-16 grid md:grid-cols-3 gap-8 px-6 text-center">
        <div class="p-6 bg-white rounded-2xl shadow hover:shadow-md transition-all duration-300 animate-fade-in">
            <h3 class="text-lg font-semibold text-sky-600 mb-2">Terintegrasi</h3>
            <p class="text-gray-600 text-sm">Data mahasiswa, dosen, dan Tugas Akhir terhubung secara otomatis dan
                real-time.</p>
        </div>
        <div class="p-6 bg-white rounded-2xl shadow hover:shadow-md transition-all duration-300 animate-fade-in-delay">
            <h3 class="text-lg font-semibold text-sky-600 mb-2">Transparan</h3>
            <p class="text-gray-600 text-sm">Setiap tahapan proses dapat dipantau oleh pihak kampus secara jelas dan
                akurat.</p>
        </div>
        <div class="p-6 bg-white rounded-2xl shadow hover:shadow-md transition-all duration-300 animate-fade-in-delay2">
            <h3 class="text-lg font-semibold text-sky-600 mb-2">Efisien</h3>
            <p class="text-gray-600 text-sm">Mengurangi pekerjaan manual dan mempercepat proses administrasi akademik.
            </p>
        </div>
    </div>
</section>

<!-- Kontak -->
<section id="kontak" class="bg-white py-20">
    <div class="max-w-6xl mx-auto px-6 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-sky-700 mb-6 animate-fade-in">
            Hubungi Kami
        </h2>
        <p class="text-gray-600 mb-10 animate-fade-in-delay">
            Punya pertanyaan atau butuh bantuan terkait <span class="text-sky-600 font-semibold">SISTA</span>?
            Kami siap membantu Anda kapan saja.
        </p>

        <div class="grid md:grid-cols-3 gap-8 mt-10">
            <div class="p-8 bg-sky-50 rounded-2xl shadow hover:shadow-md transition-all duration-300 animate-fade-in">
                <div class="flex flex-col items-center space-y-3">
                    <div class="bg-sky-100 p-4 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-sky-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 12H8m8-4H8m4 8h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-sky-700">Email</h3>
                    <p><a href="mailto:info@sista.ac.id" class="text-sky-600 hover:underline">itpa@itpa.ac.id</a></p>
                </div>
            </div>

            <!-- Telepon -->
            <div
                class="p-8 bg-sky-50 rounded-2xl shadow hover:shadow-md transition-all duration-300 animate-fade-in-delay">
                <div class="flex flex-col items-center space-y-3">
                    <div class="bg-sky-100 p-4 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-sky-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 5h2l3.6 7.59-1.35 2.44A2 2 0 007 17h10a2 2 0 001.75-1.06L20 13h2M16 11V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v6" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-sky-700">Telepon</h3>
                    <p class="text-gray-700">(0730) 621916</p>
                </div>
            </div>

            <!-- Alamat -->
            <div
                class="p-8 bg-sky-50 rounded-2xl shadow hover:shadow-md transition-all duration-300 animate-fade-in-delay2">
                <div class="flex flex-col items-center space-y-3">
                    <div class="bg-sky-100 p-4 rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 text-sky-600" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 11c1.657 0 3-1.343 3-3S13.657 5 12 5s-3 1.343-3 3 1.343 3 3 3z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 22s8-4.5 8-10a8 8 0 10-16 0c0 5.5 8 10 8 10z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-sky-700">Alamat</h3>
                    <p class="text-gray-700 max-w-xs mx-auto">Jl. Masik Siagim No.75, Karang Dalo, Kec. Dempo Tengah,
                        Kota Pagar Alam, Sumatera Selatan 31521</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Animasi -->
<style>
.animate-fade-in {
    animation: fadeIn 0.8s ease-in-out forwards;
}

.animate-fade-in-delay {
    animation: fadeIn 1.2s ease-in-out forwards;
}

.animate-fade-in-delay2 {
    animation: fadeIn 1.5s ease-in-out forwards;
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(15px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in {
    animation: fadeIn 0.8s ease-in-out forwards;
}

.animate-fade-in-delay {
    animation: fadeIn 1.2s ease-in-out forwards;
}

.animate-fade-in-delay2 {
    animation: fadeIn 1.5s ease-in-out forwards;
}

@keyframes float {

    0%,
    100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-8px);
    }
}

.animate-fade-in {
    animation: fadeIn 1s ease-in-out;
}

.animate-fade-in-delay {
    animation: fadeIn 1.2s ease-in-out;
}

.animate-fade-in-delay2 {
    animation: fadeIn 1.4s ease-in-out;
}

.animate-float {
    animation: float 4s ease-in-out infinite;
}
</style>