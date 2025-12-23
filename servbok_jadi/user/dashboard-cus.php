<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../css/indexstyle2.css">
     <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        
</head>

<body>
    <!-- Navbar -->
    <?php include("sidebar.php"); ?>

    <!-- Login Section -->
    <div class="flex items-center justify-center min-h-screen text-center pt-20">
        <div class="bg-white border-2 border-t-8 border-x-0 border-blue-500 shadow-xl rounded-md max-w-7xl">
            <div class="flex justify-start p-4 m-2">
                <h2>Booking Service kendaraan</h2>
            </div>
            <div class="flex items-start p-4 border-2 w-auto">
                <div class="flex flex-col items-start w-1/2 p-4 border-2 border-black border-y-0 border-l-0">
                   <img src="../asset/service.jpg" class="w-full"alt="">
                </div>
                <div class="flex flex-col item-center justify-center text-xl w-1/2 p-4">
                    <div>
                        <h2 class="text-2xl font-bold mb-4">Selamat Datang, <?php echo $data_cus['nama_customer'] ?></h2>
                        <p class="text-gray-600 mb-4">Anda dapat melakukan booking service kendaraan Anda di sini.</p>
                    </div>
                    <div>
                       <p></p>
                    </div>
               
                <a class="bg-blue-500 rounded-md shadow-xl m-12 text-white" href="informasi-ken.php?email=<?php echo $data_cus['email'] ?>">
                    <h2 class="p-4"> Service</h2>
                </a>
                </div>
                
            </div>
        </div>
    </div>
   

    


</body>

</html>