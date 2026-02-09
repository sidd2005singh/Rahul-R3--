<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.1   |
    |              on 2022-01-03 18:52:08              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
/*
* Copyright (C) Incevio Systems, Inc - All Rights Reserved
* Unauthorized copying of this file, via any medium is strictly prohibited
* Proprietary and confidential
* Written by Munna Khan <help.zcart@gmail.com>, September 2018
*/
 namespace App\Http\Controllers\Installer\Helpers; class InstalledFileManager { public function create() { $installedLogFile = storage_path("\151\156\163\164\x61\154\x6c\145\x64"); $dateStamp = date("\x59\57\x6d\57\144\x20\150\x3a\x69\x3a\x73\141"); if (!file_exists($installedLogFile)) { goto ybN2w; } $message = trans("\151\156\x73\x74\x61\154\154\x65\x72\137\x6d\145\x73\x73\x61\x67\145\163\56\x75\x70\144\x61\x74\145\x72\x2e\154\157\147\x2e\x73\x75\x63\143\x65\x73\163\x5f\x6d\145\163\163\x61\x67\x65") . $dateStamp; file_put_contents($installedLogFile, $message . PHP_EOL, FILE_APPEND | LOCK_EX); goto OkNl2; ybN2w: $message = trans("\151\x6e\x73\x74\x61\154\x6c\145\x72\x5f\x6d\x65\163\x73\x61\x67\145\x73\x2e\x69\156\x73\164\141\154\x6c\x65\x64\x2e\163\165\143\143\x65\x73\163\x5f\154\x6f\x67\x5f\x6d\x65\x73\x73\141\147\145") . $dateStamp . "\xa"; file_put_contents($installedLogFile, $message); OkNl2: return $message; } public function update() { return $this->create(); } }
