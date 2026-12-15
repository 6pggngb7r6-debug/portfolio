<footer>
  <div class="foot">
    <div>
      <h4><?php echo esc_html( neurocare_opt( 'doctor_name' ) ); ?>, Neurologist</h4>
      <p>Diagnosis and long-term care for conditions of the brain, spine and nerves.</p>
    </div>
    <div>
      <h4>Quick links</h4>
      <ul>
        <li><a href="#who">Who we are</a></li>
        <li><a href="#care">Our care</a></li>
        <li><a href="#why">Why choose us</a></li>
        <li><a href="#testimonials">Testimonials</a></li>
        <li><a href="#faq">FAQ</a></li>
        <li><a href="#appointment">Book a visit</a></li>
      </ul>
    </div>
    <div>
      <h4>Contact</h4>
      <ul>
        <li><?php echo esc_html( neurocare_opt( 'address' ) ); ?></li>
        <li>Mon to Sat, 10:00 to 17:00</li>
        <li><a href="tel:<?php echo esc_attr( neurocare_phone_raw() ); ?>"><?php echo esc_html( neurocare_opt( 'phone' ) ); ?></a></li>
        <li><a href="mailto:<?php echo esc_html( neurocare_opt( 'email' ) ); ?>"><?php echo esc_html( neurocare_opt( 'email' ) ); ?></a></li>
      </ul>
    </div>
  </div>
  <div class="legal">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( neurocare_opt( 'doctor_name' ) ); ?>. This site gives general information and is not a substitute for medical advice. In an emergency, call your local emergency number.</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
