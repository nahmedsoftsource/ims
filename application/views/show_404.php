<?php
class Errors extends CI_Controller {

    public function show_404() {
        // Log the detailed error (use a logging library or write to a log file)
        log_message('error', 'Database error: ' . $this->db->_error_message());

        // Show a generic error message
        show_error('You are not allowed, please contact IT department', 500);
    }
}

?>