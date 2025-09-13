<?php



class User{

    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }


    public function registration($id, $schoolid, $email, $fname, $mname, $lname, $section, $level, $password){
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare("INSERT INTO users (id, idnumber, email, fname, minitial, lname, section, ylevel, password)");
        $stmt->bind_param("sssssssss", $id, $schoolid, $email, $fname, $mname,  $lname, $section, $level, $hashed_password);

        if($stmt->execute()){
            return true;
        }else{
            return false;
        }

    }

    public function Login($email, $password){
       
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if($user){
           if(password_verify($password, $user['password'])){
            return $user;
           }else{
            return false;
           } 
        }



    }

    public function checkUser($email, $schoolid){
       
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ? OR idnumber = ?");
        $stmt->bind_param("ss", $email, $schoolid);
        $stmt->execute();

        $result = $stmt->get_result();

        if($result->num_rows > 0){
            return true;
        }else{
            false;
        }

    }





}


?>