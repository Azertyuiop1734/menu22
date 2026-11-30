<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include 'db.php';

$success = false;
$error = false;

if(isset($_POST['add_type'])){
    $name=$_POST['name'];
    $image_name=time()."_".$_FILES['image']['name'];
    $tmp=$_FILES['image']['tmp_name'];
    $folder="uploads/".$image_name;

    if(move_uploaded_file($tmp,$folder)){
        $stmt=$conn->prepare("INSERT INTO types(name,image) VALUES (?,?)");
        $stmt->bind_param("ss",$name,$image_name);

        if($stmt->execute()){
            $success=true;
        }else{
            $error=true;
        }
    } else {
        $error=true;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
       <link rel="icon" type="image/png" href="logo.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة تصنيف جديد | أمين POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap');
        body { 
            font-family: 'Cairo', sans-serif;
            background-color: #fdfdfc;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 80 80'%3E%3Cg fill='%230a0800' fill-opacity='0.03'%3E%3Cpath fill-rule='evenodd' d='M11 0c3 0 5.6 1.6 7 4.1C19.4 1.6 22 0 25 0h8v8c0 3-1.6 5.6-4.1 7 2.5 1.4 4.1 4 4.1 7v8h-8c-3 0-5.6-1.6-7-4.1C15.6 28.4 13 30 10 30H2v-8c0-3 1.6-5.6 4.1-7C3.6 13.6 2 11 2 8V0h9zm1 2v6c0 1.7-1.3 3-3 3s-3-1.3-3-3V2h6zm18 0v6c0 1.7-1.3 3-3 3s-3-1.3-3-3V2h6zM2 12h6c1.7 0 3 1.3 3 3s-1.3 3-3 3H2v-6zm18 0h6c1.7 0 3 1.3 3 3s-1.3 3-3 3h-6v-6zm20 6h6c1.7 0 3 1.3 3 3s-1.3 3-3 3h-6v-6zM2 20h6c1.7 0 3 1.3 3 3s-1.3 3-3 3H2v-6zm18 0h6c1.7 0 3 1.3 3 3s-1.3 3-3 3h-6v-6zM2 28h6c1.7 0 3 1.3 3 3s-1.3 3-3 3H2v-6zm18 0h6c1.7 0 3 1.3 3 3s-1.3 3-3 3h-6v-6z'/%3E%3C/g%3E%3C/svg%3E");
        }

        @media (min-width: 1024px) {
            .main-content { margin-right: 18rem; }
        }

        .form-card {
            backdrop-filter: blur(12px);
            background-color: rgba(255, 255, 255, 0.92);
        }
    </style>
</head>

<body class="min-h-screen">

    <?php include 'sidebar.php'; ?>

    <main class="main-content transition-all duration-300 min-h-screen flex flex-col">
        
        <div class="p-6">
          
        </div>

        <div class="flex-grow flex items-center justify-center p-6 pt-0">
            <div class="form-card p-10 rounded-[3rem] shadow-2xl w-full max-w-md animate__animated animate__zoomIn border border-white mb-10">
                
                <div class="text-center mb-10">
                    <div class="inline-flex p-5 bg-gradient-to-br from-orange-400 to-red-500 rounded-3xl mb-5 shadow-lg shadow-orange-200">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                        </svg>
                    </div>
                    <h2 class="text-3xl font-black text-gray-800 tracking-tight">إضافة نوع</h2>
                    <p class="text-gray-400 mt-2 font-medium text-sm">أضف قسماً جديداً (مثل: مشويات، حلويات..)</p>
                </div>

                <form method="POST" enctype="multipart/form-data" class="space-y-6">

                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-700 mr-2 tracking-wide">اسم التصنيف</label>
                        <input type="text" name="name" placeholder="مثلاً: وجبات سريعة" required 
                        class="w-full bg-gray-50/50 border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-orange-500 p-4 rounded-2xl transition-all outline-none text-gray-700 font-bold">
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-gray-700 mr-2">صورة التصنيف الرئيسية</label>
                        <div id="drop-zone" class="relative border-2 border-dashed border-gray-200 p-8 rounded-[2.5rem] text-center hover:border-orange-400 hover:bg-orange-50/30 transition-all cursor-pointer group overflow-hidden bg-gray-50/30">
                            <input type="file" name="image" id="imageInput" accept="image/*" class="hidden" required>
                            
                            <div id="upload-content">
                                <div class="bg-white w-16 h-16 rounded-2xl shadow-sm flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition-transform">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-orange-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <p class="text-xs font-bold text-gray-400">اسحب صورة هنا أو اضغط للاختيار</p>
                            </div>

                            <div id="previewContainer" class="hidden animate__animated animate__fadeIn">
                                <img id="preview" class="w-full h-44 object-cover rounded-2xl shadow-inner border-2 border-white">
                                <button type="button" onclick="removeImage(event)" class="absolute top-4 right-4 bg-white/90 backdrop-blur text-red-500 p-2.5 rounded-xl shadow-xl hover:bg-red-500 hover:text-white transition-all">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button name="add_type" class="w-full bg-gradient-to-r from-orange-500 to-red-600 text-white p-5 rounded-[1.5rem] font-black text-lg shadow-xl shadow-orange-200 hover:shadow-orange-400 transition-all transform hover:scale-[1.02] active:scale-95 tracking-wide">
                        حفظ التصنيف الجديد
                    </button>

                </form>
            </div>
        </div>
    </main>

    <script>
        const input = document.getElementById("imageInput");
        const preview = document.getElementById("preview");
        const container = document.getElementById("previewContainer");
        const content = document.getElementById("upload-content");
        const dropZone = document.getElementById("drop-zone");

        dropZone.onclick = () => input.click();

        input.onchange = function() {
            const file = this.files[0];
            if(file){
                preview.src = URL.createObjectURL(file);
                container.classList.remove("hidden");
                content.classList.add("hidden");
            }
        }

        function removeImage(e) {
            e.stopPropagation();
            input.value = "";
            container.classList.add("hidden");
            content.classList.remove("hidden");
        }
    </script>

    <?php if($success){ ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'تمت الإضافة!',
            text: 'تم إنشاء التصنيف الجديد بنجاح',
            confirmButtonColor: '#f97316',
            confirmButtonText: 'حسناً',
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl font-bold px-8'
            }
        }).then(() => { window.location.href = "types.php"; });
    </script>
    <?php } ?>

</body>
</html>