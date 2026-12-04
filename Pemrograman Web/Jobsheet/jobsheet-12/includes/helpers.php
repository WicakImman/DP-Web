<?php
// Fungsi bantu keamanan.

// e() = escape output. Dipakai setiap kali mencetak data dari database / $_GET / $_SESSION ke HTML
// supaya karakter < > & " ' tampil sebagai teks biasa, bukan dijalankan browser (mencegah XSS).
function e($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

// Latihan 4: header keamanan, termasuk Content-Security-Policy (CSP).
// CSP memberi tahu browser dari mana saja skrip/gaya boleh dimuat. Walau ada satu tempat lolos dari e(),
// skrip sisipan (inline) tetap diblokir browser karena hanya file dari situs ini yang diizinkan.
function kirim_header_keamanan(): void
{
    if (headers_sent()) {
        return;
    }
    header("Content-Security-Policy: default-src 'self'; script-src 'self'; style-src 'self'; "
        . "img-src 'self' data:; form-action 'self'; frame-ancestors 'none'; base-uri 'self'");
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: same-origin');
}
