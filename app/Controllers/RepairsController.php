<?php

    namespace App\Controllers;

    use App\Core\Database;
    use App\Helpers\AuthHelper;
    use App\Helpers\Security;
    use App\Models\Repair;
    
    class RepairsController
    {
        public function index()
        {
           $repairsModel = new Repair();
           $repairs = $repairsModel->getAll();

           AuthHelper::auth(); 
           ob_start();
           require_once '../views/admin/repairs.view.php';
           $content = ob_get_clean();
           require_once '../views/layouts/main.php';
        }

        public function create(){
            if (!Security::verifyCSRF()) {
                exit("Invalid CSRF token");
            }
       
            $tracking_id = 'TRK' . strtoupper(bin2hex(random_bytes(5)));
            $customer_name = filter_var(trim($_POST['customer_name']), FILTER_SANITIZE_STRING);
            $phone_number = filter_var(trim($_POST['phone_number']), FILTER_SANITIZE_STRING);
            $device_type = filter_var(trim($_POST['device_type']), FILTER_SANITIZE_STRING);
            $device_model = filter_var(trim($_POST['device_model']), FILTER_SANITIZE_STRING);
            $prob_description = filter_var(trim($_POST['prob_description']), FILTER_SANITIZE_STRING);   
         

            try{
                $db = Database::connect();

                $stmt = $db->prepare("INSERT INTO repairs (tracking_id, customer_name, phone_number, device_type, device_model, prob_description) VALUES (:tracking_id, :customer_name, :phone_number, :device_type, :device_model, :prob_description)");

                $stmt->execute([
                    ':tracking_id' => $tracking_id,
                    ':customer_name' => $customer_name,
                    ':phone_number' => $phone_number,
                    ':device_type' => $device_type,
                    ':device_model' => $device_model,
                    ':prob_description' => $prob_description
                ]);

                $_SESSION['success'] = "Repair request created successfully with Tracking ID: $tracking_id";
                header("Location: " . BASE_URL . "/dashboard/repairs");
                exit;

            }catch(\PDOException $e) {
                error_log($e->getMessage());
                 exit("Database error. Please try again.");
            }
        }

        public function show($id){
            $repairsModel = new Repair();
            $repair = $repairsModel->findById($id);

            if (!$repair) {
                exit("Repair not found");
            }
            header('Content-Type: application/json');
            echo json_encode($repair);
        }

        public function update(){
            if (!Security::verifyCSRF()) {
                exit("Invalid CSRF token");
            }

            $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
            if (!$id) {
                exit("Invalid repair ID");
            }

            $customer_name = filter_var(trim($_POST['customer_name']), FILTER_SANITIZE_STRING);
            $phone_number = filter_var(trim($_POST['phone_number']), FILTER_SANITIZE_STRING);
            $device_type = filter_var(trim($_POST['device_type']), FILTER_SANITIZE_STRING);
            $device_model = filter_var(trim($_POST['device_model']), FILTER_SANITIZE_STRING);
            $prob_description = filter_var(trim($_POST['prob_description']), FILTER_SANITIZE_STRING);
            $status = filter_var(trim($_POST['status']), FILTER_SANITIZE_STRING);   

            try{
                $db = Database::connect();

                $stmt = $db->prepare("UPDATE repairs SET customer_name = :customer_name, phone_number = :phone_number, device_type = :device_type, device_model = :device_model, prob_description = :prob_description, status = :status WHERE id = :id");

                $stmt->execute([
                    ':customer_name' => $customer_name,
                    ':phone_number' => $phone_number,
                    ':device_type' => $device_type,
                    ':device_model' => $device_model,
                    ':prob_description' => $prob_description,
                    ':status' => $status,
                    ':id' => $id
                ]);

                $_SESSION['success'] = "Repair updated successfully";
                header("Location: " . BASE_URL . "/dashboard/repairs");
                exit;

            }catch(\PDOException $e) {
                error_log($e->getMessage());
                 exit("Database error. Please try again.");
            }
        }

        public function delete(){
            if (!Security::verifyCSRF()) {
                exit("Invalid CSRF token");
            }

            $id = filter_var($_POST['id'], FILTER_VALIDATE_INT);
            if (!$id) {
                exit("Invalid repair ID");
            }

            try{
                $db = Database::connect();

                $stmt = $db->prepare("DELETE FROM repairs WHERE id = :id");
                $stmt->execute([':id' => $id]);

                $_SESSION['success'] = "Repair deleted successfully";
                header("Location: " . BASE_URL . "/dashboard/repairs");
                exit;

            }catch(\PDOException $e) {
                error_log($e->getMessage());
                 exit("Database error. Please try again.");
            }
        }
    }