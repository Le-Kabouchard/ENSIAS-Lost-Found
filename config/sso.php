<?php

// Single Sign-On (SSO) configuration for Microsoft Account Login (@um5.ac.ma)
return [
    'mode' => 'mock', // 'mock' for local simulation, 'production' for real Microsoft OAuth
    
    // Credentials for Microsoft Entra ID (Azure AD)
    'client_id' => '7b4428d8-f2ac-4f70-a19d-4d79451b5bb5',
    'client_secret' => 'YOUR_MICROSOFT_CLIENT_SECRET',
    'redirect_uri' => 'https://etu.um5.ac.ma/index.php?nav=oauth2::callback',

    // Tenant fixed to the one required by the provided authorize URL
    'tenant' => 'a99950fd-2582-4f30-916e-fc061b7a258b',
];

