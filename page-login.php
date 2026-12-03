<?php
/** Login (slug: login) */
if ( is_user_logged_in() ) { wp_safe_redirect( home_url( '/' ) ); exit; }
get_header( 'auth' );
?>
<main class="auth-wrap">
<aside class="auth-side" aria-hidden="true">
  <a href="<?php echo esc_url( pt_url('') ); ?>" class="logo"><svg class="logo-mark" viewBox="0 0 64 64" aria-hidden="true"><path class="mark-badge" d="M32 3 57 17.5v29L32 61 7 46.5v-29L32 3Z"/><path class="mark-inner" d="M32 9 52 20.5v23L32 55 12 43.5v-23L32 9Z"/><path class="mark-code" d="m24 22-9.5 10L24 42m16-20 9.5 10L40 42"/><path class="mark-slash" d="m35.5 20-7 24"/><circle class="mark-spark" cx="47" cy="14" r="1.6"/></svg><span>Programming<br><b>Tutorials</b></span></a>
  <div class="side-code"><pre><code><i>const</i> learner = {
  name: <em>"You"</em>,
  goal: <em>"Build your future"</em>,
  status: <em>"ready"</em>
};<span class="caret"></span></code></pre></div>
  <ul class="perks"><li><i class="fa-solid fa-check"></i> Free tutorials, anytime</li><li><i class="fa-solid fa-check"></i> Track your progress</li><li><i class="fa-solid fa-check"></i> Practical, real-world code</li></ul>
</aside>
<section class="auth-main">
  <a href="<?php echo esc_url( pt_url('') ); ?>" class="back"><i class="fa-solid fa-arrow-left"></i> Back to home</a>
  <div class="auth-card">
    <h1>Welcome back</h1>
    <p class="sub">Log in to continue learning.</p>
    <form id="loginForm" novalidate>
      <div class="field"><label for="email">Email</label>
        <div class="input"><i class="fa-regular fa-envelope"></i><input type="email" id="email" name="email" placeholder="you@example.com" autocomplete="email" required></div>
        <small class="err"></small></div>
      <div class="field"><label for="password">Password</label>
        <div class="input"><i class="fa-solid fa-lock"></i><input type="password" id="password" name="password" placeholder="Your password" autocomplete="current-password" required><button type="button" class="eye" aria-label="Show password"><i class="fa-regular fa-eye"></i></button></div>
        <small class="err"></small></div>
      <div class="row"><label class="check"><input type="checkbox" name="remember"> Remember me</label><a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="link forgot-password">Forgot password?</a></div>
      <button type="submit" class="btn btn-solid lg block">Log in</button>
      <p class="form-msg" role="status" aria-live="polite"></p>
    </form>
    <div class="divider"><span>or continue with</span></div>
<div class="social-btns"><button type="button" class="btn btn-ghost sm"><i class="fa-brands fa-google"></i> Google</button><button type="button" class="btn btn-ghost sm"><i class="fa-brands fa-github"></i> GitHub</button></div>
    <p class="switch">New here? <a href="<?php echo esc_url( pt_url('signup') ); ?>" class="link">Create an account</a></p>
  </div>
</section>
</main>
<?php get_footer( 'auth' );
