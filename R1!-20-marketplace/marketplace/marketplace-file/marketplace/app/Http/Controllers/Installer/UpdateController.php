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
 namespace App\Http\Controllers\Installer; use App\Http\Controllers\Installer\Helpers\DatabaseManager; use App\Http\Controllers\Installer\Helpers\InstalledFileManager; use Illuminate\Routing\Controller; class UpdateController extends Controller { use \App\Http\Controllers\Installer\Helpers\MigrationsHelper; public function welcome() { return view("\151\x6e\163\164\x61\x6c\154\145\162\x2e\x75\160\144\x61\164\145\x2e\x77\x65\x6c\143\157\155\145"); } public function overview() { $migrations = $this->getMigrations(); $dbMigrations = $this->getExecutedMigrations(); return view("\x69\156\163\164\141\154\154\145\x72\x2e\165\160\x64\141\x74\145\56\157\166\145\x72\x76\151\145\x77", ["\x6e\x75\155\142\x65\162\x4f\146\x55\160\x64\x61\164\x65\x73\x50\x65\x6e\x64\x69\156\147" => count($migrations) - count($dbMigrations)]); } public function database() { $databaseManager = new DatabaseManager(); $response = $databaseManager->migrateAndSeed(); return redirect()->route("\x4c\141\x72\x61\x76\145\154\x55\160\x64\141\x74\145\x72\x3a\x3a\146\151\x6e\x61\x6c")->with(["\x6d\145\163\x73\141\x67\x65" => $response]); } public function finish(InstalledFileManager $fileManager) { $fileManager->update(); return view("\151\156\x73\164\x61\x6c\154\145\162\56\x75\160\x64\141\x74\145\56\146\151\x6e\151\163\x68\x65\x64"); } }
