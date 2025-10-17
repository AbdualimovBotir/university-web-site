<section class="licenses-section py-5">
  <div class="container">
    <h2 class="text-center fw-bold mb-5 text-success">
      {{ __('license.title') }}
    </h2>

    @php
      $certificates = [
        [
          'img' => 'assets/images/license/license1.jpg',
          'title' => __('license.gov'),
          'desc' => __('license.gov_desc'),
          'pdf' => 'assets/pdf/notice/license/license1.pdf'
        ],
        [
          'img' => 'assets/images/license/license2.jpg',
          'title' => __('license.accreditation'),
          'desc' => __('license.accreditation_desc'),
          'pdf' => 'assets/pdf/notice/license/license2.pdf'
        ],
        [
          'img' => 'assets/images/license/license1.jpg',
          'title' => __('license.direction'),
          'desc' => __('license.direction_desc'),
          'pdf' => 'assets/pdf/notice/license/license3.pdf'
        ],
        [
          'img' => 'assets/images/license/license1.jpg',
          'title' => __('license.international'),
          'desc' => __('license.international_desc'),
          'pdf' => 'assets/pdf/notice/license/license4.pdf'
        ],
      ];
    @endphp

    <div class="row g-4 justify-content-center">
      @foreach($certificates as $index => $cert)
      <div class="col-sm-6 col-md-4 col-lg-3">
        <div class="license-card shadow-sm" data-bs-toggle="modal" data-bs-target="#pdfModal{{ $index }}">
          <div class="license-img position-relative overflow-hidden rounded">
            <img src="{{ asset($cert['img']) }}" alt="{{ $cert['title'] }}" class="license-image">
            <div class="pdf-overlay d-flex align-items-center justify-content-center">
              <i class="bi bi-file-earmark-pdf-fill"></i>
            </div>
          </div>
          <div class="license-body mt-3">
            <h5 class="fw-semibold">{{ $cert['title'] }}</h5>
            <p class="small text-muted">{{ $cert['desc'] }}</p>
          </div>
        </div>
      </div>

      <!-- === PDF Modal === -->
      <div class="modal fade" id="pdfModal{{ $index }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
          <div class="modal-content">
            <div class="modal-header bg-success text-white d-flex justify-content-between align-items-center">
              <h5 class="modal-title">{{ $cert['title'] }}</h5>
              <div>
                <a href="{{ asset($cert['pdf']) }}" download class="btn btn-light text-success fw-semibold me-2">
                  <i class="bi bi-download"></i> {{ __('license.download') }}
                </a>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="modal" aria-label="Close"></button>
              </div>
            </div>
            <div class="modal-body p-0">
              <iframe src="{{ asset($cert['pdf']) }}"></iframe>
            </div>
          </div>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>

<style>
  .licenses-section {
    background: linear-gradient(180deg, #f9fff9 0%, #ecf9ee 100%);
  }

  .license-card {
    background: #fff;
    border-radius: 16px;
    padding: 15px;
    transition: all 0.4s ease;
    border: 1px solid rgba(0,100,0,0.1);
    text-align: center;
    cursor: pointer;
  }

  .license-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 10px 25px rgba(0, 128, 0, 0.2);
    border-color: #00b341;
  }

  /* === Rasmlar (yanada uzunroq) === */
  .license-img {
    position: relative;
    border-radius: 12px;
    overflow: hidden;
    width: 100%;
    aspect-ratio: 2 / 3; /* oldingi 3/4 edi, endi biroz uzunroq */
    background: #f0f8f0;
  }

  .license-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    border-radius: 12px;
    transition: all 0.4s ease;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
  }

  .license-card:hover .license-image {
    transform: scale(1.05);
    filter: brightness(1.1);
  }

  .pdf-overlay {
    position: absolute;
    inset: 0;
    background: rgba(0,100,0,0.55);
    color: #fff;
    font-size: 2.5rem;
    opacity: 0;
    transition: opacity 0.4s ease;
  }

  .license-img:hover .pdf-overlay {
    opacity: 1;
  }

  .license-body h5 {
    color: #006400;
  }

  iframe {
    width: 100%;
    height: 85vh;
    border: none;
  }

  .modal-header {
    background: linear-gradient(135deg, #00b341, #006400);
  }
</style>
