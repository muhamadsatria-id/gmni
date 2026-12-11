<style>
  /* ==========================================================================
     SCOPED CSS KHUSUS PARTIAL KARYA ILMIAH (.ki-section-wrapper)
     Terisolasi penuh agar tidak bentrok dengan CSS halaman lain
     ========================================================================== */
  .ki-section-wrapper,
  .ki-section-wrapper *,
  .ki-section-wrapper *::before,
  .ki-section-wrapper *::after {
    box-sizing: border-box;
  }

  .ki-section-wrapper {
    --ki-red: #b91c1c;
    --ki-red-hover: #991b1b;
    --ki-text: #111111;
    --ki-card-bg: #ffffff;
    --ki-pill-bg: #ffffff;
    --ki-pill-text: #111111;
    --ki-border: rgba(17, 17, 17, 0.12);

    position: relative;
    overflow: hidden;
    width: 100%;
    padding: 64px 20px;
    color: var(--ki-text);
    background-color: #e5e7eb;
    background-image:
      linear-gradient(
        to bottom,
        rgba(255, 255, 255, 0.84),
        rgba(255, 255, 255, 0.9)
      ),
      url("https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=1600&q=80");
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
  }

  .ki-section-wrapper .ki-container {
    position: relative;
    z-index: 1;
    max-width: 1280px;
    margin: 0 auto;
  }

  /* Header Section */
  .ki-section-wrapper .ki-header {
    display: flex;
    flex-wrap: wrap;
    align-items: flex-end;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 36px;
  }

  .ki-section-wrapper .ki-header-copy {
    max-width: 680px;
  }

  .ki-section-wrapper .ki-eyebrow {
    display: inline-block;
    margin: 0 0 8px;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 0.12em;
    text-transform: uppercase;
    color: var(--ki-text);
  }

  .ki-section-wrapper .ki-heading {
    margin: 0 0 10px;
    font-size: clamp(26px, 3vw, 36px);
    font-weight: 800;
    line-height: 1.2;
    color: var(--ki-text);
  }

  .ki-section-wrapper .ki-subtitle {
    margin: 0;
    font-size: 15px;
    line-height: 1.65;
    color: var(--ki-text);
  }

  .ki-section-wrapper .ki-all-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    border-radius: 999px;
    background-color: var(--ki-red);
    border: 1.5px solid var(--ki-red);
    color: #ffffff;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: background-color 180ms ease, border-color 180ms ease;
  }

  .ki-section-wrapper .ki-all-link:hover {
    background-color: var(--ki-red-hover);
    border-color: var(--ki-red-hover);
    color: #ffffff;
  }

  /* Grid 4 Kartu Sejajar ke Samping */
  .ki-section-wrapper .ki-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 24px;
    align-items: stretch;
  }

  @media (max-width: 1120px) {
    .ki-section-wrapper .ki-grid {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 620px) {
    .ki-section-wrapper .ki-grid {
      grid-template-columns: 1fr;
    }
  }

  /* Card Style */
  .ki-section-wrapper .ki-card {
    display: flex;
    flex-direction: column;
    background-color: var(--ki-card-bg);
    border-radius: 26px;
    overflow: hidden;
    box-shadow: 0 12px 30px rgba(17, 17, 17, 0.1);
    border: 1px solid var(--ki-border);
    transition: transform 240ms ease, box-shadow 240ms ease;
  }

  .ki-section-wrapper .ki-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 18px 38px rgba(17, 17, 17, 0.15);
  }

  /* Bagian Atas Kartu: Gambar Penuh + Pill Badges */
  .ki-section-wrapper .ki-media {
    position: relative;
    width: 100%;
    aspect-ratio: 4 / 3.4;
    overflow: hidden;
    background-color: #1f2421;
  }

  .ki-section-wrapper .ki-media img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 450ms ease;
  }

  .ki-section-wrapper .ki-card:hover .ki-media img {
    transform: scale(1.05);
  }

  .ki-section-wrapper .ki-badges-overlay {
    position: absolute;
    inset: auto 0 0 0;
    padding: 36px 20px 30px;
    background: linear-gradient(
      to top,
      rgba(17, 17, 17, 0.72) 0%,
      rgba(17, 17, 17, 0.25) 55%,
      rgba(17, 17, 17, 0) 100%
    );
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
  }

  .ki-section-wrapper .ki-pill {
    display: inline-flex;
    align-items: center;
    padding: 5px 13px;
    border-radius: 999px;
    background-color: var(--ki-pill-bg);
    color: var(--ki-pill-text);
    font-size: 11.5px;
    font-weight: 600;
    line-height: 1.2;
    letter-spacing: 0.01em;
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.14);
  }

  /* Bagian Bawah Kartu: Panel Konten Putih Sudut Membulat */
  .ki-section-wrapper .ki-body {
    position: relative;
    margin-top: -18px;
    flex: 1;
    display: flex;
    flex-direction: column;
    background-color: var(--ki-card-bg);
    border-top-left-radius: 24px;
    border-top-right-radius: 24px;
    padding: 24px 22px 24px;
  }

  .ki-section-wrapper .ki-title {
    margin: 0 0 6px;
    font-size: 21px;
    font-weight: 700;
    line-height: 1.25;
    color: var(--ki-text);
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .ki-section-wrapper .ki-author {
    margin: 0 0 14px;
    font-size: 13.5px;
    font-weight: 500;
    color: var(--ki-text);
  }

  .ki-section-wrapper .ki-excerpt {
    margin: 0 0 22px;
    font-size: 13.5px;
    line-height: 1.6;
    color: var(--ki-text);
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
  }

  .ki-section-wrapper .ki-footer {
    margin-top: auto;
  }

  .ki-section-wrapper .ki-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 9px 22px;
    border-radius: 999px;
    border: 1.75px solid var(--ki-red);
    background-color: transparent;
    color: var(--ki-red);
    font-size: 13.5px;
    font-weight: 600;
    text-decoration: none;
    transition: background-color 180ms ease, color 180ms ease, border-color 180ms ease;
  }

  .ki-section-wrapper .ki-btn:hover {
    background-color: var(--ki-red);
    border-color: var(--ki-red);
    color: #ffffff;
  }
