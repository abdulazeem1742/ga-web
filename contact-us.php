<?php include 'includes/header.php'; ?>

<div class="contact_wrapper">
  <section class="how_it_work_section inner_banner_section">
    <div class="container">
      <div class="how_it_work_content">
        <h1 class="hero_title">Contact Us</h1>
        <div class="contact_content_wrapper">
          <img src="assets/images/contact_image.png" alt="contact us">
        </div>
        <a href="#get_touch" class="cta-button">Get a demo</a>
      </div>
    </div>
    <img src="assets/images/h_r_vector.png" class="inner_v_1" alt="vector">
    <img src="assets/images/h_r_vect1.png" class="inner_v_2" alt="vector">
  </section>

  <section class="contact_page_section" id="get_touch">
    <div class="container">
      <div class="row">
        <div class="col-12 col-md-6 col-lg-6 mb-3">
          <div class="get_in_touch">
            <span class="getTouch">Get in touch</span>
            <h2 class="h2_title">We Are Always Ready To Help You And Answer Your Questions</h2>
            <p class="paragraph">We’d love to hear from you and discuss how we can help your business grow. Feel free to reach out for any inquiries, ideas, or collaborations. We are here to support you in your brand journey!</p>
            <div class="contact_detail_sect">
              <div class="contact_detail_col">
                <h6 class="h6-title">Contact Us</h6>
                <a href="tel:+971543114790">+971-54-311-4790</a>
              </div>
              <div class="contact_detail_col">
                <h6 class="h6-title">Email</h6>
                <a href="https://mail.google.com/mail/?view=cm&to=gacs@diggitglobal.com" target="_blank">gacs@diggitglobal.com</a>
              </div>
              <div class="contact_detail_col">
                <h6 class="h6-title">Social Handles</h6>
                <div class="social-icons">
                  <a target="_blank" href="https://www.instagram.com/gacs_ai?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw=="><i class="fab fa-instagram"></i></a>
                  <a target="_blank" href="https://www.facebook.com/profile.php?id=61578807714913"><i class="fab fa-facebook-f"></i></a>
                  <a target="_blank" href="https://www.linkedin.com/company/gacs-generative-ai-chatbot-system/?viewAsMember=true"><i class="fab fa-linkedin-in"></i></a>
                  <a target="_blank" href="https://www.tiktok.com/@gacs_ai?is_from_webapp=1&sender_device=pc"><i class="fa-brands fa-tiktok"></i></a>
                </div>
                
              </div>
            </div>
          </div>
        </div>
        <div class="col-12 col-md-6 col-lg-6">
          <div class="contact_form">
            <h4 class="h4_title2">Contact Us</h4>
            <form action="send-email.php" method="POST">
              <div class="input_field">
                <input type="text" class="form-control" name="fullName" id="fullName" placeholder="Name" aria-label="Name" required>
              </div>
              <div class="input_field">
                <input type="email" class="form-control" name="email" id="email" placeholder="Email" aria-label="Email" required>
              </div>
              <div class="input_field">
                <input type="text" class="form-control" name="phone" id="phone" placeholder="Phone" aria-label="Phone" required>
              </div>
              <div class="input_field">
                <input type="text" class="form-control" name="organization" id="organization" placeholder="Organization" aria-label="Organization" required>
              </div>
              <div class="input_field">
                <textarea class="form-control" name="message" id="message" placeholder="Message" required></textarea>
              </div>
              <div class="consultaion_btn">
                <button class="cta-button" type="submit">Get free consultation</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>

<?php include 'includes/footer.php'; ?>