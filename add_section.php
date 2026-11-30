<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
  include 'db.php';

if($conn->connect_error){
    die("Connection failed");
}

/* جلب الأنواع */
$types=$conn->query("SELECT * FROM types");

$success = false;
$error = false;

if(isset($_POST['add_item'])){
    $type_id=$_POST['type_id'];
    $name=$_POST['name'];
    $price=$_POST['price'];
    $details=$_POST['details'];

    $image_name=time()."_".$_FILES['image']['name'];
    $tmp=$_FILES['image']['tmp_name'];
    $folder="uploads/".$image_name;

    if(move_uploaded_file($tmp,$folder)){
        $stmt=$conn->prepare("INSERT INTO items(type_id,name,details,price,image) VALUES (?,?,?,?,?)");
        $stmt->bind_param("issds",$type_id,$name,$details,$price,$image_name);

        if($stmt->execute()){
            $success=true;
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'تمت الإضافة!',
                        text: 'تم إضافة الطبق بنجاح إلى القائمة',
                        confirmButtonText: 'ممتاز',
                        confirmButtonColor: '#f97316'
                    }).then(() => { window.location.href = 'items.php?type_id=$type_id'; });
                });
            </script>";
        } else {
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
    <title>إضافة صنف جديد | أمين POS</title>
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
            backdrop-filter: blur(10px);
            background-color: rgba(255, 255, 255, 0.9);
        }
    </style>
</head>

<body class="min-h-screen">

    <?php include 'sidebar.php'; ?>

    <main class="main-content transition-all duration-300 min-h-screen flex flex-col">
        
       

        <div class="flex-grow flex items-center justify-center p-6 pt-0">
            <div class="form-card p-8 rounded-[2.5rem] shadow-2xl w-full max-w-lg animate__animated animate__fadeInUp border border-white">
                
                <div class="text-center mb-8">
                    <div class="inline-block p-4 bg-orange-100 rounded-2xl mb-4">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h2 class="text-3xl font-black text-gray-800 tracking-tight">أضف طبقاً جديداً</h2>
                    <p class="text-gray-500 mt-2 text-sm font-medium">املأ البيانات لإضافة وجبة لذيذة للمنيو</p>
                </div>

                <form method="POST" enctype="multipart/form-data" class="space-y-5">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 mr-2">تصنيف الوجبة</label>
                        <select name="type_id" required class="w-full bg-gray-50 border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-orange-500 p-4 rounded-2xl transition-all appearance-none outline-none font-bold text-gray-700">
                            <option value="">اختر التصنيف...</option>
                            <?php while($row=$types->fetch_assoc()){ ?>
                                <option value="<?php echo $row['id']; ?>" <?php if(isset($_GET['type_id']) && $_GET['type_id'] == $row['id']) echo 'selected'; ?>>
                                    <?php echo $row['name']; ?>
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 mr-2">اسم الصنف</label>
                        <input type="text" name="name" placeholder="مثال: بيتزا مارجريتا" required class="w-full bg-gray-50 border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-orange-500 p-4 rounded-2xl transition-all outline-none font-medium">
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 mr-2">مكونات الوجبة / التفاصيل</label>
                        <textarea name="details" rows="3" placeholder="اكتب وصفاً يشهي الزبائن..." class="w-full bg-gray-50 border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-orange-500 p-4 rounded-2xl transition-all outline-none font-medium"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 mr-2 text-right">السعر (DA)</label>
                        <div class="relative">
                            <input type="number" step="0.01" name="price" placeholder="0.00" required class="w-full bg-gray-50 border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-orange-500 p-4 rounded-2xl transition-all outline-none font-black text-orange-600">
                            <span class="absolute left-4 top-4 text-gray-400 font-bold">DA</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-2 mr-2">صورة الوجبة</label>
                        <div id="drop-zone" class="border-2 border-dashed border-gray-200 p-6 rounded-3xl text-center hover:border-orange-500 transition-all cursor-pointer bg-gray-50 group">
                            <input type="file" name="image" id="imageInput" accept="image/*" class="hidden" required>
                            <div id="upload-placeholder">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 mx-auto text-gray-400 group-hover:text-orange-500 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="mt-2 text-xs text-gray-500 font-bold">اضغط لاختيار صورة شهية</p>
                            </div>
                            <div id="previewContainer" class="mt-2 hidden relative group">
                                <img id="preview" class="w-full h-32 object-cover rounded-2xl shadow-md border-2 border-white">
                                <button type="button" onclick="removeImage(event)" class="absolute -top-2 -right-2 bg-red-500 text-white p-1.5 rounded-full shadow-lg">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <button name="add_item" class="w-full bg-gradient-to-r from-orange-500 to-red-600 text-white p-4 rounded-2xl font-black text-lg shadow-xl shadow-orange-100 hover:scale-[1.02] active:scale-95 transition-all">
                        إضافة الوجبة للقائمة
                    </button>
                </form>
            </div>
        </div>
    </main>

    <script>
        const input = document.getElementById("imageInput");
        const preview = document.getElementById("preview");
        const container = document.getElementById("previewContainer");
        const placeholder = document.getElementById("upload-placeholder");
        const dropZone = document.getElementById("drop-zone");

        dropZone.addEventListener("click", () => input.click());

        input.addEventListener("change", function(){
            const file = this.files[0];
            if(file){
                const reader = new FileReader();
                reader.onload = function(e){
                    preview.src = e.target.result;
                    container.classList.remove("hidden");
                    placeholder.classList.add("hidden");
                }
                reader.readAsDataURL(file);
            }
        });

        function removeImage(event){
            event.stopPropagation();
            input.value = "";
            preview.src = "";
            container.classList.add("hidden");
            placeholder.classList.remove("hidden");
        }
    </script>
</body>
</html>