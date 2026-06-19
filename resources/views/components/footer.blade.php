<footer class="footer">
    <div class="container footer-content">
        <div class="footer-brand">
            <h2 class="footer-logo">TIX ID</h2>
            <p class="footer-desc">Aplikasi terbaik untuk pemesanan tiket bioskop secara online secara cepat, aman, dan tanpa antre.</p>
        </div>
        
        <div class="footer-links-group">
            <div class="footer-column">
                <h4>Menu</h4>
                <ul>
                    <li><a href="{{ url('/') }}">HOME</a></li>
                    <li><a href="#">TIX NOW</a></li>
                    <li><a href="#">TIX EVENTS</a></li>
                    <li><a href="#">CAREERS</a></li>
                </ul>
            </div>
            
            <div class="footer-column">
                <h4>Hubungi Kami</h4>
                <div class="footer-socials">
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                    <a href="#"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <p>&copy; {{ date('Y') }} TIX ID UIN. All rights reserved.</p>
        </div>
    </div>
</footer>