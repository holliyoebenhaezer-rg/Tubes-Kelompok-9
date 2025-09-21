<?php // FILE: faq.php ?>
<?php include '../navbar.php'; ?>
<div class="container py-5">
  <h1 class="mb-4 text-center">FAQ - Pertanyaan Umum</h1>
  <div class="accordion" id="faqAccordion">
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingOne">
        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
          Apa saja yang termasuk dalam paket wisata?
        </button>
      </h2>
      <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Tiket masuk destinasi, jasa pemandu, transportasi lokal. Beberapa paket juga termasuk makan siang dan dokumentasi.
        </div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingTwo">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
          Bisakah saya mengatur sendiri itinerary?
        </button>
      </h2>
      <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Ya, itinerary bisa disesuaikan dengan kebutuhan Anda. Hubungi tim kami untuk bantuan.
        </div>
      </div>
    </div>
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingThree">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
          Apakah ada biaya tambahan tersembunyi?
        </button>
      </h2>
      <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Tidak ada. Semua biaya akan diinformasikan di awal pemesanan.
        </div>
      </div>
    </div>
  </div>
</div>
<?php include '../footer.php'; ?>