<?php
namespace App\Guards;

use ALF\Guards\Guard;

class ExampleGuard extends Guard {

    public function handle($continue) {
        // doe iets voor de controller, bv. checken of de user ingelogd is:
        // if (!isset($_SESSION['user'])) {
        //     redirect('/login')->send();
        // }

        return $continue();
    }
}
