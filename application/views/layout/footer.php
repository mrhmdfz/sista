<!-- FOOTER -->
<footer class="border-t bg-sky-50 border-sky-100">
    <div class="grid gap-10 px-6 py-12 mx-auto text-gray-700 max-w-7xl md:grid-cols-3">

        <!-- Logo & Deskripsi Singkat -->
        <div class="space-y-3">
            <div class="flex items-center space-x-2">
                
                <h2 class="text-xl text-sky-700">SISTA <span class="font-bold">ITPA</span></h2>
            </div>
            <p class="text-sm leading-relaxed text-gray-600">
                Platform manajemen Tugas Akhir modern untuk mendukung efisiensi, transparansi, dan kolaborasi antara
                mahasiswa, dosen, serta admin kampus.
            </p>
        </div>

        <!-- Navigasi Cepat -->
        <div>
            <h3 class="mb-3 text-lg font-semibold text-sky-700">Navigasi</h3>
            <ul class="space-y-2 text-sm">
                <li><a href="<?= base_url('/'); ?>" class="transition hover:text-sky-600">Beranda</a></li>
                <li><a href="<?= base_url(''); ?>#tentang" class="transition hover:text-sky-600">Tentang</a></li>
                <li><a href="<?= base_url(''); ?>#fitur" class="transition hover:text-sky-600">Fitur</a></li>
                <li><a href="<?= base_url(''); ?>#kontak" class="transition hover:text-sky-600">Kontak</a></li>
            </ul>
        </div>

        <!-- Informasi Kampus -->
        <div>
            <h3 class="mb-3 text-lg font-semibold text-sky-700">Informasi</h3>
            <ul class="space-y-1 text-sm text-gray-600">
                <li><span class="font-medium text-sky-600">Kampus:</span> <?= $author;?></li>
                <li><span class="font-medium text-sky-600">Alamat:</span> Jl. Masik Siagim No.75, Karang Dalo, Kec.
                    Dempo Tengah,
                    Kota Pagar Alam, Sumatera Selatan 31521</li>
                <li><span class="font-medium text-sky-600">Email:</span> <a href="mailto:itpa@itpa.ac.id"
                        class="text-sky-600 hover:underline">itpa@itpa.ac.id</a></li>
            </ul>
        </div>
    </div>

    <!-- Bottom Footer -->
    <div class="py-4 bg-white border-t border-sky-100">
        <p class="text-sm text-center text-gray-500">
            Copyright &copy; <?= date('Y'); ?> <span class="font-medium text-sky-600">SISTA</span>. <?=$author;?>
        </p>
    </div>
</footer>