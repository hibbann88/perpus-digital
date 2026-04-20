<?php
class M_auth extends CI_Model {
    public function check_login($username, $password) {
        $user = $this->db->get_where('users', ['username' => $username])->row();
        
        if ($user) {
            if (password_verify($password, $user->password) || $user->password === $password) {
                return $user;
            }
        }
        
        return NULL;
    }
}