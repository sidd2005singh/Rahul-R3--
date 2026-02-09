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
 namespace App\Http\Controllers\Installer\Helpers; use Exception; use Illuminate\Http\Request; class EnvironmentManager { private $envPath; private $envExamplePath; public function __construct() { $this->envPath = base_path("\56\x65\156\x76"); $this->envExamplePath = base_path("\x2e\x65\x6e\166\x2e\x65\170\x61\x6d\x70\154\x65"); } public function getEnvContent() { if (file_exists($this->envPath)) { goto deDH6; } if (file_exists($this->envExamplePath)) { goto A3fnC; } touch($this->envPath); goto xpFWJ; A3fnC: copy($this->envExamplePath, $this->envPath); xpFWJ: deDH6: return file_get_contents($this->envPath); } public function getEnvPath() { return $this->envPath; } public function getEnvExamplePath() { return $this->envExamplePath; } public function saveFileClassic(Request $input) { $message = trans("\151\156\163\x74\x61\154\x6c\145\x72\137\155\x65\x73\x73\x61\147\145\x73\56\x65\156\166\151\162\157\156\x6d\x65\156\x74\x2e\x73\165\143\143\x65\163\163"); try { file_put_contents($this->envPath, $input->get("\145\x6e\166\103\157\x6e\146\x69\x67")); } catch (Exception $e) { $message = trans("\151\156\x73\x74\141\154\154\145\162\137\x6d\145\163\x73\141\147\x65\163\x2e\x65\x6e\166\x69\x72\x6f\156\x6d\145\156\x74\56\x65\x72\x72\x6f\x72\163"); } return $message; } }
