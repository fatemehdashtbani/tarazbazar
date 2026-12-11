<?php

// Build transparent logo (PNG) and favicon (PNG + ICO) from a source image.
// Usage: php tools/make_logo_assets.php [source]
// Default source: the original transparent webp in .cloud-attachments.

$defaultSource = '.cloud-attachments/f3656338309ed2019aa0cddb9b0bf662807f7d032645cbf5767ee444040825db.webp';
$source = $argv[1] ?? $defaultSource;

if (! file_exists($source)) {
    $source = 'public/images/logo.png';
}

$ext = strtolower(pathinfo($source, PATHINFO_EXTENSION));
switch ($ext) {
    case 'webp':
        $img = imagecreatefromwebp($source);
        break;
    case 'png':
        $img = imagecreatefrompng($source);
        break;
    case 'jpg':
    case 'jpeg':
        $img = imagecreatefromjpeg($source);
        break;
    default:
        fwrite(STDERR, "Unsupported source type: {$ext}\n");
        exit(1);
}

if (! $img instanceof GdImage) {
    fwrite(STDERR, "Could not load source: {$source}\n");
    exit(1);
}

imagealphablending($img, false);
imagesavealpha($img, true);

$w = imagesx($img);
$h = imagesy($img);

// Remove a solid background color when the four corners share one.
$cornerColors = [];
foreach ([[0, 0], [$w - 1, 0], [0, $h - 1], [$w - 1, $h - 1]] as $p) {
    $c = imagecolorat($img, $p[0], $p[1]);
    $cornerColors[] = [$c & 0xFF, ($c >> 8) & 0xFF, ($c >> 16) & 0xFF, ($c >> 24) & 0x7F];
}
$allOpaque = true;
foreach ($cornerColors as $cc) {
    if ($cc[3] > 10) {
        $allOpaque = false;
        break;
    }
}
if ($allOpaque) {
    $r = $g = $b = 0;
    foreach ($cornerColors as $cc) {
        $r += $cc[0];
        $g += $cc[1];
        $b += $cc[2];
    }
    $br = (int) round($r / 4);
    $bg = (int) round($g / 4);
    $bb = (int) round($b / 4);
    $maxDiff = 0;
    foreach ($cornerColors as $cc) {
        $maxDiff = max($maxDiff, abs($cc[0] - $br), abs($cc[1] - $bg), abs($cc[2] - $bb));
    }
    if ($maxDiff < 25) {
        $tol = 40;
        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $c = imagecolorat($img, $x, $y);
                $a = ($c >> 24) & 0x7F;
                if ($a > 100) {
                    continue;
                }
                $rr = $c & 0xFF;
                $gg = ($c >> 8) & 0xFF;
                $bb2 = ($c >> 16) & 0xFF;
                if (abs($rr - $br) <= $tol && abs($gg - $bg) <= $tol && abs($bb2 - $bb) <= $tol) {
                    imagesetpixel($img, $x, $y, 0x7F000000);
                }
            }
        }
    }
}

// Trim transparent border (GD alpha: 0 = opaque, 127 = transparent).
$minX = $w;
$minY = $h;
$maxX = 0;
$maxY = 0;
for ($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        $alpha = (imagecolorat($img, $x, $y) >> 24) & 0x7F;
        if ($alpha < 120) {
            $minX = min($minX, $x);
            $maxX = max($maxX, $x);
            $minY = min($minY, $y);
            $maxY = max($maxY, $y);
        }
    }
}

if ($maxX < $minX || $maxY < $minY) {
    fwrite(STDERR, "Image is fully transparent.\n");
    exit(1);
}

$cw = $maxX - $minX + 1;
$ch = $maxY - $minY + 1;

$logo = imagecreatetruecolor($cw, $ch);
imagealphablending($logo, false);
imagesavealpha($logo, true);
$transparent = imagecolorallocatealpha($logo, 0, 0, 0, 127);
imagefill($logo, 0, 0, $transparent);
imagecopy($logo, $img, 0, 0, $minX, $minY, $cw, $ch);

imagepng($logo, 'public/images/logo.png', 9);
echo "logo: {$cw}x{$ch}\n";

// Square transparent tab icon.
$size = 256;
$icon = imagecreatetruecolor($size, $size);
imagealphablending($icon, false);
imagesavealpha($icon, true);
imagefill($icon, 0, 0, imagecolorallocatealpha($icon, 0, 0, 0, 127));

$scale = min(($size - 8) / $cw, ($size - 8) / $ch);
$dw = (int) round($cw * $scale);
$dh = (int) round($ch * $scale);
imagecopyresampled(
    $icon,
    $logo,
    (int) (($size - $dw) / 2),
    (int) (($size - $dh) / 2),
    0,
    0,
    $dw,
    $dh,
    $cw,
    $ch
);
imagepng($icon, 'public/favicon.png', 9);

function icoFrame(GdImage $frame, int $s): string
{
    $dib = pack('V', 40).pack('V', $s).pack('V', $s * 2)
        .pack('v', 1).pack('v', 32).pack('V', 0)
        .pack('V', $s * $s * 4).pack('V', 0).pack('V', 0).pack('V', 0).pack('V', 0);

    $xor = '';
    for ($y = $s - 1; $y >= 0; $y--) {
        for ($x = 0; $x < $s; $x++) {
            $c = imagecolorat($frame, $x, $y);
            $a = ($c >> 24) & 0x7F;
            $alpha = (int) round((127 - $a) * 255 / 127);
            $xor .= chr($c & 0xFF).chr(($c >> 8) & 0xFF).chr(($c >> 16) & 0xFF).chr($alpha);
        }
    }

    $rowBytes = (int) (ceil($s / 32) * 4);
    $and = '';
    for ($y = $s - 1; $y >= 0; $y--) {
        $bits = array_fill(0, $rowBytes, 0);
        for ($x = 0; $x < $s; $x++) {
            $a = (imagecolorat($frame, $x, $y) >> 24) & 0x7F;
            if ($a === 127) {
                $bits[intdiv($x, 8)] |= 0x80 >> ($x % 8);
            }
        }
        $and .= pack('C*', ...$bits);
    }

    return $dib.$xor.$and;
}

$frames = [];
foreach ([16, 32, 48] as $s) {
    $frame = imagecreatetruecolor($s, $s);
    imagealphablending($frame, false);
    imagesavealpha($frame, true);
    imagefill($frame, 0, 0, imagecolorallocatealpha($frame, 0, 0, 0, 127));
    imagecopyresampled($frame, $icon, 0, 0, 0, 0, $s, $s, $size, $size);
    $frames[$s] = icoFrame($frame, $s);
}

$count = count($frames);
$dir = pack('v', 0).pack('v', 1).pack('v', $count);
$offset = 6 + 16 * $count;
$data = '';
foreach ($frames as $s => $body) {
    $dir .= chr($s % 256).chr($s % 256).chr(0).chr(0)
        .pack('v', 1).pack('v', 32).pack('V', strlen($body)).pack('V', $offset);
    $offset += strlen($body);
    $data .= $body;
}
file_put_contents('public/favicon.ico', $dir.$data);

echo "favicon.png + favicon.ico written\n";
