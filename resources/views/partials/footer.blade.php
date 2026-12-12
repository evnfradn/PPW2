<footer class="footer-wrapper">
    <div class="container">
        <div class="footer-content">
            <div>
                <p>&copy; {{ date('Y') }} <strong>Web Portfolio Mahasiswa</strong> - Praktikum Pemrograman Web Lanjut (PPWL Pertemuan 4)</p>
            </div>
            <ul class="footer-links">
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('about') }}">About</a></li>
                <li><a href="{{ route('education') }}">Education</a></li>
                <li><a href="{{ route('projects') }}">Projects</a></li>
                <li><a href="{{ route('gallery.index') }}">Gallery</a></li>
                <li><a href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </div>
    </div>
</footer>
