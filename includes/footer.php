  <footer>
    <p style="font-weight: 600; font-size: larger;">Follow us on social media</p>
    <div class="social-media">
      <a href="<?= safeUrl($settings['footer_social_fb'] ?? 'https://www.facebook.com/nlcindialtd/') ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-facebook"></i></a>
      <a href="<?= safeUrl($settings['footer_social_li'] ?? 'https://in.linkedin.com/in/nlc-india-limited-nlcil-148a53210?trk=public_post_feed-actor-name') ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-linkedin"></i></a>
      <a href="<?= safeUrl($settings['footer_social_ig'] ?? 'https://www.instagram.com/nlcindialtd') ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-instagram"></i></a>
      <a href="<?= safeUrl($settings['footer_social_yt'] ?? 'https://www.youtube.com/@NLCIndiaLimited') ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-youtube"></i></a>
      <a href="<?= safeUrl($settings['footer_social_x'] ?? 'https://x.com/nlcindialimited') ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-x-twitter"></i></a>
      <a href="<?= safeUrl($settings['footer_social_th'] ?? 'https://www.threads.com/@nlcindialtd') ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-threads"></i></a>
      <a href="<?= safeUrl($settings['footer_social_wa'] ?? 'https://whatsapp.com/channel/0029Vb6TTz0FCCobtT1YD617') ?>" target="_blank" rel="noopener noreferrer"><i class="fab fa-whatsapp"></i></a>
    </div>
    <p><?= e($settings['contact_address'] ?? 'Corporate Communications Department, NLC India Limited, Museum Road, Block-2, Neyveli Township, Neyveli, Cuddalore Dt., Tamil Nadu - 607801') ?></p>
    <p><?= e($settings['footer_copyright'] ?? '© 2026 NLCIL Corporate Communications Department') ?></p>
  </footer>
