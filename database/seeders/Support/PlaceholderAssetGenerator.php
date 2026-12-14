<?php

namespace Database\Seeders\Support;

use Illuminate\Support\Facades\Storage;

class PlaceholderAssetGenerator
{
    public static function ensureMotorcyclePhoto(
        string $path,
        string $brand,
        string $model,
        int $year,
        string $angleLabel,
        string $accentHex = '#1E3A8A'
    ): string {
        $safeBrand = htmlspecialchars($brand, ENT_QUOTES, 'UTF-8');
        $safeModel = htmlspecialchars($model, ENT_QUOTES, 'UTF-8');
        $safeAngle = htmlspecialchars($angleLabel, ENT_QUOTES, 'UTF-8');
        $safeAccent = htmlspecialchars($accentHex, ENT_QUOTES, 'UTF-8');

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="960" height="640" viewBox="0 0 960 640">
  <defs>
    <linearGradient id="bg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#0F172A"/>
      <stop offset="55%" stop-color="{$safeAccent}"/>
      <stop offset="100%" stop-color="#1E3A8A"/>
    </linearGradient>
  </defs>
  <rect width="960" height="640" fill="url(#bg)"/>
  <circle cx="810" cy="120" r="180" fill="#FFFFFF" fill-opacity="0.06"/>
  <circle cx="150" cy="540" r="220" fill="#EA580C" fill-opacity="0.14"/>
  <rect x="44" y="40" width="230" height="38" rx="8" fill="#FFFFFF" fill-opacity="0.14"/>
  <text x="64" y="65" fill="#F8FAFC" font-family="Arial, sans-serif" font-size="16" font-weight="700" letter-spacing="1">SANJAYA MOTOR BANDUNG</text>
  <rect x="706" y="40" width="210" height="38" rx="8" fill="#EA580C"/>
  <text x="811" y="65" text-anchor="middle" fill="#FFFFFF" font-family="Arial, sans-serif" font-size="15" font-weight="700">{$safeAngle}</text>
  <g transform="translate(310, 170)" fill="none" stroke="#FFFFFF" stroke-width="10" stroke-linecap="round" stroke-linejoin="round" opacity="0.92">
    <circle cx="72" cy="175" r="54"/>
    <circle cx="278" cy="175" r="54"/>
    <circle cx="72" cy="175" r="18" stroke="#FACC15" stroke-width="6"/>
    <circle cx="278" cy="175" r="18" stroke="#FACC15" stroke-width="6"/>
    <path d="M72 175 L138 102 L222 102 L278 175"/>
    <path d="M138 102 L118 60 L92 60"/>
    <path d="M204 102 L238 56 L274 56"/>
    <path d="M134 156 L214 156"/>
  </g>
  <text x="480" y="455" text-anchor="middle" fill="#FACC15" font-family="Arial, sans-serif" font-size="22" font-weight="700" letter-spacing="2">{$safeBrand} • {$year}</text>
  <text x="480" y="505" text-anchor="middle" fill="#FFFFFF" font-family="Arial, sans-serif" font-size="38" font-weight="800">{$safeModel}</text>
  <text x="480" y="555" text-anchor="middle" fill="#CBD5E1" font-family="Arial, sans-serif" font-size="17">Jl. Ibu Inggit Garnasih No. 147, Bandung • Pusat Motor Bekas Sejak 1981</text>
</svg>
SVG;

        Storage::disk('public')->put($path, $svg);

        return $path;
    }

    public static function ensureBannerImage(
        string $path,
        string $eyebrow,
        string $title,
        string $accentHex = '#EA580C'
    ): string {
        $safeEyebrow = htmlspecialchars($eyebrow, ENT_QUOTES, 'UTF-8');
        $safeTitle = htmlspecialchars($title, ENT_QUOTES, 'UTF-8');
        $safeAccent = htmlspecialchars($accentHex, ENT_QUOTES, 'UTF-8');

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="960" height="720" viewBox="0 0 960 720">
  <defs>
    <linearGradient id="bannerBg" x1="0%" y1="0%" x2="100%" y2="100%">
      <stop offset="0%" stop-color="#0F172A"/>
      <stop offset="55%" stop-color="#1E3A8A"/>
      <stop offset="100%" stop-color="{$safeAccent}"/>
    </linearGradient>
  </defs>
  <rect width="960" height="720" fill="url(#bannerBg)"/>
  <circle cx="800" cy="140" r="210" fill="#FFFFFF" fill-opacity="0.06"/>
  <circle cx="160" cy="600" r="220" fill="#FACC15" fill-opacity="0.12"/>
  <g transform="translate(260, 150)" fill="none" stroke="#FFFFFF" stroke-width="11" stroke-linecap="round" stroke-linejoin="round" opacity="0.92">
    <circle cx="90" cy="210" r="64"/>
    <circle cx="350" cy="210" r="64"/>
    <circle cx="90" cy="210" r="20" stroke="#FACC15" stroke-width="6"/>
    <circle cx="350" cy="210" r="20" stroke="#FACC15" stroke-width="6"/>
    <path d="M90 210 L175 118 L285 118 L350 210"/>
    <path d="M175 118 L150 68 L116 68"/>
    <path d="M258 118 L302 64 L344 64"/>
    <path d="M168 188 L268 188"/>
  </g>
  <text x="480" y="490" text-anchor="middle" fill="#FACC15" font-family="Arial, sans-serif" font-size="22" font-weight="800" letter-spacing="2">{$safeEyebrow}</text>
  <text x="480" y="542" text-anchor="middle" fill="#FFFFFF" font-family="Arial, sans-serif" font-size="34" font-weight="800">{$safeTitle}</text>
  <text x="480" y="586" text-anchor="middle" fill="#CBD5E1" font-family="Arial, sans-serif" font-size="18">SANJAYA MOTOR — Jl. Ibu Inggit Garnasih No. 147, Kota Bandung</text>
</svg>
SVG;

        Storage::disk('public')->put($path, $svg);

        return $path;
    }
}
