<?php
   require 'conntectDB.php';
   require 'classes/class_User.php';
  class UserManagement {
    private $conn;
    function __construct($conn) {$this->conn = $conn;}

    // AddUser
    public function AddUser(cls_User $user){
      $QueryAddUser = "INSERT INTO users (full_name,email_user,password_user,addrees_user,phone_user) VALUES (?,?,?,?,?)";
      $stmt = $this->conn->prepare($QueryAddUser);
      $stmt->bind_param("sssss",$user->GetUserFullName(),$user->GetUserEmail(),$user->GetUserPassword(),$user->GetUserAddrees(),$user->GetUserPhone());
      return $stmt->execute();
    }
    // Get All users

   public function GetAllUsers(){
    $QueryGetAllUsers = "SELECT * FROM users";
    $Result = mysqli_query($this->conn , $QueryGetAllUsers);
    $User = [];
    if($Result){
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
     $stmt->execute();
     $result = $stmt->get_result()->fetch_assoc();
     return new cls_User($result);

    }   

    // Delete User 
    public function DeleteUser(cls_User $user){
        $QueryDeleteUser = "DELETE FROM users WHERE user_id = ?";
        $stmt = $this->conn->prepare($QueryDeleteUser);
        $stmt->bind_param("i", $user->GetUserId());
        return $stmt->execute();
      }
      
      
      // Update Name and Addrees and Phone In Profile 
      public function UpdateInformationUser(cls_User $user) {
        $QueryUpdateInformationUser = "UPDATE users SET full_name = ? ,  addrees_user = ? ,  phone_user = ? WHERE user_id = ?";
        $stmt = $this->conn->prepare($QueryUpdateInformationUser);
        $stmt->bind_param("sssi",$user->GetUserFullName(),$user->GetUserAddrees(),$user->GetUserPhone(),$user->GetUserId());
        return $stmt->execute();

    } 
  }

?>