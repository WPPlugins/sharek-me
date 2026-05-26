<?php
class ShareWave_Main {

    public function sharewave_run() {
        // Loads admin functions
        if (is_admin()) {
            require_once SHRWAVE_PATH . 'admin/class-admin.php';
            $admin = new ShareWave_Admin();
            $admin->sharewave_init();
        }

        // Loads frontend functions
        require_once SHRWAVE_PATH . 'public/class-public.php';
        $public = new ShareWave_Public();
        $public->sharewave_init();
    }
}
