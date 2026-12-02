<?php
  
  class userModel{
    //main function
    public function index($data){
      
    }
    public function get_dashboard_data()
    {
      global $con;
      $ongoing = $con->query("SELECT count(*)as ongoing FROM reservasi where status = 'Ongoing' ");
      $finished = $con->query("SELECT count(*)as finished FROM reservasi where status = 'Finished'");
      $cancelled = $con->query("SELECT count(*)as cancelled FROM reservasi where status = 'Cancelled'");
      $menu = $con->query("SELECT count(*)as menu FROM menu");
      echo $con->error;
      $arr=array(
        'ongoing' => $ongoing->fetch_assoc()['ongoing'],
        'finished' => $finished->fetch_assoc()['finished'],
        'cancelled' => $cancelled->fetch_assoc()['cancelled'],
        'menu' => $menu->fetch_assoc()['menu'],
      );
      return $arr;
    }
    


      
    //get all data from user table
    public function get_menu_data()
    {
      global $con;
      $get_data = $con->query("SELECT * FROM menu ");
      echo $con->error;
      $arr=array();
      while($get =  $get_data->fetch_assoc()){
        array_push($arr, $get);
      }
      
      return $arr;
    }

    //Insert user to database
    public function add_menu()
    {
      global $con;
      $target_dir = "uploads/";
      $target_file = $target_dir . basename($_FILES["gambar"]["name"]);
      move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
      $con->query('
        INSERT INTO menu (nama_menu,gambar,harga)
        VALUES ("'.$_POST['nama_menu'].'","'.basename($_FILES["gambar"]["name"]).'", "'.$_POST['harga'].'")
      ');
      $_SESSION['message']="
                              <div class='alert alert-success' role='alert'>
                                Anda berhasil Menambahkan Data
                              </div>
                            ";
    }

    //edit user from database
    public function edit_menu()
    {
      global $con;
      $target_dir = "uploads/";
      $target_file = $target_dir . basename($_FILES["gambar"]["name"]);
      move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
      $con->query('
        UPDATE menu SET 
        nama_menu ="'.$_POST['nama_menu'].'",
        gambar ="'.basename($_FILES["gambar"]["name"]).'",
        harga = "'.$_POST['harga'].'"
        WHERE id_menu = "'.$_POST['del'].'"
      ');
      echo $con->error;
      echo $_POST['del'];
      $_SESSION['message']="
                              <div class='alert alert-success' role='alert'>
                                
                success
                              </div>
                            ";
    }

    public function delete_menu()
    {
      global $con;
      $con->query('
        DELETE FROM menu WHERE id_menu = "'.$_POST['del'].'"
      ');
      echo $con->error;
      $_SESSION['message']="
                              <div class='alert alert-success' role='alert'>
                                Anda berhasil melakukan Menghapus Data
                              </div>
                            ";
    }

      
    //get all data from user table
    public function get_reservasi_data()
    {
      global $con;
      $get_data = $con->query("SELECT reservasi.*, menu.* FROM reservasi JOIN menu ON reservasi.id_menu = menu.id_menu");
      echo $con->error;
      $arr=array();
      while($get =  $get_data->fetch_assoc()){
        array_push($arr, $get);
      }
      
      return $arr;
    }

    //Insert user to database
    public function add_reservasi()
    {
      global $con;
      $con->query('
        INSERT INTO reservasi (nama_reservasi,tanggal,id_menu,ruangan,no_hp,jam,jumlah_tamu,status)
        VALUES ("'.$_POST['nama_reservasi'].'","'.$_POST['tanggal'].'","'.$_POST['id_menu'].'","'.$_POST['ruangan'].'","'.$_POST['no_hp'].'","'.$_POST['jam'].'","'.$_POST['jumlah_tamu'].'","'.$_POST['status'].'")
      ');
      $_SESSION['message']="
                              <div class='alert alert-success' role='alert'>
                                Anda berhasil Menambahkan Data
                              </div>
                            ";
    }

    //edit user from database
    public function edit_reservasi()
    {
      global $con;
      $target_dir = "uploads/";
      $target_file = $target_dir . basename($_FILES["gambar"]["name"]);
      move_uploaded_file($_FILES["gambar"]["tmp_name"], $target_file);
      $con->query('
        UPDATE reservasi SET 
        nama_reservasi ="'.$_POST['nama_reservasi'].'",
        tanggal ="'.$_POST['tanggal'].'",
        id_menu ="'.$_POST['id_menu'].'",
        ruangan ="'.$_POST['ruangan'].'",
        no_hp ="'.$_POST['no_hp'].'",
        jam ="'.$_POST['jam'].'",
        jumlah_tamu ="'.$_POST['jumlah_tamu'].'",
        status ="'.$_POST['status'].'"
        WHERE id_reservasi = "'.$_POST['del'].'"
      ');
      echo $con->error;
      echo $_POST['del'];
      $_SESSION['message']="
                              <div class='alert alert-success' role='alert'>
                                
                success
                              </div>
                            ";
    }

    public function delete_reservasi()
    {
      global $con;
      $con->query('
        DELETE FROM reservasi WHERE id_reservasi = "'.$_POST['del'].'"
      ');
      echo $con->error;
      $_SESSION['message']="
                              <div class='alert alert-success' role='alert'>
                                Anda berhasil melakukan Menghapus Data
                              </div>
                            ";
    }





  }