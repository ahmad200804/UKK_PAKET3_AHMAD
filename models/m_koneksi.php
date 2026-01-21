<?php 

// membuat sebuah kelas pada konsep oop
class m_koneksi{

// membuat variabel / properti

// jenis jenis modifier / konsep enkapsulasi pada oop
// private
// public
// protected 

private $host = "localhost",
$username = "root",
$pass = "",
$db = "aspirasi_siswa"; // nama database disesuaikan demgan studikasus

public $koneksi; 

    //membuat konstrak yang dimana fungsi ini akan dijalankan otomatis ketika kita membuat objek dari kelas koneksi
    function __construct()
    {
       //variabel $this adalah sebuah variabel khusus dalam oop php yang digunakan sebagai petunjuk kepada objek, ketika kita mengaksesnya dari dalam class.
     $this->koneksi = mysqli_connect($this->host,$this->username, $this->pass, $this->db);

     //mengecek properti koneksi berhasil atau gagal 
         if ($this->koneksi) {
             echo "koneksi kedatabase ".$this->db. "Berhasil";

             //mengambilkan nilai true error jika kondisi kedatabase berhasil
             return $this->koneksi;
         }else{

            //memunculkan pesan error jika koneksi kedatabase gagal
            die("koneksi kedatabase gagal".mysqli_connect_error());

         }
    }
}
// cara membuat variabel objek
$con = new m_koneksi();



