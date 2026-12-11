<?php

// Raw PNG decode (RGBA, 8-bit, non-interlaced) to check real bytes.
$path = $argv[1];
$d = file_get_contents($path);
$o = 8;
$idat = '';
$w = $h = 0;
while ($o < strlen($d)) {
    $len = unpack('N', substr($d, $o, 4))[1];
    $type = substr($d, $o + 4, 4);
    $data = substr($d, $o + 8, $len);
    if ($type === 'IHDR') {
        $w = unpack('N', substr($data, 0, 4))[1];
        $h = unpack('N', substr($data, 4, 4))[1];
        echo 'bit='.(ord($data[8])).' colortype='.(ord($data[9]))."\n";
    }
    if ($type === 'IDAT') {
        $idat .= $data;
    }
    $o += 12 + $len;
}
$raw = gzuncompress($idat);
$bpp = 4;
$stride = $w * $bpp;
$prev = array_fill(0, $stride, 0);
$pos = 0;
$rows = [];
for ($y = 0; $y < min($h, 3); $y++) {
    $filter = ord($raw[$pos++]);
    $line = [];
    for ($i = 0; $i < $stride; $i++) {
        $x = ord($raw[$pos + $i]);
        $a = $i >= $bpp ? $line[$i - $bpp] : 0;
        $b = $prev[$i];
        $c = $i >= $bpp ? $prev[$i - $bpp] : 0;
        switch ($filter) {
            case 0: $v = $x;
                break;
            case 1: $v = $x + $a;
                break;
            case 2: $v = $x + $b;
                break;
            case 3: $v = $x + intdiv($a + $b, 2);
                break;
            case 4:
                $p = $a + $b - $c;
                $pa = abs($p - $a);
                $pb = abs($p - $b);
                $pc = abs($p - $c);
                $pr = ($pa <= $pb && $pa <= $pc) ? $a : (($pb <= $pc) ? $b : $c);
                $v = $x + $pr;
                break;
            default: $v = $x;
        }
        $line[$i] = $v & 0xFF;
    }
    $pos += $stride;
    $prev = $line;
    $rows[] = $line;
}
echo 'filter='.$filter."\n";
$row = $rows[0];
for ($i = 0; $i < 4; $i++) {
    echo "px$i = ".$row[$i * 4].','.$row[$i * 4 + 1].','.$row[$i * 4 + 2].','.$row[$i * 4 + 3]."\n";
}
$last = $row[$stride - 1];
echo 'last px alpha = '.$last."\n";
