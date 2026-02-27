<?php
    

    class UserManager{
        private array $users = [];
        private PDO $db;
        
        public function __construct(){
            $host = "db.3wa.io";
            $port = "3306";
            $dbname = "gurvanleroy_userbase_poo";
            $connexionString = "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8";
            
            $user = "gurvanleroy";
            $password = "2d829f3ed3cc9932b6d2f2c9c09fe64c";
            
            $this -> db = new PDO(
                $connexionString,
                $user,
                $password
            );
        }
        
        public function getId(){
            return $this -> id;
        }
        
        public function setId(int $id) : void{
             $this -> id = $id;
        }
        
        public function getUsers(){
            return $this -> users;
        }
        
        public function setUsers(int $users){
            $this -> users = $users;
        }
        
        public function loadUsers() : void {
            
            $query =$this -> db -> prepare("SELECT * FROM users");
            $query -> execute();
            $users = $query -> fetchAll(PDO::FETCH_ASSOC);
            
            foreach($users as $user){
                $userDB = new User($user["username"], $user["password"], $user["email"], $user["role"], $user["created_at"]);
                $userDB -> setId($user["id"]);
                array_push($this -> users, $userDB);
            };
        }
        
        public function saveUser( User $user) : void{
            $query = $this -> db -> prepare("INSERT INTO users (id, username, email, password, role) VALUES (null, :username, :password, :email, :role)");
            $parameters = [
                'username' => $user -> getUsername(),
                'password' => $user -> getPassword(),
                'email' => $user -> getEmail(),
                'role' => $user -> getRole(),
            ];
            $query -> execute($parameters);
            $id = $this -> db -> lastInsertId();
        }
        
        public function deleteUser( User $user) : void{
            
        }
    }
?>