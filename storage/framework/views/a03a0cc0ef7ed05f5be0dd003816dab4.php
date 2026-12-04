<?php $__env->startSection('title', 'Photo Credits — KalakarBharat'); ?>
<?php $__env->startSection('description', 'Photographer credits and licence details for imagery used on KalakarBharat.'); ?>

<?php $__env->startPush('head'); ?>
<meta name="robots" content="noindex, follow">
<style>
  .credits-wrap { max-width: var(--wrap); margin: 0 auto; padding: 60px 24px 80px; }
  .credits-wrap h1 { font-family: var(--font-display); font-weight: 800; font-size: clamp(1.9rem, 3.4vw, 2.6rem); margin: 0 0 12px; }
  .credits-lead { color: var(--ink-soft); max-width: 60ch; margin: 0 0 36px; }
  .credits-list { display: grid; gap: 14px; margin: 0 0 44px; padding: 0; list-style: none; }
  .credit-item { display: flex; justify-content: space-between; gap: 20px; flex-wrap: wrap; padding: 16px 20px; border: 1.5px solid var(--line); border-radius: 14px; background: var(--paper-2); }
  .credit-item strong { font-family: var(--font-display); font-weight: 700; font-size: 0.95rem; }
  .credit-item span { font-family: var(--font-mono); font-size: 0.76rem; color: var(--ink-soft); }
  .credit-item a { color: var(--violet); font-family: var(--font-mono); font-size: 0.76rem; }
  .credits-note { font-size: 0.85rem; color: var(--ink-soft); line-height: 1.7; max-width: 70ch; }
</style>
<?php $__env->stopPush(); ?>

<?php $__env->startSection('content'); ?>
<div class="credits-wrap">
  <p class="section-eyebrow">credits</p>
  <h1>Photo credits</h1>
  <p class="credits-lead">The creator portraits on this site are real photographs used under the <a href="https://www.pexels.com/license/" target="_blank" rel="noopener">Pexels License</a>, which allows free commercial use. Attribution is not required by the licence, but we credit every photographer anyway.</p>

  <ul class="credits-list">
    <li class="credit-item">
      <strong>Ritu Deshpande — “Elegant Portrait of a Young Woman from India”</strong>
      <span>Sayantan Dhar · <a href="https://www.pexels.com/photo/elegant-portrait-of-a-young-woman-from-india-37319356" target="_blank" rel="noopener">Pexels</a></span>
    </li>
    <li class="credit-item">
      <strong>Anmol S. — “Professional Studio Portrait of a Young Man”</strong>
      <span>Monirul Islam · <a href="https://www.pexels.com/photo/professional-studio-portrait-of-a-young-man-33261969" target="_blank" rel="noopener">Pexels</a></span>
    </li>
    <li class="credit-item">
      <strong>Kavya N. — “Outdoor Portrait of a Smiling Woman in India”</strong>
      <span>Satyam Pixels · <a href="https://www.pexels.com/photo/outdoor-portrait-of-a-smiling-woman-in-india-39542985" target="_blank" rel="noopener">Pexels</a></span>
    </li>
    <li class="credit-item">
      <strong>Priya Sharma — “Charming Portrait of Smiling Indian Woman Outdoors”</strong>
      <span>Ravi Roshan · <a href="https://www.pexels.com/photo/charming-portrait-of-smiling-indian-woman-outdoors-39002915" target="_blank" rel="noopener">Pexels</a></span>
    </li>
    <li class="credit-item">
      <strong>Ravi Kumar — “A Man in Blue Button Up Shirt Smiling”</strong>
      <span>Yash Pal · <a href="https://www.pexels.com/photo/a-man-in-blue-button-up-shirt-smiling-12366973" target="_blank" rel="noopener">Pexels</a></span>
    </li>
  </ul>

  <h2 style="font-family:var(--font-display);font-weight:700;font-size:1.3rem;margin:0 0 16px;">Background photography</h2>
  <ul class="credits-list">
    <li class="credit-item">
      <strong>“Creative Workspace with Digital Tablet and Neon Lights”</strong>
      <span>Jakub Zerdzicki · <a href="https://www.pexels.com/photo/creative-workspace-with-digital-tablet-and-neon-lights-28550000" target="_blank" rel="noopener">Pexels</a></span>
    </li>
    <li class="credit-item">
      <strong>“Creative workspace with designer at desk”</strong>
      <span>Alexander Mass · <a href="https://www.pexels.com/photo/creative-workspace-with-designer-at-desk-30008706" target="_blank" rel="noopener">Pexels</a></span>
    </li>
    <li class="credit-item">
      <strong>“Creative Design Workspace with Color Swatches”</strong>
      <span>Noemí Jiménez · <a href="https://www.pexels.com/photo/creative-design-workspace-with-color-swatches-37663437" target="_blank" rel="noopener">Pexels</a></span>
    </li>
    <li class="credit-item">
      <strong>“Creative Workspace with Laptop and Camera”</strong>
      <span>Caio Mantovani · <a href="https://www.pexels.com/photo/creative-workspace-with-laptop-and-camera-28558645" target="_blank" rel="noopener">Pexels</a></span>
    </li>
  </ul>

  <p class="credits-note">These portraits and backgrounds are demo content for seeded accounts. Creators who upload their own profile photo always see that photo used instead. Creators without a photo get an original illustrated avatar drawn locally with PHP GD.</p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\patel\OneDrive\Desktop\kalakar bharat\kalakar-laravel\resources\views\pages\landing\credits.blade.php ENDPATH**/ ?>