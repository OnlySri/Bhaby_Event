<?php
// Google OAuth Configuration
// This file should be added to .gitignore to keep credentials secure
// 
// IMPORTANT: Make sure this redirect_uri matches EXACTLY what's configured in Google Cloud Console
// To find the correct URI, visit: http://localhost/Event_sphere/Event_sphere/Event_sphere/views/test-path.php

return [
    'client_id' => 'YOUR_GOOGLE_CLIENT_ID_HERE',
    'client_secret' => 'YOUR_GOOGLE_CLIENT_SECRET_HERE',
    'redirect_uri' => 'http://localhost/Event_sphere/Event_sphere/Event_sphere/views/google-callback.php'
];