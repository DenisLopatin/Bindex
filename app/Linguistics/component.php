<?php

use Bindex\Linguistics\Department;
use Bindex\Linguistics\Journal;
use Bindex\Linguistics\Linguistics;
use Bindex\Linguistics\Packer;
use Bindex\Linguistics\Corrector;
use Bindex\Linguistics\Russian;
use Bindex\Linguistics\English;

/* --------------------------------------------------------------------------------------------------------------------
 *       __    _                   _      __  _              ______                                             __
 *      / /   (_)___  ____ ___  __(_)____/ /_(_)_________   / ____/___  ____ ___  ____  ____  ____  ___  ____  / /_
 *     / /   / / __ \/ __ `/ / / / / ___/ __/ / ___/ ___/  / /   / __ \/ __ `__ \/ __ \/ __ \/ __ \/ _ \/ __ \/ __/
 *    / /___/ / / / / /_/ / /_/ / (__  ) /_/ / /__(__  )  / /___/ /_/ / / / / / / /_/ / /_/ / / / /  __/ / / / /_
 *   /_____/_/_/ /_/\__, /\__,_/_/____/\__/_/\___/____/   \____/\____/_/ /_/ /_/ .___/\____/_/ /_/\___/_/ /_/\__/
 *                 /____/                                                     /_/
 *
 *                                                                                            Text Processing Component
 * ------------------------------------------------------------------------------------------------------------------ */

$russian = new Linguistics(new Department(new Packer(), new Corrector(), new Russian(), new Journal()));
$english = new Linguistics(new Department(new Packer(), new Corrector(), new English(), new Journal()));

/* --------------------------------------------------------------------------------------------------------------------
 * Forwarding to the composition point
 * ------------------------------------------------------------------------------------------------------------------ */
