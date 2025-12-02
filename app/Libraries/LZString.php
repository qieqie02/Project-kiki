<?php

namespace App\Libraries;

class LZString
{
    private static $keyStrBase64 = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/=";
    private static $keyStrUriSafe = "ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+-$";

    // Fungsi Publik 1
    public static function decompressFromBase64($input)
    {
        if ($input == null) return "";
        if ($input == "") return null;
        return self::_decompress(strlen($input), 32, function($index) use ($input) {
            return strpos(self::$keyStrBase64, substr($input, $index, 1));
        });
    }

    // Fungsi Publik 2 (Ini yang dipakai untuk string "Nobw...")
    public static function decompressFromEncodedURIComponent($input)
    {
        if ($input == null) return "";
        if ($input == "") return null;
        $input = str_replace(" ", "+", $input);
        return self::_decompress(strlen($input), 32, function($index) use ($input) {
            return strpos(self::$keyStrUriSafe, substr($input, $index, 1));
        });
    }

    // Fungsi Internal Utama (Diganti namanya jadi _decompress pakai underscore agar tidak bentrok)
    private static function _decompress($length, $resetValue, $getNextValue)
    {
        $dictionary = array();
        $next = 0;
        $enlargeIn = 4;
        $dictSize = 4;
        $numBits = 3;
        $entry = "";
        $result = array();
        $data = array();
        $val = $getNextValue(0);
        $position = $resetValue;
        $index = 1;

        for ($i = 0; $i < 3; $i += 1) {
            $dictionary[$i] = $i;
        }

        $bits = 0;
        $maxpower = pow(2, 2);
        $power = 1;
        while ($power != $maxpower) {
            $resb = $val & $position;
            $position >>= 1;
            if ($position == 0) {
                $position = $resetValue;
                $val = $getNextValue($index++);
            }
            $bits |= ($resb > 0 ? 1 : 0) * $power;
            $power <<= 1;
        }

        switch ($next = $bits) {
            case 0:
                $bits = 0;
                $maxpower = pow(2, 8);
                $power = 1;
                while ($power != $maxpower) {
                    $resb = $val & $position;
                    $position >>= 1;
                    if ($position == 0) {
                        $position = $resetValue;
                        $val = $getNextValue($index++);
                    }
                    $bits |= ($resb > 0 ? 1 : 0) * $power;
                    $power <<= 1;
                }
                $c = chr($bits);
                break;
            case 1:
                $bits = 0;
                $maxpower = pow(2, 16);
                $power = 1;
                while ($power != $maxpower) {
                    $resb = $val & $position;
                    $position >>= 1;
                    if ($position == 0) {
                        $position = $resetValue;
                        $val = $getNextValue($index++);
                    }
                    $bits |= ($resb > 0 ? 1 : 0) * $power;
                    $power <<= 1;
                }
                $c = chr($bits);
                break;
            case 2:
                return "";
        }

        $dictionary[3] = $c;
        $w = $c;
        $result[] = $c;

        while (true) {
            if ($index > $length) {
                return "";
            }

            $bits = 0;
            $maxpower = pow(2, $numBits);
            $power = 1;
            while ($power != $maxpower) {
                $resb = $val & $position;
                $position >>= 1;
                if ($position == 0) {
                    $position = $resetValue;
                    $val = $getNextValue($index++);
                }
                $bits |= ($resb > 0 ? 1 : 0) * $power;
                $power <<= 1;
            }

            switch ($c = $bits) {
                case 0:
                    $bits = 0;
                    $maxpower = pow(2, 8);
                    $power = 1;
                    while ($power != $maxpower) {
                        $resb = $val & $position;
                        $position >>= 1;
                        if ($position == 0) {
                            $position = $resetValue;
                            $val = $getNextValue($index++);
                        }
                        $bits |= ($resb > 0 ? 1 : 0) * $power;
                        $power <<= 1;
                    }

                    $dictionary[$dictSize++] = chr($bits);
                    $c = $dictSize - 1;
                    $enlargeIn--;
                    break;
                case 1:
                    $bits = 0;
                    $maxpower = pow(2, 16);
                    $power = 1;
                    while ($power != $maxpower) {
                        $resb = $val & $position;
                        $position >>= 1;
                        if ($position == 0) {
                            $position = $resetValue;
                            $val = $getNextValue($index++);
                        }
                        $bits |= ($resb > 0 ? 1 : 0) * $power;
                        $power <<= 1;
                    }
                    $dictionary[$dictSize++] = chr($bits);
                    $c = $dictSize - 1;
                    $enlargeIn--;
                    break;
                case 2:
                    return implode("", $result);
            }

            if ($enlargeIn == 0) {
                $enlargeIn = pow(2, $numBits);
                $numBits++;
            }

            if (isset($dictionary[$c])) {
                $entry = $dictionary[$c];
            } else {
                if ($c === $dictSize) {
                    $entry = $w . $w[0];
                } else {
                    return null;
                }
            }
            $result[] = $entry;

            // Add w+entry[0] to the dictionary.
            $dictionary[$dictSize++] = $w . $entry[0];
            $enlargeIn--;

            $w = $entry;

            if ($enlargeIn == 0) {
                $enlargeIn = pow(2, $numBits);
                $numBits++;
            }
        }
    }
}