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
 namespace App\Http\Controllers\Installer; use App\Http\Controllers\Installer\Helpers\DatabaseManager; use Exception; use Illuminate\Routing\Controller; use Illuminate\Support\Facades\DB; class DatabaseController extends Controller { private $databaseManager; public function __construct(DatabaseManager $databaseManager) { $this->databaseManager = $databaseManager; } public function database() { if ($this->checkDatabaseConnection()) { goto cD0Qf; } return redirect()->back()->withErrors(["\144\141\164\141\142\141\x73\x65\137\x63\x6f\156\156\145\143\164\x69\x6f\156" => trans("\151\x6e\163\x74\141\x6c\154\x65\x72\137\x6d\x65\x73\163\x61\147\x65\x73\x2e\145\156\166\x69\x72\x6f\x6e\155\145\156\x74\56\x77\151\x7a\141\162\x64\x2e\146\x6f\162\155\x2e\x64\x62\137\143\x6f\x6e\156\x65\x63\x74\151\x6f\x6e\x5f\146\141\151\154\145\x64")]); cD0Qf: ini_set("\x6d\141\170\x5f\x65\x78\x65\x63\x75\x74\x69\x6f\156\137\164\x69\155\145", 600); $response = $this->databaseManager->migrateAndSeed(); return redirect()->route("\111\156\x73\164\x61\154\154\x65\x72\56\x66\x69\156\141\x6c")->with(["\x6d\x65\x73\163\x61\x67\145" => $response]); } private function checkDatabaseConnection() { try { DB::connection()->getPdo(); return true; } catch (Exception $e) { return false; } } }
