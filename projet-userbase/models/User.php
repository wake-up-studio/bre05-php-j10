<?php

    class User{
        private ?int $id = null;
        
        public function __construct(private string $username, private string $email, private string $password, private string $role){
            
        }
        
        public function getId(){
            return $this -> id;
        }
        
        public function setId(int $id){
            $this -> id = $id;
        }
        
        public function getUsername(){
            return $this -> username;
        }
        
        public function setUsername(int $username){
            $this -> username = $username;
        }
        
        public function getEmail(){
            return $this -> email;
        }
        
        public function setEmail(int $email){
            $this -> email = $email;
        }
        
        public function getPassword(){
            return $this -> password;
        }
        
        public function setPassword(int $password){
            $this -> password = $password;
        }
        
        public function getRole(){
            return $this -> role;
        }
        
        public function setRole(int $role){
            $this -> role = $role;
        }
        
    }
?>