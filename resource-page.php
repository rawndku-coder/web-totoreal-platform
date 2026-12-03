<?php
$resource_titles = pt_resource_pages();
$resource_slug = get_post_field( 'post_name', get_queried_object_id() );
$resource_title = isset( $resource_titles[ $resource_slug ] ) ? $resource_titles[ $resource_slug ] : '';
$contact_email = sanitize_email( get_option( 'admin_email' ) );

get_header();
?>
<main class="resource-page">
  <section class="page-hero">
    <div class="container">
      <p class="page-kicker"><i class="fa-solid fa-compass" aria-hidden="true"></i> Helpful information</p>
      <h1><?php echo esc_html( $resource_title ); ?></h1>
      <p class="lead">Information and support for the Programming Tutorials community.</p>
    </div>
  </section>

  <section class="section">
    <div class="container resource-content">
      <?php if ( 'faqs' === $resource_slug ) : ?>
        <section class="resource-block" aria-label="Frequently asked questions">
          <h2>Frequently asked questions</h2>
          <details>
            <summary>Are the tutorials suitable for beginners?</summary>
            <p>Yes. Lessons are organized by topic and level, and many start with the fundamentals before moving on to practical examples.</p>
          </details>
          <details>
            <summary>Which programming topics are available?</summary>
            <p>You can explore HTML, CSS, JavaScript, Python, PHP, and MySQL tutorials.</p>
          </details>
          <details>
            <summary>Do I need an account to read lessons?</summary>
            <p>You can browse the public tutorials without an account. Signing in is only needed for account features.</p>
          </details>
          <details>
            <summary>How is my lesson progress saved?</summary>
            <p>When you mark a lesson complete, progress is saved in this browser. It does not automatically sync to another browser or device. Clearing this browser’s site data may remove it.</p>
          </details>
        </section>
      <?php elseif ( 'contact-us' === $resource_slug ) : ?>
        <section class="resource-block">
          <h2>Get in touch</h2>
          <p>Have a question about a tutorial, your account, or the site? Contact the site administrator and include enough detail for us to help.</p>
          <?php if ( $contact_email ) : ?>
            <p class="resource-contact"><i class="fa-regular fa-envelope" aria-hidden="true"></i> <a href="<?php echo esc_url( 'mailto:' . $contact_email ); ?>"><?php echo antispambot( $contact_email ); ?></a></p>
          <?php else : ?>
            <p class="resource-note">A contact email has not been configured yet. Please check back later.</p>
          <?php endif; ?>
        </section>
      <?php elseif ( 'privacy-policy' === $resource_slug ) : ?>
        <section class="resource-block">
          <h2>Information we use</h2>
          <p>If you create an account, WordPress processes the information you submit, such as your email address and display name, to provide account and sign-in features.</p>
          <p>Lesson completion is stored in your browser’s local storage. It stays on that browser and is not synced between devices.</p>
        </section>
        <section class="resource-block">
          <h2>Cookies and third-party resources</h2>
          <p>WordPress may use necessary cookies when you sign in. The site also loads fonts from Google Fonts and icons from cdnjs; your browser contacts those services to retrieve the resources, which may share technical information such as your IP address with them.</p>
        </section>
        <section class="resource-block">
          <h2>Your choices and questions</h2>
          <p>You can clear locally saved lesson progress through your browser’s site-data settings. For questions or requests about account information, contact the site administrator using the <a href="<?php echo esc_url( pt_url( 'contact-us' ) ); ?>">Contact Us page</a>.</p>
        </section>
      <?php elseif ( 'terms-of-service' === $resource_slug ) : ?>
        <section class="resource-block">
          <h2>Using the site</h2>
          <p>Programming Tutorials provides educational materials and examples. Use the site lawfully, respect other users, and do not disrupt or attempt to misuse the service.</p>
        </section>
        <section class="resource-block">
          <h2>Learning materials</h2>
          <p>Tutorials are provided for learning and may need adaptation before use in a real project. You are responsible for reviewing and testing any code you use.</p>
        </section>
        <section class="resource-block">
          <h2>Accounts and availability</h2>
          <p>Keep your account credentials secure. We may update site features or educational materials over time, and we cannot guarantee uninterrupted availability.</p>
        </section>
        <section class="resource-block">
          <h2>Questions</h2>
          <p>If you have a question about these terms, contact the site administrator through the <a href="<?php echo esc_url( pt_url( 'contact-us' ) ); ?>">Contact Us page</a>.</p>
        </section>
      <?php endif; ?>
    </div>
  </section>
</main>
<?php get_footer(); ?>
