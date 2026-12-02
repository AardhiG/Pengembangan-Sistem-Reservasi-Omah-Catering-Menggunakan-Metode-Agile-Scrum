<?php
  include('model/usersModel.php'); // panggil model dari user
  
  class users extends userModel{
    //main function
    public function index($data){
      global $data1;
      $title="RESERVASI";
      $action=4;
      require('view/user/reservasi.php'); // tampilkan frond ent yang terdapat dalam folder view
    }
    
  }
  $class = new users();
  if(isset($_GET['add_reservasi'])){
    $class->add_reservasi();
    header('Location:admin.php?reservasi');
  }
  else if(isset($_GET['delete_reservasi'])){
    $class->delete_reservasi();
    header('Location:admin.php?reservasi');
  }
  else if(isset($_GET['edit_reservasi'])){
    $class->edit_reservasi();
    header('Location:admin.php?reservasi');
  }
  else{
    $data=$class->get_reservasi_data();
    $data1=$class->get_menu_data();
    //echo $_SERVER['REQUEST_URI'];
    $class->index($data);
  }