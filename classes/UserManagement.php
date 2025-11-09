<?php
   require 'conntectDB.php';
     require 'classes/class_User.php';
  class UserManagement {
    private $conn;
    function __construct($conn) {$this->conn = $conn;}
    // Get All users
   public function GetAllUsers(){
    $QueryGetAllUsers = "SELECT * FROM users";
    $Result = mysqli_query($this->conn , $QueryGetAllUsers);
    $User = [];
    if($Result > 0){
        while($rows = mysqli_fetch_assoc($Result)){
            $User[] = new cls_User($rows);
        }
    }
    return $User;
   }

    // Get User By Id
    public function GetUserById(cls_User $user){
     $QueryGetUserById = "SELECT * FROM users WHERE user_id = ?";
     $stmt = $this->conn->prepare($QueryGetUserById);
     $stmt->bind_param("i",$user->GetUserId());
     $result = mysqli_fetch_assoc($stmt);
     return $GetUser = new cls_User($result);
    }   

    // Delete User 
    public function DeleteUser(cls_User $user){
        $QueryDeleteUser = "DELETE FORM users WHERE user_id = ?";
        $stmt = $this->conn->prepare($this->conn,$QueryDeleteUser);
        $stmt->bind_param("i", $user->GetUserId());
        return ($stmt->execute()) ? true : false ;
    }


  }
?>