<?php
// Send the public download button to the signed Expo release.
header('Cache-Control: no-store');
header('Location: https://expo.dev/artifacts/eas/bkoX0rTwIFqcJHTDEdvUAybwC0F1Q2I9cyPvxBacmDA.apk', true, 302);
exit;
