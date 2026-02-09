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
 namespace App\Http\Controllers\Installer\Helpers; class PermissionsChecker { protected $results = []; public function __construct() { $this->results["\160\x65\162\x6d\151\x73\x73\151\157\156\x73"] = []; $this->results["\x65\x72\x72\157\x72\163"] = null; } public function check(array $folders) { foreach ($folders as $folder => $permission) { if (!($this->getPermission($folder) >= $permission)) { goto LUvLs; } $this->addFile($folder, $permission, true); goto N7V1D; LUvLs: $this->addFileAndSetErrors($folder, $permission, false); N7V1D: gkrKg: } oDYLr: return $this->results; } private function getPermission($folder) { return substr(sprintf("\45\x6f", fileperms(base_path($folder))), -4); } private function addFile($folder, $permission, $isSet) { array_push($this->results["\x70\145\162\x6d\151\163\163\151\157\156\x73"], ["\146\x6f\154\144\x65\162" => $folder, "\x70\x65\162\155\151\x73\x73\151\157\x6e" => $permission, "\151\x73\123\145\164" => $isSet]); } private function addFileAndSetErrors($folder, $permission, $isSet) { $this->addFile($folder, $permission, $isSet); $this->results["\x65\162\x72\157\x72\163"] = true; } }