</style>

@php
    $dummyKarya = [
        [
            'id' => 1,
            'judul' => 'Ekologi Politik & Tata Ruang',
            'penulis' => 'Raka Pratama · DPK UMMI',
            'ringkasan' => 'Analisis kritis mengenai alih fungsi lahan hijau di kawasan penyangga Sukabumi serta dampaknya terhadap ketahanan agraria petani lokal.',
            'gambar' => 'https://images.unsplash.com/photo-1511497584788-876760111969?auto=format&fit=crop&w=800&q=80',
            'alt' => 'Hutan pegunungan hijau di pagi hari',
            'badges' => ['Ekologi', 'Kajian', 'Sukabumi'],
            'url' => '#karya-1',
        ],
        [
            'id' => 2,
            'judul' => 'Relevansi Sosio-Nasionalisme',
            'penulis' => 'Siti Nurhaliza · DPK NPU',
            'ringkasan' => 'Menakar kembali pembacaan pemikiran Bung Karno dalam menjawab ketimpangan ekonomi digital dan tantangan kerja layak generasi muda.',
            'gambar' => 'https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&w=800&q=80',
            'alt' => 'Tumpukan buku kajian dan catatan penelitian',
            'badges' => ['Ideologi', 'Sosio', 'Marhaen'],
            'url' => '#karya-2',
        ],
        [
            'id' => 3,
            'judul' => 'Akses Pendidikan & Beasiswa',
            'penulis' => 'Dimas Saputra · DPK UBSI',
            'ringkasan' => 'Evaluasi pemerataan distribusi bantuan pendidikan tinggi bagi mahasiswa asal wilayah selatan Kabupaten Sukabumi berbasis data spasial.',
            'gambar' => 'https://images.unsplash.com/photo-1456513080510-7bf3a84b82f8?auto=format&fit=crop&w=800&q=80',
            'alt' => 'Meja diskusi dan literatur kebijakan publik',
            'badges' => ['Publik', 'Riset', 'Daerah'],
            'url' => '#karya-3',
        ],
        [
            'id' => 4,
            'judul' => 'Dialektika Gerakan Mahasiswa',
            'penulis' => 'Nadia Putri · DPK IAIS',
            'ringkasan' => 'Membangun tradisi literasi dan advokasi berbasis riset partisipatoris sebagai fondasi gerakan mahasiswa di era disrupsi informasi.',
            'gambar' => 'https://images.unsplash.com/photo-1507842217343-583bb7270b66?auto=format&fit=crop&w=800&q=80',
            'alt' => 'Ruang perpustakaan dan arsip sejarah pergerakan',
            'badges' => ['Gerakan', 'Sejarah', 'Kader'],
            'url' => '#karya-4',
        ],
    ];
@endphp

<section id="karya-ilmiah" class="ki-section-wrapper scroll-mt-24" aria-labelledby="ki-section-title">
  <div class="ki-container">
    <div class="ki-header">
      <div class="ki-header-copy">
        <span class="ki-eyebrow">Diskursus &amp; Pemikiran Kader</span>
        <h2 id="ki-section-title" class="ki-heading">Karya Ilmiah</h2>
        <p class="ki-subtitle">
          Ruang kajian intelektual, riset sosial, dan bedah pemikiran kader se-Sukabumi Raya untuk memperkuat dialektika gerakan.
        </p>
      </div>

      <a href="#semua-karya" class="ki-all-link">
        <span>Lihat Semua</span>
        <span aria-hidden="true">&rarr;</span>
      </a>
    </div>

    <div class="ki-grid">
      @foreach ($dummyKarya as $item)
        <article id="karya-{{ $item['id'] }}" class="ki-card">
          <div class="ki-media">
            <img
              src="{{ $item['gambar'] }}"
              alt="{{ $item['alt'] }}"
              loading="lazy"
              decoding="async"
            />
            <div class="ki-badges-overlay">
              @foreach ($item['badges'] as $badge)
                <span class="ki-pill">{{ $badge }}</span>
              @endforeach
            </div>
          </div>

          <div class="ki-body">
            <h3 class="ki-title">{{ $item['judul'] }}</h3>
            <p class="ki-author">{{ $item['penulis'] }}</p>
            <p class="ki-excerpt">{{ $item['ringkasan'] }}</p>
            <div class="ki-footer">
              <a href="{{ $item['url'] }}" class="ki-btn">Read article</a>
            </div>
          </div>
        </article>
      @endforeach
    </div>
  </div>
</section>