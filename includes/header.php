<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Gapensi PKL</title>
    <!-- Gunakan link relatif yang dinamis agar tidak pecah saat pindah laptop -->
    <?php
    // Deteksi folder dasar (root project)
    $dir = str_replace('\\', '/', dirname(__DIR__)); // Ini akan memberi path folder 'nopal_pkl'
    $root = str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']);
    $base_path = str_replace($root, '', $dir);
    if (substr($base_path, -1) !== '/') $base_path .= '/';
    // Gunakan $base_path jika folder project tidak di root domain
    $final_base = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . $base_path;
    ?>
    <link rel="stylesheet" href="<?php echo $base_path; ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
</head>
<body class="dashboard-layout">
<script>
    // Menyimpan base path untuk JS jika diperlukan
    const BASE_URL = '<?php echo $final_base; ?>';
</script>