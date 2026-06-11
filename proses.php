<?php

require 'vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$nama = $_POST['nama'];
$email = $_POST['email'];

$mail = new PHPMailer(true);

try {

    // SMTP CONFIG
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'cyntya7827@gmail.com';
    $mail->Password = 'sjlo ixgd zenv jxmh'; // App Password Gmail
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    // PENGIRIM & PENERIMA
    $mail->setFrom('cyntya7827@gmail.com', 'Admin Pendaftaran');
    $mail->addAddress($email);

    // EMAIL FORMAT HTML
    $mail->isHTML(true);
    $mail->Subject = 'Konfirmasi Pendaftaran Mahasiswa';

    $mail->Body = "
    <div style='font-family: Arial; padding:20px'>
        <h2 style='color:#d63384;'>Konfirmasi Pendaftaran</h2>

        <p>Halo <b>$nama</b>,</p>

        <p>Selamat! Pendaftaran Anda telah berhasil dilakukan.</p>

        <p>Data Anda sudah kami terima dan akan segera diproses.</p>

        <br>

        <p>Terima kasih telah menggunakan sistem pendaftaran online.</p>

        <br>

        <p><b>Admin Pendaftaran</b></p>
    </div>
    ";

    // KIRIM EMAIL
    $mail->send();

    // TAMPILKAN HALAMAN SUKSES
    echo "
    <!DOCTYPE html>
    <html>
    <head>
        <title>Status Email</title>
        <style>
            body {
                margin: 0;
                font-family: Arial, sans-serif;
                background: linear-gradient(135deg, #ffe4ec, #fff0f5);
                height: 100vh;
                display: flex;
                justify-content: center;
                align-items: center;
            }

            .box {
                background: #fff;
                padding: 30px;
                border-radius: 15px;
                box-shadow: 0 8px 25px rgba(0,0,0,0.1);
                text-align: center;
                width: 350px;
            }

            h2 {
                color: #d63384;
                margin: 10px 0;
            }

            p {
                color: #555;
                font-size: 14px;
            }

            .btn {
                display: inline-block;
                margin-top: 15px;
                padding: 10px 18px;
                background: #ff69b4;
                color: white;
                text-decoration: none;
                border-radius: 8px;
            }

            .btn:hover {
                background: #ff4fa3;
            }
        </style>
    </head>
    <body>

    <div class='box'>
        <h2>Berhasil Dikirim</h2>
        <p>Email konfirmasi sudah dikirim ke:</p>
        <b>$email</b>
        <br><br>
        <a href='javascript:history.back()' class='btn'>Kembali</a>
    </div>

    </body>
    </html>
    ";

} catch (Exception $e) {
    echo "Email gagal dikirim: " . $mail->ErrorInfo;
}
?>