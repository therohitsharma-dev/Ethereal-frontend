    <footer class="site-footer">
        <div class="footer-container">
            <!-- Column 1: Newsletter -->
            <div class="footer-col newsletter-col">
                <h3>Stay Connected</h3>
                <p>Subscribe to receive updates, access to exclusive deals, and more.</p>
                <form class="newsletter-form">
                    <input type="email" placeholder="Enter your email address" required>
                    <button type="submit">Subscribe</button>
                </form>
                <div class="social-icons">
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#"><i class="fa-brands fa-tiktok"></i></a>
                </div>
            </div>
    
            <!-- Column 2: Menu -->
            <div class="footer-col menu-col">
                <h3>Menu</h3>
                <ul>
                    <li><a href="<?php echo home_url(); ?>">Home</a></li>
                    <li><a href="#">Services</a></li>
                    <li><a href="#">About</a></li>
                    <li><a href="#">Contact</a></li>
                    <li><a href="#">Book Appointment</a></li>
                </ul>
            </div>
    
            <!-- Column 3: Contact Info -->
            <div class="footer-col contact-col">
                <h3>Contact</h3>
                <p>123 Wellness Blvd,<br>Beverly Hills, CA 90210</p>
                <p><a href="tel:+15555555555">(555) 555-5555</a></p>
                <p><a href="mailto:info@prescriptionpretty.com">info@prescriptionpretty.com</a></p>
            </div>
    
            <!-- Column 4: Hours -->
            <div class="footer-col hours-col">
                <h3>Hours</h3>
                <p>Monday – Friday:<br>10am – 6pm</p>
                <p>Saturday:<br>By Appointment</p>
                <p>Sunday:<br>Closed</p>
            </div>
        </div>
        <div class="footer-bottom">
            <div class="footer-left">
                &copy; <?php echo date('Y'); ?> Prescription Pretty.
            </div>
            <div class="footer-right">
                Site developed and maintained by: Astrixo
            </div>
        </div>
    </footer>

    <?php wp_footer(); ?>
</body>
</html>
