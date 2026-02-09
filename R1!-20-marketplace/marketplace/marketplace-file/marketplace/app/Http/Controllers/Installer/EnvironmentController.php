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
 namespace App\Http\Controllers\Installer; use App\Http\Controllers\Installer\Helpers\EnvironmentManager; use Illuminate\Http\Request; use Illuminate\Routing\Controller; use Illuminate\Routing\Redirector; use Validator; class EnvironmentController extends Controller { protected $EnvironmentManager; public function __construct(EnvironmentManager $environmentManager) { $this->EnvironmentManager = $environmentManager; } public function environmentMenu() { return view("\x69\156\x73\164\141\154\154\x65\162\x2e\x65\156\x76\151\x72\x6f\156\155\x65\156\164"); } public function environmentWizard() { } public function environmentClassic() { $envConfig = $this->EnvironmentManager->getEnvContent(); return view("\151\x6e\163\x74\x61\x6c\154\x65\x72\56\x65\x6e\x76\151\162\x6f\156\155\145\156\x74\x2d\143\154\x61\x73\163\151\x63", compact("\x65\x6e\x76\103\157\x6e\146\x69\147")); } public function saveClassic(Request $input, Redirector $redirect) { $message = $this->EnvironmentManager->saveFileClassic($input); return $redirect->route("\x49\156\x73\164\x61\x6c\x6c\x65\162\x2e\145\x6e\166\151\162\157\x6e\155\145\x6e\164\x43\x6c\x61\x73\x73\x69\143")->with(["\x6d\x65\x73\x73\141\147\145" => $message]); } }
