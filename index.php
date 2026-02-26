<?php
$pageTitle = "Generative AI Chatbot for Smarter Conversations | GACS";
$pageDescription = "Introducing GACS, the generative AI chatbot that automates customer support, captures leads, and scales conversations 24/7.";
include 'includes/header.php';
?>
<div class="index_wrapper">
  <section class="gacs_hero_section" id="vanta-section">
    <!-- <canvas id="smoke-canvas"></canvas> -->
    <div class="container">
      <div class="gacs_hero_content">
        <h4 class="hero_subtitle">AI Chatbot Solutions</h4>
        <div class="h_r_images">
          <img src="assets/images/h_r_vector.png" class="h_r_vector" alt="">
          <img src="assets/images/GACS_h_robot.webp" alt="GACS Robbot">
          <img src="assets/images/h_r_vect1.png" class="h_r_vect1" alt="">
        </div>
        <h1 class="hero_title">Generative AI Chatbot For Better Customer Interactions</h1>
        <p class="paragraph">Deliver smarter interactions, capture leads, and automate customer support with ease.</p>
        <a href="#get_touch" class="cta-button">Get a demo</a>
      </div>
    </div>
    <div class="vanta-overlay"></div>
  </section>

  <section class="chat-section" id="chatSection">
    <div class="chat-container">
      <img src="assets/images/GACS_robot.webp" alt="Robot" class="robot-img" />
      <div class="chat-bubble mike-msg-1">
        <p class="chat-name paragraph">Mike</p>
        <p class="chat-desc-right paragraph">Are these sneakers available in size 10?</p>
      </div>
      <div class="chat-bubble gacs-msg">
        <p class="chat-name paragraph"><img src="assets/images/h_r_vect2.png" alt="">GACS</p>
        <p class="chat-desc-left paragraph">Hi Mike, yes! Size 10 is in stock. Want me to send you a link?</p>
      </div>
      <div class="chat-bubble mike-msg-2">
        <p class="chat-name paragraph">Mike</p>
        <p class="chat-desc-right paragraph">Perfect, yes please!</p>
      </div>
    </div>
  </section>

  <section class="ai_chatbot_solution">
    <div class="container">
      <div class="title_section">
        <h2 class="h2_title">The AI Chatbot Solution <br>You've Been Waiting For</h2>
        <p class="paragraph">Give your business an intelligent boost with GACS, the generative AI chatbot that works seamlessly alongside your team. GACS handles customer interactions naturally, resolves common issues instantly, and identifies exactly when your agents need to step in.</p>
      </div>
      <div class="row mt-5">
        <div class="col-12 col-md-4 mb-3">
          <div class="gacs_card">
            <h4 class="h4_title">Always Ready to Chat</h4>
            <p class="paragraph">Whether your support team is online or off, GACS is always available. Provide 24/7 customer support effortlessly with our smart, agentic AI.</p>
            <img src="assets/images/star.png" class="hover_star" alt="">
          </div>
        </div>
        <div class="col-12 col-md-4 mb-3">
          <div class="gacs_card">
            <h4 class="h4_title">Your Perfect Chatbot Partner</h4>
            <p class="paragraph">GACS isn't just smart; it’s collaborative. It efficiently manages routine queries, freeing your agents for high-value interactions. Your team and chatbot, working better together.</p>
            <img src="assets/images/star.png" class="hover_star" alt="">
          </div>
        </div>
        <div class="col-12 col-md-4 mb-3">
          <div class="gacs_card">
            <h4 class="h4_title">Quick <br>& Easy <br>Setup</h4>
            <p class="paragraph">Launch your chatbot within minutes, no lengthy implementation or complex coding required. Enjoy streamlined, hassle-free custom chatbot development right out of the box.</p>
            <img src="assets/images/star.png" class="hover_star" alt="">
          </div>
        </div>
      </div>
      <div class="center_cta">
        <a href="#get_touch" class="cta-button">Schedule a call</a>
      </div>
    </div>
    <div class="custom_shadow"></div>
  </section>

  <section class="gacs_action_video">
    <div class="container">
      <div class="title_section">
        <h2 class="h2_title">See GACS in Action</h2>
        <p class="paragraph">Experience firsthand why GACS is the smartest AI chatbot for driving engagement and boosting conversions. Watch our quick demo and discover how our conversational AI solutions help businesses capture more leads, streamline customer support, and deliver amazing experiences, every single time.</p>
      </div>
      <div class="gacs_video_section" data-cursor-text="watch a video">
        <video autoplay muted loop playsinline class="background_video" id="mainVideo">
          <source src="assets/images/GACS-Intro-Video.mp4" type="video/mp4">
        </video>

        <!-- Mobile version -->
        <video autoplay muted loop playsinline class="background_video_mob" id="mobVideo">
          <source src="assets/images/GACS-Intro-Reel.mp4" type="video/mp4">
        </video>

        <!-- Volume button -->
        <button class="volume-btn" id="volumeToggle">
          🔇
        </button>
      </div>
      <!-- <div class="gacs_video_section" data-cursor-text="watch a video">
        <video autoplay muted loop playsinline class="background_video">
          <source src="assets/images/GACS-Intro-Video.mp4" type="video/mp4">
        </video>
        <video autoplay muted loop playsinline class="background_video_mob">
          <source src="assets/images/GACS-Intro-Reel.mp4" type="video/mp4">
        </video>
      </div> -->
    </div>
  </section>

  <section class="business_wins_section">
    <div class="container">
      <div class="title_section">
        <h2 class="h2_title">Turn Customer Pain <br>Points into Business Wins</h2>
        <p class="paragraph">GACS handles what slows your team down so you can focus on growth.</p>
      </div>
      <div class="swiper_wrapper_section">
        <!-- Swiper -->
        <div class="swiper mySwiper">
          <div class="swiper-wrapper">
            <div class="swiper-slide">
              <div class="bussiness_swiper_content">
                <h5 class="h5_title">Challenge #1: Missed sales due to slow replies</h5>
                <h3 class="h4_title">Reply instantly, every time</h3>
                <p class="paragraph">Waiting costs you customers. With GACS, visitors get accurate answers the second they ask, 24/7, no downtime. Prospects stay engaged, bounce rates drop, and sales teams get more opportunities to close.</p>
                <div class="bussiness_banner">
                  <img src="assets/images/1.jpg" alt="">
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="bussiness_swiper_content">
                <h5 class="h5_title">Challenge #2: Customers need support in multiple languages</h5>
                <h3 class="h4_title">Talk in 50+ languages</h3>
                <p class="paragraph">Dubai to France, your audience expects to be understood. GACS speaks over 50 languages fluently, handling queries in English, Arabic, French, and more, so no visitor feels ignored and every interaction feels local.</p>
                <div class="bussiness_banner">
                  <img src="assets/images/2.jpg" alt="">
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="bussiness_swiper_content">
                <h5 class="h5_title">Challenge #3: Teams lose time chasing irrelevant leads</h5>
                <h3 class="h4_title">Send only high-qualified leads to your dashboard</h3>
                <p class="paragraph">Not every conversation should land on your desk. GACS intelligently filters inquiries, sending only high-intent, sales-ready leads to your CRM or dashboard. Your team saves time and focuses where it counts.</p>
                <div class="bussiness_banner">
                  <img src="assets/images/3.jpg" alt="">
                </div>
              </div>
            </div>
            <div class="swiper-slide">
              <div class="bussiness_swiper_content">
                <h5 class="h5_title">Challenge #4: Customers expect you to be everywhere they are</h5>
                <h3 class="h4_title">Work seamlessly across web, WhatsApp & your tools</h3>
                <p class="paragraph">Whether a prospect chats on your website, pings you on WhatsApp, or connects via HubSpot, Notion, or Google Drive - GACS keeps the conversation unified. No more silos, no missed messages, just one streamlined customer experience.</p>
                <div class="bussiness_banner">
                  <img src="assets/images/4.jpg" alt="">
                </div>
              </div>
            </div>
          </div>
          <div class="swiper-pagination"></div>
        </div>
      </div>
    </div>
  </section>

  <section class="smart_bissiness_section ai_chatbot_solution">
    <div class="container">
      <div class="title_section">
        <h2 class="h2_title">Why Smart Businesses <br>Invest In AI Chatbots</h2>
      </div>
      <div class="row mt-5">
        <div class="col-12 col-md-4 mb-3">
          <div class="gacs_card">
            <h4 class="h4_title">Increased Efficiency</h4>
            <p class="paragraph">Of businesses report reduced support costs after deploying an AI chatbot solution, freeing teams to focus on high-value work.</p>
            <span class="text_num">60%</span>
          </div>
        </div>
        <div class="col-12 col-md-4 mb-3">
          <div class="gacs_card">
            <h4 class="h4_title">Better Customer Experiences</h4>
            <p class="paragraph">Of consumers globally have interacted with a chatbot for customer support in the past year, and many expect instant answers when visiting a website.</p>
            <span class="text_num">67%</span>
          </div>
        </div>
        <div class="col-12 col-md-4 mb-3">
          <div class="gacs_card">
            <h4 class="h4_title">Faster Lead Capture</h4>
            <p class="paragraph">Of companies using AI virtual assistants for small business say they capture and qualify leads faster compared to relying on manual methods alone.</p>
            <span class="text_num">55%</span>
          </div>
        </div>
      </div>
      <div class="center_cta">
        <a href="#get_touch" class="cta-button">Schedule a call</a>
      </div>
    </div>
  </section>

  <section class="gacs_industries_section">
    <div class="container">
      <div class="title_section">
        <h2 class="h2_title">Industries GACS <br> Works Best With</h2>
        <p class="paragraph">We built GACS for industries where fast, intelligent, and always-on conversations matter most:</p>
      </div>
      <div class="row">
        <div class="col-12 col-sm-6 col-md-4 mb-3">
          <div class="gacs_industry_card" data-cursor-text="View">
            <div class="svg-wrapper"></div>
            <div class="card-content">
              <h5 class="h5-title">Travel & Hospitality</h5>
              <p class="paragraph">
                Reduce booking friction, upsell services, and support travelers 24/7, including real-time availability, cancellations, and multilingual support.
              </p>
              <a href="travel-hospitality.php" class="cta-button cta_learn_button">Learn more</a>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 mb-3">
          <div class="gacs_industry_card" data-cursor-text="View">
            <div class="svg-wrapper"></div>
            <div class="card-content">
              <h5 class="h5-title">Finance</h5>
              <p class="paragraph">
                Automate KYC, loan applications, account queries securely; always on, with CRM integration to optimize your chatbot lead generation.
              </p>
              <a href="finance.php" class="cta-button cta_learn_button">Learn more</a>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 mb-3">
          <div class="gacs_industry_card" data-cursor-text="View">
            <div class="svg-wrapper"></div>
            <div class="card-content">
              <h5 class="h5-title">Ecommerce & Retail</h5>
              <p class="paragraph">
                Recover abandoned carts, improve product discovery, and personalize recommendations, all within a conversational journey.
              </p>
              <a href="ecommerce.php" class="cta-button cta_learn_button">Learn more</a>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 mb-3">
          <div class="gacs_industry_card" data-cursor-text="View">
            <div class="svg-wrapper"></div>
            <div class="card-content">
              <h5 class="h5-title">Education</h5>
              <p class="paragraph">
                Streamline student admissions, answer FAQs about courses and financial aid, and support students around the clock.
              </p>
              <a href="education.php" class="cta-button cta_learn_button">Learn more</a>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 mb-3">
          <div class="gacs_industry_card" data-cursor-text="View">
            <div class="svg-wrapper"></div>
            <div class="card-content">
              <h5 class="h5-title">Healthcare</h5>
              <p class="paragraph">
                Provide HIPAA-compliant appointment scheduling, insurance FAQs, and patient onboarding, reducing staff workload while improving patient experience.
              </p>
              <a href="healthcare.php" class="cta-button cta_learn_button">Learn more</a>
            </div>
          </div>
        </div>
        <!-- <div class="col-12 col-sm-6 col-md-4 mb-3">
          <div class="gacs_industry_card" data-cursor-text="View">
            <div class="svg-wrapper"></div>
            <div class="card-content">
              <h5 class="h5-title">Service Industry</h5>
              <p class="paragraph">
                Book services, handle quotes, collect feedback, and drive message bot interactions for better customer satisfaction.
              </p>
              <a href="javascript:void(0)" class="cta-button cta_learn_button">Learn more</a>
            </div>
          </div>
        </div> -->
        <div class="col-12 col-sm-6 col-md-4 mb-3">
          <div class="gacs_industry_card" data-cursor-text="View">
            <div class="svg-wrapper"></div>
            <div class="card-content">
              <h5 class="h5-title">Government & Public Sector</h5>
              <p class="paragraph">
                Empower citizens with 24/7 access to forms, policies, and information in multiple languages, while streamlining applications and reducing call volumes.
              </p>
              <a href="government.php" class="cta-button cta_learn_button">Learn more</a>
            </div>
          </div>
        </div>
        <div class="col-12 col-sm-6 col-md-4 mb-3">
          <div class="gacs_industry_card" data-cursor-text="View">
            <div class="svg-wrapper"></div>
            <div class="card-content">
              <h5 class="h5-title">Real Estate</h5>
              <p class="paragraph">
                From live listings to instant booking of viewings, GACS serves as the best chatbot for lead generation in the property sector.
              </p>
              <a href="real-estate.php" class="cta-button cta_learn_button">Learn more</a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="custom_shadow"></div>
  </section>

  <section class="key_feature_section">
    <div class="container">
      <div class="title_section">
        <div>
          <h2 class="h2_title">Key Features</h2>
          <p class="paragraph">Learn how GACS helps your team succeed.</p>
        </div>
        <div>
          <a href="#get_touch" class="cta-button">Sign Up for GACS</a>
        </div>
      </div>
      <div class="row">
        <div class="col-12 col-md-6 mb-3">
          <div class="key_f_card key_f_card2">
            <div class="key_f_card_left">
              <h4 class="h4_title2">Instant AI <br>Responses</h4>
              <div class="icon">
                <img src="assets/images/f_icon_1.png" class="icon_1" alt="">
                <img src="assets/images/f_icon_1_h.png" class="icon_1_h" alt="">
              </div>
            </div>
            <p class="paragraph">No waiting, no drop-offs. Customers get human-like answers the second they ask.</p>
          </div>
        </div>
        <div class="col-12 col-md-6 mb-3">
          <div class="key_f_card key_f_card2">
            <div class="key_f_card_left">
              <h4 class="h4_title2">Website Chat Widget</h4>
              <div class="icon">
                <img src="assets/images/f_icon_2.png" class="icon_1" alt="">
                <img src="assets/images/f_icon_2_h.png" class="icon_1_h" alt="">
              </div>
            </div>
            <p class="paragraph">Turn every visit into a live conversation that keeps buyers engaged on your page.</p>
          </div>
        </div>
        <div class="col-12 col-md-6 mb-3">
          <div class="key_f_card key_f_card2">
            <div class="key_f_card_left">
              <h4 class="h4_title2">Multilingual <br>Interaction</h4>
              <div class="icon">
                <img src="assets/images/f_icon_3.png" class="icon_1" alt="">
                <img src="assets/images/f_icon_3_h.png" class="icon_1_h" alt="">
              </div>
            </div>
            <p class="paragraph">Speak your customer’s language automatically, anywhere in the world.</p>
          </div>
        </div>
        <div class="col-12 col-md-6 mb-3">
          <div class="key_f_card key_f_card2">
            <div class="key_f_card_left">
              <h4 class="h4_title2">WhatsApp <br>Chatbot</h4>
              <div class="icon">
                <img src="assets/images/f_icon_4.png" class="icon_1" alt="">
                <img src="assets/images/f_icon_4_h.png" class="icon_1_h" alt="">
              </div>
            </div>
            <p class="paragraph">Be where your customers already are; deliver support, product details, and instant replies on WhatsApp.</p>
          </div>
        </div>
        <div class="col-12 col-md-6 mb-3">
          <div class="key_f_card key_f_card2">
            <div class="key_f_card_left">
              <h4 class="h4_title2">Lead <br>Intelligence</h4>
              <div class="icon">
                <img src="assets/images/f_icon_5.png" class="icon_1" alt="">
                <img src="assets/images/f_icon_5_h.png" class="icon_1_h" alt="">
              </div>
            </div>
            <p class="paragraph">Spot serious buyers instantly so your sales team spends more time closing, not chasing.</p>
          </div>
        </div>
        <div class="col-12 col-md-6 mb-3">
          <div class="key_f_card key_f_card2">
            <div class="key_f_card_left">
              <h4 class="h4_title2">Seamless <br>Integrations</h4>
              <div class="icon">
                <img src="assets/images/f_icon_6.png" class="icon_1" alt="">
                <img src="assets/images/f_icon_6_h.png" class="icon_1_h" alt="">
              </div>
            </div>
            <p class="paragraph">Plug into HubSpot, Salesforce, Notion, Google Drive, or custom APIs—so data flows without silos.</p>
          </div>
        </div>
        <div class="col-12 col-md-6 mb-3">
          <div class="key_f_card key_f_card2">
            <div class="key_f_card_left">
              <h4 class="h4_title2">Dynamic <br>Listings Catalog</h4>
              <div class="icon">
                <img src="assets/images/f_icon_7.png" class="icon_1" alt="">
                <img src="assets/images/f_icon_7_h.png" class="icon_1_h" alt="">
              </div>
            </div>
            <p class="paragraph">Show live property, product, or service listings directly in chat for up-to-date experiences.</p>
          </div>
        </div>
        <div class="col-12 col-md-6 mb-3">
          <div class="key_f_card key_f_card2">
            <div class="key_f_card_left">
              <h4 class="h4_title2">Voice Interaction</h4>
              <div class="icon">
                <img src="assets/images/f_icon_8.png" class="icon_1" alt="">
                <img src="assets/images/f_icon_8_h.png" class="icon_1_h" alt="">
              </div>
            </div>
            <p class="paragraph">Customers can simply speak instead of type, GACS understands and responds naturally.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="banner_section">
    <div class="container">
      <div class="key_f_card key_f_card_active">
        <h4 class="h4_title2">Power Your Website with Smarter Conversations</h4>
        <p class="paragraph">Let us show you how our generative AI chatbot engages your visitors and captures more leads, all without the wait.</p>
        <a href="#get_touch" class="cta-button">See It in Action</a>
      </div>
    </div>
  </section>

  <section class="FAQ_section">
    <div class="container">
      <div class="title_section">
        <h2 class="h2_title">AI Chatbot <br>Solutions FAQs</h2>
      </div>
      <div class="accordion mt-5" id="accordionExample">
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingOne">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
              What is the best AI chatbot?
            </button>
          </h2>
          <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <p class="paragraph">The best AI chatbot depends on your business needs. If you want a customizable, intelligent, always-on assistant, GACS is built to deliver smarter conversations tailored to your brand.</p>
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingTwo">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
              How much does it cost to develop a chatbot?
            </button>
          </h2>
          <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <p class="paragraph">Chatbot development costs vary based on complexity, features, and customization. Basic bots can start from a few hundred dollars, while fully custom AI chatbot solutions like GACS are priced according to your unique requirements.</p>
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingThree">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
              Is there a chatbot for small businesses in Dubai?
            </button>
          </h2>
          <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <p class="paragraph">Yes! GACS offers AI virtual assistant for small business that’s perfect for companies in Dubai looking to improve customer service and lead generation without a large team.</p>
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingFour">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
              What is a lead generation chatbot?
            </button>
          </h2>
          <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <p class="paragraph">A lead generation chatbot engages website visitors, qualifies them by asking key questions, and collects contact details, so your sales team can focus on closing.</p>
            </div>
          </div>
        </div>
        <div class="accordion-item">
          <h2 class="accordion-header" id="headingFive">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
              What are AI chatbot solutions?
            </button>
          </h2>
          <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive" data-bs-parent="#accordionExample">
            <div class="accordion-body">
              <p class="paragraph">AI chatbot solutions are software tools that use artificial intelligence to simulate human conversations, answer customer questions, automate support tasks, and drive engagement on websites and apps.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="blogCard_section">
    <div class="container">
      <div class="title_section">
        <div>
          <h2 class="h2_title">Lastest News</h2>
          <p class="paragraph">Stay updated with the latest trends, tips, and insights in web design through our informative and inspiring blog articles</p>
        </div>
        <div>
          <a href="blogs.php" class="cta-button" data-cursor-text="view more">View More</a>
        </div>
      </div>
      <div class="row justify-content-center">
        <div class="col-12 col-sm-6 col-md-4 mb-3">
          <a href="blogs/the-technology-behind-chatbots.php" class="card_blog">
            <img src="assets/images/the-tech-behind-chatbots.webp" alt="">
            <div class="blog_card_detail">
              <p class="xs_paragraph">The Technology Behind Chatbots</p>
              <p class="paragraph">How AI Makes Conversations Smarter</p>
              <p class="s_paragraph">Chatbots are everywhere: helping you shop, answering customer questions, and even finding new sales leads. But how do they actually do all that?This post will explain the technology behind a chatbot.</p>
            </div>
          </a>
        </div>
        <div class="col-12 col-sm-6 col-md-4 mb-3">
          <a href="blogs/chatbot-use-cases-in-2026.php" class="card_blog">
            <img src="assets/images/chatbot-use-cases-in-2026.webp" alt="">
            <div class="blog_card_detail">
              <p class="xs_paragraph">Chatbot Use Cases in 2026</p>
              <p class="paragraph">Chatbot Use Cases in 2026: Simple Examples and Benefits for Every Business</p>
              <p class="s_paragraph">By 2026, chatbots won’t feel new at all. Most businesses already use them to answer questions, help customers, and stay available after hours. People expect fast replies now, and chatbots help make that possible.</p>
            </div>
          </a>
        </div>
        <div class="col-12 col-sm-6 col-md-4 mb-3">
          <a href="blogs/future-of-ai-in-online-services.php" class="card_blog">
            <img src="assets/images/blog_detail_img2.webp" alt="">
            <div class="blog_card_detail">
              <p class="xs_paragraph">The Future of AI in Online Services</p>
              <p class="paragraph">How The Future of AI in Online Services is Shaping Customer Engagement Strategies</p>
              <p class="s_paragraph">AI is quickly becoming a must-have for online customer service, not just a nice extra. In the UAE, it’s a big part of the country’s push for digital transformation. By 2030, AI is expected to add over $320 billion to the Middle East’s economy, with the UAE leading the way.</p>
            </div>
          </a>
        </div>
      </div>
    </div>
  </section>
  <?php include './contact-form.php'; ?>

</div>

<?php include 'includes/footer.php'; ?>