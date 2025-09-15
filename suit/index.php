<?php
session_start();
    $robot="💻";
    $random=rand(1,3);
    $player="🧑";
    $hasil="";
    $lopePlayer="💓💓💓";
    $lopeBot="💓💓💓";

    if (isset($_POST['reset'])) {
        session_unset();
        session_destroy();
    }

    // player memilih
    if (isset($_POST['✋']) || isset($_POST['✌️']) || isset($_POST['✊']))
    {   
    if (isset($_POST['✋'])){
        $player='✋';
    }
    elseif (isset($_POST['✌️'])){
        $player='✌️';
    }
    elseif (isset($_POST['✊'])){
        $player='✊';
    }

    // ketika robot memilih
    if ($random == 1) {
        $robot = "✋";
    }elseif ($random == 2) {
        $robot = "✌️";
    }else {
        $robot="✊";
    }
    }

    if ($player == $robot) {
        $hasil = "Seri";
    }elseif(
        ($player=="✋" && $robot=="✊") ||
        ($player=="✌️" && $robot=="✋") ||
        ($player=="✊" && $robot=="✌️")){
            $hasil="Kamu Menang";
    }elseif(
        ($robot=="✋" && $player=="✊") ||
        ($robot=="✌️" && $player=="✋") ||
        ($robot=="✊" && $player=="✌️")){
            $hasil="Kamu Kalah";
        }

        // Logika Pengurangan Nyawa robot dan player
        if($hasil=="Kamu Menang") {
            if(!isset($_SESSION['nyawaBot'])){
                $_SESSION['nyawaBot']=2;
            }elseif($_SESSION['nyawaBot']==2){
                $_SESSION['nyawaBot']=1;
            }elseif($_SESSION['nyawaBot']==1){
                $_SESSION['nyawaBot']=0;
        }
        }elseif ($hasil=="Kamu Kalah") {
            if(!isset($_SESSION['nyawaPlayer'])){
                $_SESSION['nyawaPlayer']=2;
            }elseif($_SESSION['nyawaPlayer']==2){
                $_SESSION['nyawaPlayer']=1;
            }elseif($_SESSION['nyawaPlayer']==1){
                $_SESSION['nyawaPlayer']=0;
        }
    }
    if(isset($_SESSION['nyawaPlayer']) || isset($_SESSION['nyawaBot'])) {

        if (isset($_SESSION['nyawaBot'])) {
        $nyawaBot=$_SESSION['nyawaBot'];
    if($nyawaBot==2){
        $lopeBot="💓💓";
    }elseif($nyawaBot==1){
        $lopeBot="💓";
    }elseif($nyawaBot==0){
        $lopeBot="";
    }
    }
     if (isset($_SESSION['nyawaPlayer'])){
        $nyawaPlayer=$_SESSION['nyawaPlayer'];
    if($nyawaPlayer==2){
        $lopePlayer="💓💓";
    }elseif($nyawaPlayer==1){
        $lopePlayer="💓";
    }elseif($nyawaPlayer==0){
        $lopePlayer="";
    
    }
}
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suit</title>
    <!--ini terkoneksi dengan css dari bootsrtap  -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
    
    <!-- ini terkoneksi dengan css milik sendiri -->
    <link rel="stylesheet" href="assets/css/style.css" type="text/css">

    <!-- ini terkoneksi dengan js dari bootstrap -->
    <script src="assets/js/bootstrap.bundle.min.js"></script>



</head>
<body>
    <div class="bg-img">
        <div class="bg-atas d-flex text-light">
            <div class="kiri col-6 ps-4 d-flex align-items-center">
                <h1>😎</h1>
                <h4><?= $lopePlayer?></h4>
            </div>
            <div class="kanan col-6 text-end pe-4 d-flex align-items-center justify-content-end">
                <h4><?= $lopeBot?></h4>
                <h1>💻</h1>
            </div>
        </div>
        <div class="body d-flex align-items-center justify-content-center flex-column" style="height: 85vh">

        <!-- tombol reset -->
         <form action="" method="post">
            <button type="submit" name="reset" class="btn btn-outline-light mb-4">reset</button>
         </form>

        <!-- Button trigger modal -->
        <button type="button" class="btn btn-outline-light mb-4" data-bs-toggle="modal" data-bs-target="#PilihEmoji">
        Start
        </button>

            <!-- ini area arena -->
            <div class="arena bg-glasses p-3 col-lg-8 row text-light">
                <div class="col-4 kiri p-3">
                    <h5 class="">Player</h5>
                    <h1 class="text-center" style="font-size:80px"><?= $player?></h1>
                </div>
                <div class="col-4 tengah p-3 text-center d-flex align-items-center justify-content-center flex-column">
                    <p class="fw-bold" style="font-size:60px">VS</p>
                </div>
                <div class="col-4 kanan p-3 text-end">
                    <h5>Komputer</h5>
                    <h1 style="font-size:80px" class="text-center"><?= $robot ?></h1>
                </div>
            </div>
        <!-- modal player -->
        <div class="modal fade" id="Player" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-glasses text-light">
            
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Masukan Nama</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
        
            <div class="modal-body text-center">
            <form  method="post">
                <input type="text" name="nama" class="form-control" require>
                <button type="submit" value="simpan" class="btn btn-primary mt-2">Simpan</button>
            </form>
            </div>
        </div>
    </div>
    </div>
    <button type="button" class="btn btn-outline-light mt-4" data-bs-toggle="modal" data-bs-target="#Player">
        Cek
        </button>


    <!-- Modal Pilih Emoji-->

        <div class="modal fade" id="PilihEmoji" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-glasses text-light">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Pilih emoji</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
            <form  method="post">

                <button class="btn btn-outline-light"type="submit" name="✋">
                    <h1>✋</h1>
                </button>
                <button class="btn btn-outline-light mx-5" type="submit" name="✌️">
                    <h1>✌️</h1>
                </button>
                <button class="btn btn-outline-light"type="submit" name="✊">
                    <h1>✊</h1>
                </button>
            </form>
            </div>
            </div>
        </div>
        </div>

            <!-- modal Pesan -->
            <div class="modal fade" id="ModalPesan" tabindex="-1" aria-labelledby="ModalPesan" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content bg-glasses text-light">
            <div class="modal-body text-center">
                <h1><?= $hasil ?></h1>
            </div>
         </div>
    </div>
</div>
</div>
</div>
</body>
</html>

<?php if (!empty($hasil)):?>
    <script>
        var hasilModal = new bootstrap.Modal(document.getElementById('ModalPesan'));
        hasilModal.show();
    </script>
<?php endif?>