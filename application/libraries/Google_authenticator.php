<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Google Authenticator (TOTP - RFC 6238) untuk 2FA
 * Generate secret, verify kode 6 digit, URL untuk QR code
 */
class Google_authenticator {

    const SECRET_LENGTH = 16;
    const CODE_LENGTH = 6;
    const PERIOD = 30;

    /**
     * Generate secret base32 untuk user (simpan di DB)
     * @return string
     */
    public function getSecret()
    {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = '';
        for ($i = 0; $i < self::SECRET_LENGTH; $i++) {
            $secret .= $chars[random_int(0, 31)];
        }
        return $secret;
    }

    /**
     * Verifikasi kode 6 digit dari app (allow ±1 time window)
     * @param string $secret Base32 secret
     * @param string $code Kode 6 digit dari user
     * @return bool
     */
    public function verifyCode($secret, $code)
    {
        if (strlen($code) !== self::CODE_LENGTH || !ctype_digit($code)) {
            return false;
        }
        $timeSlice = floor(time() / self::PERIOD);
        for ($i = -1; $i <= 1; $i++) {
            if ($this->getCode($secret, $timeSlice + $i) === $code) {
                return true;
            }
        }
        return false;
    }

    /**
     * Generate kode TOTP untuk time slice (untuk testing / verify)
     * @param string $secret Base32
     * @param int|null $timeSlice null = current
     * @return string 6 digit
     */
    public function getCode($secret, $timeSlice = null)
    {
        if ($timeSlice === null) {
            $timeSlice = floor(time() / self::PERIOD);
        }
        $secretKey = $this->base32Decode($secret);
        $time = pack('N*', 0) . pack('N*', $timeSlice);
        $hash = hash_hmac('sha1', $time, $secretKey, true);
        $offset = ord(substr($hash, -1)) & 0x0F;
        $truncatedHash = (
            ((ord($hash[$offset]) & 0x7F) << 24) |
            ((ord($hash[$offset + 1]) & 0xFF) << 16) |
            ((ord($hash[$offset + 2]) & 0xFF) << 8) |
            (ord($hash[$offset + 3]) & 0xFF)
        );
        return str_pad((string)($truncatedHash % pow(10, self::CODE_LENGTH)), self::CODE_LENGTH, '0', STR_PAD_LEFT);
    }

    /**
     * URL otpauth untuk QR code (Google Authenticator / app lain)
     * @param string $secret Base32
     * @param string $accountName Email atau username (tampil di app)
     * @param string $issuer Nama aplikasi (opsional)
     * @return string
     */
    public function getOtpAuthUrl($secret, $accountName, $issuer = 'E-MONEVA')
    {
        $params = [
            'secret' => $secret,
            'issuer' => $issuer,
        ];
        $label = $issuer . ':' . $accountName;
        return 'otpauth://totp/' . rawurlencode($label) . '?' . http_build_query($params);
    }

    /**
     * URL gambar QR dari API eksternal (tanpa dependency PHP QR)
     * @param string $otpauthUrl
     * @return string URL gambar
     */
    public function getQrCodeImageUrl($otpauthUrl)
    {
        return 'https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=' . rawurlencode($otpauthUrl);
    }

    private function base32Decode($secret)
    {
        $chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $buffer = 0;
        $bufferSize = 0;
        $output = '';
        $secret = strtoupper($secret);
        for ($i = 0; $i < strlen($secret); $i++) {
            $pos = strpos($chars, $secret[$i]);
            if ($pos === false) continue;
            $buffer = ($buffer << 5) | $pos;
            $bufferSize += 5;
            if ($bufferSize >= 8) {
                $bufferSize -= 8;
                $output .= chr(($buffer >> $bufferSize) & 0xFF);
            }
        }
        return $output;
    }
}
