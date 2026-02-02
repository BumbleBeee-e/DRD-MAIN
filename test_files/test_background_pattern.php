<?php
require_once 'functions.php';

echo "<!DOCTYPE html>";
echo "<html lang='en'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>Photo Background Test - DRD</title>";
echo "<link rel='stylesheet' href='/drd/css/style.css'>";
echo "<style>";
echo ".test-container {";
echo "    min-height: 100vh;";
echo "    padding: 120px 20px 40px;";
echo "    display: flex;";
echo "    flex-direction: column;";
echo "    align-items: center;";
echo "    justify-content: center;";
echo "}";
echo ".photo-demo {";
echo "    background: rgba(255, 255, 255, 0.95);";
echo "    padding: 40px;";
echo "    border-radius: 12px;";
echo "    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);";
echo "    max-width: 800px;";
echo "    text-align: center;";
echo "    backdrop-filter: blur(10px);";
echo "    border: 1px solid rgba(255, 255, 255, 0.2);";
echo "}";
echo ".photo-info {";
echo "    background: rgba(248, 249, 250, 0.9);";
echo "    padding: 20px;";
echo "    border-radius: 8px;";
echo "    margin: 20px 0;";
echo "    border-left: 4px solid #0f7a2a;";
echo "}";
echo ".code-block {";
echo "    background: #f8f9fa;";
echo "    padding: 15px;";
echo "    border-radius: 4px;";
echo "    border: 1px solid #e9ecef;";
echo "    font-family: monospace;";
echo "    font-size: 12px;";
echo "    text-align: left;";
echo "    margin: 10px 0;";
echo "}";
echo "</style>";
echo "</head>";
echo "<body>";

echo "<div class='test-container'>";
echo "<div class='photo-demo'>";
echo "<h1 style='color: #0f2a0f; margin-bottom: 20px;'>🖼️ Photo Background Test</h1>";
echo "<p style='font-size: 18px; color: #666; margin-bottom: 30px;'>Full photo background has been applied to the entire home page</p>";

echo "<div class='photo-info'>";
echo "<h3 style='color: #0f7a2a; margin-bottom: 15px;'>✅ Photo Background Applied</h3>";
echo "<p style='margin-bottom: 10px;'><strong>Image Source:</strong> /drd/uploads/BG/bg2.avif</p>";
echo "<p style='margin-bottom: 10px;'><strong>Background Type:</strong> Full photo background</p>";
echo "<p style='margin-bottom: 10px;'><strong>Coverage:</strong> Entire page background</p>";
echo "<p style='margin-bottom: 10px;'><strong>Attachment:</strong> Fixed (doesn't scroll with content)</p>";
echo "<p><strong>Size:</strong> Cover (scales to fit entire viewport)</p>";
echo "</div>";

echo "<div class='photo-info'>";
echo "<h3 style='color: #0f7a2a; margin-bottom: 15px;'>🔧 CSS Implementation</h3>";
echo "<div class='code-block'>";
echo "body {";
echo "    background-image: url('/drd/uploads/BG/bg2.avif');";
echo "    background-repeat: no-repeat;";
echo "    background-position: center center;";
echo "    background-attachment: fixed;";
echo "    background-size: cover;";
echo "    opacity: 1;";
echo "}";
echo "</div>";
echo "</div>";

echo "<div class='photo-info'>";
echo "<h3 style='color: #0f7a2a; margin-bottom: 15px;'>🎯 Features</h3>";
echo "<ul style='text-align: left; max-width: 600px; margin: 0 auto;'>";
echo "<li><strong>Full Coverage:</strong> Photo covers entire viewport</li>";
echo "<li><strong>Centered:</strong> Photo is centered on screen</li>";
echo "<li><strong>No Repeat:</strong> Single photo, not tiled</li>";
echo "<li><strong>Cover Size:</strong> Scales to fit screen dimensions</li>";
echo "<li><strong>Fixed Position:</strong> Stays in place while scrolling</li>";
echo "</ul>";
echo "</div>";

echo "<div class='photo-info'>";
echo "<h3 style='color: #0f7a2a; margin-bottom: 15px;'>📱 Responsive Behavior</h3>";
echo "<p>The photo background will:</p>";
echo "<ul style='text-align: left; max-width: 600px; margin: 0 auto;'>";
echo "<li>✅ Scale to fit any screen size</li>";
echo "<li>✅ Maintain aspect ratio</li>";
echo "<li>✅ Stay centered on all devices</li>";
echo "<li>✅ Provide full coverage</li>";
echo "<li>✅ Complement the green theme</li>";
echo "</ul>";
echo "</div>";

echo "<div class='photo-info'>";
echo "<h3 style='color: #0f7a2a; margin-bottom: 15px;'>🔄 Changes Made</h3>";
echo "<p><strong>From:</strong> Repeating pattern background</p>";
echo "<p><strong>To:</strong> Full photo background</p>";
echo "<p><strong>Path:</strong> Updated from /drd/BG/ to /drd/uploads/BG/</p>";
echo "<p><strong>Repeat:</strong> Changed from 'repeat' to 'no-repeat'</p>";
echo "<p><strong>Size:</strong> Changed from 'auto' to 'cover'</p>";
echo "<p><strong>Position:</strong> Changed from 'top left' to 'center center'</p>";
echo "</div>";

echo "<div style='margin-top: 30px;'>";
echo "<a href='/drd/index.php' style='background: linear-gradient(135deg, #0f7a2a, #0b3b18); color: white; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-weight: 500; display: inline-block; margin: 5px;'>🏠 View Home Page</a>";
echo "<a href='/drd/' style='background: linear-gradient(135deg, #228B22, #0f7a2a); color: white; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-weight: 500; display: inline-block; margin: 5px;'>🔄 Refresh Page</a>";
echo "</div>";

echo "</div>";
echo "</div>";

echo "</body>";
echo "</html>";
?>
