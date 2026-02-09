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
 namespace App\Http\Controllers\Installer\Helpers; use Exception; use Illuminate\Support\Facades\Artisan; use Symfony\Component\Console\Output\BufferedOutput; class FinalInstallManager { public function runFinal() { $outputLog = new BufferedOutput(); $this->generateKey($outputLog); $this->publishVendorAssets($outputLog); return $outputLog->fetch(); } private static function generateKey($outputLog) { try { if (!config("\151\x6e\163\164\x61\x6c\154\x65\x72\56\146\151\x6e\x61\x6c\x2e\x6b\x65\x79")) { goto sLi60; } Artisan::call("\153\x65\x79\72\147\x65\x6e\145\162\x61\x74\x65", ["\55\55\x66\x6f\162\x63\145" => true], $outputLog); sLi60: } catch (Exception $e) { return static::response($e->getMessage(), $outputLog); } return $outputLog; } private static function publishVendorAssets($outputLog) { try { if (!config("\x69\156\163\x74\141\x6c\x6c\x65\162\56\x66\x69\x6e\141\x6c\x2e\160\x75\142\154\151\x73\x68")) { goto sZVP_; } Artisan::call("\166\x65\156\144\x6f\162\72\160\165\142\x6c\151\163\150", ["\x2d\x2d\x61\x6c\154" => true], $outputLog); sZVP_: } catch (Exception $e) { return static::response($e->getMessage(), $outputLog); } return $outputLog; } private static function response($message, $outputLog) { return ["\x73\x74\x61\164\165\163" => "\x65\162\x72\x6f\162", "\155\145\x73\x73\x61\147\145" => $message, "\144\x62\x4f\165\164\160\165\164\114\x6f\x67" => $outputLog->fetch()]; } }
