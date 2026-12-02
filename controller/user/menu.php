<?php
  include('model/usersModel.php'); // panggil model dari user
  
  class users extends userModel{
    //main function
    public function index($data){
      global $data1;
      $title="MENU";
      $action=4;
      require('view/user/menu.php'); // tampilkan frond ent yang terdapat dalam folder view
    }
    
  }
  $class = new users();
  if(isset($_GET['add_menu'])){
    $class->add_menu();
    header('Location:admin.php?menu');
  }
  else if(isset($_GET['delete_menu'])){
    $class->delete_menu();
    header('Location:admin.php?menu');
  }
  else if(isset($_GET['edit_menu'])){
    $class->edit_menu();
    header('Location:admin.php?menu');
  }
  else{
    $data=$class->get_menu_data();
    //echo $_SERVER['REQUEST_URI'];
    $class->index($data);
  }