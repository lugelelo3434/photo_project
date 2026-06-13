<?php
// setup.php - Run once to setup the uploads folder and default avatar
// Run: http://localhost/photomgr/setup.php

echo "<h2>PhotoMgr Setup</h2>";

// Create uploads dir
if (!is_dir('uploads')) {
    mkdir('uploads', 0775, true);
    echo "✅ Folder 'uploads/' imeundwa.<br>";
} else {
    echo "✅ Folder 'uploads/' ipo tayari.<br>";
}

// Create default avatar (grey circle SVG)
$svgAvatar = '<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100">
  <circle cx="50" cy="50" r="50" fill="#2a2a2a"/>
  <circle cx="50" cy="38" r="18" fill="#555"/>
  <ellipse cx="50" cy="85" rx="30" ry="22" fill="#555"/>
</svg>';

file_put_contents('uploads/default-avatar.jpg', $svgAvatar);
echo "✅ Default avatar imeundwa.<br>";

echo "<br><strong>Hatua za mwisho:</strong><br>";
echo "1. Import <code>database.sql</code> kwenye MySQL/phpMyAdmin<br>";
echo "2. Badilisha DB_USER na DB_PASS kwenye <code>includes/config.php</code><br>";
echo "3. Badilisha SITE_URL ikiwa inahitajika<br>";
echo "4. Ingia kama Admin: <code>admin@photomgr.com</code> / <code>password</code><br>";
echo "<br><a href='index.php'>→ Nenda Gallery</a>";
