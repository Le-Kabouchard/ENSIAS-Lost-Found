<?php

class MicrosoftAuthController extends BaseModel
{
    private array $config;

    public function __construct(PDO $pdo)
    {
        parent::__construct($pdo);
        $this->config = require __DIR__ . '/../config/sso.php';
    }

    public function getLoginUrl(): string
    {
        if ($this->config['mode'] === 'mock') {
            return 'microsoft_mock_login.php';
        }

        $state = bin2hex(random_bytes(16));
        $_SESSION['oauth2state'] = $state;

        $params = [
            'client_id' => $this->config['client_id'],
            'response_type' => 'code',
            'redirect_uri' => $this->config['redirect_uri'],
            'response_mode' => 'query',
            'scope' => 'openid profile email User.Read',
            'state' => $state,
        ];

        return sprintf(
            'https://login.microsoftonline.com/%s/oauth2/v2.0/authorize?%s',
            $this->config['tenant'],
            http_build_query($params)
        );
    }

    public function handleCallback(array $query): bool
    {
        $email = '';
        $name = '';
        $ssoUid = '';

        if ($this->config['mode'] === 'mock') {
            $email = trim($query['email'] ?? '');
            $name = trim($query['name'] ?? '');
            $ssoUid = 'mock_uid_' . md5($email);
            
            if ($email === '') {
                flash('error', 'Mock login failed: Email is required.');
                return false;
            }
        } else {
            // Production Microsoft OAuth flow
            $code = $query['code'] ?? '';
            $state = $query['state'] ?? '';

            if (empty($code) || empty($state) || empty($_SESSION['oauth2state']) || $state !== $_SESSION['oauth2state']) {
                unset($_SESSION['oauth2state']);
                flash('error', 'Invalid login state. Please try again.');
                return false;
            }
            unset($_SESSION['oauth2state']);

            // Exchange Authorization Code for Access Token
            $tokenUrl = sprintf('https://login.microsoftonline.com/%s/oauth2/v2.0/token', $this->config['tenant']);
            $postData = [
                'client_id' => $this->config['client_id'],
                'client_secret' => $this->config['client_secret'],
                'code' => $code,
                'redirect_uri' => $this->config['redirect_uri'],
                'grant_type' => 'authorization_code',
            ];

            $ch = curl_init($tokenUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($postData));
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/x-www-form-urlencoded']);
            
            $response = curl_exec($ch);
            if (curl_errno($ch)) {
                flash('error', 'OAuth token request failed: ' . curl_error($ch));
                curl_close($ch);
                return false;
            }
            curl_close($ch);

            $tokenData = json_decode($response, true);
            $accessToken = $tokenData['access_token'] ?? '';

            if (empty($accessToken)) {
                flash('error', 'Unable to retrieve access token from Microsoft.');
                return false;
            }

            // Get user info from Microsoft Graph
            $graphUrl = 'https://graph.microsoft.com/v1.0/me';
            $ch = curl_init($graphUrl);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                'Authorization: Bearer ' . $accessToken,
                'Accept: application/json'
            ]);

            $graphResponse = curl_exec($ch);
            if (curl_errno($ch)) {
                flash('error', 'Graph API request failed: ' . curl_error($ch));
                curl_close($ch);
                return false;
            }
            curl_close($ch);

            $userData = json_decode($graphResponse, true);
            
            // Extract attributes
            $email = strtolower(trim($userData['mail'] ?? $userData['userPrincipalName'] ?? ''));
            $name = trim($userData['displayName'] ?? '');
            $ssoUid = trim($userData['id'] ?? '');

            if ($email === '') {
                flash('error', 'No email address could be retrieved from your Microsoft account.');
                return false;
            }
        }

        // Domain restriction verification
        if (!str_ends_with($email, '@um5.ac.ma')) {
            flash('error', 'Access denied: Only Microsoft accounts ending with @um5.ac.ma are authorized.');
            return false;
        }

        // Find or create user
        $user = User::findByEmail($this->pdo, $email);

        if (!$user) {
            // New user registration via SSO
            $randomPassword = password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT);
            
            // Set name to email prefix if not returned
            if ($name === '') {
                $name = explode('@', $email)[0];
                $name = ucwords(str_replace(['.', '_'], ' ', $name));
            }

            // Insert into DB
            $statement = $this->pdo->prepare(
                'INSERT INTO users (name, email, password, role, cndp_consent, sso_provider, sso_uid, created_at) 
                 VALUES (:name, :email, :password, :role, :cndp_consent, :sso_provider, :sso_uid, NOW())'
            );
            $success = $statement->execute([
                'name' => $name,
                'email' => $email,
                'password' => $randomPassword,
                'role' => 'student', // Default role; will prompt to choose on onboarding
                'cndp_consent' => 0, // Must consent on onboarding
                'sso_provider' => 'microsoft',
                'sso_uid' => $ssoUid
            ]);

            if (!$success) {
                flash('error', 'Unable to create user account.');
                return false;
            }

            $user = User::findByEmail($this->pdo, $email);
        } else {
            // Update SSO provider information if not already linked
            if (empty($user['sso_provider'])) {
                $statement = $this->pdo->prepare('UPDATE users SET sso_provider = :provider, sso_uid = :uid WHERE id = :id');
                $statement->execute([
                    'provider' => 'microsoft',
                    'uid' => $ssoUid,
                    'id' => $user['id']
                ]);
            }
        }

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        flash('success', 'Authenticated successfully via Microsoft SSO.');

        return true;
    }
}
