<!-- Bagian Footer PHP -->
<footer class="relative overflow-hidden bg-[#00462E] text-white mt-auto">
  <div class="max-w-7xl sm:px-6 lg:px-12 px-4 pt-8 pb-6 mx-auto">
    <div class="gap-x-6 gap-y-8 md:grid-cols-3 lg:grid-cols-5 grid items-start grid-cols-2">

      <!-- Left -->
      <div class="md:col-span-2 lg:col-span-1 min-w-0 col-span-2">
        <div class="flex items-center gap-3">
          <img
            src="/assets/icon.webp"
            alt="HijauIn"
            width="60"
            height="60" />

          <div>
            <h2 class="text-[30px] font-bold leading-none">
              Hijau<span class="text-[#67A02E]">In</span>
            </h2>

            <p class="mt-1 text-[10px] text-[#CBE8D4]">
              Satu Langkah Hijau Setiap Hari
            </p>
          </div>
        </div>

        <p class="mt-5 text-[13px] leading-7 text-[#D8EEE0]">
          Platform digital untuk membangun kebiasaan ramah lingkungan,
          memantau dampak, dan berkontribusi nyata untuk bumi.
        </p>

        <div class="mt-6 flex items-center gap-5 text-[15px] text-white/90">
          <i class="fa-brands fa-instagram hover:text-white transition cursor-pointer"></i>
          <i class="fa-brands fa-tiktok hover:text-white transition cursor-pointer"></i>
          <i class="fa-brands fa-youtube hover:text-white transition cursor-pointer"></i>
          <i class="fa-brands fa-facebook hover:text-white transition cursor-pointer"></i>
        </div>
      </div>

      <!-- Jelajahi -->
      <div class="min-w-0">
        <h3 class="mb-4 text-[15px] font-semibold">Jelajahi</h3>

        <ul class="space-y-2 text-[13px] leading-6 text-[#D8EEE0]">
          <li><a href="/landpage/index.php" class="hover:underline">Beranda</a></li>
          <li><a href="/landpage/fitur/index.php" class="hover:underline">Fitur</a></li>
          <li><a href="/landpage/cara-kerja/index.php" class="hover:underline">Cara Kerja</a></li>
          <li><a href="/landpage/edukasi/index.php" class="hover:underline">Edukasi</a></li>
          <li><a href="/landpage/komunitas/index.php" class="hover:underline">Komunitas</a></li>
          <li><a href="/landpage/tentang-kami/index.php" class="hover:underline">Tentang Kami</a></li>
        </ul>
      </div>

      <!-- Bantuan -->
      <div class="min-w-0">
        <h3 class="mb-4 text-[15px] font-semibold">Bantuan</h3>

        <ul class="space-y-2 text-[13px] leading-6 text-[#D8EEE0]">
          <li><a href="/landpage/bantuan/faq.php" class="hover:underline">FAQ</a></li>
          <li><a href="/landpage/bantuan/pusat-bantuan.php" class="hover:underline">Pusat Bantuan</a></li>
          <li><a href="/landpage/bantuan/kebijakan-privasi.php" class="hover:underline">Kebijakan Privasi</a></li>
          <li><a href="/landpage/bantuan/syarat-ketentuan.php" class="hover:underline">Syarat & Ketentuan</a></li>
          <li><a href="/landpage/bantuan/hubungi-kami.php" class="hover:underline">Hubungi Kami</a></li>
        </ul>
      </div>

      <!-- Kontak -->
      <div class="min-w-0">
        <h3 class="mb-4 text-[15px] font-semibold">Kontak</h3>

        <div class="space-y-3 text-[13px] text-[#D8EEE0]">
          <div class="flex items-start gap-3">
            <i class="fa-solid fa-envelope mt-1 text-[11px]"></i>
            <span>hello@hijauin.com</span>
          </div>

          <div class="flex items-start gap-3">
            <i class="fa-solid fa-phone-alt mt-1 text-[11px]"></i>
            <span>0812-3456-7890</span>
          </div>

          <div class="flex items-start gap-3">
            <i class="fa-solid fa-map-marker-alt mt-1 text-[11px]"></i>
            <span>
              Jl. Hijau No. 123,
              <br />
              Jakarta, Indonesia
            </span>
          </div>
        </div>
      </div>

    </div>

    <!-- Bottom -->
    <div class="border-white/10 pt-4 mt-6 border-t">
      <p class="flex flex-wrap items-center justify-center gap-x-2 text-center text-[12px] text-[#D8EEE0]">
        © <?= date('Y'); ?> HijauIn. All rights reserved.
        <span class="text-[#9BE36B]">🍃</span>
      </p>
    </div>
  </div>

  <!-- Ornament kanan -->
  <img
    src="/assets/beranda/d.webp"
    alt=""
    width="350"
    height="350"
    class="-bottom-10 -right-10 opacity-30 absolute pointer-events-none select-none"
    style="width: clamp(10rem, 28vw, 21.875rem); height: auto;" />
</footer>

<!-- JS Libraries: AOS Inisialisasi -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init({
    once: true,
    duration: 800,
  });
</script>
</body>

</html>