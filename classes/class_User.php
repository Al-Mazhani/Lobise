<?php
 class cls_User {
    private $user_id;
    private $full_name;
    private $user_email;
    private $password_user;
    private $user_addrees;
    private $phone_user;
    private $created_at;
    function __construct($DataUser = []){
    $this->user_id = $DataUser['user_id'];
    $this->full_name = $DataUser['full_name'];
    $this->user_email = $DataUser['user_email'];
    $this->password_user = $DataUser['password_user'];
    $this->user_addrees = $DataUser['user_addrees'];
    $this->phone_user = $DataUser['user_phone'];
    $this->created_at = $DataUser['created_at'];
    }
    // Getters

    public function GetUserId(){return $this->user_id;}
    public function GetUserFullName(){return $this->full_name;}
    public function GetUserEmail(){return $this->user_email;}
    public function GetUserPassword(){return $this->password_user;}
    public function GetUserAddrees(){return $this->user_addrees;}
    public function GetUserPhone(){return $this->phone_user;}
    public function GetUserCreatedAt(){return $this->created_at;}

 }
?>