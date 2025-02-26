<?php

class Shrk_Me_Main {

    public function shrk_me_run() {
        // Loads admin functions
        if (is_admin()) {
            require_once SHRKME_PATH . 'admin/class-admin.php';
            $admin = new Shrk_Me_Admin();
            $admin->shrk_me_init();
        }

        // Loads frontend functions
        require_once SHRKME_PATH . 'public/class-public.php';
        $public = new Shrk_Me_Public();
        $public->shrk_me_init();
    }
}
