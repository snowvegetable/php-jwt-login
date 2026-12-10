<?php

class Jwt
{
    private static string $secretKey = '2NmGhY8n1ow19DGq3cySSA66C82iBQiTKBbxqTAdV4f';

    public static function generate(string $sub): string
    {
        $header = self::base64UrlEncode(json_encode([
            'alg' => 'SHA256',
            'typ' => 'JWT'
        ]));

        $payload = self::base64UrlEncode(json_encode([
            'sub' => $sub,
            'iat' => time(),
            'exp' => time() + 3600
        ]));

        $signature = hash_hmac(
            'sha256',
            $header . '.' . $payload,
            self::$secretKey
        );

        $jwt = $header . '.' . $payload . '.' . $signature;

        return $jwt;
    }

    public static function verify(string $token): bool
    {
        $token = self::decode($token);

        if($token === null){
            return false;
        }

        $header = self::base64UrlEncode($token['header']);
        $payload = self::base64UrlEncode($token['payload']);
        $signature = hash_hmac(
            'sha256',
            $header . '.' . $payload,
            self::$secretKey
        );

        return $signature === $token['signature'];
    }

    public static function decode(string $token): ?array
    {
        $data = explode('.', $token);

        if (count($data) !== 3) {
            return null;
        }

        return [
            'header' => self::base64UrlDecode($data[0]),
            'payload' => self::base64UrlDecode($data[1]),
            'signature' => $data[2]
        ];
    }

    private static function base64UrlEncode(string $data)
    {
        $base64 = base64_encode($data);
        return rtrim(strtr($base64, '+/', '-_'), '=');
    }

    private static function base64UrlDecode(string $data)
    {
        $base64 = strtr($data, '-_', '+/');
        return base64_decode($base64);
    }
}
