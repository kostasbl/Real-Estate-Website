<?php 
session_start();
require "db_params.php"; 

if (isset($_FILES['images'], $_POST['caption'], $_SESSION['idbus'])) {
    try {
        $pdoObject = new PDO("mysql:host=$dbhost;dbname=$dbname;", $dbuser, $dbpass);
        $pdoObject->exec("set names utf8");

        $files = $_FILES['images'];
        $caption = htmlspecialchars($_POST['caption']);
        $uploadDir = 'imagesystem/'; 

        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true); 
        }

        $businessId = $_SESSION['idbus']; 

        for ($i = 0; $i < count($files['name']); $i++) {
            $fileName = $files['name'][$i];
            $fileTmpName = $files['tmp_name'][$i];
            $fileSize = $files['size'][$i];
            $fileType = mime_content_type($fileTmpName);

            
            if ($fileType != 'image/jpeg') {
                echo "The file $fileName is not a JPG.<br>";
                continue;
            }

            
            if ($fileSize > 500 * 1024) {
                echo "The file $fileName exceeds 500 KB.<br>";
                continue;
            }

            $newFileName = uniqid() . ".jpg";
            $filePath = $uploadDir . $newFileName;

            if (move_uploaded_file($fileTmpName, $filePath)) { 
                
                $sql = "INSERT INTO images (idbusinesses, filename, caption) VALUES (:idbusinesses, :filename, :caption)";
                $stmt = $pdoObject->prepare($sql);
                $stmt->execute([
                    ':idbusinesses' => $businessId,
                    ':filename' => $newFileName,
                    ':caption' => $caption
                ]);
                $_SESSION['img'] = 'success';
                header('Location:userpage.php?page=success');
            } else { 
                echo "Failed to save the file $fileName.<br>";
            }
        } 
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
        session_destroy();
        header('Location: userpage.php');
        exit;
    }
} else {
    echo "Invalid request.";
    header('Location: userpage.php');
    exit;
}
?>