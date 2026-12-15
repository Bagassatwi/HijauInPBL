<?php
// 1. Panggil Header & Navbar
$pageTitle = 'Kurangi Plastik Sekali Pakai dalam 7 Hari | HijauIn';
include '../../includes/header.php';
include '../../includes/navbar.php';
?>

<!-- Tailwind CSS CDN with plugins -->
<script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
<style data-purpose="custom-decorations">
  /* Subtle timeline vertical dashed connector */
  .timeline-line {
    position: absolute;
    left: 27px;
    top: 36px;
    bottom: 36px;
    width: 2px;
    background: repeating-linear-gradient(to bottom, #86efac 0, #86efac 6px, transparent 6px, transparent 12px);
  }
</style>
<!-- BEGIN: MainContent -->
<main class="max-w-7xl sm:px-6 lg:px-8 md:py-10 px-4 py-8 mx-auto">
  <!-- Breadcrumb -->
  <div class="mb-6">
    <a class="text-brand-700 hover:text-brand-800 inline-flex items-center gap-2 text-sm font-semibold transition-colors"
      href="../edukasi/">
      <i class="fa-solid fa-arrow-left text-base" aria-hidden="true"></i>
      Kembali ke Edukasi
    </a>
  </div>
  <!-- Article Header & Meta -->
  <header class="max-w-4xl mb-8">
    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 tracking-tight leading-[1.2] mb-4">
      Kurangi Plastik Sekali Pakai dalam 7 Hari <span class="inline-block">🍃</span>
    </h1>
    <div class="flex flex-wrap items-center gap-4 text-sm font-medium text-gray-500">
      <span
        class="px-3.5 py-1 bg-brand-100/70 text-brand-800 font-semibold rounded-full text-xs tracking-wide">Tips</span>
      <div class="flex items-center gap-1.5">
        <i class="fa-regular fa-calendar text-base text-gray-400" aria-hidden="true"></i>
        <span>12 Mei 2024</span>
      </div>
      <span class="w-1.5 h-1.5 bg-gray-300 rounded-full"></span>
      <div class="flex items-center gap-1.5">
        <i class="fa-regular fa-clock text-base text-gray-400" aria-hidden="true"></i>
        <span>5 menit baca</span>
      </div>
    </div>
  </header>
  <!-- Hero Banner Image with Graphic Overlay -->
  <section class="rounded-3xl aspect-video md:aspect-21/8 bg-emerald-900 relative mb-12 overflow-hidden shadow-lg">
    <img loading="lazy" alt="Reusable eco products canvas bag, bottle, glass meal box"
      class="opacity-85 object-cover object-center w-full h-full"
      src="https://lh3.googleusercontent.com/aida-public/AB6AXuBBp5yawSAP8mC5NOLs7syn8FBmTEIADm39exqWKl28spMlYECYFD53Yhf4FP8pavYy61b4091VDXfnNVH9ij5XyKtTR0cS2dQOkV3UouScyyGD-tgAOHAoU1oCCQQ9hkZXcNIPnnJ0lSfu2S_5YsM0KvT73h6f_nOUByrLp4AyjCIQRgiH1y-qGUT3FwDCs30rt-WNNWFubpYlWObUIfv4jUQXoj51affMD0dcxdL3QEWbnpEDZE1X" />
    <div
      class="bg-linear-to-r from-emerald-950/70 via-emerald-900/40 to-transparent md:p-14 absolute inset-0 flex items-center p-8">
      <div class="max-w-md">
        <h2 class="md:text-3xl lg:text-4xl drop-shadow-sm text-2xl font-extrabold leading-tight text-white">
          7 hari kecil, <br />dampak besar <br /><span class="text-emerald-300">untuk bumi kita.</span>
        </h2>
      </div>
    </div>
  </section>
  <!-- Main Two-Column Layout -->
  <div class="lg:grid-cols-12 grid grid-cols-1 gap-10">
    <!-- BEGIN: LeftColumn (Article Body) -->
    <article class="lg:col-span-8">
      <!-- Intro Paragraph -->
      <p class="md:text-lg text-slate-700 mb-8 text-base font-normal leading-relaxed">
        Plastik sekali pakai membutuhkan ratusan tahun untuk terurai dan mencemari lingkungan kita. Yuk, ikuti
        tantangan 7 hari ini untuk mengurangi penggunaan plastik dan mulai hidup lebih hijau!
      </p>
      <!-- 7-Day Timeline Container -->
      <div class="relative pb-6 pl-2 space-y-6">
        <div class="timeline-line"></div>
        <!-- Hari 1 -->
        <div class="group relative flex items-start gap-4">
          <div
            class="bg-brand-50 border-brand-500 shrink-0 text-brand-700 group-hover:scale-110 relative z-10 flex items-center justify-center w-12 h-12 transition-transform border-2 rounded-full shadow-sm">
            <!-- Botol Minum Icon -->
            <i class="fa-solid fa-bottle-water text-2xl" aria-hidden="true"></i>
          </div>
          <div class="pt-1.5">
            <h3 class="text-slate-900 text-base font-bold">Hari 1 – Bawa Botol Minum Sendiri</h3>
            <p class="text-slate-600 mt-1 text-sm leading-relaxed">Biasakan membawa botol minum isi ulang ke mana pun
              kamu pergi.</p>
          </div>
        </div>
        <!-- Hari 2 -->
        <div class="group relative flex items-start gap-4">
          <div
            class="bg-brand-50 border-brand-500 shrink-0 text-brand-700 group-hover:scale-110 relative z-10 flex items-center justify-center w-12 h-12 transition-transform border-2 rounded-full shadow-sm">
            <!-- Tolak Sedotan Icon -->
            <i class="fa-solid fa-ban text-2xl" aria-hidden="true"></i>
          </div>
          <div class="pt-1.5">
            <h3 class="text-slate-900 text-base font-bold">Hari 2 – Tolak Sedotan Plastik</h3>
            <p class="text-slate-600 mt-1 text-sm leading-relaxed">Gunakan sedotan stainless atau tanpa sedotan. Bumi
              akan berterima kasih!</p>
          </div>
        </div>
        <!-- Hari 3 -->
        <div class="group relative flex items-start gap-4">
          <div
            class="bg-brand-50 border-brand-500 shrink-0 text-brand-700 group-hover:scale-110 relative z-10 flex items-center justify-center w-12 h-12 transition-transform border-2 rounded-full shadow-sm">
            <!-- Tas Belanja Icon -->
            <i class="fa-solid fa-bag-shopping text-2xl" aria-hidden="true"></i>
          </div>
          <div class="pt-1.5">
            <h3 class="text-slate-900 text-base font-bold">Hari 3 – Bawa Tas Belanja Sendiri</h3>
            <p class="text-slate-600 mt-1 text-sm leading-relaxed">Tas kain lebih kuat, bisa dipakai berulang kali,
              dan ramah lingkungan.</p>
          </div>
        </div>
        <!-- Hari 4 -->
        <div class="group relative flex items-start gap-4">
          <div
            class="bg-brand-50 border-brand-500 shrink-0 text-brand-700 group-hover:scale-110 relative z-10 flex items-center justify-center w-12 h-12 transition-transform border-2 rounded-full shadow-sm">
            <!-- Daun/Produk Icon -->
            <i class="fa-solid fa-leaf text-2xl" aria-hidden="true"></i>
          </div>
          <div class="pt-1.5">
            <h3 class="text-slate-900 text-base font-bold">Hari 4 – Pilih Produk Tanpa Plastik</h3>
            <p class="text-slate-600 mt-1 text-sm leading-relaxed">Pilih produk dengan kemasan ramah lingkungan atau
              isi ulang.</p>
          </div>
        </div>
        <!-- Hari 5 -->
        <div class="group relative flex items-start gap-4">
          <div
            class="bg-brand-50 border-brand-500 shrink-0 text-brand-700 group-hover:scale-110 relative z-10 flex items-center justify-center w-12 h-12 transition-transform border-2 rounded-full shadow-sm">
            <!-- Wadah Makan Icon -->
            <i class="fa-solid fa-box text-2xl" aria-hidden="true"></i>
          </div>
          <div class="pt-1.5">
            <h3 class="text-slate-900 text-base font-bold">Hari 5 – Gunakan Wadah Makan Sendiri</h3>
            <p class="text-slate-600 mt-1 text-sm leading-relaxed">Bawa kotak makan sendiri untuk mengurangi styrofoam
              dan plastik.</p>
          </div>
        </div>
        <!-- Hari 6 -->
        <div class="group relative flex items-start gap-4">
          <div
            class="bg-brand-50 border-brand-500 shrink-0 text-brand-700 group-hover:scale-110 relative z-10 flex items-center justify-center w-12 h-12 transition-transform border-2 rounded-full shadow-sm">
            <!-- Kantong Plastik Larangan Icon -->
            <i class="fa-solid fa-ban text-2xl" aria-hidden="true"></i>
          </div>
          <div class="pt-1.5">
            <h3 class="text-slate-900 text-base font-bold">Hari 6 – Hindari Kantong Plastik</h3>
            <p class="text-slate-600 mt-1 text-sm leading-relaxed">Biasakan menolak kantong plastik saat berbelanja.
            </p>
          </div>
        </div>
        <!-- Hari 7 -->
        <div class="group relative flex items-start gap-4">
          <div
            class="bg-brand-50 border-brand-500 shrink-0 text-brand-700 group-hover:scale-110 relative z-10 flex items-center justify-center w-12 h-12 transition-transform border-2 rounded-full shadow-sm">
            <!-- Evaluasi/Share Icon -->
            <i class="fa-solid fa-users text-2xl" aria-hidden="true"></i>
          </div>
          <div class="pt-1.5">
            <h3 class="text-slate-900 text-base font-bold">Hari 7 – Evaluasi dan Bagikan</h3>
            <p class="text-slate-600 mt-1 text-sm leading-relaxed">Lihat perubahan kecil yang kamu buat dan ajak orang
              lain untuk melakukan hal yang sama!</p>
          </div>
        </div>
      </div>
      <!-- Callout Banner with Motivational Quote -->
      <div
        class="rounded-2xl bg-linear-to-r from-emerald-50 to-green-100/70 sm:p-7 border-emerald-200/60 relative flex items-center justify-between p-6 mt-8 overflow-hidden border shadow-sm">
        <div class="relative z-10 flex items-start gap-4">
          <div
            class="bg-emerald-600/10 shrink-0 flex items-center justify-center w-12 h-12 overflow-hidden rounded-full">
            <img loading="lazy" src="../../../assets/icon.webp" alt="HijauIn" width="60" height="60"
              class="priority object-contain w-full h-full p-1" />
          </div>
          <div>
            <p class="text-sm sm:text-[15px] font-semibold text-emerald-950 leading-relaxed">
              Perubahan besar dimulai dari langkah-langkah kecil yang kita lakukan setiap hari.
            </p>
            <p class="sm:text-sm text-emerald-800/80 mt-1 text-xs">
              Yuk, terus konsisten untuk masa depan bumi yang lebih baik!
            </p>
          </div>
        </div>
        <!-- Plant Deco on right side -->
        <div class="sm:block shrink-0 hidden opacity-25">
          <i class="fa-solid fa-star text-[96px] text-emerald-700" aria-hidden="true"></i>
        </div>
      </div>
    </article>
    <!-- END: LeftColumn -->
    <!-- BEGIN: RightColumn (Sidebar) -->
    <aside class="lg:col-span-4 space-y-8">
      <!-- Author Profile Card -->
      <div class="rounded-2xl p-6 bg-white border border-gray-100 shadow-sm">
        <h4 class="mb-4 text-sm font-bold tracking-wider text-gray-500 uppercase">Penulis</h4>
        <div class="flex items-center gap-3.5">
          <div
            class="border-emerald-500 bg-brand-50 shrink-0 flex items-center justify-center w-16 h-16 overflow-hidden border-2 rounded-full shadow-sm">
            <img loading="lazy" src="../../../assets/icon.webp" alt="HijauIn" width="60" height="60"
              class="priority object-contain w-full h-full p-1" />
          </div>
          <div>
            <div class="flex items-center gap-1.5">
              <h5 class="text-slate-900 text-base font-bold">Tim HijauIn</h5>
              <span
                class="w-4 h-4 bg-emerald-600 text-white rounded-full flex items-center justify-center text-[10px] font-bold">✓</span>
            </div>
            <p class="text-xs text-gray-500 mt-0.5 leading-snug">Bersama menebar inspirasi untuk hidup lebih hijau.
            </p>
          </div>
        </div>
      </div>
      <!-- Social Share Section -->
      <div class="rounded-2xl p-6 bg-white border border-gray-100 shadow-sm">
        <h4 class="mb-4 text-sm font-bold tracking-wider text-gray-500 uppercase">Bagikan Artikel</h4>
        <div class="flex items-center gap-3">
          <!-- WhatsApp -->
          <button aria-label="Share on WhatsApp"
            class="bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white flex items-center justify-center w-10 h-10 transition-colors rounded-full shadow-xs">
            <i class="fa-brands fa-whatsapp text-xl" aria-hidden="true"></i>
          </button>
          <!-- Facebook -->
          <button aria-label="Share on Facebook"
            class="bg-blue-50 hover:bg-blue-600 hover:text-white flex items-center justify-center w-10 h-10 text-blue-600 transition-colors rounded-full shadow-xs">
            <i class="fa-brands fa-facebook-f text-xl" aria-hidden="true"></i>
          </button>
          <!-- Twitter/X -->
          <button aria-label="Share on Twitter"
            class="bg-sky-50 text-sky-500 hover:bg-sky-500 hover:text-white flex items-center justify-center w-10 h-10 transition-colors rounded-full shadow-xs">
            <i class="fa-brands fa-x-twitter text-base" aria-hidden="true"></i>
          </button>
          <!-- Copy Link -->
          <button aria-label="Copy Article Link"
            class="hover:bg-gray-700 hover:text-white flex items-center justify-center w-10 h-10 text-gray-600 transition-colors bg-gray-100 rounded-full shadow-xs">
            <i class="fa-solid fa-link text-xl" aria-hidden="true"></i>
          </button>
        </div>
      </div>
      <!-- Artikel Terkait List -->
      <div class="rounded-2xl p-6 bg-white border border-gray-100 shadow-sm">
        <h4 class="mb-4 text-sm font-bold tracking-wider text-gray-500 uppercase">Artikel Terkait</h4>
        <div class="space-y-4">
          <!-- Item 1 -->
          <a class="flex gap-3.5 group" href="#">
            <img loading="lazy" alt="Jenis sampah daur ulang"
              class="rounded-xl shrink-0 group-hover:opacity-90 object-cover w-20 h-16 transition-opacity"
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuBIsB9DpddTXojsdGy0Lb4FkzPJi2DVKFaV9aGxUNVaj_sM5RUyRGu74pHq7mjC673sTfNPznyGJNz16q0YxWiuuBpwXlQrSHq1yZjmB4qBV3OhT3ymv-HZ87Q3x46CH9c6NhGoruxn4W0qcZ3EH35U39w53s0x9QvtoJ5_FGQER3Ab_XNF--pQbkRq3oWTnZkYbr81iZtgVjkQuKSXZonop_W_3_mWMs3gG0fITMjzuV8CcIA8wPkO" />
            <div>
              <h5
                class="text-slate-900 group-hover:text-brand-700 line-clamp-2 text-sm font-bold leading-snug transition-colors">
                Mengenal Jenis Sampah dan Cara Mengelolanya
              </h5>
              <span class="inline-flex items-center gap-1 text-[11px] text-gray-400 mt-1 font-medium">
                <i class="fa-regular fa-clock text-xs" aria-hidden="true"></i>
                5 menit baca
              </span>
            </div>
          </a>
          <!-- Item 2 -->
          <a class="flex gap-3.5 group" href="#">
            <img loading="lazy" alt="Eco energy lamp"
              class="rounded-xl shrink-0 group-hover:opacity-90 object-cover w-20 h-16 transition-opacity"
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuD3F-2jJtWW9DNF458GMEK6E702jhu7nz9l5YrMczd2NZacie4dgyGfIYS3EKa9GrdXjQkWCenrnKBTpPtFDWMyWsPOkV_hFGTOusx4oD0uRzAVyFWa6NxfTu6q4R1W3DjKuX0I1ojg03Vgk2Dyb_rxB3jR3UPRzibc28k7n_5l2JPvWKDuavSQIIjfc_CBQ5nAss0_3z-IDputofOYYKEOyG5Jmlw_FyqmF43f6PLuZ9Jy2w7BpBrE" />
            <div>
              <h5
                class="text-slate-900 group-hover:text-brand-700 line-clamp-2 text-sm font-bold leading-snug transition-colors">
                10 Cara Hemat Energi di Rumah
              </h5>
              <span class="inline-flex items-center gap-1 text-[11px] text-gray-400 mt-1 font-medium">
                <i class="fa-regular fa-clock text-xs" aria-hidden="true"></i>
                4 menit baca
              </span>
            </div>
          </a>
          <!-- Item 3 -->
          <a class="flex gap-3.5 group" href="#">
            <img loading="lazy" alt="Penyu laut dan terumbu karang"
              class="rounded-xl shrink-0 group-hover:opacity-90 object-cover w-20 h-16 transition-opacity"
              src="https://lh3.googleusercontent.com/aida-public/AB6AXuASZ_K9bLduV6x3lIVrOebHRkozIJVB7lcvtHWKxLeJl3grcZfm1N8TyeKKurnGkewmX7wd0ZALGtk-41FfMuRG0GSqwsTMKsybFn3EnpA0n02_PGSl6vvveLDXwr8hflaYyYWQ19KZTiCmmE2s0KcGP77-ELOhVZEsEXK3A7pN82y3q2SUK_w1Le0EK4Fzhj1MBUX1kbwvy-gy4op1W8yDSV_bhIAXX3G0hmlnnCvIu4f7qsFkwQs9" />
            <div>
              <h5
                class="text-slate-900 group-hover:text-brand-700 line-clamp-2 text-sm font-bold leading-snug transition-colors">
                Pentingnya Menjaga Ekosistem Laut
              </h5>
              <span class="inline-flex items-center gap-1 text-[11px] text-gray-400 mt-1 font-medium">
                <i class="fa-regular fa-clock text-xs" aria-hidden="true"></i>
                6 menit baca
              </span>
            </div>
          </a>
        </div>
      </div>
      <!-- Community Call to Action Card -->
      <div
        class="rounded-3xl bg-linear-to-br from-emerald-100/80 via-emerald-50 to-white border-emerald-200/50 relative p-6 overflow-hidden border shadow-sm">
        <h4 class="text-emerald-950 text-lg font-extrabold leading-snug">
          Yuk, jadi bagian dari perubahan!
        </h4>
        <p class="sm:text-sm text-emerald-800/90 mt-2 mb-5 text-xs leading-relaxed">
          Setiap langkah kecil yang kamu ambil hari ini, membawa perubahan besar untuk masa depan bumi.
        </p>
        <a class="bg-brand-800 hover:bg-brand-900 rounded-xl inline-flex items-center justify-center w-full gap-2 px-4 py-3 text-sm font-bold text-white transition-all shadow-md"
          href="/landpage/komunitas">
          Gabung Komunitas
          <i class="fa-solid fa-users text-base" aria-hidden="true"></i>
        </a>
        <!-- Graphic representation of sprout & globe -->
        <div class="opacity-90 flex justify-center mt-4">
          <i class="fa-solid fa-seedling text-[96px] text-emerald-600" aria-hidden="true"></i>
        </div>
      </div>
    </aside>
    <!-- END: RightColumn -->
  </div>
  <!-- BEGIN: ArtikelLainnya -->
  <section class="pt-12 mt-16 border-t border-gray-200">
    <div class="flex items-center justify-between mb-8">
      <h3 class="text-slate-900 text-2xl font-bold tracking-tight">Artikel Lainnya</h3>
      <a class="text-brand-700 hover:text-brand-800 group flex items-center gap-1 text-sm font-bold" href="#">
        Lihat Semua
        <span class="transition-transform group-hover:translate-x-0.5">→</span>
      </a>
    </div>
    <div class="md:grid-cols-3 grid grid-cols-1 gap-6">
      <!-- Card 1 -->
      <article
        class="rounded-2xl hover:shadow-md group flex flex-col overflow-hidden transition-shadow bg-white border border-gray-100 shadow-sm">
        <div class="h-44 relative overflow-hidden">
          <img loading="lazy" alt="Menanam pohon"
            class="group-hover:scale-105 object-cover w-full h-full transition-transform duration-300"
            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCM0H4p9g-pQh15lXN9jTUIeOltIm_HRAVYOA3a9D2sstP_SfZrIYZDvdSyPVzsCvkg0dMtdCJALtW7wKPZyVqCvx_n5tQmGgpzSqun-yqQDY5Dkul4JEpyvsIJMNrllSaTWbHrthuYi7icFGsn2Rnc5NljJRs0aNe-ofgcoXKd1GJ89O7HwPcykOKS1ICB63a__SKC0PTuxWhuV5qXHUB50pQfckJ87RTcBT0uCA3v6PaJDNOnT2zQ" />
          <span
            class="absolute top-3 left-3 bg-brand-700/90 backdrop-blur-xs text-white text-[11px] font-bold px-3 py-1 rounded-full">
            Edukasi
          </span>
        </div>
        <div class="flex flex-col justify-between flex-1 p-5">
          <h4
            class="text-slate-900 group-hover:text-brand-700 mb-3 text-base font-bold leading-snug transition-colors">
            Manfaat Menanam Pohon untuk Lingkungan
          </h4>
          <div class="flex items-center gap-1.5 text-xs text-gray-400 font-medium pt-2 border-t border-gray-50">
            <i class="fa-regular fa-clock text-sm" aria-hidden="true"></i>
            <span>6 menit baca</span>
          </div>
        </div>
      </article>
      <!-- Card 2 -->
      <article
        class="rounded-2xl hover:shadow-md group flex flex-col overflow-hidden transition-shadow bg-white border border-gray-100 shadow-sm">
        <div class="h-44 relative overflow-hidden">
          <img loading="lazy" alt="Pesisir pantai bersih"
            class="group-hover:scale-105 object-cover w-full h-full transition-transform duration-300"
            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDtlhumuupS6Q4Unb2fM_e0h9tU3qwT1ebd84eNFj3xWoY805y3BcaDTbPkQu99vFw2g6fXGRDfM36vtQnjmFXCFl4TF1P0TJ4Kq5gFqx6siPZiY374Slqu2-qpUC4A_Kf_lMCyVn9nsurRhUNzq2iuUkoZ65o81Vp1QMIrYl98xXid3qaVN3i371W4sSPoWLy6g4kJg2WU-eJagFa8BUFcV3Bw_oFMVwadNLbZITx4OaGHr91lLntn" />
          <span
            class="absolute top-3 left-3 bg-brand-700/90 backdrop-blur-xs text-white text-[11px] font-bold px-3 py-1 rounded-full">
            Tips
          </span>
        </div>
        <div class="flex flex-col justify-between flex-1 p-5">
          <h4
            class="text-slate-900 group-hover:text-brand-700 mb-3 text-base font-bold leading-snug transition-colors">
            5 Tips Mengurangi Sampah di Pantai
          </h4>
          <div class="flex items-center gap-1.5 text-xs text-gray-400 font-medium pt-2 border-t border-gray-50">
            <i class="fa-regular fa-clock text-sm" aria-hidden="true"></i>
            <span>4 menit baca</span>
          </div>
        </div>
      </article>
      <!-- Card 3 -->
      <article
        class="rounded-2xl hover:shadow-md group flex flex-col overflow-hidden transition-shadow bg-white border border-gray-100 shadow-sm">
        <div class="h-44 relative overflow-hidden">
          <img loading="lazy" alt="Daur ulang sampah"
            class="group-hover:scale-105 object-cover w-full h-full transition-transform duration-300"
            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCzgVHb6hzRrIj-LyPLCRzTRXB6ChHSyOxCTQ5Ht07ZvMqCu5WO5Uto6YQ-K7m_Yr4Z4GR6IQlprCM_GTvoPSl-vbKGi0UrgcI6kGexciiYfDK0nwe7D5GnKirWpH4PcW0p2ld2j6ZaYvXlmFGWSJoHr9BRmINZpfzSJQpNtmACFw4ZWX8QmScoSCOdF5CznJ_F62OQGxNtUTSiLlGXaRN2fulJ178qKa1lSdFwkKcNXE622b1diRX_" />
          <span
            class="absolute top-3 left-3 bg-brand-700/90 backdrop-blur-xs text-white text-[11px] font-bold px-3 py-1 rounded-full">
            Edukasi
          </span>
        </div>
        <div class="flex flex-col justify-between flex-1 p-5">
          <h4
            class="text-slate-900 group-hover:text-brand-700 mb-3 text-base font-bold leading-snug transition-colors">
            Daur Ulang: Langkah Kecil Dampak Besar
          </h4>
          <div class="flex items-center gap-1.5 text-xs text-gray-400 font-medium pt-2 border-t border-gray-50">
            <i class="fa-regular fa-clock text-sm" aria-hidden="true"></i>
            <span>5 menit baca</span>
          </div>
        </div>
      </article>
    </div>
  </section>
  <!-- END: ArtikelLainnya -->
</main>
<!-- END: MainContent -->
<!-- Footer -->
<?php
include '../../includes/Footer.php';
?>