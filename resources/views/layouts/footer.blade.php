<footer class="localskill-footer" id="tentang">
    <div class="container">
        <div class="row g-5">

            {{-- Brand --}}
            <div class="col-lg-4">
                <a href="{{ url('/') }}" class="localskill-logo footer-logo">
                    <span class="logo-mark">
                        <i class="bi bi-grid-3x3-gap-fill"></i>
                    </span>
                    <span>LocalSkill</span>
                </a>

                <p class="footer-description mt-3">
                    Dari Skill Menjadi Peluang Ekonomi.
                </p>

                <p class="footer-description">
                    Platform yang membantu masyarakat menemukan
                    layanan lokal berdasarkan skill dan kompetensi.
                </p>
            </div>

            {{-- Platform --}}
            <div class="col-6 col-lg-2">
                <h6 class="footer-title">Platform</h6>

                <ul class="footer-links">
                    <li>
                        <a href="{{ url('/#layanan') }}">
                            Cari Layanan
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/register') }}">
                            Jadi Provider
                        </a>
                    </li>

                    <li>
                        <a href="{{ url('/#cara-kerja') }}">
                            Cara Kerja
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Bantuan --}}
            <div class="col-6 col-lg-2">
                <h6 class="footer-title">Bantuan</h6>

                <ul class="footer-links">
                    <li>
                        <a href="#">
                            FAQ
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            Panduan
                        </a>
                    </li>

                    <li>
                        <a href="#">
                            Kontak
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Tentang --}}
            <div class="col-6 col-lg-2">
                <h6 class="footer-title">Tentang</h6>

                <ul class="footer-links">
                    <li>
                        <a href="#tentang">
                            LocalSkill
                        </a>
                    </li>

                    <li>
                        <a href="#tentang">
                            SDG 8
                        </a>
                    </li>
                </ul>
            </div>

        </div>

        <hr class="footer-divider">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
            <p class="footer-copyright mb-0">
                © {{ date('Y') }} LocalSkill. All rights reserved.
            </p>

            <span class="sdg-badge">
                SDG 8 · Decent Work & Economic Growth
            </span>
        </div>
    </div>
</footer>